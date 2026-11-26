<?php
/**
 * Sistema de actualización automática del tema conectado directamente a GitHub.
 *
 * Comprueba Releases y style.css en la rama principal del repositorio para disparar
 * alertas de actualización en el Dashboard de WordPress tras cada push.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lapiedrera_GitHub_Updater {

	/**
	 * Slug de la carpeta activa del tema.
	 *
	 * @var string
	 */
	private string $theme_slug;

	/**
	 * Versión instalada actualmente.
	 *
	 * @var string
	 */
	private string $current_version;

	/**
	 * Repositorio GitHub (owner/repo).
	 *
	 * @var string
	 */
	private string $repo;

	/**
	 * Rama principal de seguimiento.
	 *
	 * @var string
	 */
	private string $branch;

	/**
	 * Clave del transient de caché corta para GitHub.
	 *
	 * @var string
	 */
	private string $cache_key = 'lapiedrera_gh_remote_release';

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->theme_slug      = get_template();
		$this->current_version = LAPIEDRERA_VERSION;
		$this->repo            = LAPIEDRERA_GITHUB_REPO;
		$this->branch          = LAPIEDRERA_GITHUB_BRANCH;

		add_filter( 'pre_set_site_transient_update_themes', array( $this, 'check_for_update' ) );
		add_filter( 'upgrader_pre_install', array( $this, 'protect_git_working_tree' ), 10, 2 );
		add_filter( 'upgrader_source_selection', array( $this, 'normalize_source_dir' ), 10, 4 );
		add_action( 'upgrader_process_complete', array( $this, 'purge_cache_after_update' ), 10, 2 );
		add_action( 'admin_init', array( $this, 'maybe_force_check' ) );
		add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_check_link' ), 999 );
		add_action( 'admin_notices', array( $this, 'render_manual_check_feedback' ) );
	}

	/**
	 * Inyecta datos de nueva versión en el transient de actualizaciones de temas de WordPress.
	 *
	 * @param object $transient Objeto transient update_themes.
	 * @return object
	 */
	public function check_for_update( $transient ) {
		if ( ! is_object( $transient ) ) {
			$transient = new stdClass();
		}

		$remote = $this->get_remote_data();
		if ( ! $remote || empty( $remote['version'] ) || empty( $remote['package'] ) ) {
			return $transient;
		}

		$installed_version = wp_get_theme( $this->theme_slug )->get( 'Version' );

		if ( version_compare( $remote['version'], $installed_version, '>' ) ) {
			$transient->response[ $this->theme_slug ] = array(
				'theme'        => $this->theme_slug,
				'new_version'  => $remote['version'],
				'url'          => $remote['url'],
				'package'      => $remote['package'],
				'requires'     => '6.4',
				'requires_php' => '8.0',
			);
		} else {
			$transient->no_update[ $this->theme_slug ] = array(
				'theme'        => $this->theme_slug,
				'new_version'  => $installed_version,
				'url'          => $remote['url'],
				'package'      => '',
				'requires'     => '6.4',
				'requires_php' => '8.0',
			);
		}

		return $transient;
	}

	/**
	 * Evita que el actualizador de WordPress sobrescriba o borre un repositorio Git local (.git)
	 * cuando el tema está vinculado por enlace simbólico / Junction en entorno de desarrollo.
	 *
	 * @param bool|WP_Error $response   Estado previo de instalación.
	 * @param array         $hook_extra Contexto de la actualización.
	 * @return bool|WP_Error
	 */
	public function protect_git_working_tree( $response, array $hook_extra ) {
		if ( ! empty( $hook_extra['theme'] ) && $hook_extra['theme'] === $this->theme_slug ) {
			if ( is_dir( trailingslashit( get_theme_root( $this->theme_slug ) ) . $this->theme_slug . '/.git' ) ) {
				return new WP_Error(
					'lapiedrera_git_repo_detected',
					__( 'Entorno de desarrollo detectado (.git activo). Para no sobrescribir tu repositorio local, actualiza con git pull; en producción (instalado vía ZIP) la actualización automática funciona normalmente.', 'lapiedrera' )
				);
			}
		}

		return $response;
	}

	/**
	 * Garantiza que al descomprimir el ZIP desde GitHub la carpeta conserve exactamente el slug del tema.
	 *
	 * @param string      $source        Ruta temporal extraída.
	 * @param string      $remote_source Directorio padre temporal.
	 * @param WP_Upgrader $upgrader      Instancia del actualizador.
	 * @param array       $hook_extra    Contexto extra de la actualización.
	 * @return string|WP_Error
	 */
	public function normalize_source_dir( $source, $remote_source, $upgrader, $hook_extra ) {
		global $wp_filesystem;

		if ( empty( $hook_extra['theme'] ) || $hook_extra['theme'] !== $this->theme_slug ) {
			return $source;
		}

		$corrected_source = trailingslashit( $remote_source ) . trailingslashit( $this->theme_slug );

		if ( trailingslashit( $source ) === $corrected_source ) {
			return $source;
		}

		if ( $wp_filesystem && $wp_filesystem->move( $source, $corrected_source, true ) ) {
			return $corrected_source;
		}

		return new WP_Error(
			'lapiedrera_rename_failed',
			__( 'No se pudo normalizar el directorio del tema descargado desde GitHub.', 'lapiedrera' )
		);
	}

	/**
	 * Detecta cambios recientes en GitHub cada 5 minutos en el admin para disparar la alerta
	 * sin esperar las 12 horas del cron estándar de WordPress, o al forzar comprobación manual.
	 */
	public function maybe_force_check(): void {
		if ( ! current_user_can( 'update_themes' ) || wp_doing_ajax() ) {
			return;
		}

		// Si el usuario pulsa "Buscar de nuevo" en Escritorio > Actualizaciones.
		if ( ! empty( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			delete_transient( $this->cache_key );
		}

		// Acción directa desde la barra de administración.
		if (
			isset( $_GET['lapiedrera_gh_check'], $_GET['_wpnonce'] ) &&
			wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'lapiedrera_gh_check' )
		) {
			delete_transient( $this->cache_key );
			delete_site_transient( 'update_themes' );
			wp_update_themes();

			wp_safe_redirect(
				add_query_arg(
					'lapiedrera_gh_checked',
					'1',
					remove_query_arg( array( 'lapiedrera_gh_check', '_wpnonce' ) )
				)
			);
			exit;
		}

		// Sincronización ligera automática en admin: si el caché corto (5 min) expiró, verificar si hay versión nueva.
		if ( false === get_transient( $this->cache_key ) ) {
			$remote            = $this->get_remote_data( true );
			$installed_version = wp_get_theme( $this->theme_slug )->get( 'Version' );

			if ( $remote && version_compare( $remote['version'], $installed_version, '>' ) ) {
				$update_transient = get_site_transient( 'update_themes' );
				$already_flagged  = is_object( $update_transient )
					&& ! empty( $update_transient->response[ $this->theme_slug ]['new_version'] )
					&& $update_transient->response[ $this->theme_slug ]['new_version'] === $remote['version'];

				if ( ! $already_flagged ) {
					delete_site_transient( 'update_themes' );
					wp_update_themes();
				}
			}
		}
	}

	/**
	 * Añade acceso rápido en la barra superior de administración para comprobar actualizaciones al instante.
	 *
	 * @param WP_Admin_Bar $wp_admin_bar Instancia de la barra de administración.
	 */
	public function add_admin_bar_check_link( WP_Admin_Bar $wp_admin_bar ): void {
		if ( ! is_admin() || ! current_user_can( 'update_themes' ) ) {
			return;
		}

		$check_url = wp_nonce_url(
			add_query_arg( 'lapiedrera_gh_check', '1' ),
			'lapiedrera_gh_check'
		);

		$wp_admin_bar->add_node(
			array(
				'id'    => 'lapiedrera-github-sync',
				'title' => sprintf(
					/* translators: %s: installed theme version */
					esc_html__( 'Tema v%s · Sincronizar GitHub', 'lapiedrera' ),
					esc_html( wp_get_theme( $this->theme_slug )->get( 'Version' ) )
				),
				'href'  => $check_url,
				'meta'  => array(
					'title' => esc_attr__( 'Comprobar ahora si hay una nueva versión en GitHub', 'lapiedrera' ),
				),
			)
		);
	}

	/**
	 * Muestra confirmación tras pulsar la comprobación manual de GitHub.
	 */
	public function render_manual_check_feedback(): void {
		if ( empty( $_GET['lapiedrera_gh_checked'] ) || ! current_user_can( 'update_themes' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		$remote            = $this->get_remote_data();
		$installed_version = wp_get_theme( $this->theme_slug )->get( 'Version' );

		if ( $remote && version_compare( $remote['version'], $installed_version, '>' ) ) {
			printf(
				'<div class="notice notice-info is-dismissible"><p><strong>La Piedrera:</strong> %s <a href="%s" class="button button-primary" style="margin-left:8px;">%s</a></p></div>',
				sprintf(
					/* translators: 1: remote version, 2: installed version */
					esc_html__( 'Nueva versión disponible en GitHub (v%1$s — instalada v%2$s).', 'lapiedrera' ),
					esc_html( $remote['version'] ),
					esc_html( $installed_version )
				),
				esc_url( admin_url( 'update-core.php' ) ),
				esc_html__( 'Ir a Actualizar', 'lapiedrera' )
			);
		} else {
			printf(
				'<div class="notice notice-success is-dismissible"><p><strong>La Piedrera:</strong> %s</p></div>',
				sprintf(
					/* translators: %s: installed version */
					esc_html__( 'El tema está actualizado con la última versión de GitHub (v%s).', 'lapiedrera' ),
					esc_html( $installed_version )
				)
			);
		}
	}

	/**
	 * Limpia el caché local tras completar una actualización de tema.
	 *
	 * @param WP_Upgrader $upgrader Instancia del actualizador.
	 * @param array       $options  Datos del proceso completado.
	 */
	public function purge_cache_after_update( $upgrader, array $options ): void {
		if (
			isset( $options['action'], $options['type'] ) &&
			'update' === $options['action'] &&
			'theme' === $options['type']
		) {
			delete_transient( $this->cache_key );
		}
	}

	/**
	 * Obtiene la versión y URL de descarga más reciente desde GitHub (Releases + fallback a rama main).
	 *
	 * @param bool $force Ignorar transient en lectura.
	 * @return array<string, string>|null
	 */
	private function get_remote_data( bool $force = false ): ?array {
		if ( ! $force ) {
			$cached = get_transient( $this->cache_key );
			if ( is_array( $cached ) ) {
				return $cached;
			}
		}

		$headers = array(
			'Accept'     => 'application/vnd.github+json',
			'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; ' . home_url( '/' ),
		);

		if ( defined( 'LAPIEDRERA_GITHUB_TOKEN' ) && LAPIEDRERA_GITHUB_TOKEN ) {
			$headers['Authorization'] = 'Bearer ' . LAPIEDRERA_GITHUB_TOKEN;
		}

		$release_data = $this->fetch_from_latest_release( $headers );
		$branch_data  = $this->fetch_from_branch_style_css( $headers );

		$selected = null;
		if ( $release_data && $branch_data ) {
			// Si style.css en main tiene una versión mayor que el último Release (ej. mientras corre el Action), usar la mayor.
			$selected = version_compare( $branch_data['version'], $release_data['version'], '>' )
				? $branch_data
				: $release_data;
		} elseif ( $release_data ) {
			$selected = $release_data;
		} elseif ( $branch_data ) {
			$selected = $branch_data;
		}

		if ( $selected ) {
			set_transient( $this->cache_key, $selected, 5 * MINUTE_IN_SECONDS );
		}

		return $selected;
	}

	/**
	 * Consulta el último GitHub Release publicado.
	 *
	 * @param array<string, string> $headers Cabeceras HTTP.
	 * @return array<string, string>|null
	 */
	private function fetch_from_latest_release( array $headers ): ?array {
		$api_url  = sprintf( 'https://api.github.com/repos/%s/releases/latest', $this->repo );
		$response = wp_remote_get(
			$api_url,
			array(
				'timeout' => 10,
				'headers' => $headers,
			)
		);

		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return null;
		}

		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $body ) || empty( $body['tag_name'] ) ) {
			return null;
		}

		$version = ltrim( (string) $body['tag_name'], 'vV' );
		$package = $body['zipball_url'] ?? '';

		// Priorizar el ZIP limpio adjunto por GitHub Actions (lapiedrera-theme.zip).
		if ( ! empty( $body['assets'] ) && is_array( $body['assets'] ) ) {
			foreach ( $body['assets'] as $asset ) {
				if (
					! empty( $asset['browser_download_url'] ) &&
					isset( $asset['name'] ) &&
					str_ends_with( (string) $asset['name'], '.zip' )
				) {
					$package = (string) $asset['browser_download_url'];
					break;
				}
			}
		}

		if ( empty( $version ) || empty( $package ) ) {
			return null;
		}

		return array(
			'version' => $version,
			'url'     => $body['html_url'] ?? sprintf( 'https://github.com/%s/releases', $this->repo ),
			'package' => $package,
		);
	}

	/**
	 * Consulta directamente style.css en la rama principal como respaldo inmediato sin límite de API.
	 *
	 * @param array<string, string> $headers Cabeceras HTTP.
	 * @return array<string, string>|null
	 */
	private function fetch_from_branch_style_css( array $headers ): ?array {
		$raw_url  = add_query_arg(
			't',
			(string) time(),
			sprintf( 'https://raw.githubusercontent.com/%s/%s/style.css', $this->repo, $this->branch )
		);
		$response = wp_remote_get(
			$raw_url,
			array(
				'timeout' => 10,
				'headers' => $headers,
			)
		);

		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
			return null;
		}

		$css = wp_remote_retrieve_body( $response );
		if ( ! preg_match( '/^[ \t\/*#@]*Version:\s*([0-9]+\.[0-9]+\.[0-9]+)/mi', $css, $matches ) ) {
			return null;
		}

		return array(
			'version' => trim( $matches[1] ),
			'url'     => sprintf( 'https://github.com/%s', $this->repo ),
			'package' => sprintf( 'https://github.com/%s/archive/refs/heads/%s.zip', $this->repo, $this->branch ),
		);
	}
}

new Lapiedrera_GitHub_Updater();

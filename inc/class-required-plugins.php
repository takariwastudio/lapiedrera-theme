<?php
/**
 * Verificador e instalador rápido de plugins base requeridos por el tema.
 *
 * Plugins base:
 * - ACF Pro (comercial / subida manual)
 * - Contact Form 7 (repositorio oficial WP.org)
 * - Flamingo (repositorio oficial WP.org)
 * - WP Mail SMTP (repositorio oficial WP.org / versión Pro compatible)
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Lapiedrera_Required_Plugins {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_notices', array( $this, 'render_missing_plugins_notice' ) );
	}

	/**
	 * Devuelve la definición de plugins requeridos por el tema.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function get_plugins(): array {
		return array(
			array(
				'name'        => 'Advanced Custom Fields PRO (ACF Pro)',
				'slug'        => 'advanced-custom-fields-pro',
				'files'       => array( 'advanced-custom-fields-pro/acf.php' ),
				'is_active'   => class_exists( 'ACF' ) && defined( 'ACF_PRO' ),
				'wp_org'      => false,
				'description' => __( 'Motor de bloques personalizados para Gutenberg y opciones del tema.', 'lapiedrera' ),
			),
			array(
				'name'        => 'Contact Form 7',
				'slug'        => 'contact-form-7',
				'files'       => array( 'contact-form-7/wp-contact-form-7.php' ),
				'is_active'   => defined( 'WPCF7_VERSION' ),
				'wp_org'      => true,
				'description' => __( 'Gestión de formularios de contacto.', 'lapiedrera' ),
			),
			array(
				'name'        => 'Flamingo',
				'slug'        => 'flamingo',
				'files'       => array( 'flamingo/flamingo.php' ),
				'is_active'   => defined( 'FLAMINGO_VERSION' ),
				'wp_org'      => true,
				'description' => __( 'Almacenamiento de mensajes y contactos de Contact Form 7 en el panel.', 'lapiedrera' ),
			),
			array(
				'name'        => 'WP Mail SMTP',
				'slug'        => 'wp-mail-smtp',
				'files'       => array(
					'wp-mail-smtp/wp_mail_smtp.php',
					'wp-mail-smtp-pro/wp_mail_smtp.php',
				),
				'is_active'   => function_exists( 'wp_mail_smtp' ),
				'wp_org'      => true,
				'description' => __( 'Entrega autenticada y fiable de correos SMTP.', 'lapiedrera' ),
			),
		);
	}

	/**
	 * Muestra un aviso en el escritorio si alguno de los plugins base falta o está inactivo.
	 */
	public function render_missing_plugins_notice(): void {
		if ( ! current_user_can( 'install_plugins' ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $screen && 'update' === $screen->base ) {
			return;
		}

		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$installed_plugins = get_plugins();
		$pending           = array();

		foreach ( $this->get_plugins() as $plugin ) {
			if ( $plugin['is_active'] ) {
				continue;
			}

			$installed_file = '';
			foreach ( $plugin['files'] as $candidate ) {
				if ( isset( $installed_plugins[ $candidate ] ) ) {
					$installed_file = $candidate;
					break;
				}
			}

			$plugin['installed_file'] = $installed_file;
			$pending[]                = $plugin;
		}

		if ( empty( $pending ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'La Piedrera — Plugins base requeridos:', 'lapiedrera' ) . '</strong> ';
		echo esc_html__( 'Para el funcionamiento completo del tema autogestionable, instala y activa los siguientes plugins:', 'lapiedrera' ) . '</p><ul style="margin:0.5em 0 0.75em 1.25em;list-style:disc;">';

		foreach ( $pending as $plugin ) {
			echo '<li style="margin-bottom:6px;"><strong>' . esc_html( $plugin['name'] ) . '</strong> — ' . esc_html( $plugin['description'] ) . ' ';

			if ( ! empty( $plugin['installed_file'] ) ) {
				$activate_url = wp_nonce_url(
					self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $plugin['installed_file'] ) ),
					'activate-plugin_' . $plugin['installed_file']
				);
				echo '<a href="' . esc_url( $activate_url ) . '" class="button button-small button-primary" style="margin-left:6px;">' . esc_html__( 'Activar', 'lapiedrera' ) . '</a>';
			} elseif ( $plugin['wp_org'] ) {
				$install_url = wp_nonce_url(
					self_admin_url( 'update.php?action=install-plugin&plugin=' . rawurlencode( $plugin['slug'] ) ),
					'install-plugin_' . $plugin['slug']
				);
				echo '<a href="' . esc_url( $install_url ) . '" class="button button-small" style="margin-left:6px;">' . esc_html__( 'Instalar desde WordPress.org', 'lapiedrera' ) . '</a>';
			} else {
				$upload_url = self_admin_url( 'plugin-install.php?tab=upload' );
				echo '<a href="' . esc_url( $upload_url ) . '" class="button button-small" style="margin-left:6px;">' . esc_html__( 'Subir ZIP de licencia Pro', 'lapiedrera' ) . '</a>';
			}

			echo '</li>';
		}

		echo '</ul></div>';
	}
}

new Lapiedrera_Required_Plugins();

<?php
/**
 * Funciones y definiciones principales del tema La Piedrera.
 *
 * @package Lapiedrera
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LAPIEDRERA_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'LAPIEDRERA_DIR', get_template_directory() );
define( 'LAPIEDRERA_URI', get_template_directory_uri() );
define( 'LAPIEDRERA_GITHUB_REPO', 'takariwastudio/lapiedrera-theme' );
define( 'LAPIEDRERA_GITHUB_BRANCH', 'main' );

/**
 * Módulos núcleo del tema.
 */
$lapiedrera_includes = array(
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/class-github-updater.php',
	'/inc/class-required-plugins.php',
	'/inc/cpt-products.php',
	'/inc/acf.php',
	'/inc/blocks.php',
	'/inc/integrations.php',
	'/inc/demo-importer.php',
);

foreach ( $lapiedrera_includes as $file ) {
	$filepath = LAPIEDRERA_DIR . $file;
	if ( file_exists( $filepath ) ) {
		require_once $filepath;
	}
}

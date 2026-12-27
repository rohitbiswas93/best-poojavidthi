<?php
/**
 * Plugin Name:       Pooja Vidhi REST API
 * Plugin URI:        https://example.com/pooja-vidhi-rest-api
 * Description:       A clean, read-only, cached REST API for the Pooja Vidhi theme: pooja vidhis, temples, all 24 Ekadashis, festivals, page content, menus, site info and search, with an OpenAPI description, optional API key and CORS settings.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Pooja Vidhi
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pooja-vidhi-api
 * Domain Path:       /languages
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/** Plugin version (also used for cache busting). */
define( 'PVAPI_VERSION', '1.1.0' );

/** Absolute path of the plugin folder (with trailing slash). */
define( 'PVAPI_DIR', plugin_dir_path( __FILE__ ) );

/** URL of the plugin folder (with trailing slash). */
define( 'PVAPI_URL', plugin_dir_url( __FILE__ ) );

/** REST namespace used by every route: /wp-json/pooja-vidhi/v1/... */
define( 'PVAPI_NAMESPACE', 'pooja-vidhi/v1' );

/**
 * Class autoloader: PVAPI_Foo_Bar is loaded from includes/class-pvapi-foo-bar.php
 * (or includes/controllers/ for *_Controller classes).
 *
 * @param string $class_name Class being loaded.
 * @return void
 */
function pvapi_autoload( $class_name ) {
	if ( 0 !== strpos( $class_name, 'PVAPI_' ) ) {
		return;
	}
	$file = 'class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';
	foreach ( array( PVAPI_DIR . 'includes/', PVAPI_DIR . 'includes/controllers/' ) as $dir ) {
		if ( is_readable( $dir . $file ) ) {
			require_once $dir . $file;
			return;
		}
	}
}
spl_autoload_register( 'pvapi_autoload' );

register_activation_hook( __FILE__, array( 'PVAPI_Settings', 'on_activate' ) );

add_action( 'plugins_loaded', array( 'PVAPI_Plugin', 'init' ) );

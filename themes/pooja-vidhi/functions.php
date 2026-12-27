<?php
/**
 * Pooja Vidhi theme bootstrap.
 *
 * One consistent architecture across the whole theme:
 *  - Every feature is a small class named PV_* in /inc/class-pv-*.php.
 *  - Each class exposes a static init() that only registers WordPress hooks.
 *  - Classes are auto-loaded; a child theme can replace any class by shipping
 *    a file with the same name in its own /inc/ folder.
 *  - The list of active modules is filterable with `pv_modules`.
 *
 * @package PoojaVidhi
 * @since   2.0.0
 */

defined( 'ABSPATH' ) || exit;

define( 'PV_VERSION', '2.3.0' );
define( 'PV_DIR', get_template_directory() );
define( 'PV_URI', get_template_directory_uri() );

/**
 * Class autoloader. Looks in the child theme first so any class can be overridden.
 * Example: PV_Post_Type => inc/class-pv-post-type.php
 */
spl_autoload_register(
	static function ( $class_name ) {
		if ( 0 !== strpos( $class_name, 'PV_' ) ) {
			return;
		}
		$file  = 'inc/class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';
		$bases = array_unique( array( get_stylesheet_directory(), get_template_directory() ) );
		foreach ( $bases as $base ) {
			$path = $base . '/' . $file;
			if ( is_readable( $path ) ) {
				require_once $path;
				return;
			}
		}
	}
);

// Procedural helpers (all pluggable through function_exists guards).
require_once PV_DIR . '/inc/icons.php';
require_once PV_DIR . '/inc/template-functions.php';
require_once PV_DIR . '/inc/class-pv-pages.php';

/**
 * Boot every module. Child themes can add or remove modules:
 *
 *     add_filter( 'pv_modules', function ( $modules ) {
 *         $modules[] = 'My_Module'; // must have a static init().
 *         return $modules;
 *     } );
 */
add_action(
	'after_setup_theme',
	static function () {
		$modules = apply_filters(
			'pv_modules',
			array(
				'PV_Setup',
				'PV_Post_Type',
				'PV_Meta',
				'PV_Pages',
				'PV_Temples',
				'PV_Reading_Time',
				'PV_Vidhi_Admin',
				'PV_Nav_Meta',
				'PV_Customizer',
				'PV_Assets',
				'PV_Security',
				'PV_Search',
				'PV_Schema',
				'PV_Contact',
				'PV_Newsletter',
				'PV_Installer',
				'PV_Admin',
			)
		);
		foreach ( (array) $modules as $module ) {
			if ( class_exists( $module ) && method_exists( $module, 'init' ) ) {
				call_user_func( array( $module, 'init' ) );
			}
		}
	},
	5
);

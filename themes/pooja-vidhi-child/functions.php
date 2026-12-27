<?php
/**
 * Pooja Vidhi child theme.
 *
 * Everything below is an example. Delete what you do not need.
 *
 * The parent theme is built from small PV_* classes and many filters, so you
 * can change behaviour without copying parent code:
 *
 *  - Filters:   pv_modules, pv_post_type_args, pv_vidhi_fields, pv_home_fields,
 *               pv_nav_fields, pv_vidhi_sections, pv_home_sections, pv_defaults,
 *               pv_styles, pv_js_config, pv_hero_slides, pv_hide_default_posts,
 *               pv_security_headers, pv_enable_xmlrpc, pv_search_meta_keys ...
 *  - Templates: copy any parent template or template-parts/* file into this
 *               folder (same path) and edit it.
 *  - Classes:   copy inc/class-pv-*.php into this folder's /inc/ to replace a class.
 *  - Assets:    a file with the same relative path as a parent asset (for example
 *               assets/css/hero.css) replaces the parent file.
 *  - JS:        see assets/js/child.js.
 *
 * @package PoojaVidhiChild
 */

defined( 'ABSPATH' ) || exit;

/**
 * Child styles (loaded after every parent stylesheet) and JS module.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$version = wp_get_theme()->get( 'Version' );

		wp_enqueue_style( 'pooja-vidhi-child', get_stylesheet_uri(), array( 'pv-style' ), $version );

		wp_enqueue_script(
			'pvc-main',
			get_stylesheet_directory_uri() . '/assets/js/child.js',
			array( 'pv-main' ), // Runs after the parent application.
			$version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	},
	20
);

// Print child.js as an ES module (like the parent application).
// add_filter(
// 	'pv_module_handles',
// 	static function ( $handles ) {
// 		$handles[] = 'pvc-main';
// 		return $handles;
// 	}
// );

/* ------------------------------------------------------------------------
 * Examples (uncomment to try)
 * --------------------------------------------------------------------- */

// Add a meta field to every Pooja Vidhi (it is registered, shown in the editor and saved for you).
/*
add_filter(
	'pv_vidhi_fields',
	static function ( $fields ) {
		$fields[] = array(
			'id'    => 'pandit_name',
			'tab'   => 'overview',
			'type'  => 'text',
			'label' => __( 'Pandit name', 'pooja-vidhi-child' ),
		);
		return $fields;
	}
);
*/

// Remove a home section.
/*
add_filter(
	'pv_home_sections',
	static function ( $sections ) {
		return array_diff( $sections, array( 'steps' ) );
	}
);
*/

// Archive page size.
// add_filter( 'pv_archive_per_page', static function () { return 6; } );

// Keep the default Posts screen in the admin menu.
add_filter( 'pv_hide_default_posts', '__return_false' );
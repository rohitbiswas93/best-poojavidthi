<?php
/**
 * Template Name: Home Page
 * Front page. Each section is a template part that decides by itself whether
 * it has anything to show. Order and list are filterable:
 *
 *     add_filter( 'pv_home_sections', fn( $s ) => array_diff( $s, array( 'steps' ) ) );
 *
 * Override a section by copying template-parts/home/{slug}.php into a child theme.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

$pv_sections = apply_filters(
	'pv_home_sections',
	array( 'hero', 'categories', 'panchang', 'steps', 'festivals', 'temples', 'mantras', 'samagri', 'kathas', 'booking' )
);

foreach ( $pv_sections as $pv_section ) {
	if ( pv_home_on( $pv_section ) ) {
		get_template_part( 'template-parts/home/' . sanitize_file_name( $pv_section ) );
	}
}

get_footer();

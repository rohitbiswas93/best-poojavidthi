<?php
/**
 * Single temple: schema.org HinduTemple JSON-LD (helps search engines).
 *
 * Argument: `data` (temple fields).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d   = isset( $args['data'] ) ? (array) $args['data'] : array();
$pv_ld  = array(
	'@context'    => 'https://schema.org',
	'@type'       => 'HinduTemple',
	'name'        => get_the_title(),
	'url'         => get_permalink(),
	'description' => '' !== $pv_d['tagline'] ? $pv_d['tagline'] : wp_strip_all_tags( get_the_excerpt() ),
	'image'       => get_the_post_thumbnail_url( null, 'large' ),
	'address'     => array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => $pv_d['address'],
		'addressLocality' => $pv_d['city'],
		'addressRegion'   => $pv_d['state'],
		'addressCountry'  => $pv_d['country'],
	),
);
if ( '' !== $pv_d['latitude'] && '' !== $pv_d['longitude'] ) {
	$pv_ld['geo'] = array(
		'@type'     => 'GeoCoordinates',
		'latitude'  => (float) $pv_d['latitude'],
		'longitude' => (float) $pv_d['longitude'],
	);
}
if ( '' !== $pv_d['phone'] ) {
	$pv_ld['telephone'] = $pv_d['phone'];
}
echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $pv_ld ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON encoded.

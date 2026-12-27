<?php
/**
 * Single vidhi: overview (editor content + optional video).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_video = isset( $args['data']['video_url'] ) ? (string) $args['data']['video_url'] : '';
?>
<div class="entry-content"><?php the_content(); ?></div>
<?php
if ( $pv_video ) {
	$pv_embed = wp_oembed_get( $pv_video );
	if ( $pv_embed ) {
		echo '<div class="ratio ratio-16x9 mt-4">' . $pv_embed . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- oEmbed HTML from WordPress core allow-list.
	} elseif ( preg_match( '/\.(mp4|webm|ogv)(\?.*)?$/i', $pv_video ) ) {
		echo '<video class="w-100 mt-4 rounded" controls preload="metadata" src="' . esc_url( $pv_video ) . '"></video>';
	}
}

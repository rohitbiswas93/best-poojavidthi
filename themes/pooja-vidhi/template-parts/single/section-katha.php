<?php
/**
 * Single vidhi: katha (story).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d = isset( $args['data'] ) ? (array) $args['data'] : array();
?>
<?php if ( '' !== $pv_d['katha_title'] ) : ?>
	<h3 class="vidhi-subtitle"><?php echo esc_html( $pv_d['katha_title'] ); ?></h3>
<?php endif; ?>
<div class="entry-content katha"><?php echo wp_kses_post( wpautop( $pv_d['katha'] ) ); ?></div>

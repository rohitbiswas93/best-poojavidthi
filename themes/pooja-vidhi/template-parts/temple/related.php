<?php
/**
 * Single temple: related temples (same type, else any other temple).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_id    = get_the_ID();
$pv_terms = wp_get_post_terms( $pv_id, PV_Temples::TAX_TYPE, array( 'fields' => 'ids' ) );
$pv_args  = array(
	'posts_per_page' => 3,
	'post__not_in'   => array( $pv_id ),
	'orderby'        => 'rand',
);
if ( ! is_wp_error( $pv_terms ) && $pv_terms ) {
	$pv_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'taxonomy' => PV_Temples::TAX_TYPE,
			'terms'    => $pv_terms,
		),
	);
}
$pv_query = PV_Temples::query( $pv_args );
if ( ! $pv_query->have_posts() ) {
	$pv_query = PV_Temples::query( array( 'posts_per_page' => 3, 'post__not_in' => array( $pv_id ) ) );
}
if ( ! $pv_query->have_posts() ) {
	return;
}
?>
<section class="section section--tint">
	<div class="container">
		<div class="pg-head" data-reveal="up">
			<span class="eyebrow"><?php esc_html_e( 'Continue your yatra', 'pooja-vidhi' ); ?></span>
			<h2 class="section-title"><?php esc_html_e( 'More sacred places', 'pooja-vidhi' ); ?></h2>
		</div>
		<div class="row g-4">
			<?php
			while ( $pv_query->have_posts() ) {
				$pv_query->the_post();
				get_template_part( 'template-parts/temple/card' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>

<?php
/**
 * Related vidhis (same deity first, otherwise latest).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_args  = array(
	'posts_per_page' => 3,
	'post__not_in'   => array( get_the_ID() ),
);
$pv_terms = wp_get_post_terms( get_the_ID(), PV_Post_Type::TAX_DEITY, array( 'fields' => 'ids' ) );
if ( ! is_wp_error( $pv_terms ) && $pv_terms ) {
	$pv_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'taxonomy' => PV_Post_Type::TAX_DEITY,
			'terms'    => $pv_terms,
		),
	);
}
$pv_query = pv_query_vidhi( $pv_args );
if ( ! $pv_query->have_posts() ) {
	return;
}
?>
<section class="section section--tint">
	<div class="container">
		<?php pv_section_head( __( 'Continue your practice', 'pooja-vidhi' ), __( 'Related', 'pooja-vidhi' ) ); ?>
		<div class="row g-4">
			<?php while ( $pv_query->have_posts() ) : $pv_query->the_post(); ?>
				<div class="col-md-6 col-lg-4"><?php get_template_part( 'template-parts/content/card' ); ?></div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); ?>

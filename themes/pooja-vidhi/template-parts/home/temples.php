<?php
/**
 * Home: featured temples (falls back to the latest temples).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_query = PV_Temples::query(
	array(
		'posts_per_page' => 3,
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'   => PV_Temples::PREFIX . 'featured',
				'value' => '1',
			),
		),
	)
);
if ( ! $pv_query->have_posts() ) {
	$pv_query = PV_Temples::query( array( 'posts_per_page' => 3 ) );
}
if ( ! $pv_query->have_posts() ) {
	return;
}
$pv_archive = pv_page_url( 'temples' );
?>
<section id="temples" class="section section--tint">
	<div class="container">
		<?php pv_section_head(
			'' !== (string) pv_home( 'temples_eyebrow' ) ? pv_home( 'temples_eyebrow' ) : __( 'Sacred places', 'pooja-vidhi' ),
			'' !== (string) pv_home( 'temples_title' ) ? pv_home( 'temples_title' ) : __( 'Featured Temples', 'pooja-vidhi' )
		); ?>
		<div class="row g-4">
			<?php
			while ( $pv_query->have_posts() ) {
				$pv_query->the_post();
				get_template_part( 'template-parts/temple/card' );
			}
			wp_reset_postdata();
			?>
		</div>
		<?php if ( $pv_archive ) : ?>
			<div class="text-center mt-5"><?php pv_btn( $pv_archive, __( 'View all temples', 'pooja-vidhi' ), 'btn btn-saffron', 'arrow-right', 'after' ); ?></div>
		<?php endif; ?>
	</div>
</section>

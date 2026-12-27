<?php
/**
 * Home: popular kathas (vidhis that contain a story).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_query = pv_vidhi_with_meta( 'katha', 3 );
if ( ! $pv_query->have_posts() ) {
	return;
}
?>
<section id="kathas" class="section">
	<div class="container">
		<?php pv_section_head( pv_home( 'kathas_eyebrow' ), pv_home( 'kathas_title' ) ); ?>
		<div class="row g-4">
			<?php
			while ( $pv_query->have_posts() ) :
				$pv_query->the_post();
				$pv_d = pv_vidhi_data( get_the_ID() );
				?>
				<div class="col-md-6 col-lg-4">
					<article class="card pv-card pv-card--katha h-100" data-reveal="up">
						<div class="card-body">
							<span class="pv-card__icon"><?php echo pv_icon( 'book', '', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<h3 class="pv-card__title"><?php echo esc_html( '' !== $pv_d['katha_title'] ? $pv_d['katha_title'] : get_the_title() ); ?></h3>
							<p class="pv-card__text"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $pv_d['katha'] ), 24 ) ); ?></p>
							<?php pv_btn( get_permalink() . '#katha', __( 'Read story', 'pooja-vidhi' ), 'btn btn-outline-saffron btn-sm stretched-link', 'arrow-right', 'after' ); ?>
						</div>
					</article>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); ?>

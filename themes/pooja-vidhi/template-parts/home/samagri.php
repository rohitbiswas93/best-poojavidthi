<?php
/**
 * Home: samagri checklists taken from the latest vidhis.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_query = pv_vidhi_with_meta( 'samagri', 3 );
if ( ! $pv_query->have_posts() ) {
	return;
}
?>
<section id="samagri" class="section section--tint">
	<div class="container">
		<?php pv_section_head( pv_home( 'samagri_eyebrow' ), pv_home( 'samagri_title' ) ); ?>
		<div class="row g-4">
			<?php
			while ( $pv_query->have_posts() ) :
				$pv_query->the_post();
				$pv_lines = pv_lines( pv_vidhi_data( get_the_ID() )['samagri'] );
				?>
				<div class="col-md-6 col-lg-4">
					<article class="card pv-card pv-card--samagri h-100" data-reveal="up">
						<div class="card-body">
							<h3 class="pv-card__title"><?php the_title(); ?></h3>
							<ul class="check-list list-unstyled">
								<?php foreach ( array_slice( $pv_lines, 0, 6 ) as $pv_line ) : ?>
									<li><?php echo pv_icon( 'check-circle', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php echo esc_html( wp_trim_words( $pv_line, 9 ) ); ?></span></li>
								<?php endforeach; ?>
							</ul>
							<?php pv_btn( get_permalink() . '#samagri', __( 'Full list', 'pooja-vidhi' ), 'btn btn-outline-saffron btn-sm stretched-link', 'arrow-right', 'after' ); ?>
						</div>
					</article>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); ?>

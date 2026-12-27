<?php
/**
 * Home: upcoming festival vidhis (vidhis that have a festival date).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_query = pv_upcoming_festivals( 6 );
if ( ! $pv_query->have_posts() ) {
	return;
}
?>
<section id="festivals" class="section section--tint">
	<div class="container">
		<?php pv_section_head( pv_home( 'festivals_eyebrow' ), pv_home( 'festivals_title' ) ); ?>
		<div class="row g-4">
			<?php
			while ( $pv_query->have_posts() ) :
				$pv_query->the_post();
				$pv_d = pv_vidhi_data( get_the_ID() );
				?>
				<div class="col-md-6 col-lg-4">
					<article class="card pv-card pv-card--festival h-100" data-reveal="up">
						<div class="card-body">
							<span class="badge rounded-pill pv-badge"><?php echo esc_html( pv_format_date( $pv_d['festival_date'] ) ); ?></span>
							<h3 class="pv-card__title"><?php the_title(); ?></h3>
							<p class="pv-card__text"><?php echo esc_html( '' !== pv_subtitle( get_the_ID(), 'text' ) ? wp_trim_words( pv_subtitle( get_the_ID(), 'text' ), 24 ) : wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
							<?php pv_btn( get_permalink(), __( 'View Vidhi', 'pooja-vidhi' ), 'btn btn-outline-saffron btn-sm stretched-link', 'arrow-right', 'after' ); ?>
						</div>
					</article>
				</div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php wp_reset_postdata(); ?>

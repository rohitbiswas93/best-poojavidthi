<?php
/**
 * Template Name: Temples (listing of the Temple post type)
 *
 * Banner, intro, search/filter and visiting guide are edited in the "Temples
 * Page Content" box. The temples themselves are the Temple post type: add them
 * under Temples in the admin menu.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	pv_pg_hero();

	$pv_per_page = max( 3, (int) pv_pg( 'tp_per_page' ) );
	$pv_query    = PV_Temples::query( array( 'posts_per_page' => $pv_per_page ) );
	?>
	<section class="section">
		<div class="container">
			<?php pv_pg_head( 'tp_intro' ); ?>
			<?php get_template_part( 'template-parts/temple/listing', null, array( 'query' => $pv_query, 'filters' => pv_pg_on( 'tp_show_search' ) ) ); ?>
		</div>
	</section>

	<?php $pv_guide = pv_pg_rows( 'tp_guide' ); ?>
	<?php if ( $pv_guide ) : ?>
		<section class="section section--tint">
			<div class="container">
				<?php pv_pg_head( 'tp_guide' ); ?>
				<div class="row g-4">
					<?php foreach ( $pv_guide as $pv_g ) : ?>
						<div class="col-md-6 col-lg-4">
							<article class="card pv-card pg-guide" data-reveal="up">
								<div class="card-body">
									<span class="pv-card__icon"><?php echo pv_icon( $pv_g['icon'] ? $pv_g['icon'] : 'temple', '', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									<h3 class="pv-card__title"><?php echo esc_html( $pv_g['title'] ); ?></h3>
									<p class="pv-card__text mb-0"><?php echo esc_html( $pv_g['text'] ); ?></p>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	pv_pg_cta();
endwhile;

get_footer();

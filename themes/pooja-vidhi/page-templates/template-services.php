<?php
/**
 * Template Name: Services / Book a Pandit (managed in admin)
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	pv_pg_hero();
	$pv_services = pv_pg_rows( 'sv_services' );
	?>

	<?php if ( $pv_services ) : ?>
		<section class="section">
			<div class="container">
				<?php pv_pg_head( 'sv_services' ); ?>
				<div class="row g-4 justify-content-center">
					<?php foreach ( $pv_services as $pv_s ) : ?>
						<?php
						$pv_url = $pv_s['button_url'] ? $pv_s['button_url'] : pv_contact_url();
						$pv_btn = $pv_s['button_text'] ? $pv_s['button_text'] : __( 'Book now', 'pooja-vidhi' );
						?>
						<div class="col-md-6 col-lg-4">
							<article class="card pv-card service-card<?php echo ! empty( $pv_s['popular'] ) ? ' is-popular' : ''; ?>" data-reveal="up">
								<?php if ( ! empty( $pv_s['popular'] ) ) : ?>
									<span class="service-card__ribbon"><?php esc_html_e( 'Popular', 'pooja-vidhi' ); ?></span>
								<?php endif; ?>
								<div class="card-body">
									<span class="pv-card__icon"><?php echo pv_icon( $pv_s['icon'] ? $pv_s['icon'] : 'flame', '', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									<h3 class="pv-card__title"><?php echo esc_html( $pv_s['title'] ); ?></h3>
									<p class="pv-card__text"><?php echo esc_html( $pv_s['text'] ); ?></p>
									<?php if ( $pv_s['price'] ) : ?>
										<div class="service-card__price"><?php echo esc_html( $pv_s['price'] ); ?> <small><?php echo esc_html( $pv_s['price_note'] ); ?></small></div>
									<?php endif; ?>
									<?php $pv_feats = pv_lines( $pv_s['features'] ); ?>
									<?php if ( $pv_feats ) : ?>
										<ul class="pg-checks mb-4">
											<?php foreach ( $pv_feats as $pv_f ) : ?>
												<li><?php echo pv_icon( 'check-circle', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $pv_f ); ?></span></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
									<div class="mt-auto"><?php pv_btn( $pv_url, $pv_btn, 'btn btn-saffron w-100', 'arrow-right', 'after' ); ?></div>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_process = pv_pg_rows( 'sv_process' ); ?>
	<?php if ( $pv_process ) : ?>
		<section class="section section--tint">
			<div class="container">
				<?php pv_pg_head( 'sv_process' ); ?>
				<div class="pg-steps">
					<?php foreach ( $pv_process as $pv_p ) : ?>
						<div class="pg-step" data-reveal="up">
							<h3 class="h5"><?php echo esc_html( $pv_p['title'] ); ?></h3>
							<p class="text-body-secondary mb-0"><?php echo esc_html( $pv_p['text'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_why = pv_pg_rows( 'sv_why' ); ?>
	<?php if ( $pv_why ) : ?>
		<section class="section">
			<div class="container">
				<?php pv_pg_head( 'sv_why' ); ?>
				<div class="row g-4">
					<?php foreach ( $pv_why as $pv_w ) : ?>
						<div class="col-md-6 col-lg-3">
							<article class="card pv-card pg-feature" data-reveal="up">
								<div class="card-body">
									<span class="pv-card__icon"><?php echo pv_icon( $pv_w['icon'] ? $pv_w['icon'] : 'award', '', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									<h3 class="pv-card__title"><?php echo esc_html( $pv_w['title'] ); ?></h3>
									<p class="pv-card__text mb-0"><?php echo esc_html( $pv_w['text'] ); ?></p>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_reviews = pv_pg_rows( 'sv_reviews' ); ?>
	<?php if ( $pv_reviews ) : ?>
		<section class="section section--tint">
			<div class="container">
				<?php pv_pg_head( 'sv_reviews' ); ?>
				<div class="row g-4">
					<?php foreach ( $pv_reviews as $pv_r ) : ?>
						<div class="col-md-6 col-lg-4">
							<article class="card pv-card h-100" data-reveal="up">
								<div class="card-body">
									<div class="mb-3 text-warning" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'pooja-vidhi' ); ?>"><?php echo str_repeat( pv_icon( 'star', '', 16 ) . ' ', 5 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
									<p class="pv-card__text">&ldquo;<?php echo esc_html( $pv_r['text'] ); ?>&rdquo;</p>
									<strong><?php echo esc_html( $pv_r['name'] ); ?></strong>
									<?php if ( $pv_r['place'] ) : ?><span class="text-body-secondary"> &middot; <?php echo esc_html( $pv_r['place'] ); ?></span><?php endif; ?>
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

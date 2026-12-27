<?php
/**
 * Template Name: About Us (sections managed in admin)
 *
 * Banner, numbers, story, values, team and journey are all edited in the
 * "About Page Content" box on the page edit screen.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	pv_pg_hero();

	$pv_stats  = pv_pg_on( 'ab_stats_show' ) ? pv_pg_rows( 'ab_stats' ) : array();
	$pv_points = pv_lines( pv_pg( 'ab_story_points' ) );
	$pv_story  = (string) pv_pg( 'ab_story_text' );
	$pv_image  = pv_pg( 'ab_story_image' );
	?>

	<?php if ( $pv_stats ) : ?>
		<section class="pg-stats">
			<div class="container">
				<div class="row g-3 g-lg-4 justify-content-center">
					<?php foreach ( $pv_stats as $pv_stat ) : ?>
						<div class="col-6 col-lg-3" data-reveal="up">
							<div class="pg-stat">
								<?php if ( ! empty( $pv_stat['icon'] ) ) : ?>
									<div class="pg-stat__icon"><?php echo pv_icon( $pv_stat['icon'], '', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
								<?php endif; ?>
								<div class="pg-stat__num" data-count="<?php echo esc_attr( (float) $pv_stat['number'] ); ?>" data-suffix="<?php echo esc_attr( $pv_stat['suffix'] ); ?>"><?php echo esc_html( number_format_i18n( (float) $pv_stat['number'] ) . $pv_stat['suffix'] ); ?></div>
								<p class="pg-stat__label"><?php echo esc_html( $pv_stat['label'] ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( $pv_story || pv_pg( 'ab_story_title' ) ) : ?>
		<section class="section">
			<div class="container">
				<div class="row g-5 align-items-center">
					<div class="col-lg-6 order-lg-2" data-reveal="right">
						<?php if ( $pv_image ) : ?>
							<div class="pg-split__media">
								<?php echo pv_pg_img( $pv_image, 'large' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								<?php if ( pv_pg( 'ab_story_badge_title' ) ) : ?>
									<div class="pg-split__badge"><?php echo esc_html( pv_pg( 'ab_story_badge_title' ) ); ?><small><?php echo esc_html( pv_pg( 'ab_story_badge_text' ) ); ?></small></div>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
					<div class="col-lg-6 order-lg-1" data-reveal="left">
						<?php if ( pv_pg( 'ab_story_eyebrow' ) ) : ?>
							<span class="eyebrow"><?php echo esc_html( pv_pg( 'ab_story_eyebrow' ) ); ?></span>
						<?php endif; ?>
						<h2 class="section-title mb-3"><?php echo esc_html( pv_pg( 'ab_story_title' ) ); ?></h2>
						<div class="entry-content"><?php echo wp_kses_post( wpautop( $pv_story ) ); ?></div>
						<?php if ( $pv_points ) : ?>
							<ul class="pg-checks">
								<?php foreach ( $pv_points as $pv_point ) : ?>
									<li><?php echo pv_icon( 'check-circle', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $pv_point ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( pv_pg_on( 'ab_show_editor' ) && '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
		<section class="section pt-0">
			<div class="container">
				<div class="row justify-content-center">
					<div class="col-lg-9 col-xl-8"><div class="entry-content" data-reveal="up"><?php the_content(); ?></div></div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_values = pv_pg_rows( 'ab_values' ); ?>
	<?php if ( $pv_values ) : ?>
		<section class="section section--tint">
			<div class="container">
				<?php pv_pg_head( 'ab_values' ); ?>
				<div class="row g-4 justify-content-center">
					<?php foreach ( $pv_values as $pv_value ) : ?>
						<div class="col-md-6 col-lg-3">
							<article class="card pv-card pg-feature" data-reveal="up">
								<div class="card-body">
									<span class="pv-card__icon"><?php echo pv_icon( $pv_value['icon'] ? $pv_value['icon'] : 'om', '', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									<h3 class="pv-card__title"><?php echo esc_html( $pv_value['title'] ); ?></h3>
									<p class="pv-card__text mb-0"><?php echo esc_html( $pv_value['text'] ); ?></p>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_team = pv_pg_on( 'ab_team_show' ) ? pv_pg_rows( 'ab_team' ) : array(); ?>
	<?php if ( $pv_team ) : ?>
		<section class="section">
			<div class="container">
				<?php pv_pg_head( 'ab_team' ); ?>
				<div class="row g-4 justify-content-center">
					<?php foreach ( $pv_team as $pv_member ) : ?>
						<div class="col-sm-6 col-lg-3">
							<article class="card pv-card pg-team" data-reveal="up">
								<?php if ( $pv_member['photo'] ) : ?>
									<div class="pg-team__photo"><?php echo pv_pg_img( $pv_member['photo'], 'medium_large', array( 'alt' => $pv_member['name'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
								<?php endif; ?>
								<div class="card-body">
									<h3 class="pv-card__title mb-1"><?php echo esc_html( $pv_member['name'] ); ?></h3>
									<div class="pg-team__role mb-2"><?php echo esc_html( $pv_member['role'] ); ?></div>
									<p class="pv-card__text mb-0"><?php echo esc_html( $pv_member['bio'] ); ?></p>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_timeline = pv_pg_rows( 'ab_timeline' ); ?>
	<?php if ( $pv_timeline ) : ?>
		<section class="section section--tint">
			<div class="container">
				<?php pv_pg_head( 'ab_timeline' ); ?>
				<ol class="pg-timeline">
					<?php foreach ( $pv_timeline as $pv_item ) : ?>
						<li class="pg-timeline__item" data-reveal="up">
							<span class="pg-timeline__dot"><?php echo pv_icon( 'flame', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<div class="pg-timeline__year"><?php echo esc_html( $pv_item['year'] ); ?></div>
							<h3 class="h5 mt-1"><?php echo esc_html( $pv_item['title'] ); ?></h3>
							<p class="text-body-secondary mb-0"><?php echo esc_html( $pv_item['text'] ); ?></p>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
	<?php endif; ?>

	<?php
	pv_pg_cta();
endwhile;

get_footer();

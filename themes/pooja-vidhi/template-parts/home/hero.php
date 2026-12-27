<?php
/**
 * Home: hero slider (Bootstrap Carousel). Slides come from featured vidhis.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_slides   = pv_hero_slides();
$pv_autoplay = (bool) pv_home( 'hero_autoplay' );
$pv_ms       = max( 3, min( 20, (int) pv_home( 'hero_interval' ) ) ) * 1000;
$pv_multi    = count( $pv_slides ) > 1;
if ( ! $pv_slides ) {
	return;
}
?>
<section class="hero" aria-label="<?php esc_attr_e( 'Featured pooja vidhis', 'pooja-vidhi' ); ?>">
	<div id="heroCarousel" class="carousel slide carousel-fade" <?php echo $pv_autoplay && $pv_multi ? 'data-bs-ride="carousel"' : 'data-bs-ride="false"'; ?> data-bs-interval="<?php echo esc_attr( $pv_ms ); ?>" data-bs-pause="hover">

		<?php if ( $pv_multi ) : ?>
			<div class="carousel-indicators">
				<?php foreach ( $pv_slides as $i => $unused ) : ?>
					<button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?php echo esc_attr( $i ); ?>"<?php echo 0 === $i ? ' class="active" aria-current="true"' : ''; ?> aria-label="<?php echo esc_attr( sprintf( /* translators: %d: slide number */ __( 'Slide %d', 'pooja-vidhi' ), $i + 1 ) ); ?>"></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<div class="carousel-inner">
			<?php foreach ( $pv_slides as $i => $slide ) : ?>
				<div class="carousel-item hero__slide<?php echo 0 === $i ? ' active' : ''; ?>">
					<?php if ( ! empty( $slide['image'] ) ) : ?>
						<img class="hero__bg" src="<?php echo esc_url( $slide['image'] ); ?>" alt="" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
					<?php endif; ?>
					<div class="container hero__content">
						<div class="row">
							<!-- <div class="col-lg-8 col-xl-7"> -->
							<div class="col-lg-12">
								<span class="hero__badge">
									<?php echo pv_icon( ! empty( $slide['badge_icon'] ) ? $slide['badge_icon'] : 'sun', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<?php echo esc_html( $slide['badge'] ); ?>
								</span>
								<?php $pv_tag = 0 === $i ? 'h1' : 'h2'; ?>
								<<?php echo esc_html( $pv_tag ); ?> class="hero__title"><?php echo esc_html( $slide['title'] ); ?></<?php echo esc_html( $pv_tag ); ?>>
								<p class="hero__text"><?php echo esc_html( $slide['text'] ); ?></p>
								<div class="d-flex flex-wrap gap-3">
									<?php pv_btn( $slide['url'], __( 'View Vidhi', 'pooja-vidhi' ), 'btn btn-saffron btn-lg', 'arrow-right', 'after' ); ?>
									<?php pv_btn( pv_archive_url(), __( 'Browse all', 'pooja-vidhi' ), 'btn btn-outline-light btn-lg' ); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<?php if ( $pv_multi ) : ?>
			<div class="hero__controls">
				<button class="hero__ctrl" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="<?php esc_attr_e( 'Previous slide', 'pooja-vidhi' ); ?>"><?php echo pv_icon( 'chevron-left', '', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
				<button class="hero__ctrl" type="button" data-hero-toggle aria-label="<?php esc_attr_e( 'Pause slideshow', 'pooja-vidhi' ); ?>"><span class="when-playing"><?php echo pv_icon( 'pause', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><span class="when-paused"><?php echo pv_icon( 'play', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span></button>
				<button class="hero__ctrl" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="<?php esc_attr_e( 'Next slide', 'pooja-vidhi' ); ?>"><?php echo pv_icon( 'chevron-right', '', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			</div>
		<?php endif; ?>
	</div>
</section>

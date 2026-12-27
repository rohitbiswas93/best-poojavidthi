<?php
/**
 * Home: today's panchang.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_items = pv_home( 'panchang_items' );
if ( ! is_array( $pv_items ) || ! $pv_items ) {
	return;
}
?>
<section id="panchang" class="section section--tint">
	<div class="container">
		<?php pv_section_head( pv_home( 'panchang_eyebrow' ), pv_home( 'panchang_title' ) ); ?>
		<p class="text-center section-date" data-reveal="up"><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></p>
		<div class="row g-4 justify-content-center">
			<?php foreach ( $pv_items as $pv_item ) : ?>
				<div class="col-sm-6 col-lg-3">
					<div class="card pv-card pv-card--panchang h-100 text-center" data-reveal="up">
						<div class="card-body">
							<span class="pv-card__icon"><?php echo pv_icon( ! empty( $pv_item['icon'] ) ? $pv_item['icon'] : 'sun', '', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<h3 class="pv-card__label"><?php echo esc_html( $pv_item['label'] ); ?></h3>
							<p class="pv-card__value"><?php echo esc_html( $pv_item['value'] ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
/**
 * Home: daily mantras.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_items = pv_home( 'mantras_items' );
if ( ! is_array( $pv_items ) || ! $pv_items ) {
	return;
}
?>
<section id="mantras" class="section">
	<div class="container">
		<?php pv_section_head( pv_home( 'mantras_eyebrow' ), pv_home( 'mantras_title' ) ); ?>
		<div class="row g-4 justify-content-center">
			<?php foreach ( $pv_items as $pv_item ) : ?>
				<div class="col-lg-6">
					<article class="card pv-card pv-card--mantra h-100" data-reveal="up">
						<div class="card-body">
							<span class="pv-card__icon"><?php echo pv_icon( ! empty( $pv_item['icon'] ) ? $pv_item['icon'] : 'om', '', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<h3 class="pv-card__title"><?php echo esc_html( $pv_item['title'] ); ?></h3>
							<p class="mantra-text"><?php echo esc_html( $pv_item['text'] ); ?></p>
							<?php if ( ! empty( $pv_item['audio'] ) ) : ?>
								<button type="button" class="btn btn-outline-saffron btn-sm audio-btn" data-audio="<?php echo esc_url( $pv_item['audio'] ); ?>" aria-pressed="false">
									<?php echo pv_icon( 'play', 'audio-btn__icon', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<span class="audio-btn__label"><?php esc_html_e( 'Play audio', 'pooja-vidhi' ); ?></span>
								</button>
							<?php endif; ?>
						</div>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

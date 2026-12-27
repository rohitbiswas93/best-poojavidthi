<?php
/**
 * Single vidhi: mantras with Sanskrit, transliteration, meaning and audio.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_mantras = isset( $args['data']['mantras'] ) ? (array) $args['data']['mantras'] : array();
?>
<?php foreach ( $pv_mantras as $pv_m ) : ?>
	<div class="card pv-card pv-card--mantra mb-4">
		<div class="card-body">
			<?php if ( '' !== $pv_m['title'] ) : ?>
				<h3 class="pv-card__title"><?php echo esc_html( $pv_m['title'] ); ?></h3>
			<?php endif; ?>
			<?php if ( '' !== $pv_m['sanskrit'] ) : ?>
				<p class="mantra-sanskrit" lang="sa"><?php echo nl2br( esc_html( $pv_m['sanskrit'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( '' !== $pv_m['transliteration'] ) : ?>
				<p class="mantra-text fst-italic"><?php echo nl2br( esc_html( $pv_m['transliteration'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( '' !== $pv_m['meaning'] ) : ?>
				<p class="mantra-meaning"><strong><?php esc_html_e( 'Meaning:', 'pooja-vidhi' ); ?></strong> <?php echo esc_html( $pv_m['meaning'] ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $pv_m['audio'] ) : ?>
				<button type="button" class="btn btn-outline-saffron btn-sm audio-btn" data-audio="<?php echo esc_url( $pv_m['audio'] ); ?>" aria-pressed="false">
					<?php echo pv_icon( 'play', 'audio-btn__icon', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="audio-btn__label"><?php esc_html_e( 'Play audio', 'pooja-vidhi' ); ?></span>
				</button>
			<?php endif; ?>
		</div>
	</div>
<?php endforeach; ?>

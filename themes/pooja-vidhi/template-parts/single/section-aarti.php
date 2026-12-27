<?php
/**
 * Single vidhi: aarti lyrics (blank line separates verses).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d      = isset( $args['data'] ) ? (array) $args['data'] : array();
$pv_verses = preg_split( '/(?:\r\n|\r|\n){2,}/', trim( (string) $pv_d['aarti'] ) );
?>
<div class="card pv-card pv-card--aarti">
	<div class="card-body">
		<?php if ( '' !== $pv_d['aarti_title'] ) : ?>
			<h3 class="pv-card__title text-center"><?php echo esc_html( $pv_d['aarti_title'] ); ?></h3>
		<?php endif; ?>
		<?php if ( '' !== $pv_d['aarti_audio'] ) : ?>
			<p class="text-center">
				<button type="button" class="btn btn-outline-saffron btn-sm audio-btn" data-audio="<?php echo esc_url( $pv_d['aarti_audio'] ); ?>" aria-pressed="false">
					<?php echo pv_icon( 'play', 'audio-btn__icon', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="audio-btn__label"><?php esc_html_e( 'Play audio', 'pooja-vidhi' ); ?></span>
				</button>
			</p>
		<?php endif; ?>
		<?php foreach ( (array) $pv_verses as $pv_verse ) : ?>
			<p class="aarti-verse"><?php echo nl2br( esc_html( trim( $pv_verse ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<?php endforeach; ?>
	</div>
</div>

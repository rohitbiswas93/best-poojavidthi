<?php
/**
 * Temple section: poojas and sevas offered.
 *
 * Argument: `data` (temple fields).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d = isset( $args['data'] ) ? (array) $args['data'] : array();
?>
<div class="row g-3">
	<?php foreach ( $pv_d['poojas'] as $pv_p ) : ?>
		<div class="col-md-6">
			<div class="tp-pooja" data-reveal="up">
				<span class="tp-pooja__icon"><?php echo pv_icon( 'flame', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<div>
					<h3 class="tp-pooja__title"><?php echo esc_html( isset( $pv_p['name'] ) ? $pv_p['name'] : '' ); ?></h3>
					<?php if ( ! empty( $pv_p['text'] ) ) : ?><p class="tp-pooja__text"><?php echo esc_html( $pv_p['text'] ); ?></p><?php endif; ?>
					<?php if ( ! empty( $pv_p['price'] ) ) : ?><span class="tp-pooja__price"><?php echo esc_html( $pv_p['price'] ); ?></span><?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>
<p class="small text-body-secondary mt-3 mb-0"><?php esc_html_e( 'Offerings are indicative. Please confirm with the temple office before you travel.', 'pooja-vidhi' ); ?></p>

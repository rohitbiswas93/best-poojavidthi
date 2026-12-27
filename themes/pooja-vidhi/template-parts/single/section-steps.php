<?php
/**
 * Single vidhi: numbered steps.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_steps = isset( $args['data']['steps'] ) ? (array) $args['data']['steps'] : array();
?>
<ol class="vidhi-steps list-unstyled">
	<?php foreach ( array_values( $pv_steps ) as $pv_i => $pv_step ) : ?>
		<li class="vidhi-step">
			<span class="step-number" aria-hidden="true"><?php echo esc_html( $pv_i + 1 ); ?></span>
			<div class="vidhi-step__body">
				<h3 class="vidhi-step__title"><?php echo esc_html( $pv_step['title'] ); ?></h3>
				<?php if ( '' !== trim( (string) $pv_step['details'] ) ) : ?>
					<div class="vidhi-step__text"><?php echo wp_kses_post( wpautop( $pv_step['details'] ) ); ?></div>
				<?php endif; ?>
			</div>
		</li>
	<?php endforeach; ?>
</ol>

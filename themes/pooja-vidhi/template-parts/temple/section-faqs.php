<?php
/**
 * Temple section: frequently asked questions (accordion).
 *
 * Argument: `data` (temple fields).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d = isset( $args['data'] ) ? (array) $args['data'] : array();
?>
<div class="accordion pg-faq" id="templeFaq">
	<?php foreach ( $pv_d['faqs'] as $pv_i => $pv_f ) : ?>
		<div class="accordion-item">
			<h3 class="accordion-header">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#templeFaq-<?php echo esc_attr( $pv_i ); ?>" aria-expanded="false" aria-controls="templeFaq-<?php echo esc_attr( $pv_i ); ?>"><?php echo esc_html( isset( $pv_f['question'] ) ? $pv_f['question'] : '' ); ?></button>
			</h3>
			<div id="templeFaq-<?php echo esc_attr( $pv_i ); ?>" class="accordion-collapse collapse" data-bs-parent="#templeFaq">
				<div class="accordion-body"><?php echo esc_html( isset( $pv_f['answer'] ) ? $pv_f['answer'] : '' ); ?></div>
			</div>
		</div>
	<?php endforeach; ?>
</div>

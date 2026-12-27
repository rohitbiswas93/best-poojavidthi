<?php
/**
 * Single vidhi: FAQs (Bootstrap accordion).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_faqs = isset( $args['data']['faqs'] ) ? (array) $args['data']['faqs'] : array();
$pv_uid  = wp_unique_id( 'faq-' );
?>
<div class="accordion accordion-flush pv-accordion" id="<?php echo esc_attr( $pv_uid ); ?>">
	<?php foreach ( array_values( $pv_faqs ) as $pv_i => $pv_faq ) : ?>
		<div class="accordion-item">
			<h3 class="accordion-header">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $pv_uid . '-' . $pv_i ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $pv_uid . '-' . $pv_i ); ?>">
					<?php echo esc_html( $pv_faq['question'] ); ?>
				</button>
			</h3>
			<div id="<?php echo esc_attr( $pv_uid . '-' . $pv_i ); ?>" class="accordion-collapse collapse" data-bs-parent="#<?php echo esc_attr( $pv_uid ); ?>">
				<div class="accordion-body"><?php echo nl2br( esc_html( $pv_faq['answer'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</div>
	<?php endforeach; ?>
</div>

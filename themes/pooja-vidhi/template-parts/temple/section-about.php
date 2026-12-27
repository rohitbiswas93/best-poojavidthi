<?php
/**
 * Temple section: About (editor text, history, significance, legend).
 *
 * Argument: `data` (temple fields).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d      = isset( $args['data'] ) ? (array) $args['data'] : array();
$pv_blocks = array(
	array( 'book', __( 'History', 'pooja-vidhi' ), $pv_d['history'] ),
	array( 'om', __( 'Religious significance', 'pooja-vidhi' ), $pv_d['significance'] ),
	array( 'flame', __( 'Legend', 'pooja-vidhi' ), $pv_d['legend'] ),
);
?>
<?php if ( '' !== trim( wp_strip_all_tags( get_the_content() ) ) ) : ?>
	<div class="entry-content mb-4"><?php the_content(); ?></div>
<?php endif; ?>
<div class="tp-blocks">
	<?php foreach ( $pv_blocks as $pv_block ) : ?>
		<?php if ( '' !== trim( wp_strip_all_tags( (string) $pv_block[2] ) ) ) : ?>
			<div class="tp-block" data-reveal="up">
				<h3 class="tp-block__title"><span class="tp-block__icon"><?php echo pv_icon( $pv_block[0], '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span><?php echo esc_html( $pv_block[1] ); ?></h3>
				<div class="entry-content"><?php echo wp_kses_post( wpautop( $pv_block[2] ) ); ?></div>
			</div>
		<?php endif; ?>
	<?php endforeach; ?>
</div>

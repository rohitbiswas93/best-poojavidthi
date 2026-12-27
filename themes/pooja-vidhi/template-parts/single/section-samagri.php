<?php
/**
 * Single vidhi: samagri checklist (tick items while gathering).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_lines = pv_lines( isset( $args['data']['samagri'] ) ? $args['data']['samagri'] : '' );
$pv_uid   = wp_unique_id( 'sam-' );
?>
<ul class="samagri-list list-unstyled">
	<?php foreach ( $pv_lines as $pv_i => $pv_line ) : ?>
		<li class="form-check">
			<input class="form-check-input" type="checkbox" id="<?php echo esc_attr( $pv_uid . '-' . $pv_i ); ?>">
			<label class="form-check-label" for="<?php echo esc_attr( $pv_uid . '-' . $pv_i ); ?>"><?php echo esc_html( $pv_line ); ?></label>
		</li>
	<?php endforeach; ?>
</ul>

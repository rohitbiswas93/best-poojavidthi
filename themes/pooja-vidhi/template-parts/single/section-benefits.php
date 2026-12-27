<?php
/**
 * Single vidhi: benefits list.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;
?>
<ul class="check-list list-unstyled">
	<?php foreach ( pv_lines( isset( $args['data']['benefits'] ) ? $args['data']['benefits'] : '' ) as $pv_line ) : ?>
		<li><?php echo pv_icon( 'check-circle', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php echo esc_html( $pv_line ); ?></span></li>
	<?php endforeach; ?>
</ul>

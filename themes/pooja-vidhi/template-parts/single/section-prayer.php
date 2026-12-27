<?php
/**
 * Single vidhi: closing prayer.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;
?>
<blockquote class="prayer"><?php echo nl2br( esc_html( isset( $args['data']['prayer'] ) ? $args['data']['prayer'] : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></blockquote>

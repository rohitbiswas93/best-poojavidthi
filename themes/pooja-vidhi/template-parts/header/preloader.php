<?php
/**
 * Preloader (first visit per session).
 *
 * @package PoojaVidhi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! pv_option_bool( 'show_preloader', true ) ) {
	return;
}
$pv_text = pv_option( 'preloader_text', pv_default( 'preloader_text' ) );
?>
<div id="preloader" class="preloader" role="status" aria-live="polite">
	<div class="preloader__inner">
		<span class="preloader__om" aria-hidden="true">ॐ</span>
		<span class="preloader__text"><?php echo esc_html( $pv_text ); ?></span>
		<span class="preloader__bar" aria-hidden="true"><span></span></span>
	</div>
</div>

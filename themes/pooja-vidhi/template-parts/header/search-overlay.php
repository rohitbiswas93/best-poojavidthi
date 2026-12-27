<?php
/**
 * Full-screen search overlay.
 *
 * @package PoojaVidhi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$pv_ph = pv_option( 'search_placeholder', 'Search Vidhi, Samagri, Mantra, or Vrat Katha...' );
?>
<div id="searchOverlay" class="search-overlay" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search', 'pooja-vidhi' ); ?>" hidden>
	<button type="button" class="search-overlay__close" data-search-close aria-label="<?php esc_attr_e( 'Close search', 'pooja-vidhi' ); ?>">
		<?php echo pv_icon( 'close', '', 30 ); // phpcs:ignore ?>
	</button>
	<form class="search-overlay__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="overlay-search"><?php esc_html_e( 'Search for:', 'pooja-vidhi' ); ?></label>
		<input id="overlay-search" type="search" name="s" placeholder="<?php echo esc_attr( $pv_ph ); ?>" autocomplete="off">
		<button type="submit" class="btn btn--saffron"><?php echo pv_icon( 'search', 'btn__icon', 18 ); // phpcs:ignore ?><span><?php esc_html_e( 'Search', 'pooja-vidhi' ); ?></span></button>
	</form>
</div>

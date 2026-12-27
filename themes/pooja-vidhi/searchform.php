<?php
/**
 * Search form (Bootstrap input group).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="pv-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $pv_uid ); ?>"><?php esc_html_e( 'Search for:', 'pooja-vidhi' ); ?></label>
	<div class="input-group input-group-lg">
		<input type="search" id="<?php echo esc_attr( $pv_uid ); ?>" class="form-control" name="s" required maxlength="100" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( pv_option( 'search_placeholder' ) ); ?>">
		<button type="submit" class="btn btn-saffron"><?php echo pv_icon( 'search', '', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="visually-hidden"><?php esc_html_e( 'Search', 'pooja-vidhi' ); ?></span></button>
	</div>
</form>

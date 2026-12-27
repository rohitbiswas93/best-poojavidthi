<?php
/**
 * Full-screen search (Bootstrap Modal).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

if ( ! pv_option_bool( 'show_search' ) ) {
	return;
}
?>
<div class="modal fade search-modal" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true" data-lenis-prevent>
	<div class="modal-dialog modal-fullscreen">
		<div class="modal-content">
			<div class="modal-header border-0">
				<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="<?php esc_attr_e( 'Close search', 'pooja-vidhi' ); ?>"></button>
			</div>
			<div class="modal-body d-flex flex-column align-items-center justify-content-center text-center">
				<h2 id="searchModalLabel" class="search-modal__title"><?php esc_html_e( 'Search Pooja Vidhi', 'pooja-vidhi' ); ?></h2>
				<div class="search-modal__form w-100"><?php get_search_form(); ?></div>
				<p class="search-modal__hint"><?php esc_html_e( 'Try: samagri, Navratri, Gayatri mantra, Satyanarayan katha', 'pooja-vidhi' ); ?></p>
			</div>
		</div>
	</div>
</div>

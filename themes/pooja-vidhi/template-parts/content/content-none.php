<?php
/**
 * Nothing found.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="text-center py-5">
	<p class="lead"><?php echo is_search() ? esc_html__( 'No pooja vidhi matched your search. Try another keyword.', 'pooja-vidhi' ) : esc_html__( 'No pooja vidhis are published yet.', 'pooja-vidhi' ); ?></p>
	<div class="mx-auto" style="max-width:560px"><?php get_search_form(); ?></div>
</div>

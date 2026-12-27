<?php
/**
 * Single temple sidebar: in-page navigation, "plan your visit" card and highlights.
 *
 * Arguments: `sections` (slug => label), `data` (temple fields).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_sections = isset( $args['sections'] ) ? (array) $args['sections'] : array();
$pv_d        = isset( $args['data'] ) ? (array) $args['data'] : array();
$pv_info     = array_filter(
	array(
		array( 'pin', __( 'Address', 'pooja-vidhi' ), isset( $pv_d['address'] ) ? $pv_d['address'] : '' ),
		array( 'phone', __( 'Phone', 'pooja-vidhi' ), isset( $pv_d['phone'] ) ? $pv_d['phone'] : '' ),
		array( 'leaf', __( 'Dress code', 'pooja-vidhi' ), isset( $pv_d['dress_code'] ) ? $pv_d['dress_code'] : '' ),
		array( 'camera', __( 'Photography', 'pooja-vidhi' ), isset( $pv_d['photography'] ) ? $pv_d['photography'] : '' ),
		array( 'gem', __( 'Architecture', 'pooja-vidhi' ), isset( $pv_d['architecture'] ) ? $pv_d['architecture'] : '' ),
		array( 'calendar', __( 'Built / era', 'pooja-vidhi' ), isset( $pv_d['era'] ) ? $pv_d['era'] : '' ),
	),
	static function ( $row ) {
		return '' !== trim( (string) $row[2] );
	}
);
$pv_lines    = pv_lines( isset( $pv_d['highlights'] ) ? $pv_d['highlights'] : '' );
?>
<aside class="vidhi-aside">
	<?php if ( count( $pv_sections ) > 1 ) : ?>
		<nav id="templeNav" class="vidhi-nav mb-4" aria-label="<?php esc_attr_e( 'On this page', 'pooja-vidhi' ); ?>">
			<ul class="nav nav-pills flex-nowrap flex-lg-column overflow-auto">
				<?php foreach ( $pv_sections as $pv_slug => $pv_label ) : ?>
					<li class="nav-item"><a class="nav-link" href="#<?php echo esc_attr( $pv_slug ); ?>"><?php echo esc_html( $pv_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>

	<?php if ( $pv_info || ! empty( $pv_d['map_url'] ) || ! empty( $pv_d['website'] ) ) : ?>
		<div class="card pv-card mb-4">
			<div class="card-body">
				<h2 class="vidhi-aside__title"><?php esc_html_e( 'Plan your visit', 'pooja-vidhi' ); ?></h2>
				<ul class="facts list-unstyled mb-3">
					<?php foreach ( $pv_info as $pv_row ) : ?>
						<li>
							<?php echo pv_icon( $pv_row[0], 'facts__icon', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<span><strong><?php echo esc_html( $pv_row[1] ); ?></strong><br><?php echo esc_html( $pv_row[2] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<div class="d-grid gap-2">
					<?php pv_btn( isset( $pv_d['map_url'] ) ? $pv_d['map_url'] : '', __( 'Open in maps', 'pooja-vidhi' ), 'btn btn-saffron', 'map', 'before' ); ?>
					<?php pv_btn( isset( $pv_d['website'] ) ? $pv_d['website'] : '', __( 'Official website', 'pooja-vidhi' ), 'btn btn-outline-saffron', 'external', 'after' ); ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $pv_lines ) : ?>
		<div class="card pv-card tp-highlights mb-4">
			<div class="card-body">
				<h2 class="vidhi-aside__title"><?php esc_html_e( 'Highlights', 'pooja-vidhi' ); ?></h2>
				<ul class="pg-checks mb-0">
					<?php foreach ( $pv_lines as $pv_line ) : ?>
						<li><?php echo pv_icon( 'check-circle', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $pv_line ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	<?php endif; ?>
</aside>

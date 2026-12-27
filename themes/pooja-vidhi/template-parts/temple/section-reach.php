<?php
/**
 * Temple section: how to reach (air, rail, road) and nearby places.
 *
 * Argument: `data` (temple fields).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d     = isset( $args['data'] ) ? (array) $args['data'] : array();
$pv_modes = array_filter(
	array(
		array( 'globe', __( 'By air', 'pooja-vidhi' ), $pv_d['by_air'] ),
		array( 'map', __( 'By rail', 'pooja-vidhi' ), $pv_d['by_rail'] ),
		array( 'home', __( 'By road', 'pooja-vidhi' ), $pv_d['by_road'] ),
	),
	static function ( $row ) {
		return '' !== trim( (string) $row[2] );
	}
);
?>
<?php if ( $pv_modes ) : ?>
	<div class="row g-3 mb-4">
		<?php foreach ( $pv_modes as $pv_m ) : ?>
			<div class="col-md-4">
				<div class="tp-mode" data-reveal="up">
					<span class="tp-mode__icon"><?php echo pv_icon( $pv_m[0], '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<h3 class="tp-mode__title"><?php echo esc_html( $pv_m[1] ); ?></h3>
					<p class="mb-0"><?php echo esc_html( $pv_m[2] ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<?php if ( $pv_d['nearby'] ) : ?>
	<h3 class="tp-sub"><?php esc_html_e( 'Nearby places', 'pooja-vidhi' ); ?></h3>
	<ul class="tp-nearby">
		<?php foreach ( $pv_d['nearby'] as $pv_n ) : ?>
			<li>
				<span class="tp-nearby__icon"><?php echo pv_icon( 'pin', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<span><strong><?php echo esc_html( isset( $pv_n['name'] ) ? $pv_n['name'] : '' ); ?></strong>
					<?php if ( ! empty( $pv_n['distance'] ) ) : ?><em> &middot; <?php echo esc_html( $pv_n['distance'] ); ?></em><?php endif; ?>
					<?php if ( ! empty( $pv_n['text'] ) ) : ?><br><small><?php echo esc_html( $pv_n['text'] ); ?></small><?php endif; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>

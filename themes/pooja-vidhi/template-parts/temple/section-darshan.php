<?php
/**
 * Temple section: Darshan & Aarti (daily schedule, festivals, practical info).
 *
 * Argument: `data` (temple fields).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d         = isset( $args['data'] ) ? (array) $args['data'] : array();
$pv_festivals = pv_lines( $pv_d['festivals'] );
$pv_facilities = pv_lines( $pv_d['facilities'] );
?>
<?php if ( $pv_d['timings'] ) : ?>
	<p class="tp-lead"><?php echo pv_icon( 'clock', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <strong><?php esc_html_e( 'Darshan:', 'pooja-vidhi' ); ?></strong> <?php echo esc_html( $pv_d['timings'] ); ?></p>
<?php endif; ?>

<?php if ( $pv_d['schedule'] ) : ?>
	<ol class="tp-schedule">
		<?php foreach ( $pv_d['schedule'] as $pv_row ) : ?>
			<li data-reveal="up">
				<span class="tp-schedule__time"><?php echo esc_html( isset( $pv_row['time'] ) ? $pv_row['time'] : '' ); ?></span>
				<span class="tp-schedule__body">
					<strong><?php echo esc_html( isset( $pv_row['name'] ) ? $pv_row['name'] : '' ); ?></strong>
					<?php if ( ! empty( $pv_row['note'] ) ) : ?><small><?php echo esc_html( $pv_row['note'] ); ?></small><?php endif; ?>
				</span>
			</li>
		<?php endforeach; ?>
	</ol>
<?php endif; ?>

<?php if ( $pv_festivals ) : ?>
	<h3 class="tp-sub"><?php esc_html_e( 'Major festivals', 'pooja-vidhi' ); ?></h3>
	<div class="tp-chips">
		<?php foreach ( $pv_festivals as $pv_f ) : ?>
			<span class="tp-chip"><?php echo pv_icon( 'calendar', '', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $pv_f ); ?></span>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<?php if ( $pv_facilities ) : ?>
	<h3 class="tp-sub"><?php esc_html_e( 'Facilities', 'pooja-vidhi' ); ?></h3>
	<ul class="pg-checks tp-cols">
		<?php foreach ( $pv_facilities as $pv_f ) : ?>
			<li><?php echo pv_icon( 'check-circle', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $pv_f ); ?></span></li>
		<?php endforeach; ?>
	</ul>
<?php endif; ?>

<?php
/**
 * Single: Festival.
 *
 * @package PoojaVidhi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$pv_id      = get_the_ID();
$pv_date    = pv_get_field( 'festival_date', $pv_id, '' );
$pv_muhurat = pv_get_field( 'festival_muhurat', $pv_id, '' );
$pv_when    = '';
if ( $pv_date ) {
	$pv_dt = DateTime::createFromFormat( 'Ymd', (string) $pv_date );
	if ( $pv_dt ) {
		$pv_when = wp_date( get_option( 'date_format' ), $pv_dt->getTimestamp() );
	}
}
?>
<div class="section">
	<div class="container container--narrow">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<?php if ( $pv_when || $pv_muhurat ) : ?>
				<div class="grid grid--2 grid--keep2 facts-grid">
					<?php if ( $pv_when ) : ?>
						<div class="card card--panchang">
							<span class="card__icon card__icon--sm"><?php echo pv_icon( 'calendar', '', 26 ); // phpcs:ignore ?></span>
							<h2 class="card__label"><?php esc_html_e( 'Date', 'pooja-vidhi' ); ?></h2>
							<p class="card__value"><?php echo esc_html( $pv_when ); ?></p>
						</div>
					<?php endif; ?>
					<?php if ( $pv_muhurat ) : ?>
						<div class="card card--panchang">
							<span class="card__icon card__icon--sm"><?php echo pv_icon( 'clock', '', 26 ); // phpcs:ignore ?></span>
							<h2 class="card__label"><?php esc_html_e( 'Muhurat', 'pooja-vidhi' ); ?></h2>
							<p class="card__value"><?php echo esc_html( $pv_muhurat ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>
			<?php the_post_navigation(); ?>
		</article>
	</div>
</div>

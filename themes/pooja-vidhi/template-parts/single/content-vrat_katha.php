<?php
/**
 * Single: Vrat Katha.
 *
 * @package PoojaVidhi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$pv_id       = get_the_ID();
$pv_time     = pv_get_field( 'katha_reading_time', $pv_id, '' );
$pv_chapters = pv_get_field( 'katha_chapters', $pv_id, array() );
$pv_aarti    = pv_get_field( 'katha_aarti', $pv_id, '' );
?>
<div class="section">
	<div class="container container--narrow">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<?php if ( $pv_time ) : ?>
				<p class="entry-meta"><?php echo pv_icon( 'clock', '', 16 ); // phpcs:ignore ?> <?php echo esc_html( $pv_time ); ?></p>
			<?php endif; ?>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content"><?php the_content(); ?></div>

			<?php foreach ( (array) $pv_chapters as $pv_n => $pv_ch ) : ?>
				<section class="katha-chapter" data-reveal="up">
					<h2 class="entry-h2"><span class="step__num"><?php echo (int) ( $pv_n + 1 ); ?></span> <?php echo esc_html( $pv_ch['title'] ); ?></h2>
					<div class="entry-content"><?php echo wp_kses_post( $pv_ch['text'] ); ?></div>
				</section>
			<?php endforeach; ?>

			<?php if ( $pv_aarti ) : ?>
				<section class="katha-aarti card card--festival">
					<h2 class="entry-h2"><?php esc_html_e( 'Aarti', 'pooja-vidhi' ); ?></h2>
					<div class="entry-content"><?php echo wp_kses_post( $pv_aarti ); ?></div>
				</section>
			<?php endif; ?>

			<?php the_post_navigation(); ?>
		</article>
	</div>
</div>

<?php
/**
 * Single: Mantra.
 *
 * @package PoojaVidhi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$pv_id    = get_the_ID();
$pv_skt   = pv_get_field( 'mantra_sanskrit', $pv_id, '' );
$pv_trans = pv_get_field( 'mantra_transliteration', $pv_id, '' );
$pv_mean  = pv_get_field( 'mantra_meaning', $pv_id, '' );
$pv_audio = pv_get_field( 'mantra_audio', $pv_id, '' );
$pv_ben   = pv_get_field( 'mantra_benefits', $pv_id, '' );
?>
<div class="section">
	<div class="container container--narrow">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>

			<div class="card card--mantra card--mantra-lg" data-reveal="zoom">
				<span class="mantra__icon"><?php echo pv_icon( 'om', '', 36 ); // phpcs:ignore ?></span>
				<div class="mantra__body">
					<?php if ( $pv_skt ) : ?>
						<p class="mantra__sanskrit"><?php echo nl2br( esc_html( $pv_skt ) ); ?></p>
					<?php endif; ?>
					<?php if ( $pv_trans ) : ?>
						<p class="mantra__text"><?php echo nl2br( esc_html( $pv_trans ) ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $pv_audio ) : ?>
					<button type="button" class="mantra__play" data-audio="<?php echo esc_url( $pv_audio ); ?>" aria-pressed="false" aria-label="<?php esc_attr_e( 'Play audio', 'pooja-vidhi' ); ?>">
						<?php echo pv_icon( 'play', '', 38 ); // phpcs:ignore ?>
					</button>
				<?php endif; ?>
			</div>

			<?php if ( $pv_mean ) : ?>
				<h2 class="entry-h2"><?php esc_html_e( 'Meaning', 'pooja-vidhi' ); ?></h2>
				<p><?php echo nl2br( esc_html( $pv_mean ) ); ?></p>
			<?php endif; ?>

			<div class="entry-content"><?php the_content(); ?></div>

			<?php if ( $pv_ben ) : ?>
				<h2 class="entry-h2"><?php esc_html_e( 'Benefits', 'pooja-vidhi' ); ?></h2>
				<div class="entry-content"><?php echo wp_kses_post( $pv_ben ); ?></div>
			<?php endif; ?>

			<?php the_post_navigation(); ?>
		</article>
	</div>
</div>

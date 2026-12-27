<?php
/**
 * Single: Pooja Vidhi.
 *
 * @package PoojaVidhi
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$pv_id       = get_the_ID();
$pv_duration = pv_get_field( 'vidhi_duration', $pv_id, '' );
$pv_muhurat  = pv_get_field( 'vidhi_muhurat', $pv_id, '' );
$pv_samagri  = pv_lines( pv_get_field( 'vidhi_samagri', $pv_id, '' ) );
$pv_steps    = pv_get_field( 'vidhi_steps', $pv_id, array() );
$pv_mantras  = pv_get_field( 'vidhi_mantras', $pv_id, array() );
?>
<div class="section">
	<div class="container entry-layout">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-thumb"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>

			<div class="entry-content"><?php the_content(); ?></div>

			<?php if ( $pv_steps ) : ?>
				<h2 class="entry-h2"><?php esc_html_e( 'Step-by-step Vidhi', 'pooja-vidhi' ); ?></h2>
				<ol class="steps steps--vertical">
					<?php foreach ( $pv_steps as $pv_n => $pv_step ) : ?>
						<li class="step" data-reveal="up">
							<span class="step__num"><?php echo (int) ( $pv_n + 1 ); ?></span>
							<h3 class="step__title"><?php echo esc_html( $pv_step['title'] ); ?></h3>
							<div class="step__text"><?php echo wp_kses_post( $pv_step['details'] ); ?></div>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>

			<?php if ( $pv_mantras ) : ?>
				<h2 class="entry-h2"><?php esc_html_e( 'Related Mantras', 'pooja-vidhi' ); ?></h2>
				<ul class="related-list">
					<?php foreach ( (array) $pv_mantras as $pv_mid ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $pv_mid ) ); ?>"><?php echo esc_html( get_the_title( $pv_mid ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</article>

		<aside class="entry-aside">
			<div class="card card--samagri">
				<h2 class="card__title"><?php echo pv_icon( 'check-circle', 'title-icon', 22 ); // phpcs:ignore ?> <?php esc_html_e( 'Quick facts', 'pooja-vidhi' ); ?></h2>
				<dl class="facts">
					<?php if ( $pv_duration ) : ?>
						<dt><?php esc_html_e( 'Duration', 'pooja-vidhi' ); ?></dt><dd><?php echo esc_html( $pv_duration ); ?></dd>
					<?php endif; ?>
					<?php if ( $pv_muhurat ) : ?>
						<dt><?php esc_html_e( 'Best muhurat', 'pooja-vidhi' ); ?></dt><dd><?php echo esc_html( $pv_muhurat ); ?></dd>
					<?php endif; ?>
				</dl>
			</div>
			<?php if ( $pv_samagri ) : ?>
				<div class="card card--samagri">
					<h2 class="card__title"><?php echo pv_icon( 'flame', 'title-icon', 22 ); // phpcs:ignore ?> <?php esc_html_e( 'Samagri', 'pooja-vidhi' ); ?></h2>
					<ul class="checklist">
						<?php foreach ( $pv_samagri as $pv_line ) : ?>
							<li><?php echo pv_icon( 'check', '', 16 ); // phpcs:ignore ?><span><?php echo esc_html( $pv_line ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</aside>
	</div>
</div>

<?php
/**
 * Pooja vidhi card (archive, search, related).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d       = pv_vidhi_data( get_the_ID() );
$pv_badges  = pv_badges( $pv_d, 2 );
$pv_subtitle = pv_subtitle( get_the_ID(), 'text' );
$pv_reading = pv_option_bool( 'show_reading_time' ) ? PV_Reading_Time::label( get_the_ID() ) : '';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card pv-card pv-card--vidhi h-100' ); ?> data-reveal="up">
	<a class="pv-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'pv-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
		<?php else : ?>
			<span class="pv-card__om">ॐ</span>
		<?php endif; ?>
		<?php if ( $pv_badges ) : ?>
			<span class="pv-card__flags">
				<?php foreach ( $pv_badges as $pv_badge ) : ?>
					<span class="badge pv-card__flag pv-badge-tone--<?php echo esc_attr( $pv_badge['slug'] ); ?>"><?php echo esc_html( $pv_badge['label'] ); ?></span>
				<?php endforeach; ?>
			</span>
		<?php endif; ?>
	</a>
	<div class="card-body">
		<div class="mb-2"><?php pv_term_badges(); ?></div>
		<h3 class="pv-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="pv-card__text"><?php echo esc_html( '' !== $pv_subtitle ? wp_trim_words( $pv_subtitle, 26 ) : wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		<ul class="pv-card__meta list-unstyled d-flex flex-wrap gap-3">
			<?php if ( '' !== $pv_d['duration'] ) : ?>
				<li><?php echo pv_icon( 'clock', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $pv_d['duration'] ); ?></li>
			<?php endif; ?>
			<?php if ( '' !== $pv_reading ) : ?>
				<li><?php echo pv_icon( 'book', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $pv_reading ); ?></li>
			<?php endif; ?>
			<?php if ( '' !== $pv_d['difficulty'] ) : ?>
				<li><?php echo pv_icon( 'star', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( pv_difficulty_label( $pv_d['difficulty'] ) ); ?></li>
			<?php endif; ?>
		</ul>
	</div>
</article>

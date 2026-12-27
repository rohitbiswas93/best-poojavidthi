<?php
/**
 * Temple card: photo, type chip, deity, location, key facts and a link.
 *
 * Used by the Temples page, the temple taxonomy archives, the home page and the
 * "related temples" strip. Call inside a loop (or after setup_postdata()).
 *
 * Filter attributes: the wrapper exposes data-cat (temple types), data-state and
 * data-text so the generic Filters module can filter and search the grid.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_id    = get_the_ID();
$pv_t     = pv_temple_data( $pv_id );
$pv_terms = get_the_terms( $pv_id, PV_Temples::TAX_TYPE );
$pv_terms = is_array( $pv_terms ) ? $pv_terms : array();
$pv_cats  = implode( ' ', wp_list_pluck( $pv_terms, 'slug' ) );
$pv_place = implode( ', ', array_filter( array( $pv_t['city'], $pv_t['state'] ) ) );
$pv_text  = trim( get_the_title() . ' ' . $pv_t['deity'] . ' ' . $pv_place . ' ' . implode( ' ', wp_list_pluck( $pv_terms, 'name' ) ) . ' ' . $pv_t['tagline'] );
?>
<div class="col-md-6 col-lg-4" data-filter-item data-cat="<?php echo esc_attr( $pv_cats ); ?>" data-state="<?php echo esc_attr( sanitize_title( $pv_t['state'] ) ); ?>" data-text="<?php echo esc_attr( $pv_text ); ?>">
	<article class="card pv-card temple-card" data-reveal="up">
		<a class="temple-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'pv-card', array( 'alt' => get_the_title(), 'loading' => 'lazy' ) ); ?>
			<?php endif; ?>
			<?php if ( $pv_terms ) : ?>
				<span class="temple-card__chip"><?php echo esc_html( $pv_terms[0]->name ); ?></span>
			<?php endif; ?>
			<?php if ( '1' === $pv_t['featured'] ) : ?>
				<span class="temple-card__star" title="<?php esc_attr_e( 'Featured', 'pooja-vidhi' ); ?>"><?php echo pv_icon( 'star', '', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<?php endif; ?>
			<?php if ( $pv_place ) : ?>
				<span class="temple-card__loc"><?php echo pv_icon( 'pin', '', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $pv_place ); ?></span>
			<?php endif; ?>
		</a>
		<div class="temple-card__body">
			<?php if ( $pv_t['deity'] ) : ?>
				<span class="temple-card__deity"><?php echo esc_html( $pv_t['deity'] ); ?></span>
			<?php endif; ?>
			<h3 class="temple-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p class="temple-card__text"><?php echo esc_html( '' !== $pv_t['tagline'] ? $pv_t['tagline'] : wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
			<ul class="temple-meta">
				<?php if ( $pv_t['best_time'] ) : ?>
					<li><?php echo pv_icon( 'sun', '', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $pv_t['best_time'] ); ?></span></li>
				<?php endif; ?>
				<?php if ( $pv_t['timings'] ) : ?>
					<li><?php echo pv_icon( 'clock', '', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $pv_t['timings'] ); ?></span></li>
				<?php endif; ?>
			</ul>
			<?php pv_btn( get_permalink(), __( 'Explore temple', 'pooja-vidhi' ), 'btn btn-outline-saffron btn-sm align-self-start', 'arrow-right', 'after' ); ?>
		</div>
	</article>
</div>

<?php
/**
 * Template Name: Gallery (photos managed in admin)
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	pv_pg_hero();

	$pv_items = array_values( array_filter( pv_pg_rows( 'gl_items' ), static function ( $row ) {
		return ! empty( $row['image'] );
	} ) );
	$pv_cats  = array();
	foreach ( $pv_items as $pv_it ) {
		if ( '' !== $pv_it['category'] ) {
			$pv_cats[ sanitize_title( $pv_it['category'] ) ] = $pv_it['category'];
		}
	}
	?>
	<section class="section">
		<div class="container" data-filter-group>
			<?php pv_pg_head( 'gl' ); ?>

			<?php if ( $pv_cats ) : ?>
				<div class="pv-pills" role="group" aria-label="<?php esc_attr_e( 'Filter photos', 'pooja-vidhi' ); ?>" data-reveal="up">
					<button type="button" class="pv-pill is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'pooja-vidhi' ); ?></button>
					<?php foreach ( $pv_cats as $pv_slug => $pv_label ) : ?>
						<button type="button" class="pv-pill" data-filter="<?php echo esc_attr( $pv_slug ); ?>" aria-pressed="false"><?php echo esc_html( $pv_label ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="pg-gallery">
				<?php foreach ( $pv_items as $pv_it ) : ?>
					<?php $pv_full = pv_pg_image( $pv_it['image'], 'full' ); ?>
					<figure class="pg-gallery__item" data-filter-item data-cat="<?php echo esc_attr( sanitize_title( $pv_it['category'] ) ); ?>" data-text="<?php echo esc_attr( $pv_it['caption'] . ' ' . $pv_it['category'] ); ?>" data-reveal="up">
						<a class="pg-gallery__link" href="<?php echo esc_url( $pv_full ); ?>" data-lightbox="gallery" data-src="<?php echo esc_url( $pv_full ); ?>" data-caption="<?php echo esc_attr( $pv_it['caption'] ); ?>" aria-label="<?php echo esc_attr( $pv_it['caption'] ? $pv_it['caption'] : __( 'Open photo', 'pooja-vidhi' ) ); ?>">
							<?php echo pv_pg_img( $pv_it['image'], 'large', array( 'alt' => $pv_it['caption'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<span class="pg-gallery__zoom"><?php echo pv_icon( 'expand', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<?php if ( $pv_it['caption'] ) : ?><span class="pg-gallery__cap"><?php echo esc_html( $pv_it['caption'] ); ?></span><?php endif; ?>
						</a>
					</figure>
				<?php endforeach; ?>
			</div>
			<p class="pg-empty" data-filter-empty hidden><?php esc_html_e( 'No photos in this category.', 'pooja-vidhi' ); ?></p>
		</div>
	</section>
	<?php
	pv_pg_cta();
endwhile;

get_footer();

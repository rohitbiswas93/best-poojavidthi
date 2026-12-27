<?php
/**
 * Temple section: photo gallery (masonry + lightbox) and optional video.
 *
 * Argument: `data` (temple fields).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_d     = isset( $args['data'] ) ? (array) $args['data'] : array();
$pv_video = '' !== $pv_d['video_url'] ? wp_oembed_get( $pv_d['video_url'], array( 'width' => 800 ) ) : '';
?>
<div class="pg-gallery tp-gallery">
	<?php foreach ( $pv_d['gallery'] as $pv_g ) : ?>
		<?php
		$pv_att  = isset( $pv_g['image'] ) ? absint( $pv_g['image'] ) : 0;
		$pv_full = pv_pg_image( $pv_att, 'full' );
		if ( ! $pv_full ) {
			continue;
		}
		$pv_cap = isset( $pv_g['caption'] ) ? $pv_g['caption'] : '';
		?>
		<figure class="pg-gallery__item" data-reveal="up">
			<a class="pg-gallery__link" href="<?php echo esc_url( $pv_full ); ?>" data-lightbox="temple" data-src="<?php echo esc_url( $pv_full ); ?>" data-caption="<?php echo esc_attr( $pv_cap ); ?>" aria-label="<?php echo esc_attr( $pv_cap ? $pv_cap : __( 'Open photo', 'pooja-vidhi' ) ); ?>">
				<?php echo pv_pg_img( $pv_att, 'large', array( 'alt' => $pv_cap ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<span class="pg-gallery__zoom"><?php echo pv_icon( 'expand', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				<?php if ( $pv_cap ) : ?><span class="pg-gallery__cap"><?php echo esc_html( $pv_cap ); ?></span><?php endif; ?>
			</a>
		</figure>
	<?php endforeach; ?>
</div>
<?php if ( $pv_video ) : ?>
	<div class="ratio ratio-16x9 tp-video mt-4"><?php echo $pv_video; // phpcs:ignore WordPress.Security.EscapeOutput -- oEmbed markup from WordPress. ?></div>
<?php endif; ?>

<?php
/**
 * Site footer.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_social  = array(
	'facebook'  => 'Facebook',
	'instagram' => 'Instagram',
	'youtube'   => 'YouTube',
	'x'         => 'X',
	'whatsapp'  => 'WhatsApp',
	'telegram'  => 'Telegram',
);
$pv_phone   = (string) pv_option( 'contact_phone' );
$pv_email   = (string) pv_option( 'contact_email' );
?>
</main><!-- #content -->

<footer id="colophon" class="site-footer">
	<div class="container">
		<div class="row g-5">

			<div class="col-lg-4" data-reveal="up">
				<?php pv_brand( 'footer' ); ?>
				<p class="footer-about"><?php echo esc_html( pv_option( 'footer_about' ) ); ?></p>
				<ul class="footer-social list-unstyled d-flex gap-2 mb-0">
					<?php foreach ( $pv_social as $key => $label ) : ?>
						<?php $url = (string) pv_option( 'social_' . $key ); ?>
						<?php if ( $url ) : ?>
							<li>
								<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $label ); ?>">
									<?php echo pv_icon( $key, '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</a>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="col-6 col-lg-2" data-reveal="up">
				<h2 class="footer-title"><?php echo esc_html( pv_option( 'footer_nav_title' ) ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-links list-unstyled',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			</div>

			<div class="col-6 col-lg-3" data-reveal="up">
				<h2 class="footer-title"><?php esc_html_e( 'Contact', 'pooja-vidhi' ); ?></h2>
				<ul class="footer-contact list-unstyled">
					<?php if ( $pv_phone ) : ?>
						<li><?php echo pv_icon( 'phone', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $pv_phone ) ); ?>"><?php echo esc_html( $pv_phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( is_email( $pv_email ) ) : ?>
						<li><?php echo pv_icon( 'mail', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <a href="<?php echo esc_url( 'mailto:' . $pv_email ); ?>"><?php echo esc_html( $pv_email ); ?></a></li>
					<?php endif; ?>
					<?php if ( pv_option( 'contact_address' ) ) : ?>
						<li><?php echo pv_icon( 'pin', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php echo esc_html( pv_option( 'contact_address' ) ); ?></span></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="col-lg-3" id="newsletter" data-reveal="up">
				<h2 class="footer-title"><?php echo esc_html( pv_option( 'newsletter_title' ) ); ?></h2>
				<p class="footer-about"><?php echo esc_html( pv_option( 'newsletter_text' ) ); ?></p>

				<?php if ( pv_option( 'newsletter_shortcode' ) ) : ?>
					<?php echo do_shortcode( wp_kses_post( pv_option( 'newsletter_shortcode' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- shortcode output is the plugin's responsibility. ?>
				<?php endif; ?>
			</div>

		</div>

		<div class="footer-bottom">
			<p class="mb-0"><?php echo esc_html( pv_tokens( pv_option( 'copyright' ) ) ); ?></p>
		</div>
	</div>
</footer>

<?php if ( pv_option_bool( 'show_back_to_top' ) ) : ?>
	<button type="button" id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'pooja-vidhi' ); ?>">
		<?php echo pv_icon( 'arrow-up', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</button>
<?php endif; ?>
<?php get_template_part( 'template-parts/header/search-modal' ); ?>

<?php wp_footer(); ?>
</body>
</html>

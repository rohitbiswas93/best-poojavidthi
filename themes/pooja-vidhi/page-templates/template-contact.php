<?php
/**
 * Template Name: Contact Us (Contact Form 7)
 *
 * Page intro text comes from the page editor. Contact details come from the
 * Customizer (Pooja Vidhi: Contact & Social) and the form is Contact Form 7.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content/page-hero', null, array( 'eyebrow' => __( 'Get in touch', 'pooja-vidhi' ), 'title' => get_the_title() ) );

	$pv_phone = (string) pv_option( 'contact_phone' );
	$pv_email = (string) pv_option( 'contact_email' );
	$pv_addr  = (string) pv_option( 'contact_address' );
	$pv_hours = (string) pv_option( 'contact_hours' );
	?>
	<section class="section">
		<div class="container">
			<div class="row g-5">
				<div class="col-lg-5">
					<div class="entry-content mb-4"><?php the_content(); ?></div>

					<ul class="contact-list list-unstyled">
						<?php if ( $pv_phone ) : ?>
							<li class="card pv-card"><div class="card-body d-flex gap-3">
								<span class="pv-card__icon"><?php echo pv_icon( 'phone', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<div><strong><?php esc_html_e( 'Phone', 'pooja-vidhi' ); ?></strong><br><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $pv_phone ) ); ?>"><?php echo esc_html( $pv_phone ); ?></a></div>
							</div></li>
						<?php endif; ?>
						<?php if ( is_email( $pv_email ) ) : ?>
							<li class="card pv-card"><div class="card-body d-flex gap-3">
								<span class="pv-card__icon"><?php echo pv_icon( 'mail', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<div><strong><?php esc_html_e( 'Email', 'pooja-vidhi' ); ?></strong><br><a href="<?php echo esc_url( 'mailto:' . $pv_email ); ?>"><?php echo esc_html( $pv_email ); ?></a></div>
							</div></li>
						<?php endif; ?>
						<?php if ( $pv_addr ) : ?>
							<li class="card pv-card"><div class="card-body d-flex gap-3">
								<span class="pv-card__icon"><?php echo pv_icon( 'pin', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<div><strong><?php esc_html_e( 'Address', 'pooja-vidhi' ); ?></strong><br><?php echo nl2br( esc_html( $pv_addr ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							</div></li>
						<?php endif; ?>
						<?php if ( $pv_hours ) : ?>
							<li class="card pv-card"><div class="card-body d-flex gap-3">
								<span class="pv-card__icon"><?php echo pv_icon( 'clock', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<div><strong><?php esc_html_e( 'Hours', 'pooja-vidhi' ); ?></strong><br><?php echo esc_html( $pv_hours ); ?></div>
							</div></li>
						<?php endif; ?>
					</ul>
				</div>

				<div class="col-lg-7">
					<div class="card pv-card pv-card--form">
						<div class="card-body">
							<h2 class="pv-card__title"><?php esc_html_e( 'Send us a message', 'pooja-vidhi' ); ?></h2>
							<?php PV_Contact::render(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();

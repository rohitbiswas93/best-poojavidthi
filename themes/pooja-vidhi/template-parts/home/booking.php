<?php
/**
 * Home: booking banner.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_url = pv_home( 'booking_button_url' );
$pv_url = $pv_url ? $pv_url : pv_contact_url();
?>
<section id="booking" class="section">
	<div class="container">
		<div class="booking-banner" data-reveal="up">
			<div class="row align-items-center g-4">
				<div class="col-lg-8">
					<h2 class="booking-banner__title"><?php echo esc_html( pv_home( 'booking_title' ) ); ?></h2>
					<p class="booking-banner__text mb-0"><?php echo esc_html( pv_home( 'booking_text' ) ); ?></p>
				</div>
				<div class="col-lg-4 text-lg-end">
					<?php pv_btn( $pv_url, pv_home( 'booking_button_text' ), 'btn btn-light btn-lg', 'arrow-right', 'after' ); ?>
				</div>
			</div>
		</div>
	</div>
</section>

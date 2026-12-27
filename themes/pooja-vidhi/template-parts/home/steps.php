<?php
/**
 * Home: standard pooja flow.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_items = pv_home( 'steps_items' );
if ( ! is_array( $pv_items ) || ! $pv_items ) {
	return;
}
?>
<section id="steps" class="section">
	<div class="container">
		<?php pv_section_head( pv_home( 'steps_eyebrow' ), pv_home( 'steps_title' ) ); ?>
		<ol class="row g-4 list-unstyled steps-list">
			<?php foreach ( array_values( $pv_items ) as $pv_i => $pv_item ) : ?>
				<li class="col-sm-6 col-lg-3">
					<div class="card pv-card pv-card--step h-100" data-reveal="up">
						<div class="card-body">
							<span class="step-number" aria-hidden="true"><?php echo esc_html( $pv_i + 1 ); ?></span>
							<h3 class="pv-card__title"><?php echo esc_html( $pv_item['title'] ); ?></h3>
							<p class="pv-card__text"><?php echo esc_html( $pv_item['text'] ); ?></p>
						</div>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

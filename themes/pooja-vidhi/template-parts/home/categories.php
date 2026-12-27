<?php
/**
 * Home: pooja type categories (taxonomy terms).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_terms = get_terms(
	array(
		'taxonomy'   => PV_Post_Type::TAX_TYPE,
		'hide_empty' => true,
		'number'     => 4,
	)
);
if ( is_wp_error( $pv_terms ) || ! $pv_terms ) {
	return;
}
?>
<section id="categories" class="section">
	<div class="container">
		<?php pv_section_head( pv_home( 'categories_eyebrow' ), pv_home( 'categories_title' ) ); ?>
		<div class="row g-4">
			<?php foreach ( $pv_terms as $pv_term ) : ?>
				<?php $pv_icon = (string) get_term_meta( $pv_term->term_id, 'pv_icon', true ); ?>
				<div class="col-sm-6 col-lg-3">
					<article class="card pv-card pv-card--category h-100 text-center" data-reveal="up">
						<div class="card-body">
							<span class="pv-card__icon"><?php echo pv_icon( $pv_icon ? $pv_icon : 'om', '', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<h3 class="pv-card__title"><?php echo esc_html( $pv_term->name ); ?></h3>
							<p class="pv-card__text"><?php echo esc_html( $pv_term->description ? $pv_term->description : sprintf( /* translators: %d: number of vidhis */ _n( '%d vidhi', '%d vidhis', (int) $pv_term->count, 'pooja-vidhi' ), (int) $pv_term->count ) ); ?></p>
							<a class="pv-card__more stretched-link" href="<?php echo esc_url( get_term_link( $pv_term ) ); ?>">
								<?php esc_html_e( 'Explore', 'pooja-vidhi' ); ?> <?php echo pv_icon( 'arrow-right', '', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</a>
						</div>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

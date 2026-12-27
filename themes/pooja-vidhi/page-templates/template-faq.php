<?php
/**
 * Template Name: FAQ (questions managed in admin)
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	pv_pg_hero();

	$pv_faqs = pv_pg_rows( 'fq_items' );
	$pv_cats = array();
	foreach ( $pv_faqs as $pv_f ) {
		if ( '' !== $pv_f['category'] ) {
			$pv_cats[ sanitize_title( $pv_f['category'] ) ] = $pv_f['category'];
		}
	}
	$pv_side = pv_pg_on( 'fq_side_show' );
	$pv_url  = (string) pv_pg( 'fq_side_url' );
	$pv_url  = $pv_url ? $pv_url : pv_contact_url();
	?>
	<section class="section">
		<div class="container" data-filter-group>
			<?php pv_pg_head( 'fq' ); ?>
			<div class="row g-5 justify-content-center">
				<div class="<?php echo $pv_side ? 'col-lg-8' : 'col-lg-9'; ?>">
					<div class="pv-search" data-reveal="up">
						<?php echo pv_icon( 'search', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<input type="search" class="form-control" data-filter-search placeholder="<?php esc_attr_e( 'Search the questions...', 'pooja-vidhi' ); ?>" aria-label="<?php esc_attr_e( 'Search questions', 'pooja-vidhi' ); ?>">
					</div>
					<?php if ( $pv_cats ) : ?>
						<div class="pv-pills" role="group" aria-label="<?php esc_attr_e( 'Filter by topic', 'pooja-vidhi' ); ?>">
							<button type="button" class="pv-pill is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All', 'pooja-vidhi' ); ?></button>
							<?php foreach ( $pv_cats as $pv_slug => $pv_label ) : ?>
								<button type="button" class="pv-pill" data-filter="<?php echo esc_attr( $pv_slug ); ?>" aria-pressed="false"><?php echo esc_html( $pv_label ); ?></button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="accordion pg-faq" id="pvFaq">
						<?php foreach ( $pv_faqs as $pv_i => $pv_f ) : ?>
							<div class="accordion-item" data-filter-item data-cat="<?php echo esc_attr( sanitize_title( $pv_f['category'] ) ); ?>" data-text="<?php echo esc_attr( $pv_f['question'] . ' ' . $pv_f['answer'] ); ?>">
								<h3 class="accordion-header">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pvFaq-<?php echo esc_attr( $pv_i ); ?>" aria-expanded="false" aria-controls="pvFaq-<?php echo esc_attr( $pv_i ); ?>"><?php echo esc_html( $pv_f['question'] ); ?></button>
								</h3>
								<div id="pvFaq-<?php echo esc_attr( $pv_i ); ?>" class="accordion-collapse collapse" data-bs-parent="#pvFaq">
									<div class="accordion-body"><?php echo esc_html( $pv_f['answer'] ); ?></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
					<p class="pg-empty" data-filter-empty hidden><?php esc_html_e( 'Nothing matches your search.', 'pooja-vidhi' ); ?></p>
				</div>

				<?php if ( $pv_side ) : ?>
					<div class="col-lg-4">
						<aside class="card pv-card pv-card--cta pg-faq__side" data-reveal="up">
							<div class="card-body text-center">
								<span class="pv-card__icon mx-auto"><?php echo pv_icon( 'comments', '', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
								<h2 class="h4 text-white mt-3"><?php echo esc_html( pv_pg( 'fq_side_title' ) ); ?></h2>
								<p class="opacity-75"><?php echo esc_html( pv_pg( 'fq_side_text' ) ); ?></p>
								<?php pv_btn( $pv_url, (string) pv_pg( 'fq_side_button' ), 'btn btn-saffron', 'arrow-right', 'after' ); ?>
							</div>
						</aside>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	pv_pg_cta();
endwhile;

get_footer();

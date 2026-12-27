<?php
/**
 * Template Name: Ekadashi Guide (managed in admin)
 *
 * The complete Ekadashi guide: next-Ekadashi highlight, all 24 Ekadashis with
 * katha pop-ups (filter by paksha, search by name or month), fasting styles,
 * do & don't, step-by-step vrat vidhi, FAQs. Everything is edited in the
 * "Ekadashi Guide Content" box on the page edit screen.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	pv_pg_hero();

	$pv_list  = pv_pg_rows( 'ek_list' );
	$pv_today = current_datetime()->format( 'Y-m-d' );
	$pv_next  = null;
	foreach ( $pv_list as $pv_e ) {
		if ( ! empty( $pv_e['date'] ) && $pv_e['date'] >= $pv_today && ( null === $pv_next || $pv_e['date'] < $pv_next['date'] ) ) {
			$pv_next = $pv_e;
		}
	}
	$pv_vidhi_url = (string) pv_pg( 'ek_vidhi_url' );
	if ( '' === $pv_vidhi_url ) {
		$pv_vidhi = get_posts(
			array(
				'post_type'      => PV_Post_Type::POST_TYPE,
				'name'           => 'ekadashi-vrat-vidhi',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);
		if ( ! $pv_vidhi ) {
			$pv_vidhi = get_posts(
				array(
					'post_type'      => PV_Post_Type::POST_TYPE,
					's'              => 'ekadashi',
					'posts_per_page' => 1,
					'no_found_rows'  => true,
				)
			);
		}
		$pv_vidhi_url = $pv_vidhi ? get_permalink( $pv_vidhi[0] ) : '';
	}
	?>

	<?php if ( $pv_next && pv_pg_on( 'ek_next_show' ) ) : ?>
		<?php
		$pv_days = (int) floor( ( strtotime( $pv_next['date'] . ' 12:00:00 UTC' ) - strtotime( $pv_today . ' 12:00:00 UTC' ) ) / DAY_IN_SECONDS );
		?>
		<section class="ek-next">
			<div class="container">
				<div class="ek-next__card" data-reveal="up">
					<span class="ek-next__icon"><?php echo pv_icon( 'moon', '', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<div class="ek-next__body">
						<span class="eyebrow"><?php esc_html_e( 'Next Ekadashi', 'pooja-vidhi' ); ?></span>
						<h2 class="ek-next__title"><?php echo esc_html( $pv_next['name'] ); ?></h2>
						<p class="ek-next__meta"><?php echo esc_html( implode( ' · ', array_filter( array( pv_format_date( $pv_next['date'] ), $pv_next['month'], 'krishna' === $pv_next['paksha'] ? __( 'Krishna Paksha', 'pooja-vidhi' ) : __( 'Shukla Paksha', 'pooja-vidhi' ) ) ) ) ); ?></p>
					</div>
					<div class="ek-next__count">
						<strong data-count="<?php echo esc_attr( max( 0, $pv_days ) ); ?>"><?php echo esc_html( max( 0, $pv_days ) ); ?></strong>
						<span><?php echo esc_html( 0 === $pv_days ? __( 'Today', 'pooja-vidhi' ) : _n( 'day to go', 'days to go', $pv_days, 'pooja-vidhi' ) ); ?></span>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="section">
		<div class="container">
			<div class="row g-5 align-items-center">
				<div class="col-lg-7" data-reveal="left">
					<?php if ( pv_pg( 'ek_intro_eyebrow' ) ) : ?><span class="eyebrow"><?php echo esc_html( pv_pg( 'ek_intro_eyebrow' ) ); ?></span><?php endif; ?>
					<h2 class="section-title mb-3"><?php echo esc_html( pv_pg( 'ek_intro_title' ) ); ?></h2>
					<div class="entry-content"><?php echo wp_kses_post( wpautop( (string) pv_pg( 'ek_about' ) ) ); ?></div>
					<?php if ( $pv_vidhi_url ) : ?>
						<div class="mt-4"><?php pv_btn( $pv_vidhi_url, __( 'Read the Ekadashi pooja vidhi', 'pooja-vidhi' ), 'btn btn-saffron', 'arrow-right', 'after' ); ?></div>
					<?php endif; ?>
				</div>
				<div class="col-lg-5" data-reveal="right">
					<div class="ek-facts">
						<div class="ek-fact"><strong data-count="24">24</strong><span><?php esc_html_e( 'Ekadashis in a year', 'pooja-vidhi' ); ?></span></div>
						<div class="ek-fact"><strong data-count="2">2</strong><span><?php esc_html_e( 'every month (Shukla & Krishna)', 'pooja-vidhi' ); ?></span></div>
						<div class="ek-fact"><strong>11th</strong><span><?php esc_html_e( 'lunar day (tithi) of the fortnight', 'pooja-vidhi' ); ?></span></div>
						<div class="ek-fact"><strong><?php echo pv_icon( 'om', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></strong><span><?php esc_html_e( 'dedicated to Lord Vishnu', 'pooja-vidhi' ); ?></span></div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<?php if ( $pv_list ) : ?>
		<section class="section section--tint" id="all-ekadashi">
			<div class="container" data-filter-group>
				<?php pv_pg_head( 'ek_list' ); ?>
				<div class="pv-search" data-reveal="up">
					<?php echo pv_icon( 'search', '', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<input type="search" class="form-control" data-filter-search placeholder="<?php esc_attr_e( 'Search by name or month...', 'pooja-vidhi' ); ?>" aria-label="<?php esc_attr_e( 'Search Ekadashi', 'pooja-vidhi' ); ?>">
				</div>
				<div class="pv-pills" role="group" aria-label="<?php esc_attr_e( 'Filter by paksha', 'pooja-vidhi' ); ?>" data-reveal="up">
					<button type="button" class="pv-pill is-active" data-filter="all" aria-pressed="true"><?php esc_html_e( 'All 24', 'pooja-vidhi' ); ?></button>
					<button type="button" class="pv-pill" data-filter="shukla" aria-pressed="false"><?php esc_html_e( 'Shukla (waxing)', 'pooja-vidhi' ); ?></button>
					<button type="button" class="pv-pill" data-filter="krishna" aria-pressed="false"><?php esc_html_e( 'Krishna (waning)', 'pooja-vidhi' ); ?></button>
				</div>

				<div class="row g-4">
					<?php foreach ( $pv_list as $pv_i => $pv_e ) : ?>
						<?php
						$pv_paksha = 'krishna' === $pv_e['paksha'] ? 'krishna' : 'shukla';
						$pv_text   = $pv_e['name'] . ' ' . $pv_e['aka'] . ' ' . $pv_e['month'] . ' ' . $pv_paksha;
						?>
						<div class="col-md-6 col-lg-4" data-filter-item data-cat="<?php echo esc_attr( $pv_paksha ); ?>" data-text="<?php echo esc_attr( $pv_text ); ?>">
							<article class="card pv-card ek-card ek-card--<?php echo esc_attr( $pv_paksha ); ?>" data-reveal="up">
								<div class="card-body">
									<div class="ek-card__top">
										<span class="ek-card__no"><?php echo esc_html( str_pad( (string) ( $pv_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
										<span class="ek-card__paksha"><?php echo pv_icon( 'shukla' === $pv_paksha ? 'sun' : 'moon', '', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( 'shukla' === $pv_paksha ? __( 'Shukla', 'pooja-vidhi' ) : __( 'Krishna', 'pooja-vidhi' ) ); ?></span>
									</div>
									<span class="ek-card__month"><?php echo esc_html( $pv_e['month'] ); ?></span>
									<h3 class="ek-card__title"><?php echo esc_html( $pv_e['name'] ); ?></h3>
									<?php if ( $pv_e['aka'] ) : ?><p class="ek-card__aka"><?php echo esc_html( $pv_e['aka'] ); ?></p><?php endif; ?>
									<p class="ek-card__text"><?php echo esc_html( $pv_e['summary'] ); ?></p>
									<?php if ( $pv_e['benefit'] ) : ?><p class="ek-card__benefit"><?php echo pv_icon( 'gem', '', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $pv_e['benefit'] ); ?></p><?php endif; ?>
									<div class="ek-card__foot">
										<?php if ( $pv_e['date'] ) : ?><span class="ek-card__date"><?php echo pv_icon( 'calendar', '', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( pv_format_date( $pv_e['date'] ) ); ?></span><?php endif; ?>
										<?php if ( $pv_e['katha'] ) : ?>
											<button type="button" class="btn btn-outline-saffron btn-sm" data-bs-toggle="modal" data-bs-target="#ek-modal-<?php echo esc_attr( $pv_i ); ?>"><?php esc_html_e( 'Read katha', 'pooja-vidhi' ); ?></button>
										<?php endif; ?>
									</div>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
				<p class="pg-empty" data-filter-empty hidden><?php esc_html_e( 'No Ekadashi matches your search.', 'pooja-vidhi' ); ?></p>
				<p class="text-center small text-body-secondary mt-4 mb-0"><?php esc_html_e( 'Months follow the purnimanta calendar used in North India. Dates vary by region: always confirm with your local panchang.', 'pooja-vidhi' ); ?></p>
			</div>
		</section>

		<?php foreach ( $pv_list as $pv_i => $pv_e ) : ?>
			<?php if ( $pv_e['katha'] ) : ?>
				<div class="modal fade" id="ek-modal-<?php echo esc_attr( $pv_i ); ?>" tabindex="-1" aria-labelledby="ek-modal-<?php echo esc_attr( $pv_i ); ?>-label" aria-hidden="true">
					<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
						<div class="modal-content">
							<div class="modal-header border-0 pb-0">
								<h2 class="modal-title h4" id="ek-modal-<?php echo esc_attr( $pv_i ); ?>-label"><?php echo esc_html( $pv_e['name'] ); ?></h2>
								<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php esc_attr_e( 'Close', 'pooja-vidhi' ); ?>"></button>
							</div>
							<div class="modal-body" data-lenis-prevent>
								<p class="text-body-secondary small"><?php echo esc_html( implode( ' · ', array_filter( array( $pv_e['month'], 'krishna' === $pv_e['paksha'] ? __( 'Krishna Paksha', 'pooja-vidhi' ) : __( 'Shukla Paksha', 'pooja-vidhi' ), $pv_e['aka'] ) ) ) ); ?></p>
								<h3 class="h6"><?php esc_html_e( 'Significance', 'pooja-vidhi' ); ?></h3>
								<p><?php echo esc_html( $pv_e['summary'] ); ?></p>
								<h3 class="h6"><?php esc_html_e( 'Katha', 'pooja-vidhi' ); ?></h3>
								<p><?php echo esc_html( $pv_e['katha'] ); ?></p>
								<?php if ( $pv_e['benefit'] ) : ?><p class="ek-card__benefit"><?php echo pv_icon( 'gem', '', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $pv_e['benefit'] ); ?></p><?php endif; ?>
								<p class="small text-body-secondary mb-0"><?php esc_html_e( 'A summary of the traditional katha; versions vary by region and text.', 'pooja-vidhi' ); ?></p>
							</div>
						</div>
					</div>
				</div>
			<?php endif; ?>
		<?php endforeach; ?>
	<?php endif; ?>

	<?php $pv_types = pv_pg_rows( 'ek_types' ); ?>
	<?php if ( $pv_types ) : ?>
		<section class="section">
			<div class="container">
				<?php pv_pg_head( 'ek_types' ); ?>
				<div class="row g-4 justify-content-center">
					<?php foreach ( $pv_types as $pv_t ) : ?>
						<div class="col-md-6 col-lg-3">
							<article class="card pv-card pg-feature" data-reveal="up">
								<div class="card-body">
									<span class="pv-card__icon"><?php echo pv_icon( $pv_t['icon'] ? $pv_t['icon'] : 'leaf', '', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
									<h3 class="pv-card__title"><?php echo esc_html( $pv_t['title'] ); ?></h3>
									<p class="pv-card__text mb-0"><?php echo esc_html( $pv_t['text'] ); ?></p>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_do = pv_lines( (string) pv_pg( 'ek_do' ) ); $pv_dont = pv_lines( (string) pv_pg( 'ek_dont' ) ); ?>
	<?php if ( $pv_do || $pv_dont ) : ?>
		<section class="section section--tint">
			<div class="container">
				<?php pv_pg_head( 'ek_rules' ); ?>
				<div class="row g-4">
					<div class="col-lg-6">
						<div class="ek-rules ek-rules--do" data-reveal="up">
							<h3><?php echo pv_icon( 'check-circle', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Do', 'pooja-vidhi' ); ?></h3>
							<ul><?php foreach ( $pv_do as $pv_l ) : ?><li><?php echo esc_html( $pv_l ); ?></li><?php endforeach; ?></ul>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="ek-rules ek-rules--dont" data-reveal="up">
							<h3><?php echo pv_icon( 'close', '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php esc_html_e( 'Avoid', 'pooja-vidhi' ); ?></h3>
							<ul><?php foreach ( $pv_dont as $pv_l ) : ?><li><?php echo esc_html( $pv_l ); ?></li><?php endforeach; ?></ul>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_steps = pv_pg_rows( 'ek_steps' ); ?>
	<?php if ( $pv_steps ) : ?>
		<section class="section">
			<div class="container">
				<?php pv_pg_head( 'ek_steps' ); ?>
				<div class="pg-steps">
					<?php foreach ( $pv_steps as $pv_s ) : ?>
						<div class="pg-step" data-reveal="up">
							<h3 class="h5"><?php echo esc_html( $pv_s['title'] ); ?></h3>
							<p class="text-body-secondary mb-0"><?php echo esc_html( $pv_s['text'] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php $pv_faqs = pv_pg_rows( 'ek_faqs' ); ?>
	<?php if ( $pv_faqs ) : ?>
		<section class="section section--tint">
			<div class="container">
				<?php pv_pg_head( 'ek_faqs' ); ?>
				<div class="row justify-content-center">
					<div class="col-lg-9">
						<div class="accordion pg-faq" id="pvEkFaq">
							<?php foreach ( $pv_faqs as $pv_i => $pv_f ) : ?>
								<div class="accordion-item">
									<h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pvEkFaq-<?php echo esc_attr( $pv_i ); ?>" aria-expanded="false" aria-controls="pvEkFaq-<?php echo esc_attr( $pv_i ); ?>"><?php echo esc_html( $pv_f['question'] ); ?></button></h3>
									<div id="pvEkFaq-<?php echo esc_attr( $pv_i ); ?>" class="accordion-collapse collapse" data-bs-parent="#pvEkFaq"><div class="accordion-body"><?php echo esc_html( $pv_f['answer'] ); ?></div></div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php
	pv_pg_cta();
endwhile;

get_footer();

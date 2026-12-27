<?php
/**
 * Single vidhi sidebar: quick facts, in-page navigation, booking card.
 * Args: sections (slug => label), data (vidhi meta).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_sections = isset( $args['sections'] ) ? (array) $args['sections'] : array();
$pv_d        = isset( $args['data'] ) ? (array) $args['data'] : array();
$pv_days     = pv_best_days( $pv_d );
$pv_reading  = pv_option_bool( 'show_reading_time' ) ? PV_Reading_Time::label( get_the_ID() ) : '';

/*
 * Quick facts: icon, label, plain value. "Best muhurat" (time of day) and "Best day(s)"
 * are separate facts; reading time is calculated automatically (PV_Reading_Time).
 */
$pv_facts    = array(
	array( 'clock', __( 'Pooja Vidhi Duration', 'pooja-vidhi' ), isset( $pv_d['duration'] ) ? $pv_d['duration'] : '' ),
	array( 'book', __( 'Frontend Reading time', 'pooja-vidhi' ), $pv_reading ),
	array( 'star', __( 'Difficulty', 'pooja-vidhi' ), pv_difficulty_label( isset( $pv_d['difficulty'] ) ? $pv_d['difficulty'] : '' ) ),
	array( 'sun', __( 'Best muhurat', 'pooja-vidhi' ), isset( $pv_d['muhurat'] ) ? $pv_d['muhurat'] : '' ),
	array( 'calendar', __( 'Best day', 'pooja-vidhi' ), $pv_days, 'days' ),
	array( 'calendar', __( 'Date', 'pooja-vidhi' ), pv_format_date( isset( $pv_d['festival_date'] ) ? $pv_d['festival_date'] : '' ) ),
);
$pv_facts    = array_filter(
	$pv_facts,
	static function ( $fact ) {
		return is_array( $fact[2] ) ? ! empty( $fact[2] ) : '' !== (string) $fact[2];
	}
);
?>
<aside class="vidhi-aside">
	<?php 
	if ( $pv_facts ) : ?>
		<div class="card pv-card mb-4">
			<div class="card-body">
				<h2 class="vidhi-aside__title"><?php esc_html_e( 'Quick facts', 'pooja-vidhi' ); ?></h2>
				<ul class="facts list-unstyled mb-0">
					<?php foreach ( $pv_facts as $pv_fact ) : ?>
						<li>
							<?php echo pv_icon( $pv_fact[0], 'facts__icon', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<span><strong><?php echo esc_html( $pv_fact[1] ); ?></strong><br>
								<?php if ( isset( $pv_fact[3] ) && 'days' === $pv_fact[3] ) : ?>
									<span class="pv-daychips">
										<?php foreach ( $pv_fact[2] as $pv_day ) : ?>
											<span class="pv-daychip<?php echo $pv_day['today'] ? ' is-today' : ''; ?>"><?php echo esc_html( $pv_day['label'] ); ?><?php echo $pv_day['today'] ? ' <em>' . esc_html__( '(today)', 'pooja-vidhi' ) . '</em>' : ''; ?></span>
										<?php endforeach; ?>
									</span>
								<?php else : ?>
									<?php echo esc_html( $pv_fact[2] ); ?>
								<?php endif; ?>
							</span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( count( $pv_sections ) > 1 ) : ?>
		<nav id="vidhiNav" class="vidhi-nav mb-4" aria-label="<?php esc_attr_e( 'On this page', 'pooja-vidhi' ); ?>">
			<ul class="nav nav-pills flex-nowrap flex-lg-column overflow-auto">
				<?php foreach ( $pv_sections as $pv_slug => $pv_label ) : ?>
					<li class="nav-item"><a class="nav-link" href="#<?php echo esc_attr( $pv_slug ); ?>"><?php echo esc_html( $pv_label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>
<!-- 
	<div class="card pv-card pv-card--cta d-none d-lg-block">
		<div class="card-body text-center">
			<h2 class="vidhi-aside__title"><?php //esc_html_e( 'Need a pandit?', 'pooja-vidhi' ); ?></h2>
			<p class="small"><?php //esc_html_e( 'Book a virtual e-pooja or get Muhurat guidance.', 'pooja-vidhi' ); ?></p>
			<?php //pv_btn( pv_contact_url(), __( 'Contact us', 'pooja-vidhi' ), 'btn btn-saffron w-100' ); ?>
		</div>
	</div> -->
</aside>

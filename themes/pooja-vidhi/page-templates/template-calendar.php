<?php
/**
 * Template Name: Festival Calendar (managed in admin)
 *
 * Lists pooja vidhis that have a festival date plus any extra festivals added
 * in the "Festival Calendar Content" box.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	pv_pg_hero();

	$pv_today  = current_datetime()->format( 'Y-m-d' );
	$pv_past   = pv_pg_on( 'cl_show_past' );
	$pv_events = array();

	foreach ( pv_pg_rows( 'cl_events' ) as $pv_e ) {
		if ( '' === $pv_e['date'] ) {
			continue;
		}
		$pv_events[] = array(
			'date'  => $pv_e['date'],
			'title' => $pv_e['title'],
			'text'  => $pv_e['text'],
			'url'   => $pv_e['url'],
		);
	}

	if ( pv_pg_on( 'cl_show_vidhis' ) ) {
		$pv_query = new WP_Query(
			array(
				'post_type'      => PV_Post_Type::POST_TYPE,
				'posts_per_page' => 60,
				'no_found_rows'  => true,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => '_pv_festival_date',
						'value'   => '',
						'compare' => '!=',
					),
				),
			)
		);
		foreach ( $pv_query->posts as $pv_post ) {
			$pv_d = (string) get_post_meta( $pv_post->ID, '_pv_festival_date', true );
			if ( '' === $pv_d ) {
				continue;
			}
			$pv_events[] = array(
				'date'  => $pv_d,
				'title' => get_the_title( $pv_post ),
				'text'  => has_excerpt( $pv_post ) ? get_the_excerpt( $pv_post ) : '',
				'url'   => get_permalink( $pv_post ),
			);
		}
	}

	$pv_events = array_values( array_filter( $pv_events, static function ( $e ) use ( $pv_today, $pv_past ) {
		return $pv_past || $e['date'] >= $pv_today;
	} ) );
	usort( $pv_events, static function ( $a, $b ) {
		return strcmp( $a['date'], $b['date'] );
	} );
	$pv_month = '';
	?>
	<section class="section">
		<div class="container">
			<?php pv_pg_head( 'cl' ); ?>
			<div class="row justify-content-center">
				<div class="col-lg-9">
					<?php if ( ! $pv_events ) : ?>
						<p class="pg-empty"><?php esc_html_e( 'No upcoming festivals yet. Add them in the page editor.', 'pooja-vidhi' ); ?></p>
					<?php endif; ?>
					<?php foreach ( $pv_events as $pv_e ) : ?>
						<?php
						$pv_ts   = strtotime( $pv_e['date'] . ' 12:00:00 UTC' );
						$pv_m    = wp_date( 'F Y', $pv_ts, new DateTimeZone( 'UTC' ) );
						$pv_days = (int) floor( ( $pv_ts - strtotime( $pv_today . ' 12:00:00 UTC' ) ) / DAY_IN_SECONDS );
						if ( $pv_m !== $pv_month ) {
							$pv_month = $pv_m;
							echo '<h2 class="cal-month" data-reveal="up">' . esc_html( $pv_m ) . '</h2>';
						}
						?>
						<div class="cal-list mb-3">
							<article class="cal-row" data-reveal="up">
								<div class="cal-date">
									<span class="cal-date__day"><?php echo esc_html( wp_date( 'j', $pv_ts, new DateTimeZone( 'UTC' ) ) ); ?></span>
									<span class="cal-date__mon"><?php echo esc_html( wp_date( 'M', $pv_ts, new DateTimeZone( 'UTC' ) ) ); ?></span>
								</div>
								<div>
									<h3 class="cal-row__title">
										<?php if ( $pv_e['url'] ) : ?><a href="<?php echo esc_url( $pv_e['url'] ); ?>"><?php echo esc_html( $pv_e['title'] ); ?></a><?php else : ?><?php echo esc_html( $pv_e['title'] ); ?><?php endif; ?>
									</h3>
									<?php if ( $pv_e['text'] ) : ?><p class="cal-row__text"><?php echo esc_html( wp_trim_words( $pv_e['text'], 24 ) ); ?></p><?php endif; ?>
								</div>
								<div class="cal-row__action">
									<?php if ( $pv_days >= 0 && $pv_days <= 30 ) : ?>
										<span class="cal-row__soon"><?php echo esc_html( 0 === $pv_days ? __( 'Today', 'pooja-vidhi' ) : sprintf( /* translators: %d: days */ _n( 'In %d day', 'In %d days', $pv_days, 'pooja-vidhi' ), $pv_days ) ); ?></span>
									<?php endif; ?>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	pv_pg_cta();
endwhile;

get_footer();

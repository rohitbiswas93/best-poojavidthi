<?php
/**
 * Single Pooja Vidhi.
 *
 * The body is assembled from template-parts/single/section-{slug}.php for every
 * section that has data (see pv_vidhi_sections()). A child theme can override a
 * section file, or add new sections with the `pv_vidhi_sections` filter.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$post_id   = get_the_ID();
	$pv_d        = pv_vidhi_data( $post_id );
	$pv_sections = pv_vidhi_sections( $post_id );

	// Get featured image.
    $background_image = get_the_post_thumbnail_url(
        $post_id,
        'full'
    );


	// Hero facts: badges, automatic reading time and an "auspicious today" hint.
	$pv_badge_labels = wp_list_pluck( pv_badges( $pv_d ), 'label' );
	$pv_chips        = array();
	if ( pv_option_bool( 'show_reading_time' ) && '' !== PV_Reading_Time::label( $post_id ) ) {
		$pv_chips[] = array( 'book', PV_Reading_Time::label( $post_id ), '' );
	}
	foreach ( pv_best_days( $pv_d ) as $pv_day ) {
		if ( $pv_day['today'] ) {
			$pv_chips[] = array( 'sun', __( 'Auspicious today', 'pooja-vidhi' ), 'is-today' );
			break;
		}
	}

	get_template_part(
		'template-parts/content/page-hero',
		null,
		array(
			'eyebrow' => $pv_badge_labels ? implode( ' · ', $pv_badge_labels ) : __( 'Pooja Vidhi', 'pooja-vidhi' ),
			'title'   => get_the_title(),
			'text_html' => pv_subtitle( $post_id, 'html' ),
			'chips'   => $pv_chips,
			'badges'  => true,
			'background_image' => ( $background_image ) ? $background_image : '',
		)
	);
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'section' ); ?>>
		<div class="container">
			<div class="row g-5">

				<div class="col-lg-4 order-first order-lg-last">
					<?php get_template_part( 'template-parts/single/aside', null, array( 'sections' => $pv_sections, 'data' => $pv_d ) ); ?>
				</div>

				<div class="col-lg-8">
					<div class="vidhi-body" data-bs-spy="scroll" data-bs-target="#vidhiNav" data-bs-root-margin="-120px 0px -65% 0px" data-bs-smooth-scroll="false" tabindex="0">
						<?php foreach ( $pv_sections as $pv_slug => $pv_label ) : ?>
							<section id="<?php echo esc_attr( $pv_slug ); ?>" class="vidhi-section">
								<h2 class="vidhi-section__title"><?php echo esc_html( $pv_label ); ?></h2>
								<?php get_template_part( 'template-parts/single/section', sanitize_key( $pv_slug ), array( 'data' => $pv_d ) ); ?>
							</section>
						<?php endforeach; ?>
					</div>
				</div>

			</div>
		</div>
	</article>
	<?php get_template_part( 'template-parts/single/related' ); ?>
	<?php
endwhile;

get_footer();

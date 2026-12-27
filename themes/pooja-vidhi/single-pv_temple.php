<?php
/**
 * Single temple: hero, quick-fact strip, scroll-spy sections and a sidebar.
 *
 * Content comes from the post (title, editor text, featured image, excerpt) and
 * the "Temple Details" box. Sections only appear when they have data; override
 * one by copying template-parts/temple/section-{slug}.php to a child theme.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$pv_id       = get_the_ID();
	$pv_d        = pv_temple_data( $pv_id );
	$pv_sections = pv_temple_sections( $pv_id );
	$pv_terms    = get_the_terms( $pv_id, PV_Temples::TAX_TYPE );
	$pv_terms    = is_array( $pv_terms ) ? $pv_terms : array();
	$pv_place    = implode( ', ', array_filter( array( $pv_d['city'], $pv_d['state'] ) ) );
	$pv_image    = get_the_post_thumbnail_url( $pv_id, 'pv-hero' );

	get_template_part(
		'template-parts/content/page-hero',
		null,
		array(
			'eyebrow'          => $pv_terms ? $pv_terms[0]->name : __( 'Temple', 'pooja-vidhi' ),
			'title'            => get_the_title(),
			'text'             => '' !== $pv_d['tagline'] ? $pv_d['tagline'] : '',
			'background_image' => $pv_image ? $pv_image : (string) pv_option( 'default_hero_image' ),
		)
	);

	$pv_facts = array_filter(
		array(
			array( 'om', __( 'Main deity', 'pooja-vidhi' ), $pv_d['deity'] ),
			array( 'pin', __( 'Location', 'pooja-vidhi' ), $pv_place ),
			array( 'sun', __( 'Best time', 'pooja-vidhi' ), $pv_d['best_time'] ),
			array( 'clock', __( 'Darshan', 'pooja-vidhi' ), $pv_d['timings'] ),
			array( 'hourglass', __( 'Time needed', 'pooja-vidhi' ), $pv_d['time_needed'] ),
			array( 'ticket', __( 'Entry', 'pooja-vidhi' ), $pv_d['entry_fee'] ),
		),
		static function ( $fact ) {
			return '' !== (string) $fact[2];
		}
	);
	?>

	<?php if ( $pv_facts ) : ?>
		<section class="tp-facts" aria-label="<?php esc_attr_e( 'Temple quick facts', 'pooja-vidhi' ); ?>">
			<div class="container">
				<div class="tp-facts__grid">
					<?php foreach ( array_slice( $pv_facts, 0, 6 ) as $pv_fact ) : ?>
						<div class="tp-fact" data-reveal="up">
							<span class="tp-fact__icon"><?php echo pv_icon( $pv_fact[0], '', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
							<span class="tp-fact__label"><?php echo esc_html( $pv_fact[1] ); ?></span>
							<strong class="tp-fact__value"><?php echo esc_html( $pv_fact[2] ); ?></strong>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'section' ); ?>>
		<div class="container">
			<div class="row g-5">
				<div class="col-lg-4 order-first order-lg-last">
					<?php get_template_part( 'template-parts/temple/aside', null, array( 'sections' => $pv_sections, 'data' => $pv_d ) ); ?>
				</div>
				<div class="col-lg-8">
					<div class="vidhi-body" data-bs-spy="scroll" data-bs-target="#templeNav" data-bs-root-margin="-120px 0px -65% 0px" data-bs-smooth-scroll="false" tabindex="0">
						<?php foreach ( $pv_sections as $pv_slug => $pv_label ) : ?>
							<section id="<?php echo esc_attr( $pv_slug ); ?>" class="vidhi-section">
								<h2 class="vidhi-section__title"><?php echo esc_html( $pv_label ); ?></h2>
								<?php get_template_part( 'template-parts/temple/section', sanitize_key( $pv_slug ), array( 'data' => $pv_d ) ); ?>
							</section>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</article>

	<?php
	get_template_part( 'template-parts/temple/related' );
	get_template_part( 'template-parts/temple/schema', null, array( 'data' => $pv_d ) );
endwhile;

get_footer();

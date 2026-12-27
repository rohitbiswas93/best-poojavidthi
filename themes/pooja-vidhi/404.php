<?php
/**
 * 404.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'eyebrow' => 'ॐ , 404',
		'title'   => __( 'Page not found', 'pooja-vidhi' ),
		'text'    => __( 'The page you are looking for does not exist. Try searching for a pooja vidhi.', 'pooja-vidhi' ),
	)
);

$pv_query = new WP_Query(
	array(
		'post_type'           => 'pooja_vidhi', // Replace with your actual CPT slug.
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'orderby'             => 'rand',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
?>
<section class="section">
	<div class="container text-center">
		<div class="mx-auto mb-4" style="max-width:560px"><?php get_search_form(); ?></div>
		<?php pv_btn( home_url( '/' ), __( 'Back to home', 'pooja-vidhi' ), 'btn btn-saffron btn-lg', 'arrow-right', 'after' ); ?>
	</div>
</section>

<?php if ( $pv_query->have_posts() ) : ?>
<section class="section section--tint">
	<div class="container">
		<?php pv_section_head( __( 'Continue your practice', 'pooja-vidhi' ), __( 'Related', 'pooja-vidhi' ) ); ?>
		<div class="row g-4">
			<?php while ( $pv_query->have_posts() ) : $pv_query->the_post(); ?>
				<div class="col-md-6 col-lg-4"><?php get_template_part( 'template-parts/content/card' ); ?></div>
			<?php endwhile; ?>
		</div>
	</div>
</section>
<?php endif; ?>
<?php
wp_reset_postdata();
get_footer();
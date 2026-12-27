<?php
/**
 * Search results.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'eyebrow' => __( 'Search', 'pooja-vidhi' ),
		/* translators: %s: search query */
		'title'   => sprintf( __( 'Results for “%s”', 'pooja-vidhi' ), get_search_query() ),
	)
);
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="row g-4">
				<?php while ( have_posts() ) : the_post(); ?>
					<div class="col-md-6 col-lg-4"><?php get_template_part( 'template-parts/content/card' ); ?></div>
				<?php endwhile; ?>
			</div>
			<?php pv_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/content-none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();

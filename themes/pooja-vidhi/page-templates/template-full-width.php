<?php
/**
 * Template Name: Full Width (no sidebar column)
 *
 * Editor content spans the whole container: good for page-builder blocks,
 * wide tables and long legal text.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$pv_image = has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'pv-hero' ) : (string) pv_option( 'default_hero_image' );
	get_template_part( 'template-parts/content/page-hero', null, array( 'title' => get_the_title(), 'background_image' => $pv_image ) );
	?>
	<section class="section">
		<div class="container">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		</div>
	</section>
	<?php
endwhile;

get_footer();

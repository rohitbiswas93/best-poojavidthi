<?php
/**
 * Fallback template (the theme uses a single post type, so this lists vidhis).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

$posts_page_id = get_option( 'page_for_posts' );

if ( $posts_page_id ) {
    $page_title = get_the_title( $posts_page_id );
} else {
    $page_title = __( 'Blog', 'pooja-vidhi' );
}

get_template_part( 'template-parts/content/page-hero', null, array( 'title' => $page_title, 'text' => get_bloginfo( 'description' ) ) );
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

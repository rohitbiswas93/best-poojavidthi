<?php
/**
 * Generic page.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content/page-hero', null, array( 'title' => get_the_title() ) );
	?>
	<section class="section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-9 col-xl-8">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
						<div class="entry-content"><?php the_content(); ?></div>
						<?php wp_link_pages(); ?>
					</article>
					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();

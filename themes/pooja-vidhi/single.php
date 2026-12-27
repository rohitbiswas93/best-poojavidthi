
<?php
/**
 * Single posts and custom post types.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$post_id   = get_the_ID();
	$post_type = get_post_type();
	$pv_obj    = get_post_type_object( $post_type );

	 // Get featured image.
    $background_image = get_the_post_thumbnail_url(
        $post_id,
        'full'
    );

	get_template_part(
		'template-parts/content/page-hero',
		null,
		array(
			'eyebrow' => $pv_obj ? $pv_obj->labels->singular_name : '',
			'title'   => get_the_title(),
			'background_image' => ( $background_image ) ? $background_image : '',
		)
	);

	get_template_part(
		'template-parts/single/content',
		$post_type
	);

endwhile;

get_footer();

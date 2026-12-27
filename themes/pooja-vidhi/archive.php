<?php
/**
 * Archive of Pooja Vidhis (post type archive, deity and pooja-type archives).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

$pv_title = __( 'Pooja Vidhi', 'pooja-vidhi' );
$pv_text  = __( 'Step-by-step vidhi, samagri, mantras, aarti and katha for every pooja.', 'pooja-vidhi' );

if ( is_category() || is_tag() || is_tax() ) {

	// Category, tag, and custom taxonomy archive.
	$pv_title = single_term_title( '', false );
	$pv_text  = wp_strip_all_tags( term_description() );

} elseif ( is_author() ) {

	// Author archive.
	$author   = get_queried_object();
	$pv_title = $author->display_name;
	$pv_text  = get_the_author_meta( 'description', $author->ID );

} elseif ( is_post_type_archive() ) {

	// Custom post type archive.
	$pv_title = post_type_archive_title( '', false );

} elseif ( is_search() ) {

	// Search results page.
	$pv_title = sprintf(
		__( 'Search Results for: %s', 'pooja-vidhi' ),
		get_search_query()
	);

} elseif ( is_date() ) {

	// Date archives.
	if ( is_day() ) {
		$pv_title = get_the_date();
	} elseif ( is_month() ) {
		$pv_title = get_the_date( 'F Y' );
	} elseif ( is_year() ) {
		$pv_title = get_the_date( 'Y' );
	}

} elseif ( is_home() ) {

	// Blog posts page.
	$pv_title = single_post_title( '', false );

} elseif ( is_page() || is_singular() ) {

	// Current page or single post/CPT.
	$pv_title = get_the_title();
}

$pv_title = $pv_title ? $pv_title : __( 'Pooja Vidhi', 'pooja-vidhi' );

$pv_text = $pv_text ? $pv_text : __( 'Step-by-step vidhi, samagri, mantras, aarti and katha for every pooja.', 'pooja-vidhi' );

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'title'   => ucfirst($pv_title),
		'text'    => $pv_text,
	)
);

?>
<section class="section">
	<div class="container">
		<?php //get_template_part( 'template-parts/content/filter-bar' ); ?>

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

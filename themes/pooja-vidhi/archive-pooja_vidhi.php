<?php
/**
 * Archive of Pooja Vidhis (post type archive, deity and pooja-type archives).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

$pv_title = is_post_type_archive() ? post_type_archive_title( '', false ) : single_term_title( '', false );
$pv_title = $pv_title ? $pv_title : __( 'Pooja Vidhi', 'pooja-vidhi' );
$pv_text  = is_tax() ? wp_strip_all_tags( term_description() ) : __( 'Step-by-step vidhi, samagri, mantras, aarti and katha for every pooja.', 'pooja-vidhi' );

get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'eyebrow' => __( 'Pooja Library', 'pooja-vidhi' ),
		'title'   => $pv_title,
		'text'    => $pv_text,
	)
);
?>
<section class="section">
	<div class="container">
		<?php get_template_part( 'template-parts/content/filter-bar' ); ?>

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

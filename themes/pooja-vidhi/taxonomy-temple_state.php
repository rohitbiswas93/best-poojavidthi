<?php
/**
 * Temple state archive (e.g. Uttar Pradesh, Gujarat): banner + temple grid.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

get_header();

$pv_term = get_queried_object();
get_template_part(
	'template-parts/content/page-hero',
	null,
	array(
		'eyebrow'          => __( 'Temples', 'pooja-vidhi' ),
		'title'            => single_term_title( '', false ),
		'text'             => $pv_term instanceof WP_Term ? wp_strip_all_tags( term_description( $pv_term ) ) : '',
		'background_image' => (string) pv_option( 'default_hero_image' ),
	)
);
?>
<section class="section">
	<div class="container">
		<?php
		global $wp_query;
		get_template_part( 'template-parts/temple/listing', null, array( 'query' => $wp_query, 'filters' => true ) );
		?>
	</div>
</section>
<?php
get_footer();

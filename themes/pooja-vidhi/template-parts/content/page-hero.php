<?php
/**
 * Page banner.
 *
 * Arguments (via get_template_part()'s $args):
 *  - eyebrow          string, small label above the title.
 *  - title            string, the page title.
 *  - text             string, plain text under the title.
 *  - text_html        string, formatted text (inline tags only); used instead of `text` when set.
 *  - chips            array of array( icon key, label, class ), small facts shown under the text.
 *  - badges           bool, show the taxonomy badges.
 *  - background_image string, image URL.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$pv_args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'eyebrow' => '',
		'title'   => '',
		'text'    => '',
		'text_html' => '',
		'chips'   => array(),
		'badges'  => false,
		'background_image' => '',
	)
);
// Prepare background image.
$background_style = '';

if ( ! empty( $pv_args['background_image'] ) ) {
    $background_style = sprintf(
        'background-image: url("%s");',
        esc_url( $pv_args['background_image'] )
    );
}
?>

<section
    class="page-hero"
    <?php if ( $background_style ) : ?>
        style="<?php echo esc_attr( $background_style ); ?>"
    <?php endif; ?>>
	<div class="container">
		<?php if ( $pv_args['eyebrow'] ) : ?>
			<span class="eyebrow" data-intro><?php echo esc_html( $pv_args['eyebrow'] ); ?></span>
		<?php endif; ?>
		<h1 class="page-hero__title" data-intro><?php echo esc_html( $pv_args['title'] ); ?></h1>
		<?php if ( $pv_args['text_html'] ) : ?>
			<p class="page-hero__text" data-intro><?php echo wp_kses( $pv_args['text_html'], PV_Fields::inline_html() ); ?></p>
		<?php elseif ( $pv_args['text'] ) : ?>
			<p class="page-hero__text" data-intro><?php echo esc_html( $pv_args['text'] ); ?></p>
		<?php endif; ?>		
		<?php if ( $pv_args['badges'] ) : ?>
			<div class="page-hero__badges" data-intro><?php pv_term_badges(); ?></div>
		<?php endif; ?>
	</div>
</section>

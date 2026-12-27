<?php
/**
 * Theme settings in the core Customizer (replaces the ACF options page).
 *
 * Every control has a sanitize_callback; defaults come from inc/data/defaults.php.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Customizer
 */
class PV_Customizer {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'customize_register', array( __CLASS__, 'register' ) );
	}

	/**
	 * Sanitize a checkbox.
	 *
	 * @param mixed $value Raw.
	 * @return int
	 */
	public static function sanitize_checkbox( $value ) {
		return empty( $value ) ? 0 : 1;
	}

	/**
	 * Sections and controls.
	 *
	 * Control types: text, textarea, checkbox, color, url, email, number, select, image.
 * A control definition is array( type, label [, extra ] ): for `select` extra is the
 * value => label choices, for `number` it is array( min, max ).
	 *
	 * @return array[]
	 */
	public static function sections() {
		$sections = array(
			'pv_general' => array(
				'title'    => __( 'Pooja Vidhi: General', 'pooja-vidhi' ),
				'controls' => array(
					'brand_text'           => array( 'text', __( 'Brand name (empty = site title)', 'pooja-vidhi' ) ),
					'show_preloader'       => array( 'checkbox', __( 'Show preloader (first visit per session)', 'pooja-vidhi' ) ),
					'preloader_text'       => array( 'text', __( 'Preloader text', 'pooja-vidhi' ) ),
					'enable_particles'     => array( 'checkbox', __( 'Golden particle background', 'pooja-vidhi' ) ),
					'enable_smooth_scroll' => array( 'checkbox', __( 'Smooth scrolling (Lenis)', 'pooja-vidhi' ) ),
					'show_progress_bar'    => array( 'checkbox', __( 'Reading progress bar', 'pooja-vidhi' ) ),
					'show_back_to_top'     => array( 'checkbox', __( 'Back-to-top button', 'pooja-vidhi' ) ),
					'show_reading_time'    => array( 'checkbox', __( 'Show the automatic reading time on vidhis', 'pooja-vidhi' ) ),
					'reading_speed'        => array( 'number', __( 'Reading speed (words per minute, 100-400)', 'pooja-vidhi' ), array( 100, 400 ) ),
					'default_hero_image'   => array( 'image', __( 'Default inner-page banner image', 'pooja-vidhi' ) ),
					'hero_overlay'         => array( 'number', __( 'Banner image overlay darkness (0-90 %)', 'pooja-vidhi' ), array( 0, 90 ) ),
				),
			),
			'pv_appearance' => array(
				'title'    => __( 'Pooja Vidhi: Dark / Light Mode & Scrollbar', 'pooja-vidhi' ),
				'controls' => array(
					'enable_theme_toggle'  => array( 'checkbox', __( 'Show the dark / light switch in the header', 'pooja-vidhi' ) ),
					'theme_default'        => array(
						'select',
						__( 'Default mode for new visitors', 'pooja-vidhi' ),
						array(
							'dark'   => __( 'Dark (default)', 'pooja-vidhi' ),
							'light'  => __( 'Light', 'pooja-vidhi' ),
							'system' => __( 'Follow visitor device', 'pooja-vidhi' ),
						),
					),
					'color_dark_bg'        => array( 'color', __( 'Dark mode: page background', 'pooja-vidhi' ) ),
					'color_dark_surface'   => array( 'color', __( 'Dark mode: cards & panels', 'pooja-vidhi' ) ),
					'color_dark_text'      => array( 'color', __( 'Dark mode: text', 'pooja-vidhi' ) ),
					'scrollbar_thumb'      => array( 'color', __( 'Scrollbar: thumb colour (start)', 'pooja-vidhi' ) ),
					'scrollbar_thumb_end'  => array( 'color', __( 'Scrollbar: thumb colour (end)', 'pooja-vidhi' ) ),
					'scrollbar_track'      => array( 'color', __( 'Scrollbar: track (light mode)', 'pooja-vidhi' ) ),
					'scrollbar_track_dark' => array( 'color', __( 'Scrollbar: track (dark mode)', 'pooja-vidhi' ) ),
					'scrollbar_width'      => array( 'number', __( 'Scrollbar width (6-18 px)', 'pooja-vidhi' ), array( 6, 18 ) ),
					'scrollbar_dynamic'    => array( 'checkbox', __( 'Shift the thumb colour from start to end while scrolling', 'pooja-vidhi' ) ),
				),
			),
			'pv_colors'  => array(
				'title'    => __( 'Pooja Vidhi: Colours', 'pooja-vidhi' ),
				'controls' => array(
					'color_saffron' => array( 'color', __( 'Primary (saffron)', 'pooja-vidhi' ) ),
					'color_gold'    => array( 'color', __( 'Secondary (gold)', 'pooja-vidhi' ) ),
					'color_bg'      => array( 'color', __( 'Page background', 'pooja-vidhi' ) ),
					'color_dark'    => array( 'color', __( 'Dark (footer / scrolled header)', 'pooja-vidhi' ) ),
				),
			),
			'pv_header'  => array(
				'title'    => __( 'Pooja Vidhi: Header', 'pooja-vidhi' ),
				'controls' => array(
					'show_search'        => array( 'checkbox', __( 'Show search button', 'pooja-vidhi' ) ),
					'show_header_cta'    => array( 'checkbox', __( 'Show header button', 'pooja-vidhi' ) ),
					'header_cta_text'    => array( 'text', __( 'Header button text', 'pooja-vidhi' ) ),
					'header_cta_url'     => array( 'url', __( 'Header button URL (empty = Contact page)', 'pooja-vidhi' ) ),
					'search_placeholder' => array( 'text', __( 'Search placeholder', 'pooja-vidhi' ) ),
				),
			),
			'pv_footer'  => array(
				'title'    => __( 'Pooja Vidhi: Footer', 'pooja-vidhi' ),
				'controls' => array(
					'footer_about'            => array( 'textarea', __( 'About text', 'pooja-vidhi' ) ),
					'footer_nav_title'        => array( 'text', __( 'Navigation title', 'pooja-vidhi' ) ),
					'newsletter_title'        => array( 'text', __( 'Newsletter title', 'pooja-vidhi' ) ),
					'newsletter_text'         => array( 'text', __( 'Newsletter text', 'pooja-vidhi' ) ),
					'newsletter_shortcode'    => array( 'text', __( 'Newsletter shortcode (optional, replaces built-in form)', 'pooja-vidhi' ) ),
					'newsletter_notify_email' => array( 'email', __( 'Send newsletter signups to', 'pooja-vidhi' ) ),
					'copyright'               => array( 'text', __( 'Copyright text ({year} = current year)', 'pooja-vidhi' ) ),
				),
			),
			'pv_contact' => array(
				'title'    => __( 'Pooja Vidhi: Contact & Social', 'pooja-vidhi' ),
				'controls' => array(
					'contact_phone'    => array( 'text', __( 'Phone', 'pooja-vidhi' ) ),
					'contact_email'    => array( 'email', __( 'Email', 'pooja-vidhi' ) ),
					'contact_address'  => array( 'textarea', __( 'Address', 'pooja-vidhi' ) ),
					'contact_hours'    => array( 'text', __( 'Opening hours', 'pooja-vidhi' ) ),
					'social_facebook'  => array( 'url', __( 'Facebook URL', 'pooja-vidhi' ) ),
					'social_instagram' => array( 'url', __( 'Instagram URL', 'pooja-vidhi' ) ),
					'social_youtube'   => array( 'url', __( 'YouTube URL', 'pooja-vidhi' ) ),
					'social_x'         => array( 'url', __( 'X (Twitter) URL', 'pooja-vidhi' ) ),
					'social_whatsapp'  => array( 'url', __( 'WhatsApp URL', 'pooja-vidhi' ) ),
					'social_telegram'  => array( 'url', __( 'Telegram URL', 'pooja-vidhi' ) ),
				),
			),
		);
		return apply_filters( 'pv_customizer_sections', $sections );
	}

	/**
	 * Register panel, sections, settings and controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Manager.
	 * @return void
	 */
	public static function register( $wp_customize ) {
		$defaults = pv_defaults();
		$priority = 30;

		foreach ( self::sections() as $section_id => $section ) {
			$wp_customize->add_section(
				$section_id,
				array(
					'title'      => $section['title'],
					'priority'   => $priority++,
					'capability' => 'edit_theme_options',
				)
			);

			foreach ( $section['controls'] as $key => $def ) {
				list( $type, $label ) = $def;
				$extra                = isset( $def[2] ) ? $def[2] : array();
				$default              = isset( $defaults['options'][ $key ] ) ? $defaults['options'][ $key ] : '';

				$wp_customize->add_setting(
					$key,
					array(
						'default'           => $default,
						'type'              => 'theme_mod',
						'capability'        => 'edit_theme_options',
						'sanitize_callback' => self::sanitizer( $type, $extra ),
					)
				);

				$args = array(
					'label'   => $label,
					'section' => $section_id,
				);
				if ( 'color' === $type ) {
					$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $key, $args ) );
				} elseif ( 'image' === $type ) {
					$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, $args ) );
				} elseif ( 'select' === $type ) {
					$args['type']    = 'select';
					$args['choices'] = (array) $extra;
					$wp_customize->add_control( $key, $args );
				} elseif ( 'number' === $type ) {
					$args['type']        = 'number';
					$args['input_attrs'] = array(
						'min' => isset( $extra[0] ) ? $extra[0] : 0,
						'max' => isset( $extra[1] ) ? $extra[1] : 100,
					);
					$wp_customize->add_control( $key, $args );
				} else {
					$args['type'] = in_array( $type, array( 'checkbox', 'textarea', 'url', 'email' ), true ) ? $type : 'text';
					$wp_customize->add_control( $key, $args );
				}
			}
		}
	}

	/**
	 * Sanitize callback for a control type.
	 *
	 * @param string $type  Control type.
	 * @param mixed  $extra Choices (select) or array( min, max ) (number).
	 * @return callable
	 */
	public static function sanitizer( $type, $extra = array() ) {
		switch ( $type ) {
			case 'checkbox':
				return array( __CLASS__, 'sanitize_checkbox' );
			case 'color':
				return 'sanitize_hex_color';
			case 'url':
			case 'image':
				return 'esc_url_raw';
			case 'email':
				return 'sanitize_email';
			case 'textarea':
				return 'sanitize_textarea_field';
			case 'select':
				$choices = (array) $extra;
				return static function ( $value ) use ( $choices ) {
					$value = is_scalar( $value ) ? (string) $value : '';
					return array_key_exists( $value, $choices ) ? $value : (string) key( $choices );
				};
			case 'number':
				$min = isset( $extra[0] ) ? (int) $extra[0] : 0;
				$max = isset( $extra[1] ) ? (int) $extra[1] : 100;
				return static function ( $value ) use ( $min, $max ) {
					return max( $min, min( $max, (int) $value ) );
				};
			default:
				return 'sanitize_text_field';
		}
	}
}

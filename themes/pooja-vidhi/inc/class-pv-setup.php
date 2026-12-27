<?php
/**
 * Theme setup: supports, menus, image sizes, body classes, colour variables.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Setup
 */
class PV_Setup {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'after_setup_theme', array( __CLASS__, 'setup' ) );
		add_action( 'init', array( __CLASS__, 'remove_emoji' ) );
		add_action( 'wp_head', array( __CLASS__, 'print_color_variables' ), 20 );
		add_filter( 'body_class', array( __CLASS__, 'body_classes' ) );
		add_filter( 'excerpt_length', array( __CLASS__, 'excerpt_length' ) );
		add_filter( 'excerpt_more', '__return_empty_string' );
		add_action( 'admin_menu', array( __CLASS__, 'hide_default_posts' ), 99 );
		add_action( 'wp_dashboard_setup', array( __CLASS__, 'clean_dashboard' ) );
	}

	/**
	 * Theme supports, menus and image sizes.
	 *
	 * @return void
	 */
	public static function setup() {
		load_theme_textdomain( 'pooja-vidhi', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'customize-selective-refresh-widgets' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 80,
				'width'       => 260,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu (mega menu + mobile drawer)', 'pooja-vidhi' ),
				'footer'  => __( 'Footer Menu', 'pooja-vidhi' ),
			)
		);

		add_image_size( 'pv-card', 720, 480, true );
		add_image_size( 'pv-hero', 1920, 1080, true );
		add_image_size( 'pv-mega', 600, 440, true );
	}

	/**
	 * Excerpt length.
	 *
	 * @return int
	 */
	public static function excerpt_length() {
		return (int) apply_filters( 'pv_excerpt_length', 24 );
	}

	/**
	 * Drop the emoji scripts (lighter pages).
	 *
	 * @return void
	 */
	public static function remove_emoji() {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
	}

	/**
	 * Print the colour / scrollbar CSS variables chosen in the Customizer or
	 * in Pooja Vidhi > Theme Settings. Hex values only, so nothing else can be injected.
	 *
	 * @return void
	 */
	public static function print_color_variables() {
		$hex = static function ( $key ) {
			return sanitize_hex_color( (string) pv_option( $key ) );
		};

		$root = '';
		foreach ( array(
			'color_saffron'       => '--pv-saffron',
			'color_gold'          => '--pv-gold',
			'color_bg'            => '--pv-bg',
			'color_dark'          => '--pv-dark',
			'scrollbar_thumb'     => '--pv-sb-a',
			'scrollbar_thumb_end' => '--pv-sb-b',
			'scrollbar_track'     => '--pv-sb-track',
		) as $option => $var ) {
			$value = $hex( $option );
			if ( ! $value ) {
				continue;
			}
			$root .= $var . ':' . $value . ';';
			if ( '--pv-saffron' === $var ) {
				$rgb   = sscanf( $value, '#%02x%02x%02x' );
				$root .= '--pv-saffron-rgb:' . implode( ',', array_map( 'intval', (array) $rgb ) ) . ';';
			}
		}
		$root .= '--pv-sb-size:' . max( 6, min( 18, (int) pv_option( 'scrollbar_width' ) ) ) . 'px;';
		$root .= '--pv-overlay:' . ( max( 0, min( 90, (int) pv_option( 'hero_overlay' ) ) ) / 100 ) . ';';

		$dark = '';
		foreach ( array(
			'color_dark_bg'        => '--pv-d-bg',
			'color_dark_surface'   => '--pv-d-surface',
			'color_dark_text'      => '--pv-d-text',
			'scrollbar_track_dark' => '--pv-sb-track-dark',
		) as $option => $var ) {
			$value = $hex( $option );
			if ( $value ) {
				$dark .= $var . ':' . $value . ';';
			}
		}

		$css = ':root{' . $root . '}';
		if ( $dark ) {
			// Read by assets/css/dark.css (dark theme rules).
			$css .= ':root{' . $dark . '}';
		}
		echo '<style id="pv-custom-colors">' . esc_html( $css ) . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- sanitised hex / integers only.
	}

	/**
	 * Body classes.
	 *
	 * @param string[] $classes Classes.
	 * @return string[]
	 */
	public static function body_classes( $classes ) {
		$classes[] = 'pv-theme';
		if ( ! pv_option_bool( 'enable_particles' ) ) {
			$classes[] = 'no-particles';
		}
		return $classes;
	}

	/**
	 * Hide the default "Posts" and "Comments" screens: the site is pooja-only.
	 * Return false from `pv_hide_default_posts` to keep them.
	 *
	 * @return void
	 */
	public static function hide_default_posts() {
		if ( ! apply_filters( 'pv_hide_default_posts', true ) ) {
			return;
		}
		remove_menu_page( 'edit.php' );
		remove_menu_page( 'edit-comments.php' );
	}

	/**
	 * Remove noisy dashboard widgets.
	 *
	 * @return void
	 */
	public static function clean_dashboard() {
		remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
		remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	}
}

if ( ! function_exists( 'pv_menu_fallback' ) ) :
	/**
	 * Menu used before a primary menu is assigned.
	 *
	 * @return void
	 */
	function pv_menu_fallback() {
		echo '<ul id="primary-menu" class="navbar-nav primary-menu">';
		echo '<li class="nav-item"><a class="nav-link" href="' . esc_url( home_url( '/' ) ) . '"><span class="menu-label">' . esc_html__( 'Home', 'pooja-vidhi' ) . '</span></a></li>';
		echo '<li class="nav-item"><a class="nav-link" href="' . esc_url( pv_archive_url() ) . '"><span class="menu-label">' . esc_html__( 'Pooja Vidhi', 'pooja-vidhi' ) . '</span></a></li>';
		echo '</ul>';
	}
endif;

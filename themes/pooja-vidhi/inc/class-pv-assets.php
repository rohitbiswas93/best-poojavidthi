<?php
/**
 * Front-end assets: Bootstrap, GSAP, Lenis (all self-hosted) + the theme's
 * ES-module application. jQuery is never used or required by the theme.
 *
 * Assets are resolved with get_theme_file_uri(), so a child theme can replace
 * any file by placing one with the same relative path in its own folder.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Assets
 */
class PV_Assets {

	/**
	 * Script handles that must be printed as <script type="module">.
	 *
	 * @var string[]
	 */
	private static $modules = array( 'pv-main' );

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_head', array( __CLASS__, 'head_flags' ), 0 );
		add_action( 'wp_head', array( __CLASS__, 'preload_fonts' ), 1 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'module_tag' ), 10, 3 );
	}

	/**
	 * Cache-busting version = file modification time.
	 *
	 * @param string $rel Relative path inside the theme.
	 * @return string
	 */
	public static function ver( $rel ) {
		$path = get_theme_file_path( $rel );
		return file_exists( $path ) ? (string) filemtime( $path ) : PV_VERSION;
	}

	/**
	 * Absolute URL of a theme file (child theme first).
	 *
	 * @param string $rel Relative path.
	 * @return string
	 */
	public static function uri( $rel ) {
		return get_theme_file_uri( $rel );
	}

	/**
	 * Tiny inline script, printed first in <head> so the page never flashes the wrong theme:
	 *  - js flag + "preloader already shown" flag,
	 *  - dark / light mode: the visitor's saved choice, else the default chosen in the admin
	 *    (light, dark or follow the device). Sets data-theme (theme CSS) and data-bs-theme (Bootstrap).
	 *
	 * @return void
	 */
	public static function head_flags() {
		$default = pv_option( 'theme_default' );
		$default = in_array( $default, array( 'light', 'dark', 'system' ), true ) ? $default : 'dark';
		$toggle  = pv_option_bool( 'enable_theme_toggle' );
		?>
<script>
(function(d){var c=d.documentElement;c.className=c.className.replace('no-js','js');try{if(sessionStorage.getItem('pvPreloaded')){c.className+=' pv-skip-preloader';}}catch(e){}
var m='<?php echo esc_js( $default ); ?>',t=m;try{var s=localStorage.getItem('pvTheme');if(<?php echo $toggle ? 'true' : 'false'; ?>&&(s==='light'||s==='dark')){t=s;}}catch(e){}
if(t==='system'){t=(window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches)?'dark':'light';}
c.setAttribute('data-theme',t);c.setAttribute('data-bs-theme',t);c.style.colorScheme=t;})(document);
</script>
		<?php
	}

	/**
	 * Preload the two most important fonts.
	 *
	 * @return void
	 */
	public static function preload_fonts() {
		foreach ( array( 'poppins-latin-400-normal.woff2', 'rozha-one-latin-400-normal.woff2' ) as $font ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( self::uri( 'assets/fonts/' . $font ) )
			);
		}
	}

	/**
	 * Enqueue styles and scripts.
	 *
	 * @return void
	 */
	public static function enqueue() {
		/* ---------- CSS (in order) ---------- */
		$styles = apply_filters(
			'pv_styles',
			array(
				'pv-bootstrap' => 'assets/vendor/bootstrap/bootstrap.min.css',
				'pv-fa'        => 'assets/vendor/fontawesome/css/all.min.css',
				'pv-fonts'     => 'assets/css/fonts.css',
				'pv-lenis'     => 'assets/css/lenis.css',
				'pv-theme'     => 'assets/css/theme.css',
				'pv-header'    => 'assets/css/header.css',
				'pv-hero'      => 'assets/css/hero.css',
				'pv-sections'  => 'assets/css/sections.css',
				'pv-pages'     => 'assets/css/pages.css',
				'pv-footer'    => 'assets/css/footer.css',
				'pv-modern'    => 'assets/css/modern.css',
				'pv-templates' => 'assets/css/templates.css',
				'pv-temples'   => 'assets/css/temples.css',
				'pv-dark'      => 'assets/css/dark.css',
			)
		);
		$prev = array();
		foreach ( $styles as $handle => $rel ) {
			wp_enqueue_style( $handle, self::uri( $rel ), $prev, self::ver( $rel ) );
			$prev = array( $handle );
		}
		// Parent style.css (theme header + tiny overrides). A child theme enqueues its own.
		wp_enqueue_style( 'pv-style', get_template_directory_uri() . '/style.css', array( 'pv-dark' ), PV_VERSION );

		/* ---------- Vendor JS (self-hosted, deferred) ---------- */
		$defer = array(
			'in_footer' => true,
			'strategy'  => 'defer',
		);
		wp_enqueue_script( 'pv-bootstrap', self::uri( 'assets/vendor/bootstrap/bootstrap.bundle.min.js' ), array(), '5.3.8', $defer );
		wp_enqueue_script( 'pv-gsap', self::uri( 'assets/vendor/gsap/gsap.min.js' ), array(), '3.15.0', $defer );
		wp_enqueue_script( 'pv-scrolltrigger', self::uri( 'assets/vendor/gsap/ScrollTrigger.min.js' ), array( 'pv-gsap' ), '3.15.0', $defer );
		wp_enqueue_script( 'pv-lenis', self::uri( 'assets/vendor/lenis/lenis.min.js' ), array(), '1.3.26', $defer );

		/* ---------- Theme application (ES module, no jQuery) ---------- */
		wp_enqueue_script(
			'pv-main',
			self::uri( 'assets/js/main.js' ),
			array( 'pv-bootstrap', 'pv-gsap', 'pv-scrolltrigger', 'pv-lenis' ),
			self::ver( 'assets/js/main.js' ),
			$defer
		);

		$config = apply_filters(
			'pv_js_config',
			array(
				'homeUrl'      => home_url( '/' ),
				'smoothScroll' => pv_option_bool( 'enable_smooth_scroll' ),
				'themeToggle'  => pv_option_bool( 'enable_theme_toggle' ),
				'themeDefault' => (string) pv_option( 'theme_default' ),
				'scrollbarFx'  => pv_option_bool( 'scrollbar_dynamic' ),
				'i18n'         => array(
					'playAudio'  => __( 'Play audio', 'pooja-vidhi' ),
					'stopAudio'  => __( 'Stop audio', 'pooja-vidhi' ),
					'switchDark'  => __( 'Switch to dark mode', 'pooja-vidhi' ),
					'switchLight' => __( 'Switch to light mode', 'pooja-vidhi' ),
					'noResults'   => __( 'Nothing matches your search.', 'pooja-vidhi' ),
					'pause'      => __( 'Pause slideshow', 'pooja-vidhi' ),
					'play'       => __( 'Play slideshow', 'pooja-vidhi' ),
				),
			)
		);
		wp_add_inline_script( 'pv-main', 'window.pvData=' . wp_json_encode( $config ) . ';', 'before' );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	/**
	 * Add type="module" to the theme application script.
	 *
	 * @param string $tag    Script tag.
	 * @param string $handle Handle.
	 * @param string $src    Source URL.
	 * @return string
	 */
	public static function module_tag( $tag, $handle, $src ) {
		if ( ! in_array( $handle, apply_filters( 'pv_module_handles', self::$modules ), true ) ) {
			return $tag;
		}
		// $tag may also contain inline "before"/"after" scripts: only touch the tag that has a src.
		return (string) preg_replace_callback(
			'/<script\b[^>]*\bsrc=[^>]*>/i',
			static function ( $match ) {
				$open = preg_replace( '/\stype=([\'"])[^\'"]*\1/i', '', $match[0] );
				return str_replace( '<script', '<script type="module"', $open );
			},
			$tag,
			1
		);
	}
}

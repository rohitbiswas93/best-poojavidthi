<?php
/**
 * Plugin bootstrap: wires settings, security, cache and every REST controller.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Plugin
 */
class PVAPI_Plugin {

	/**
	 * Controller classes (group key => class). The group key is also the name of the
	 * "endpoint group" checkbox in Settings > Pooja Vidhi API.
	 *
	 * @return array<string,string>
	 */
	public static function controllers() {
		return array(
			'site'     => 'PVAPI_Site_Controller',
			'vidhis'   => 'PVAPI_Vidhis_Controller',
			'temples'  => 'PVAPI_Temples_Controller',
			'ekadashi' => 'PVAPI_Ekadashi_Controller',
			'festivals' => 'PVAPI_Festivals_Controller',
			'pages'    => 'PVAPI_Pages_Controller',
			'menus'    => 'PVAPI_Menus_Controller',
			'search'   => 'PVAPI_Search_Controller',
			'openapi'  => 'PVAPI_Openapi_Controller',
		);
	}

	/**
	 * Hook everything. Called on `plugins_loaded`.
	 *
	 * @return void
	 */
	public static function init() {
		PVAPI_Settings::init();
		PVAPI_Security::init();
		PVAPI_Cache::init();
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
		add_action( 'admin_notices', array( __CLASS__, 'theme_notice' ) );
	}

	/**
	 * Register the routes of every enabled endpoint group.
	 *
	 * @return void
	 */
	public static function register_routes() {
		$enabled = PVAPI_Settings::get( 'groups' );
		foreach ( self::controllers() as $group => $class ) {
			if ( 'openapi' !== $group && 'site' !== $group && is_array( $enabled ) && empty( $enabled[ $group ] ) ) {
				continue;
			}
			$controller = new $class();
			$controller->register_routes();
		}
	}

	/**
	 * Warn administrators when the Pooja Vidhi theme (and its post types) is not active.
	 *
	 * @return void
	 */
	public static function theme_notice() {
		if ( ! current_user_can( 'manage_options' ) || post_type_exists( 'pooja_vidhi' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Pooja Vidhi REST API: the Pooja Vidhi theme is not active, so the vidhi, temple and Ekadashi endpoints will be empty. Activate the theme to fill them.', 'pooja-vidhi-api' ) . '</p></div>';
	}
}

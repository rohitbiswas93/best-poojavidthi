<?php
/**
 * GET /site: public site information, contact details, social links and counts.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Site_Controller
 */
class PVAPI_Site_Controller extends PVAPI_Controller {

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$this->route( '/site', array( $this, 'get_site' ) );
	}

	/**
	 * Read a theme option (customizer value) with an empty-string fallback.
	 *
	 * @param string $key Option key.
	 * @return mixed
	 */
	private function option( $key ) {
		return function_exists( 'pv_option' ) ? pv_option( $key ) : get_theme_mod( $key, '' );
	}

	/**
	 * Site information.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_site( $request ) {
		return $this->respond(
			$request,
			function () {
				$theme  = wp_get_theme();
				$social = array();
				foreach ( array( 'facebook', 'instagram', 'youtube', 'x', 'whatsapp', 'telegram' ) as $network ) {
					$url = (string) $this->option( 'social_' . $network );
					if ( '' !== $url ) {
						$social[ $network ] = esc_url_raw( $url );
					}
				}
				$counts = array();
				foreach ( array( 'vidhis' => 'pooja_vidhi', 'temples' => 'pv_temple' ) as $label => $type ) {
					$count            = post_type_exists( $type ) ? wp_count_posts( $type ) : null;
					$counts[ $label ] = $count ? (int) $count->publish : 0;
				}
				$counts['ekadashi'] = count( PVAPI_Formatter::ekadashi_rows() );

				$logo_id = (int) get_theme_mod( 'custom_logo' );
				return array(
					'data' => array(
						'name'        => get_bloginfo( 'name' ),
						'description' => get_bloginfo( 'description' ),
						'url'         => home_url( '/' ),
						'language'    => get_bloginfo( 'language' ),
						'timezone'    => wp_timezone_string(),
						'logo'        => PVAPI_Formatter::image( $logo_id ),
						'theme'       => array(
							'name'    => $theme->get( 'Name' ),
							'version' => $theme->get( 'Version' ),
							'active'  => post_type_exists( 'pooja_vidhi' ),
						),
						'api'         => array(
							'version'   => PVAPI_VERSION,
							'namespace' => PVAPI_NAMESPACE,
							'base_url'  => rest_url( PVAPI_NAMESPACE ),
							'openapi'   => rest_url( PVAPI_NAMESPACE . '/openapi' ),
						),
						'contact'     => array(
							'phone'   => (string) $this->option( 'contact_phone' ),
							'email'   => (string) $this->option( 'contact_email' ),
							'address' => (string) $this->option( 'contact_address' ),
							'hours'   => (string) $this->option( 'contact_hours' ),
						),
						'social'      => $social,
						'appearance'  => array(
							'default_mode'  => (string) $this->option( 'theme_default' ),
							'dark_mode'     => (bool) $this->option( 'enable_theme_toggle' ),
							'color_saffron' => (string) $this->option( 'color_saffron' ),
							'color_gold'    => (string) $this->option( 'color_gold' ),
						),
						'counts'      => $counts,
					),
				);
			}
		);
	}
}

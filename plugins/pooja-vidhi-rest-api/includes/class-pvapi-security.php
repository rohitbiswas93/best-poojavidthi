<?php
/**
 * Access control and CORS for the plugin's routes.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Security
 *
 * Every route is read-only. When "Require an API key" is on, a request must send
 * the key in the X-PV-API-Key header (or the `api_key` query argument).
 */
class PVAPI_Security {

	/**
	 * Hook the CORS headers.
	 *
	 * @return void
	 */
	public static function init() {
		// Priority 20: run after WordPress core's own CORS handler, which would otherwise echo any origin.
		add_filter( 'rest_pre_serve_request', array( __CLASS__, 'send_cors_headers' ), 20, 4 );
	}

	/**
	 * Permission callback shared by all routes.
	 *
	 * @param WP_REST_Request $request Current request.
	 * @return true|WP_Error True when allowed.
	 */
	public static function permission( $request ) {
		if ( ! PVAPI_Settings::get( 'require_key' ) ) {
			return true;
		}
		$expected = (string) PVAPI_Settings::get( 'api_key' );
		$given    = (string) $request->get_header( 'x-pv-api-key' );
		if ( '' === $given ) {
			$given = (string) $request->get_param( 'api_key' );
		}
		if ( '' !== $expected && hash_equals( $expected, $given ) ) {
			return true;
		}
		return new WP_Error(
			'pvapi_forbidden',
			__( 'A valid API key is required. Send it in the X-PV-API-Key header.', 'pooja-vidhi-api' ),
			array( 'status' => 401 )
		);
	}

	/**
	 * Add CORS headers to responses of this plugin's namespace.
	 *
	 * @param bool             $served  Whether the request was already served.
	 * @param WP_HTTP_Response $result  Result.
	 * @param WP_REST_Request  $request Request.
	 * @param WP_REST_Server   $server  Server.
	 * @return bool Unchanged `$served`.
	 */
	public static function send_cors_headers( $served, $result, $request, $server ) {
		if ( 0 !== strpos( ltrim( $request->get_route(), '/' ), PVAPI_NAMESPACE ) ) {
			return $served;
		}
		// Replace WordPress core's permissive headers with the origins chosen in the settings.
		foreach ( array( 'Access-Control-Allow-Origin', 'Access-Control-Allow-Methods', 'Access-Control-Allow-Credentials', 'Access-Control-Allow-Headers', 'Access-Control-Expose-Headers' ) as $name ) {
			header_remove( $name );
		}
		$allowed = (string) PVAPI_Settings::get( 'cors_origins' );
		$origin  = isset( $_SERVER['HTTP_ORIGIN'] ) ? esc_url_raw( wp_unslash( $_SERVER['HTTP_ORIGIN'] ) ) : '';
		$value   = '';
		if ( '*' === trim( $allowed ) ) {
			$value = '*';
		} elseif ( $origin && in_array( $origin, array_map( 'trim', explode( ',', $allowed ) ), true ) ) {
			$value = $origin;
			header( 'Vary: Origin', false );
		}
		if ( $value ) {
			header( 'Access-Control-Allow-Origin: ' . $value );
			header( 'Access-Control-Allow-Methods: GET, OPTIONS' );
			header( 'Access-Control-Allow-Headers: X-PV-API-Key, Content-Type' );
			header( 'Access-Control-Expose-Headers: X-WP-Total, X-WP-TotalPages, X-PVAPI-Cache' );
		}
		return $served;
	}
}

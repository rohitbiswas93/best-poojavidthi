<?php
/**
 * Response cache based on transients, invalidated automatically on content changes.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Cache
 *
 * Keys contain a "version" number; flushing just bumps the version, so old
 * transients expire on their own and no expensive delete query is needed.
 */
class PVAPI_Cache {

	/**
	 * Flush the cache whenever relevant content changes.
	 *
	 * @return void
	 */
	public static function init() {
		foreach ( array( 'save_post', 'deleted_post', 'edited_term', 'created_term', 'delete_term', 'wp_update_nav_menu', 'customize_save_after', 'switch_theme', 'updated_post_meta' ) as $hook ) {
			add_action( $hook, array( __CLASS__, 'flush' ) );
		}
	}

	/**
	 * Invalidate every cached response.
	 *
	 * @return void
	 */
	public static function flush() {
		update_option( 'pvapi_cache_version', (int) get_option( 'pvapi_cache_version', 1 ) + 1, false );
	}

	/**
	 * Build a cache key for a request.
	 *
	 * @param string $route  Route.
	 * @param array  $params Query parameters.
	 * @return string
	 */
	private static function key( $route, array $params ) {
		unset( $params['api_key'] );
		ksort( $params );
		return 'pvapi_' . (int) get_option( 'pvapi_cache_version', 1 ) . '_' . md5( $route . '|' . wp_json_encode( $params ) . '|' . get_locale() );
	}

	/**
	 * Return a cached response or build it.
	 *
	 * @param WP_REST_Request $request  Request.
	 * @param callable        $callback Builds `array( data, headers )` on a miss.
	 * @return WP_REST_Response
	 */
	public static function remember( $request, $callback ) {
		$ttl = (int) PVAPI_Settings::get( 'cache_ttl' );
		$key = self::key( $request->get_route(), $request->get_query_params() );

		$cached = $ttl > 0 ? get_transient( $key ) : false;
		$hit    = is_array( $cached ) && isset( $cached['data'] );
		if ( ! $hit ) {
			$cached = call_user_func( $callback );
			if ( $ttl > 0 && is_array( $cached ) && isset( $cached['data'] ) ) {
				set_transient( $key, $cached, $ttl );
			}
		}

		$response = new WP_REST_Response( $cached['data'] );
		foreach ( isset( $cached['headers'] ) ? (array) $cached['headers'] : array() as $name => $value ) {
			$response->header( $name, $value );
		}
		$response->header( 'X-PVAPI-Cache', $hit ? 'HIT' : 'MISS' );
		if ( $ttl > 0 ) {
			$response->header( 'Cache-Control', 'public, max-age=' . $ttl );
		}
		return $response;
	}
}

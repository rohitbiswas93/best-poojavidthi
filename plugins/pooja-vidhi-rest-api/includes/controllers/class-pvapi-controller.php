<?php
/**
 * Abstract base for every controller: route helper, paging, caching, errors.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Controller
 */
abstract class PVAPI_Controller {

	/**
	 * Register the controller's routes (called on `rest_api_init`).
	 *
	 * @return void
	 */
	abstract public function register_routes();

	/**
	 * Register a read-only (GET) route in the plugin namespace.
	 *
	 * @param string   $path     Route pattern, e.g. '/temples/(?P<id>[\w-]+)'.
	 * @param callable $callback Handler.
	 * @param array    $args     Argument definitions (validation + sanitising).
	 * @return void
	 */
	protected function route( $path, $callback, array $args = array() ) {
		register_rest_route(
			PVAPI_NAMESPACE,
			$path,
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => $callback,
				'permission_callback' => array( 'PVAPI_Security', 'permission' ),
				'args'                => $args,
			)
		);
	}

	/**
	 * Standard `page` / `per_page` argument definitions.
	 *
	 * @return array
	 */
	protected function paging_args() {
		return array(
			'page'     => array(
				'description'       => 'Page of results.',
				'type'              => 'integer',
				'default'           => 1,
				'minimum'           => 1,
				'sanitize_callback' => 'absint',
			),
			'per_page' => array(
				'description'       => 'Items per page.',
				'type'              => 'integer',
				'minimum'           => 1,
				'sanitize_callback' => 'absint',
			),
		);
	}

	/**
	 * Effective page size: the request value, else the default, never above the maximum.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return int
	 */
	protected function per_page( $request ) {
		$value = (int) $request->get_param( 'per_page' );
		$value = $value > 0 ? $value : (int) PVAPI_Settings::get( 'per_page' );
		return max( 1, min( (int) PVAPI_Settings::get( 'max_per_page' ), $value ) );
	}

	/**
	 * Build the `array( data, headers )` payload cached by PVAPI_Cache, with WordPress-style
	 * pagination headers.
	 *
	 * @param array $items       Items on this page.
	 * @param int   $total       Total items.
	 * @param int   $per_page    Page size.
	 * @return array
	 */
	protected function paged( array $items, $total, $per_page ) {
		return array(
			'data'    => $items,
			'headers' => array(
				'X-WP-Total'      => (int) $total,
				'X-WP-TotalPages' => (int) max( 1, ceil( $total / max( 1, $per_page ) ) ),
			),
		);
	}

	/**
	 * Cached response wrapper.
	 *
	 * @param WP_REST_Request $request Request.
	 * @param callable        $builder Returns `array( 'data' => ..., 'headers' => array )`.
	 * @return WP_REST_Response
	 */
	protected function respond( $request, $builder ) {
		return PVAPI_Cache::remember( $request, $builder );
	}

	/**
	 * A 404 error.
	 *
	 * @param string $what Human description of what was not found.
	 * @return WP_Error
	 */
	protected function not_found( $what ) {
		/* translators: %s: thing that was not found. */
		return new WP_Error( 'pvapi_not_found', sprintf( __( '%s was not found.', 'pooja-vidhi-api' ), $what ), array( 'status' => 404 ) );
	}

	/**
	 * Find a published post of a type by numeric ID or slug.
	 *
	 * @param string     $post_type Post type.
	 * @param string|int $id        ID or slug.
	 * @return WP_Post|null
	 */
	protected function find_post( $post_type, $id ) {
		if ( ! post_type_exists( $post_type ) ) {
			return null;
		}
		if ( ctype_digit( (string) $id ) ) {
			$post = get_post( (int) $id );
			return ( $post && $post->post_type === $post_type && 'publish' === $post->post_status ) ? $post : null;
		}
		$found = get_posts(
			array(
				'post_type'      => $post_type,
				'name'           => sanitize_title( $id ),
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
			)
		);
		return $found ? $found[0] : null;
	}

	/**
	 * Boolean request argument definition.
	 *
	 * @param string $description Description.
	 * @return array
	 */
	protected function bool_arg( $description ) {
		return array(
			'description'       => $description,
			'type'              => 'boolean',
			'sanitize_callback' => 'rest_sanitize_boolean',
		);
	}

	/**
	 * String request argument definition.
	 *
	 * @param string $description Description.
	 * @return array
	 */
	protected function string_arg( $description ) {
		return array(
			'description'       => $description,
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
		);
	}
}

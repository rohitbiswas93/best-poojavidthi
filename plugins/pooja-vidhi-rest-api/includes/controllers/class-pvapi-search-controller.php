<?php
/**
 * GET /search?q=...: one search across vidhis, temples and Ekadashis.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Search_Controller
 */
class PVAPI_Search_Controller extends PVAPI_Controller {

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$this->route(
			'/search',
			array( $this, 'get_items' ),
			array(
				'q'     => array(
					'description'       => 'Search words (at least 2 characters).',
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
					'validate_callback' => static function ( $value ) {
						return strlen( trim( (string) $value ) ) >= 2;
					},
				),
				'types' => array(
					'description' => 'Comma-separated: vidhis, temples, ekadashi. Default: all.',
					'type'        => 'string',
					'default'     => 'vidhis,temples,ekadashi',
				),
				'limit' => array(
					'description'       => 'Maximum results per type.',
					'type'              => 'integer',
					'default'           => 5,
					'minimum'           => 1,
					'maximum'           => 20,
					'sanitize_callback' => 'absint',
				),
			)
		);
	}

	/**
	 * Search results grouped by type.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		return $this->respond(
			$request,
			function () use ( $request ) {
				$q     = (string) $request->get_param( 'q' );
				$limit = max( 1, min( 20, (int) $request->get_param( 'limit' ) ) );
				$types = array_map( 'trim', explode( ',', strtolower( (string) $request->get_param( 'types' ) ) ) );
				$out   = array( 'query' => $q );

				$posts = array( 'vidhis' => array( 'pooja_vidhi', 'vidhi' ), 'temples' => array( 'pv_temple', 'temple' ) );
				foreach ( $posts as $group => $def ) {
					if ( ! in_array( $group, $types, true ) || ! post_type_exists( $def[0] ) ) {
						continue;
					}
					$query        = new WP_Query(
						array(
							'post_type'      => $def[0],
							'post_status'    => 'publish',
							's'              => $q,
							'posts_per_page' => $limit,
							'no_found_rows'  => true,
						)
					);
					$out[ $group ] = array_map( array( 'PVAPI_Formatter', $def[1] ), $query->posts );
				}

				if ( in_array( 'ekadashi', $types, true ) ) {
					$needle = strtolower( $q );
					$rows   = array_filter(
						PVAPI_Formatter::ekadashi_rows(),
						static function ( $row ) use ( $needle ) {
							return false !== strpos( strtolower( $row['name'] . ' ' . $row['also_known_as'] . ' ' . $row['month'] . ' ' . $row['summary'] ), $needle );
						}
					);
					$out['ekadashi'] = array_slice( array_values( $rows ), 0, $limit );
				}
				return array( 'data' => $out );
			}
		);
	}
}

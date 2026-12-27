<?php
/**
 * Temple endpoints: list (with filters and "near me"), single temple, types, states.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Temples_Controller
 */
class PVAPI_Temples_Controller extends PVAPI_Controller {

	/** Temple post type. */
	const POST_TYPE = 'pv_temple';

	/** Mean earth radius in kilometres (haversine). */
	const EARTH_KM = 6371.0088;

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$list = array_merge(
			$this->paging_args(),
			array(
				'search'   => $this->string_arg( 'Search words (name, place, deity).' ),
				'type'     => $this->string_arg( 'Temple type slug, e.g. jyotirlinga, char-dham.' ),
				'state'    => $this->string_arg( 'State slug, e.g. gujarat.' ),
				'deity'    => $this->string_arg( 'Deity (partial match), e.g. shiva.' ),
				'featured' => $this->bool_arg( 'Only featured temples.' ),
				'near'     => $this->string_arg( 'Latitude,longitude to sort by distance, e.g. 25.31,83.01.' ),
				'radius'   => array(
					'description'       => 'With `near`: maximum distance in km.',
					'type'              => 'number',
					'default'           => 500,
					'minimum'           => 1,
					'maximum'           => 20000,
					'sanitize_callback' => static function ( $value ) {
						return (float) $value;
					},
				),
				'orderby'  => array(
					'description' => 'Sort field (distance needs `near`).',
					'type'        => 'string',
					'enum'        => array( 'title', 'date', 'distance' ),
					'default'     => 'title',
				),
			)
		);
		$this->route( '/temples', array( $this, 'get_items' ), $list );
		$this->route( '/temples/(?P<id>[\w-]+)', array( $this, 'get_item' ) );
		$this->route( '/temple-types', array( $this, 'get_types' ) );
		$this->route( '/temple-states', array( $this, 'get_states' ) );
	}

	/**
	 * Great-circle distance between two points (haversine formula).
	 *
	 * @param float $lat1 Latitude of point 1 (degrees).
	 * @param float $lng1 Longitude of point 1.
	 * @param float $lat2 Latitude of point 2.
	 * @param float $lng2 Longitude of point 2.
	 * @return float Distance in kilometres.
	 */
	public static function distance_km( $lat1, $lng1, $lat2, $lng2 ) {
		$d_lat = deg2rad( $lat2 - $lat1 );
		$d_lng = deg2rad( $lng2 - $lng1 );
		$a     = sin( $d_lat / 2 ) ** 2 + cos( deg2rad( $lat1 ) ) * cos( deg2rad( $lat2 ) ) * sin( $d_lng / 2 ) ** 2;
		return self::EARTH_KM * 2 * atan2( sqrt( $a ), sqrt( 1 - $a ) );
	}

	/**
	 * Build the shared WP_Query arguments from the request filters.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return array
	 */
	private function query_args( $request ) {
		$args = array(
			'post_type'      => self::POST_TYPE,
			'post_status'    => 'publish',
			's'              => (string) $request->get_param( 'search' ),
			'orderby'        => 'date' === $request->get_param( 'orderby' ) ? 'date' : 'title',
			'order'          => 'date' === $request->get_param( 'orderby' ) ? 'DESC' : 'ASC',
			'tax_query'      => array(), // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_query'     => array(), // phpcs:ignore WordPress.DB.SlowDBQuery
		);
		foreach ( array( 'type' => 'temple_type', 'state' => 'temple_state' ) as $param => $taxonomy ) {
			$slug = (string) $request->get_param( $param );
			if ( '' !== $slug ) {
				$args['tax_query'][] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => sanitize_title( $slug ),
				);
			}
		}
		$deity = (string) $request->get_param( 'deity' );
		if ( '' !== $deity ) {
			$args['meta_query'][] = array(
				'key'     => PVAPI_Formatter::TEMPLE_PREFIX . 'deity',
				'value'   => $deity,
				'compare' => 'LIKE',
			);
		}
		if ( $request->get_param( 'featured' ) ) {
			$args['meta_query'][] = array(
				'key'   => PVAPI_Formatter::TEMPLE_PREFIX . 'featured',
				'value' => '1',
			);
		}
		return $args;
	}

	/**
	 * Parse "lat,lng" into floats.
	 *
	 * @param string $near Raw value.
	 * @return float[]|null array( lat, lng ) or null when invalid.
	 */
	private function parse_near( $near ) {
		if ( ! preg_match( '/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', (string) $near, $m ) ) {
			return null;
		}
		$lat = (float) $m[1];
		$lng = (float) $m[2];
		return ( abs( $lat ) <= 90 && abs( $lng ) <= 180 ) ? array( $lat, $lng ) : null;
	}

	/**
	 * List temples. With `near=lat,lng` the result is filtered by `radius` and
	 * sorted by distance; each item then has `distance_km`.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_items( $request ) {
		$near = (string) $request->get_param( 'near' );
		if ( '' !== $near && null === $this->parse_near( $near ) ) {
			return new WP_Error( 'pvapi_bad_near', __( 'Use near=latitude,longitude, for example near=25.31,83.01.', 'pooja-vidhi-api' ), array( 'status' => 400 ) );
		}
		return $this->respond(
			$request,
			function () use ( $request, $near ) {
				if ( ! post_type_exists( self::POST_TYPE ) ) {
					return $this->paged( array(), 0, 1 );
				}
				$per_page = $this->per_page( $request );
				$page     = max( 1, (int) $request->get_param( 'page' ) );
				$args     = $this->query_args( $request );

				if ( '' === $near ) {
					$args['posts_per_page'] = $per_page;
					$args['paged']          = $page;
					$query                  = new WP_Query( $args );
					return $this->paged( array_map( array( 'PVAPI_Formatter', 'temple' ), $query->posts ), (int) $query->found_posts, $per_page );
				}

				// Distance search: load the matching temples (bounded), compute, filter, sort, slice.
				list( $lat, $lng ) = $this->parse_near( $near );
				$radius            = (float) ( $request->get_param( 'radius' ) ? $request->get_param( 'radius' ) : 500 );
				$args['posts_per_page'] = 500;
				$args['no_found_rows']  = true;
				$query                  = new WP_Query( $args );

				$rows = array();
				foreach ( $query->posts as $post ) {
					$item = PVAPI_Formatter::temple( $post );
					if ( empty( $item['location'] ) ) {
						continue;
					}
					$km = self::distance_km( $lat, $lng, $item['location']['latitude'], $item['location']['longitude'] );
					if ( $km <= $radius ) {
						$item['distance_km'] = round( $km, 1 );
						$rows[]              = $item;
					}
				}
				usort(
					$rows,
					static function ( $a, $b ) {
						return $a['distance_km'] <=> $b['distance_km'];
					}
				);
				return $this->paged( array_slice( $rows, ( $page - 1 ) * $per_page, $per_page ), count( $rows ), $per_page );
			}
		);
	}

	/**
	 * One temple with every field.
	 *
	 * @param WP_REST_Request $request Request (param `id`: ID or slug).
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_item( $request ) {
		$post = $this->find_post( self::POST_TYPE, $request['id'] );
		if ( ! $post ) {
			return $this->not_found( __( 'Temple', 'pooja-vidhi-api' ) );
		}
		return $this->respond(
			$request,
			function () use ( $post ) {
				$item                 = PVAPI_Formatter::temple( $post, true );
				$item['sections']     = $this->section_slugs( $item['fields'] );
				return array( 'data' => $item );
			}
		);
	}

	/**
	 * Names of the content sections a temple has data for (same logic as the theme page).
	 *
	 * @param array $fields Cleaned temple fields.
	 * @return string[]
	 */
	private function section_slugs( array $fields ) {
		$has      = static function ( $key ) use ( $fields ) {
			return ! empty( $fields[ $key ] );
		};
		$sections = array();
		if ( $has( 'history' ) || $has( 'significance' ) || $has( 'legend' ) ) {
			$sections[] = 'about';
		}
		if ( $has( 'schedule' ) || $has( 'timings' ) ) {
			$sections[] = 'darshan';
		}
		if ( $has( 'poojas' ) ) {
			$sections[] = 'poojas';
		}
		if ( $has( 'by_air' ) || $has( 'by_rail' ) || $has( 'by_road' ) || $has( 'nearby' ) ) {
			$sections[] = 'reach';
		}
		if ( $has( 'gallery' ) ) {
			$sections[] = 'gallery';
		}
		if ( $has( 'faqs' ) ) {
			$sections[] = 'faqs';
		}
		return $sections;
	}

	/**
	 * Temple types with counts.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_types( $request ) {
		return $this->respond( $request, function () {
			return array( 'data' => $this->terms( 'temple_type' ) );
		} );
	}

	/**
	 * Temple states with counts.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_states( $request ) {
		return $this->respond( $request, function () {
			return array( 'data' => $this->terms( 'temple_state' ) );
		} );
	}

	/**
	 * All non-empty terms of a taxonomy.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @return array[]
	 */
	private function terms( $taxonomy ) {
		if ( ! taxonomy_exists( $taxonomy ) ) {
			return array();
		}
		$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) );
		return is_wp_error( $terms ) ? array() : array_map( array( 'PVAPI_Formatter', 'term' ), $terms );
	}
}

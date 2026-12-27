<?php
/**
 * Pooja vidhi endpoints: GET /vidhis and GET /vidhis/{id|slug}.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Vidhis_Controller
 */
class PVAPI_Vidhis_Controller extends PVAPI_Controller {

	/** Post type of a pooja vidhi. */
	const POST_TYPE = 'pooja_vidhi';

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$list = array_merge(
			$this->paging_args(),
			array(
				'search'   => $this->string_arg( 'Search words.' ),
				'deity'    => $this->string_arg( 'Deity term slug, e.g. shiva.' ),
				'type'     => $this->string_arg( 'Pooja type term slug, e.g. vrat.' ),
				'category' => $this->string_arg( 'Vidhi category term slug (when the site uses categories).' ),
				'featured' => $this->bool_arg( 'Only featured vidhis.' ),
				'badge'    => $this->string_arg( 'Badge slug, e.g. popular or festival-special.' ),
				'best_day' => $this->string_arg( 'Best day slug, e.g. monday or ekadashi.' ),
				'orderby'  => array(
					'description' => 'Sort field.',
					'type'        => 'string',
					'enum'        => array( 'date', 'title', 'festival_date' ),
					'default'     => 'date',
				),
				'order'    => array(
					'description' => 'Sort direction.',
					'type'        => 'string',
					'enum'        => array( 'asc', 'desc' ),
					'default'     => 'desc',
				),
			)
		);
		$this->route( '/vidhis', array( $this, 'get_items' ), $list );
		$this->route( '/vidhis/(?P<id>[\w-]+)', array( $this, 'get_item' ) );
	}

	/**
	 * List vidhis.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		return $this->respond(
			$request,
			function () use ( $request ) {
				if ( ! post_type_exists( self::POST_TYPE ) ) {
					return $this->paged( array(), 0, 1 );
				}
				$per_page = $this->per_page( $request );
				$args     = array(
					'post_type'      => self::POST_TYPE,
					'post_status'    => 'publish',
					'posts_per_page' => $per_page,
					'paged'          => max( 1, (int) $request->get_param( 'page' ) ),
					's'              => (string) $request->get_param( 'search' ),
					'order'          => 'asc' === $request->get_param( 'order' ) ? 'ASC' : 'DESC',
					'tax_query'      => array(), // phpcs:ignore WordPress.DB.SlowDBQuery
				);

				$orderby = (string) $request->get_param( 'orderby' );
				if ( 'title' === $orderby ) {
					$args['orderby'] = 'title';
				} elseif ( 'festival_date' === $orderby ) {
					$args['meta_key'] = PVAPI_Formatter::VIDHI_PREFIX . 'festival_date'; // phpcs:ignore WordPress.DB.SlowDBQuery
					$args['orderby']  = 'meta_value';
				} else {
					$args['orderby'] = 'date';
				}

				foreach ( array( 'deity' => 'deity', 'type' => 'pooja_type', 'category' => 'vidhi_category' ) as $param => $taxonomy ) {
					$slug = (string) $request->get_param( $param );
					if ( '' !== $slug && taxonomy_exists( $taxonomy ) ) {
						$args['tax_query'][] = array(
							'taxonomy' => $taxonomy,
							'field'    => 'slug',
							'terms'    => sanitize_title( $slug ),
						);
					}
				}
				$args['meta_query'] = array(); // phpcs:ignore WordPress.DB.SlowDBQuery
				if ( $request->get_param( 'featured' ) ) {
					$args['meta_query'][] = array(
						'key'   => PVAPI_Formatter::VIDHI_PREFIX . 'featured',
						'value' => '1',
					);
				}
				// Badges and best days are stored as arrays: match the quoted value inside it.
				foreach ( array( 'badge' => 'badge', 'best_day' => 'best_day' ) as $param => $meta_key ) {
					$wanted = sanitize_title( (string) $request->get_param( $param ) );
					if ( '' !== $wanted ) {
						$args['meta_query'][] = array(
							'key'     => PVAPI_Formatter::VIDHI_PREFIX . $meta_key,
							'value'   => '"' . $wanted . '"',
							'compare' => 'LIKE',
						);
					}
				}

				$query = new WP_Query( $args );
				$items = array_map( array( 'PVAPI_Formatter', 'vidhi' ), $query->posts );
				return $this->paged( $items, (int) $query->found_posts, $per_page );
			}
		);
	}

	/**
	 * One vidhi with every field.
	 *
	 * @param WP_REST_Request $request Request (param `id`: ID or slug).
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_item( $request ) {
		$post = $this->find_post( self::POST_TYPE, $request['id'] );
		if ( ! $post ) {
			return $this->not_found( __( 'Pooja vidhi', 'pooja-vidhi-api' ) );
		}
		return $this->respond(
			$request,
			function () use ( $post ) {
				return array( 'data' => PVAPI_Formatter::vidhi( $post, true ) );
			}
		);
	}
}

<?php
/**
 * GET /festivals: one date-sorted calendar built from vidhis, calendar-page events and Ekadashis.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Festivals_Controller
 */
class PVAPI_Festivals_Controller extends PVAPI_Controller {

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$date = static function ( $description ) {
			return array(
				'description'       => $description,
				'type'              => 'string',
				'validate_callback' => static function ( $value ) {
					return '' === $value || (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value );
				},
			);
		};
		$this->route(
			'/festivals',
			array( $this, 'get_items' ),
			array(
				'from'    => $date( 'First date (YYYY-MM-DD). Default: today.' ),
				'to'      => $date( 'Last date (YYYY-MM-DD).' ),
				'include' => array(
					'description' => 'Comma-separated sources: vidhis, events, ekadashi. Default: all.',
					'type'        => 'string',
					'default'     => 'vidhis,events,ekadashi',
				),
				'limit'   => array(
					'description'       => 'Maximum number of dates.',
					'type'              => 'integer',
					'default'           => 50,
					'minimum'           => 1,
					'maximum'           => 200,
					'sanitize_callback' => 'absint',
				),
			)
		);
	}

	/**
	 * Calendar entries.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		// The default start date is "today": keep it out of the cache key by passing it explicitly.
		if ( '' === (string) $request->get_param( 'from' ) ) {
			$request->set_query_params( array_merge( $request->get_query_params(), array( 'from' => current_datetime()->format( 'Y-m-d' ) ) ) );
		}
		return $this->respond(
			$request,
			function () use ( $request ) {
				$from    = (string) $request->get_param( 'from' );
				$to      = (string) $request->get_param( 'to' );
				$limit   = max( 1, min( 200, (int) $request->get_param( 'limit' ) ) );
				$include = array_map( 'trim', explode( ',', strtolower( (string) $request->get_param( 'include' ) ) ) );
				$items   = array();

				if ( in_array( 'vidhis', $include, true ) && post_type_exists( 'pooja_vidhi' ) ) {
					$query = new WP_Query(
						array(
							'post_type'      => 'pooja_vidhi',
							'post_status'    => 'publish',
							'posts_per_page' => 200,
							'no_found_rows'  => true,
							'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
								array(
									'key'     => PVAPI_Formatter::VIDHI_PREFIX . 'festival_date',
									'value'   => '',
									'compare' => '!=',
								),
							),
						)
					);
					foreach ( $query->posts as $post ) {
						$items[] = array(
							'date'  => (string) get_post_meta( $post->ID, PVAPI_Formatter::VIDHI_PREFIX . 'festival_date', true ),
							'title' => get_the_title( $post ),
							'text'  => wp_strip_all_tags( get_the_excerpt( $post ) ),
							'type'  => 'vidhi',
							'id'    => (int) $post->ID,
							'url'   => get_permalink( $post ),
						);
					}
				}

				if ( in_array( 'events', $include, true ) ) {
					$page = PVAPI_Formatter::page_by_template( 'calendar' );
					$rows = $page ? maybe_unserialize( get_post_meta( $page->ID, PVAPI_Formatter::PAGE_PREFIX . 'cl_events', true ) ) : array();
					foreach ( is_array( $rows ) ? $rows : array() as $row ) {
						if ( empty( $row['date'] ) ) {
							continue;
						}
						$items[] = array(
							'date'  => (string) $row['date'],
							'title' => isset( $row['title'] ) ? (string) $row['title'] : '',
							'text'  => isset( $row['text'] ) ? (string) $row['text'] : '',
							'type'  => 'event',
							'id'    => null,
							'url'   => isset( $row['url'] ) ? (string) $row['url'] : '',
						);
					}
				}

				if ( in_array( 'ekadashi', $include, true ) ) {
					foreach ( PVAPI_Formatter::ekadashi_rows() as $row ) {
						if ( '' === $row['next_date'] ) {
							continue;
						}
						$items[] = array(
							'date'  => $row['next_date'],
							'title' => $row['name'],
							'text'  => $row['summary'],
							'type'  => 'ekadashi',
							'id'    => null,
							'url'   => rest_url( PVAPI_NAMESPACE . '/ekadashi/' . $row['slug'] ),
						);
					}
				}

				$items = array_values(
					array_filter(
						$items,
						static function ( $item ) use ( $from, $to ) {
							return '' !== $item['date'] && $item['date'] >= $from && ( '' === $to || $item['date'] <= $to );
						}
					)
				);
				usort(
					$items,
					static function ( $a, $b ) {
						return strcmp( $a['date'], $b['date'] );
					}
				);
				$items = array_slice( $items, 0, $limit );
				return array(
					'data'    => $items,
					'headers' => array( 'X-WP-Total' => count( $items ), 'X-WP-TotalPages' => 1 ),
				);
			}
		);
	}
}

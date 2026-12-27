<?php
/**
 * Ekadashi endpoints: list of all 24, the next one, one by slug/number, and the guide.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Ekadashi_Controller
 *
 * The data lives in the "Ekadashi Guide Content" box of the page that uses the
 * Ekadashi Guide template, so editors maintain it in the WordPress admin.
 */
class PVAPI_Ekadashi_Controller extends PVAPI_Controller {

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$list = array(
			'paksha'   => array(
				'description' => 'shukla (waxing moon) or krishna (waning moon).',
				'type'        => 'string',
				'enum'        => array( 'shukla', 'krishna' ),
			),
			'month'    => $this->string_arg( 'Hindu month, e.g. Kartik.' ),
			'search'   => $this->string_arg( 'Search name, month and summary.' ),
			'upcoming' => $this->bool_arg( 'Only Ekadashis whose next date is today or later, soonest first.' ),
		);
		// Static routes first: "next" and "guide" would also match the slug pattern.
		$this->route( '/ekadashi', array( $this, 'get_items' ), $list );
		$this->route( '/ekadashi/next', array( $this, 'get_next' ) );
		$this->route( '/ekadashi/guide', array( $this, 'get_guide' ) );
		$this->route( '/ekadashi/(?P<id>[\w-]+)', array( $this, 'get_item' ) );
	}

	/**
	 * Filtered list of Ekadashis.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		return $this->respond(
			$request,
			function () use ( $request ) {
				$rows    = PVAPI_Formatter::ekadashi_rows();
				$paksha  = (string) $request->get_param( 'paksha' );
				$month   = strtolower( (string) $request->get_param( 'month' ) );
				$search  = strtolower( (string) $request->get_param( 'search' ) );
				$rows    = array_values(
					array_filter(
						$rows,
						static function ( $row ) use ( $paksha, $month, $search ) {
							if ( '' !== $paksha && $row['paksha'] !== $paksha ) {
								return false;
							}
							if ( '' !== $month && strtolower( $row['month'] ) !== $month ) {
								return false;
							}
							if ( '' !== $search && false === strpos( strtolower( $row['name'] . ' ' . $row['also_known_as'] . ' ' . $row['month'] . ' ' . $row['summary'] ), $search ) ) {
								return false;
							}
							return true;
						}
					)
				);
				if ( $request->get_param( 'upcoming' ) ) {
					$rows = array_values(
						array_filter(
							$rows,
							static function ( $row ) {
								return null !== $row['days_until'] && $row['days_until'] >= 0;
							}
						)
					);
					usort(
						$rows,
						static function ( $a, $b ) {
							return strcmp( $a['next_date'], $b['next_date'] );
						}
					);
				}
				return array(
					'data'    => $rows,
					'headers' => array( 'X-WP-Total' => count( $rows ), 'X-WP-TotalPages' => 1 ),
				);
			}
		);
	}

	/**
	 * The next upcoming Ekadashi.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_next( $request ) {
		$next = null;
		foreach ( PVAPI_Formatter::ekadashi_rows() as $row ) {
			if ( null !== $row['days_until'] && $row['days_until'] >= 0 && ( null === $next || $row['next_date'] < $next['next_date'] ) ) {
				$next = $row;
			}
		}
		if ( ! $next ) {
			return $this->not_found( __( 'An upcoming Ekadashi', 'pooja-vidhi-api' ) );
		}
		// Not cached: "next" depends on today's date.
		$response = new WP_REST_Response( $next );
		$response->header( 'Cache-Control', 'public, max-age=300' );
		return $response;
	}

	/**
	 * One Ekadashi by slug (e.g. nirjala-ekadashi) or by number 1-24.
	 *
	 * @param WP_REST_Request $request Request (param `id`).
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_item( $request ) {
		$id = (string) $request['id'];
		foreach ( PVAPI_Formatter::ekadashi_rows() as $row ) {
			if ( $row['slug'] === sanitize_title( $id ) || (string) $row['index'] === $id ) {
				return $this->respond( $request, static function () use ( $row ) {
					return array( 'data' => $row );
				} );
			}
		}
		return $this->not_found( __( 'Ekadashi', 'pooja-vidhi-api' ) );
	}

	/**
	 * The guide: introduction, fasting types, do and don't, vrat steps and FAQs.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_guide( $request ) {
		$page = PVAPI_Formatter::page_by_template( 'ekadashi' );
		if ( ! $page ) {
			return $this->not_found( __( 'The Ekadashi guide', 'pooja-vidhi-api' ) );
		}
		return $this->respond(
			$request,
			function () use ( $page ) {
				$data = PVAPI_Formatter::page( $page );
				$f    = $data['fields'];
				$pick = static function ( $key ) use ( $f ) {
					return isset( $f[ $key ] ) ? $f[ $key ] : null;
				};
				return array(
					'data' => array(
						'title'        => $data['title'],
						'url'          => $data['url'],
						'introduction' => $pick( 'ek_about' ),
						'types'        => $pick( 'ek_types' ),
						'do'           => $pick( 'ek_do' ),
						'dont'         => $pick( 'ek_dont' ),
						'steps'        => $pick( 'ek_steps' ),
						'faqs'         => $pick( 'ek_faqs' ),
					),
				);
			}
		);
	}
}

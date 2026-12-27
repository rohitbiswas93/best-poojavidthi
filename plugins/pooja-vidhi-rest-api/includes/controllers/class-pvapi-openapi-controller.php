<?php
/**
 * GET /openapi: an OpenAPI 3.0 description of the API (usable in Swagger UI, Postman, code generators).
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Openapi_Controller
 */
class PVAPI_Openapi_Controller extends PVAPI_Controller {

	/**
	 * Route => one-line description. Also shown in the plugin's settings screen.
	 *
	 * @return array<string,string>
	 */
	public static function summary() {
		return array(
			'/site'                 => 'Site name, contact, social links, theme info and counts.',
			'/vidhis'               => 'Pooja vidhis. Filters: search, deity, type, category, featured, badge, best_day, orderby, order, page, per_page.',
			'/vidhis/{id|slug}'     => 'One vidhi with samagri, steps, mantras, aarti, katha, benefits, prayer and FAQs.',
			'/temples'              => 'Temples. Filters: search, type, state, deity, featured, near=lat,lng&radius=km, orderby, page, per_page.',
			'/temples/{id|slug}'    => 'One temple: history, darshan schedule, poojas, how to reach, gallery, FAQs.',
			'/temple-types'         => 'Temple types (Jyotirlinga, Char Dham...) with counts.',
			'/temple-states'        => 'Temple states with counts.',
			'/ekadashi'             => 'All 24 Ekadashis. Filters: paksha, month, search, upcoming.',
			'/ekadashi/next'        => 'The next upcoming Ekadashi with days_until.',
			'/ekadashi/{slug|1-24}' => 'One Ekadashi with significance, katha and benefit.',
			'/ekadashi/guide'       => 'Introduction, fasting types, do and don\'t, vrat steps and FAQs.',
			'/festivals'            => 'Dated festival calendar (vidhis + events + Ekadashis). Filters: from, to, include, limit.',
			'/pages'                => 'Index of the template pages.',
			'/pages/{key|slug|id}'  => 'Page content: about, temples, services, gallery, faq, calendar, ekadashi.',
			'/menus'                => 'Menu locations and their menus.',
			'/menus/{location}'     => 'A menu as a nested tree (location, slug or ID).',
			'/search'               => 'Search vidhis, temples and Ekadashis: q, types, limit.',
			'/openapi'              => 'This OpenAPI 3.0 document.',
		);
	}

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$this->route( '/openapi', array( $this, 'get_spec' ) );
	}

	/**
	 * Build a query parameter definition.
	 *
	 * @param string $name        Parameter name.
	 * @param string $type        JSON schema type.
	 * @param string $description Description.
	 * @return array
	 */
	private function param( $name, $type, $description ) {
		return array(
			'name'        => $name,
			'in'          => 'query',
			'required'    => false,
			'description' => $description,
			'schema'      => array( 'type' => $type ),
		);
	}

	/**
	 * The OpenAPI document.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_spec( $request ) {
		return $this->respond(
			$request,
			function () {
				$paging = array(
					$this->param( 'page', 'integer', 'Page of results (default 1).' ),
					$this->param( 'per_page', 'integer', 'Items per page.' ),
				);
				$query  = array(
					'/vidhis'      => array_merge( $paging, array( $this->param( 'search', 'string', 'Search words.' ), $this->param( 'deity', 'string', 'Deity slug.' ), $this->param( 'type', 'string', 'Pooja type slug.' ), $this->param( 'category', 'string', 'Category slug.' ), $this->param( 'featured', 'boolean', 'Only featured.' ), $this->param( 'badge', 'string', 'Badge slug.' ), $this->param( 'best_day', 'string', 'Best day slug.' ), $this->param( 'orderby', 'string', 'date, title or festival_date.' ), $this->param( 'order', 'string', 'asc or desc.' ) ) ),
					'/temples'     => array_merge( $paging, array( $this->param( 'search', 'string', 'Search words.' ), $this->param( 'type', 'string', 'Temple type slug.' ), $this->param( 'state', 'string', 'State slug.' ), $this->param( 'deity', 'string', 'Deity (partial).' ), $this->param( 'featured', 'boolean', 'Only featured.' ), $this->param( 'near', 'string', 'lat,lng.' ), $this->param( 'radius', 'number', 'Radius in km (with near).' ), $this->param( 'orderby', 'string', 'title, date or distance.' ) ) ),
					'/ekadashi'    => array( $this->param( 'paksha', 'string', 'shukla or krishna.' ), $this->param( 'month', 'string', 'Hindu month.' ), $this->param( 'search', 'string', 'Search words.' ), $this->param( 'upcoming', 'boolean', 'Only upcoming.' ) ),
					'/festivals'   => array( $this->param( 'from', 'string', 'YYYY-MM-DD.' ), $this->param( 'to', 'string', 'YYYY-MM-DD.' ), $this->param( 'include', 'string', 'vidhis,events,ekadashi.' ), $this->param( 'limit', 'integer', 'Maximum dates.' ) ),
					'/search'      => array( $this->param( 'q', 'string', 'Search words (required).' ), $this->param( 'types', 'string', 'vidhis,temples,ekadashi.' ), $this->param( 'limit', 'integer', 'Per type.' ) ),
				);
				$paths = array();
				foreach ( self::summary() as $route => $text ) {
					$parameters = array();
					foreach ( array( '{id|slug}' => 'id', '{key|slug|id}' => 'id', '{location}' => 'id', '{slug|1-24}' => 'id' ) as $token => $name ) {
						if ( false !== strpos( $route, $token ) ) {
							$route      = str_replace( $token, '{id}', $route );
							$parameters[] = array(
								'name'     => 'id',
								'in'       => 'path',
								'required' => true,
								'schema'   => array( 'type' => 'string' ),
							);
							break;
						}
					}
					$parameters = array_merge( $parameters, isset( $query[ $route ] ) ? $query[ $route ] : array() );
					$paths[ $route ] = array(
						'get' => array(
							'summary'    => $text,
							'tags'       => array( explode( '/', ltrim( $route, '/' ) )[0] ),
							'parameters' => $parameters,
							'responses'  => array(
								'200' => array( 'description' => 'Success (JSON).' ),
								'401' => array( 'description' => 'API key required or invalid.' ),
								'404' => array( 'description' => 'Not found.' ),
							),
						),
					);
				}
				return array(
					'data' => array(
						'openapi'    => '3.0.3',
						'info'       => array(
							'title'       => get_bloginfo( 'name' ) . ' - Pooja Vidhi API',
							'version'     => PVAPI_VERSION,
							'description' => 'Read-only JSON API for pooja vidhis, temples, Ekadashis, festivals, pages and menus.',
						),
						'servers'    => array( array( 'url' => rest_url( PVAPI_NAMESPACE ) ) ),
						'security'   => PVAPI_Settings::get( 'require_key' ) ? array( array( 'ApiKey' => array() ) ) : array(),
						'components' => array(
							'securitySchemes' => array(
								'ApiKey' => array(
									'type' => 'apiKey',
									'in'   => 'header',
									'name' => 'X-PV-API-Key',
								),
							),
						),
						'paths'      => $paths,
					),
				);
			}
		);
	}
}

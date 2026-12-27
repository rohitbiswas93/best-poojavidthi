<?php
/**
 * Page-content endpoints: GET /pages and GET /pages/{key|slug|id}.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Pages_Controller
 *
 * Returns the content editors manage in the "... Page Content" boxes of the
 * About, Temples, Services, Gallery, FAQ, Festival Calendar and Ekadashi pages.
 */
class PVAPI_Pages_Controller extends PVAPI_Controller {

	/**
	 * Template keys served by this controller.
	 *
	 * @return string[]
	 */
	private function keys() {
		return array( 'about', 'temples', 'services', 'gallery', 'faq', 'calendar', 'ekadashi', 'contact' );
	}

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$this->route( '/pages', array( $this, 'get_items' ) );
		$this->route( '/pages/(?P<id>[\w-]+)', array( $this, 'get_item' ) );
	}

	/**
	 * Index of the template pages.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		return $this->respond(
			$request,
			function () {
				$out = array();
				foreach ( $this->keys() as $key ) {
					$page = PVAPI_Formatter::page_by_template( $key );
					if ( $page ) {
						$out[] = array(
							'key'      => $key,
							'id'       => (int) $page->ID,
							'slug'     => $page->post_name,
							'title'    => get_the_title( $page ),
							'url'      => get_permalink( $page ),
							'endpoint' => rest_url( PVAPI_NAMESPACE . '/pages/' . $key ),
						);
					}
				}
				return array( 'data' => $out );
			}
		);
	}

	/**
	 * One page with its content fields.
	 *
	 * @param WP_REST_Request $request Request (param `id`: template key, slug or ID).
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_item( $request ) {
		$id   = (string) $request['id'];
		$page = null;
		if ( in_array( $id, $this->keys(), true ) ) {
			$page = PVAPI_Formatter::page_by_template( $id );
		}
		if ( ! $page ) {
			$page = $this->find_post( 'page', $id );
		}
		if ( ! $page ) {
			return $this->not_found( __( 'Page', 'pooja-vidhi-api' ) );
		}
		return $this->respond(
			$request,
			function () use ( $page ) {
				return array( 'data' => PVAPI_Formatter::page( $page ) );
			}
		);
	}
}

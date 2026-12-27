<?php
/**
 * Menu endpoints: GET /menus and GET /menus/{location|slug|id} (nested tree).
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Menus_Controller
 */
class PVAPI_Menus_Controller extends PVAPI_Controller {

	/**
	 * {@inheritdoc}
	 *
	 * @return void
	 */
	public function register_routes() {
		$this->route( '/menus', array( $this, 'get_items' ) );
		$this->route( '/menus/(?P<id>[\w-]+)', array( $this, 'get_item' ) );
	}

	/**
	 * Theme menu locations and the menu assigned to each.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		return $this->respond(
			$request,
			function () {
				$assigned = get_nav_menu_locations();
				$out      = array();
				foreach ( get_registered_nav_menus() as $location => $label ) {
					$menu_id = isset( $assigned[ $location ] ) ? (int) $assigned[ $location ] : 0;
					$menu    = $menu_id ? wp_get_nav_menu_object( $menu_id ) : null;
					$out[]   = array(
						'location' => $location,
						'label'    => $label,
						'menu'     => $menu ? array( 'id' => (int) $menu->term_id, 'name' => $menu->name, 'slug' => $menu->slug ) : null,
						'endpoint' => rest_url( PVAPI_NAMESPACE . '/menus/' . $location ),
					);
				}
				return array( 'data' => $out );
			}
		);
	}

	/**
	 * One menu as a nested tree.
	 *
	 * @param WP_REST_Request $request Request (param `id`: location, menu slug or menu ID).
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_item( $request ) {
		$id       = (string) $request['id'];
		$assigned = get_nav_menu_locations();
		$menu     = isset( $assigned[ $id ] ) ? wp_get_nav_menu_object( $assigned[ $id ] ) : wp_get_nav_menu_object( ctype_digit( $id ) ? (int) $id : $id );
		if ( ! $menu ) {
			return $this->not_found( __( 'Menu', 'pooja-vidhi-api' ) );
		}
		return $this->respond(
			$request,
			function () use ( $menu ) {
				$items = wp_get_nav_menu_items( $menu->term_id );
				return array(
					'data' => array(
						'id'    => (int) $menu->term_id,
						'name'  => $menu->name,
						'slug'  => $menu->slug,
						'items' => $this->tree( is_array( $items ) ? $items : array(), 0 ),
					),
				);
			}
		);
	}

	/**
	 * Build a nested tree from the flat menu items.
	 *
	 * @param WP_Post[] $items  Flat items (as returned by wp_get_nav_menu_items()).
	 * @param int       $parent Parent menu item ID.
	 * @return array[]
	 */
	private function tree( array $items, $parent ) {
		$out = array();
		foreach ( $items as $item ) {
			if ( (int) $item->menu_item_parent !== (int) $parent ) {
				continue;
			}
			$out[] = array(
				'id'          => (int) $item->ID,
				'title'       => $item->title,
				'url'         => $item->url,
				'target'      => $item->target,
				'classes'     => array_values( array_filter( (array) $item->classes ) ),
				'description' => $item->description,
				'icon'        => (string) get_post_meta( $item->ID, 'pv_menu_icon', true ),
				'object'      => $item->object,
				'object_id'   => (int) $item->object_id,
				'children'    => $this->tree( $items, (int) $item->ID ),
			);
		}
		return $out;
	}
}

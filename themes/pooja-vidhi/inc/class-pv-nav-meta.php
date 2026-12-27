<?php
/**
 * Extra fields on every menu item (Appearance > Menus), stored as core post meta:
 * icon, badge, short description and the mega-menu options.
 *
 * Requires WordPress 5.4+ (`wp_nav_menu_item_custom_fields`).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Nav_Meta
 */
class PV_Nav_Meta {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_nav_menu_item_custom_fields', array( __CLASS__, 'render' ), 10, 2 );
		add_action( 'wp_update_nav_menu_item', array( __CLASS__, 'save' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	/**
	 * Field definitions (meta key => definition).
	 *
	 * @return array[]
	 */
	public static function fields() {
		$fields = array(
			array( 'id' => 'pv_menu_icon', 'type' => 'select', 'label' => __( 'Icon', 'pooja-vidhi' ), 'options' => pv_icon_choices() ),
			array( 'id' => 'pv_menu_badge', 'type' => 'text', 'label' => __( 'Badge (e.g. New)', 'pooja-vidhi' ), 'maxlength' => 12 ),
			array( 'id' => 'pv_menu_desc', 'type' => 'text', 'label' => __( 'Short description', 'pooja-vidhi' ), 'maxlength' => 80 ),
			array( 'id' => 'pv_mega_enable', 'type' => 'toggle', 'label' => __( 'Enable mega menu (top-level items only)', 'pooja-vidhi' ) ),
			array(
				'id'      => 'pv_mega_columns',
				'type'    => 'select',
				'label'   => __( 'Mega menu columns', 'pooja-vidhi' ),
				'options' => array(
					'2' => __( '2 columns', 'pooja-vidhi' ),
					'3' => __( '3 columns', 'pooja-vidhi' ),
					'4' => __( '4 columns', 'pooja-vidhi' ),
				),
				'default' => '4',
			),
			array(
				'id'      => 'pv_mega_width',
				'type'    => 'select',
				'label'   => __( 'Mega menu width', 'pooja-vidhi' ),
				'options' => array(
					'container' => __( 'Site container', 'pooja-vidhi' ),
					'full'      => __( 'Full screen', 'pooja-vidhi' ),
				),
				'default' => 'container',
			),
			array( 'id' => 'pv_mega_featured_show', 'type' => 'toggle', 'label' => __( 'Show featured card in mega menu', 'pooja-vidhi' ) ),
			array( 'id' => 'pv_mega_featured_image', 'type' => 'attachment', 'label' => __( 'Featured image', 'pooja-vidhi' ) ),
			array( 'id' => 'pv_mega_featured_title', 'type' => 'text', 'label' => __( 'Featured title', 'pooja-vidhi' ), 'maxlength' => 80 ),
			array( 'id' => 'pv_mega_featured_text', 'type' => 'textarea', 'rows' => 2, 'label' => __( 'Featured text', 'pooja-vidhi' ) ),
			array( 'id' => 'pv_mega_featured_link_text', 'type' => 'text', 'label' => __( 'Featured button text', 'pooja-vidhi' ), 'maxlength' => 40 ),
			array( 'id' => 'pv_mega_featured_url', 'type' => 'url', 'label' => __( 'Featured button URL', 'pooja-vidhi' ) ),
		);
		return apply_filters( 'pv_nav_fields', $fields );
	}

	/**
	 * Render the fields for one menu item.
	 *
	 * @param int      $item_id Menu item ID.
	 * @param WP_Post  $item    Menu item.
	 * @return void
	 */
	public static function render( $item_id, $item ) {
		$item_id = (int) $item_id;
		echo '<div class="pv-nav-fields description-wide"><p class="pv-nav-fields__title"><strong>' . esc_html__( 'Pooja Vidhi options', 'pooja-vidhi' ) . '</strong></p>';
		foreach ( self::fields() as $field ) {
			$field = PV_Fields::normalize( $field );
			$value = metadata_exists( 'post', $item_id, $field['id'] ) ? get_post_meta( $item_id, $field['id'], true ) : $field['default'];
			PV_Fields::render( $field, $value, 'pv_menu[' . $item_id . '][' . $field['id'] . ']' );
		}
		echo '</div>';
	}

	/**
	 * Save the fields. WordPress already verified its own nonce
	 * (update-nav-menu-nonce) before firing this hook; we re-check it
	 * together with the capability for defence in depth.
	 *
	 * @param int $menu_id         Menu ID.
	 * @param int $menu_item_db_id Menu item ID.
	 * @return void
	 */
	public static function save( $menu_id, $menu_item_db_id ) {
		$nonce = isset( $_POST['update-nav-menu-nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['update-nav-menu-nonce'] ) ) : '';
		if ( ! $nonce || ! wp_verify_nonce( $nonce, 'update-nav_menu' ) || ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		$menu_item_db_id = (int) $menu_item_db_id;
		if ( ! isset( $_POST['pv_menu'][ $menu_item_db_id ] ) || ! is_array( $_POST['pv_menu'][ $menu_item_db_id ] ) ) {
			return;
		}
		$input = wp_unslash( $_POST['pv_menu'][ $menu_item_db_id ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.

		foreach ( self::fields() as $field ) {
			$field = PV_Fields::normalize( $field );
			if ( ! array_key_exists( $field['id'], $input ) ) {
				continue;
			}
			$value = PV_Fields::sanitize( $input[ $field['id'] ], $field );
			if ( 'toggle' === $field['type'] ) {
				update_post_meta( $menu_item_db_id, $field['id'], $value ? '1' : '0' );
			} elseif ( '' === $value || 0 === $value ) {
				delete_post_meta( $menu_item_db_id, $field['id'] );
			} else {
				update_post_meta( $menu_item_db_id, $field['id'], $value );
			}
		}
	}

	/**
	 * Admin assets for the Menus screen (media picker for the featured image).
	 *
	 * @param string $hook Admin page hook.
	 * @return void
	 */
	public static function assets( $hook ) {
		if ( 'nav-menus.php' !== $hook ) {
			return;
		}
		PV_Admin::enqueue_field_assets();
	}
}

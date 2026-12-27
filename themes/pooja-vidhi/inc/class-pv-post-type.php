<?php
/**
 * The single custom post type of the theme (Vidhi) and its taxonomies.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Post_Type
 *
 * Registers the Vidhi post type (`pooja_vidhi`), its taxonomies (deity, pooja type
 * and the site's own category / tag taxonomies), the term icon field and the admin
 * list-table columns.
 */
class PV_Post_Type {

	const POST_TYPE = 'pooja_vidhi';
	const TAX_DEITY = 'deity';
	const TAX_TYPE  = 'pooja_type';

	/**
	 * Hook registration, the term icon field and the admin list-table tweaks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'init', array( __CLASS__, 'register_term_meta' ) );

		// Term icon field.
		add_action( self::TAX_TYPE . '_add_form_fields', array( __CLASS__, 'term_icon_add_field' ) );
		add_action( self::TAX_TYPE . '_edit_form_fields', array( __CLASS__, 'term_icon_edit_field' ) );
		add_action( 'created_' . self::TAX_TYPE, array( __CLASS__, 'save_term_icon' ) );
		add_action( 'edited_' . self::TAX_TYPE, array( __CLASS__, 'save_term_icon' ) );

		// Admin list table.
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_filter( 'manage_edit-' . self::POST_TYPE . '_sortable_columns', array( __CLASS__, 'sortable_columns' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'sort_by_date' ) );
	}

	/**
	 * Register the Vidhi post type and its taxonomies.
	 *
	 * @return void
	 */
	public static function register() {
		$labels = array(
			'name'               => __( 'Vidhi', 'pooja-vidhi' ),
			'singular_name'      => __( 'Vidhi', 'pooja-vidhi' ),
			'menu_name'          => __( 'Vidhi', 'pooja-vidhi' ),
			'add_new'            => __( 'Add New', 'pooja-vidhi' ),
			'add_new_item'       => __( 'Add New Vidhi', 'pooja-vidhi' ),
			'edit_item'          => __( 'Edit Vidhi', 'pooja-vidhi' ),
			'new_item'           => __( 'New Vidhi', 'pooja-vidhi' ),
			'view_item'          => __( 'View Vidhi', 'pooja-vidhi' ),
			'all_items'          => __( 'All Vidhi', 'pooja-vidhi' ),
			'search_items'       => __( 'Search Vidhi', 'pooja-vidhi' ),
			'not_found'          => __( 'No pooja vidhi found.', 'pooja-vidhi' ),
			'not_found_in_trash' => __( 'No pooja vidhi found in Trash.', 'pooja-vidhi' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'has_archive'        => 'pooja-vidhi',
			'hierarchical'       => false,
			'capability_type'    => 'post',
			'menu_icon'          => 'dashicons-superhero',
			'menu_position'      => 50,
			'rewrite'            => array(
				'slug'       => 'pooja-vidhi',
				'with_front' => false,
			),
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes' ),
		);

		register_post_type( self::POST_TYPE, apply_filters( 'pv_post_type_args', $args ) );

		// Deity taxonomy.
		register_taxonomy(
			self::TAX_DEITY,
			self::POST_TYPE,
			apply_filters(
				'pv_detail_taxonomy_args',
				array(
					'labels'            => array(
						'name'          => __( 'Deity', 'pooja-vidhi' ),
						'singular_name' => __( 'Deity', 'pooja-vidhi' ),
					),
					'hierarchical'      => true,
					'public'            => true,
					'show_in_rest'      => true,
					'show_admin_column' => true,
					'rewrite'           => array( 'slug' => 'deity', 'with_front' => false ),
				)
			)
		);

		// Pooja Type taxonomy.
		register_taxonomy(
			self::TAX_TYPE,
			self::POST_TYPE,
			apply_filters(
				'pv_type_taxonomy_args',
				array(
					'labels'            => array(
						'name'          => __( 'Pooja Type', 'pooja-vidhi' ),
						'singular_name' => __( 'Pooja Type', 'pooja-vidhi' ),
					),
					'hierarchical'      => true,
					'public'            => true,
					'show_in_rest'      => true,
					'show_admin_column' => true,
					'rewrite'           => array( 'slug' => 'pooja-type', 'with_front' => false ),
				)
			)
		);
	}

	/**
	 * Register the `pv_icon` term meta (icon shown on the home category cards).
	 *
	 * @return void
	 */
	public static function register_term_meta() {
		register_term_meta(
			self::TAX_TYPE,
			'pv_icon',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => array( __CLASS__, 'sanitize_icon' ),
				'auth_callback'     => static function () {
					return current_user_can( 'manage_categories' );
				},
			)
		);
	}

	/**
	 * Sanitise an icon key: only `om` or a key known to pv_icon_paths() is kept.
	 *
	 * @param mixed $value Raw value.
	 * @return string Valid icon key or an empty string.
	 */
	public static function sanitize_icon( $value ) {
		$value = sanitize_key( (string) $value );
		return ( 'om' === $value || isset( pv_icon_paths()[ $value ] ) ) ? $value : '';
	}

	/**
	 * Markup of the icon <select> used on the term screens.
	 *
	 * @param string $current Currently selected icon key.
	 * @return string HTML (escaped).
	 */
	private static function icon_select( $current ) {
		$html = '<select name="pv_icon" id="pv_icon">';
		foreach ( pv_icon_choices() as $value => $label ) {
			$html .= '<option value="' . esc_attr( $value ) . '"' . selected( $current, $value, false ) . '>' . esc_html( $label ) . '</option>';
		}
		return $html . '</select>';
	}

	/**
	 * Icon field on the "Add new pooja type" form.
	 *
	 * @return void
	 */
	public static function term_icon_add_field() {
		wp_nonce_field( 'pv_term_icon', 'pv_term_icon_nonce' );
		echo '<div class="form-field"><label for="pv_icon">' . esc_html__( 'Icon', 'pooja-vidhi' ) . '</label>' . self::icon_select( '' ) . '<p>' . esc_html__( 'Shown on the home page category cards.', 'pooja-vidhi' ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/**
	 * Icon field on the "Edit pooja type" form.
	 *
	 * @param WP_Term $term Term being edited.
	 * @return void
	 */
	public static function term_icon_edit_field( $term ) {
		wp_nonce_field( 'pv_term_icon', 'pv_term_icon_nonce' );
		echo '<tr class="form-field"><th scope="row"><label for="pv_icon">' . esc_html__( 'Icon', 'pooja-vidhi' ) . '</label></th><td>' . self::icon_select( (string) get_term_meta( $term->term_id, 'pv_icon', true ) ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/**
	 * Save the icon when a pooja type is created or edited (nonce + capability checked).
	 *
	 * @param int $term_id Term ID.
	 * @return void
	 */
	public static function save_term_icon( $term_id ) {
		if ( ! isset( $_POST['pv_term_icon_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['pv_term_icon_nonce'] ) ), 'pv_term_icon' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_categories' ) ) {
			return;
		}
		$icon = isset( $_POST['pv_icon'] ) ? self::sanitize_icon( wp_unslash( $_POST['pv_icon'] ) ) : '';
		update_term_meta( $term_id, 'pv_icon', $icon );
	}

	/**
	 * Add Feature Image, Featured and Festival date columns to the vidhi list.
	 *
	 * @param array $columns Existing columns.
	 * @return array Columns with the new ones after the title.
	 */
	public static function admin_columns( $columns ) {
		$insert = array(
			'pv_image'    => esc_html__( 'Feature Image', 'pooja-vidhi' ),
			'pv_featured' => esc_html__( 'Featured', 'pooja-vidhi' ),
			'pv_date'     => esc_html__( 'Festival date', 'pooja-vidhi' ),
		);

		$position = array_search( 'title', array_keys( $columns ), true );

		if ( false === $position ) {
			return array_merge( $columns, $insert );
		}

		return array_slice( $columns, 0, $position + 1, true )
			+ $insert
			+ array_slice( $columns, $position + 1, null, true );
	}

	/**
	 * Make the Festival date column sortable.
	 *
	 * @param array $columns Sortable columns.
	 * @return array
	 */
	public static function sortable_columns( $columns ) {
		$columns['pv_date'] = 'pv_date';
		return $columns;
	}

	/**
	 * Sort the vidhi list by festival date when that column is clicked.
	 *
	 * @param WP_Query $query The admin list query.
	 * @return void
	 */
	public static function sort_by_date( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( self::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}
		if ( 'pv_date' === $query->get( 'orderby' ) ) {
			$query->set( 'meta_key', '_pv_festival_date' );
			$query->set( 'orderby', 'meta_value' ); // 'meta_value_num' if stored as a timestamp.
		}
	}

	/**
	 * Output one cell of the custom list-table columns.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Vidhi ID.
	 * @return void
	 */
	public static function admin_column_content( $column, $post_id ) {
		switch ( $column ) {

			case 'pv_image':
				if ( has_post_thumbnail( $post_id ) ) {
					echo get_the_post_thumbnail(
						$post_id,
						array( 60, 60 ),
						array( 'style' => 'width:60px;height:60px;object-fit:cover;border-radius:4px;' )
					); // phpcs:ignore WordPress.Security.EscapeOutput
				} else {
					echo '&mdash;';
				}
				break;

			case 'pv_featured':
				$is_featured = (bool) get_post_meta( $post_id, '_pv_featured', true );
				if ( $is_featured ) {
					printf(
						'<span class="dashicons dashicons-star-filled" aria-label="%1$s" title="%1$s"></span>',
						esc_attr__( 'Featured', 'pooja-vidhi' )
					);
				} else {
					echo '&mdash;';
				}
				break;

			case 'pv_date':
				$date = pv_format_date( (string) get_post_meta( $post_id, '_pv_festival_date', true ) );
				echo $date ? esc_html( $date ) : '&mdash;';
				break;
		}
	}
}

// Boot the class (safe: init() only registers hooks; if functions.php already calls it, remove this line).
PV_Post_Type::init();

// Flush rewrite rules once on theme activation so the new taxonomy slugs resolve.
add_action( 'after_switch_theme', static function () {
	PV_Post_Type::register();
	flush_rewrite_rules();
} );
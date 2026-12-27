<?php
/**
 * Pooja vidhi list table: a Badges column and a "filter by badge" dropdown.
 *
 * Badges are stored as an array in the `_pv_badge` meta, so the filter matches the
 * quoted value inside the serialised array.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Vidhi_Admin
 */
class PV_Vidhi_Admin {

	/** Query argument used by the filter dropdown. */
	const QUERY_ARG = 'pv_badge';

	/**
	 * Hook the list-table additions.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'manage_' . PV_Post_Type::POST_TYPE . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . PV_Post_Type::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'column_content' ), 10, 2 );
		add_action( 'restrict_manage_posts', array( __CLASS__, 'filter_dropdown' ) );
		add_action( 'pre_get_posts', array( __CLASS__, 'apply_filter' ) );
	}

	/**
	 * Add the Badges column after the title.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public static function columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['pv_badges'] = __( 'Badges', 'pooja-vidhi' );
			}
		}
		return $new;
	}

	/**
	 * Output the badges cell.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Vidhi ID.
	 * @return void
	 */
	public static function column_content( $column, $post_id ) {
		if ( 'pv_badges' !== $column ) {
			return;
		}
		$labels = wp_list_pluck( pv_badges( (int) $post_id ), 'label' );
		echo $labels ? esc_html( implode( ', ', $labels ) ) : '&ndash;';
	}

	/**
	 * "All badges" dropdown above the vidhi list.
	 *
	 * @param string $post_type Current list post type.
	 * @return void
	 */
	public static function filter_dropdown( $post_type ) {
		if ( PV_Post_Type::POST_TYPE !== $post_type ) {
			return;
		}
		$current = isset( $_GET[ self::QUERY_ARG ] ) ? sanitize_text_field( wp_unslash( $_GET[ self::QUERY_ARG ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		echo '<select name="' . esc_attr( self::QUERY_ARG ) . '"><option value="">' . esc_html__( 'All badges', 'pooja-vidhi' ) . '</option>';
		foreach ( PV_Meta::badge_options() as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '"' . selected( $current, $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select>';
	}

	/**
	 * Apply the selected badge to the admin list query.
	 *
	 * @param WP_Query $query The query.
	 * @return void
	 */
	public static function apply_filter( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || PV_Post_Type::POST_TYPE !== $query->get( 'post_type' ) ) {
			return;
		}
		$badge = isset( $_GET[ self::QUERY_ARG ] ) ? sanitize_key( wp_unslash( $_GET[ self::QUERY_ARG ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( '' === $badge ) {
			return;
		}
		$meta_query   = (array) $query->get( 'meta_query' );
		$meta_query[] = array(
			'key'     => PV_Meta::VIDHI_PREFIX . 'badge',
			'value'   => '"' . $badge . '"',
			'compare' => 'LIKE',
		);
		$query->set( 'meta_query', $meta_query );
	}
}

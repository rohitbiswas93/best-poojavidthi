<?php
/**
 * Search + archive behaviour for the single post type.
 *
 *  - Front-end search only returns Pooja Vidhis.
 *  - The search also looks inside the meta fields (samagri, mantras, aarti,
 *    katha...). The SQL is built with $wpdb->prepare() and esc_like().
 *  - Archive page size.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Search
 */
class PV_Search {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'pre_get_posts', array( __CLASS__, 'adjust_query' ) );
		add_filter( 'posts_search', array( __CLASS__, 'search_meta' ), 10, 2 );
	}

	/**
	 * Adjust the main front-end queries.
	 *
	 * @param WP_Query $query Query.
	 * @return void
	 */
	public static function adjust_query( $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( $query->is_search() ) {
			$query->set( 'post_type', PV_Post_Type::POST_TYPE );
		}
		// Filtered archives (?deity=durga&pooja_type=daily-pooja) always list vidhis.
		if ( $query->get( PV_Post_Type::TAX_DEITY ) || $query->get( PV_Post_Type::TAX_TYPE ) ) {
			$query->set( 'post_type', PV_Post_Type::POST_TYPE );
		}
		if ( $query->is_post_type_archive( PV_Post_Type::POST_TYPE ) || $query->is_tax( array( PV_Post_Type::TAX_DEITY, PV_Post_Type::TAX_TYPE ) ) || $query->is_search() ) {
			$posts_per_page = get_option( 'posts_per_page' );
			$query->set( 'posts_per_page', (int) apply_filters( 'pv_archive_per_page', $posts_per_page ) );
		}
	}

	/**
	 * Meta keys that are searched.
	 *
	 * @return string[]
	 */
	private static function meta_keys() {
		return apply_filters(
			'pv_search_meta_keys',
			array( '_pv_subtitle', '_pv_samagri', '_pv_benefits', '_pv_aarti', '_pv_katha', '_pv_prayer', '_pv_mantras', '_pv_steps', '_pv_faqs' )
		);
	}

	/**
	 * Replace the default search clause with one that includes meta values.
	 *
	 * @param string   $search Default clause.
	 * @param WP_Query $query  Query.
	 * @return string
	 */
	public static function search_meta( $search, $query ) {
		global $wpdb;
		if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
			return $search;
		}
		$terms = (array) $query->get( 'search_terms' );
		if ( ! $terms ) {
			return $search;
		}
		$keys         = self::meta_keys();
		$placeholders = implode( ',', array_fill( 0, count( $keys ), '%s' ) );
		$clauses      = array();

		foreach ( $terms as $term ) {
			$term = ltrim( (string) $term, '-' );
			if ( '' === $term ) {
				continue;
			}
			$like = '%' . $wpdb->esc_like( $term ) . '%';
			$args = array_merge( array( $like, $like, $like ), $keys, array( $like ) );

			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- table names are core properties; placeholders are generated above.
			$clauses[] = $wpdb->prepare(
				"({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_excerpt LIKE %s OR {$wpdb->posts}.post_content LIKE %s OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} pvm WHERE pvm.post_id = {$wpdb->posts}.ID AND pvm.meta_key IN ($placeholders) AND pvm.meta_value LIKE %s))", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$args
			);
		}
		return $clauses ? ' AND (' . implode( ' AND ', $clauses ) . ') ' : $search;
	}
}

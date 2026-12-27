<?php
/**
 * Temple custom post type, its taxonomies and its admin-managed fields.
 *
 * A temple is a full guide: overview, history, darshan & aarti schedule, how to
 * reach, photo gallery, poojas offered and FAQs. All of it is edited in the
 * "Temple Details" box (tabs) on the temple edit screen, using the same field
 * engine (PV_Fields) as the rest of the theme.
 *
 * Public URLs:
 *  - Listing        the page that uses the "Temples" page template (e.g. /temples/)
 *  - Single temple  /temple/{slug}/      (single-pv_temple.php)
 *  - Temple type    /temple-type/{slug}/ (taxonomy archive)
 *  - Temple state   /temple-state/{slug}/
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Temples
 *
 * Registers the `pv_temple` post type and the `temple_type` / `temple_state`
 * taxonomies, exposes the field definitions and provides data helpers.
 */
class PV_Temples {

	/** Post type slug. */
	const POST_TYPE = 'pv_temple';

	/** Hierarchical taxonomy: Jyotirlinga, Char Dham, Shakti Peeth... */
	const TAX_TYPE = 'temple_type';

	/** Flat taxonomy kept in sync with the "State" field. */
	const TAX_STATE = 'temple_state';

	/** Post meta prefix of every temple field. */
	const PREFIX = '_pv_t_';

	/**
	 * Hook the post type into WordPress.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'sync_state_term' ), 20 );
		add_action( 'pre_get_posts', array( __CLASS__, 'tune_archive_query' ) );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
	}

	/**
	 * Register the post type and both taxonomies.
	 *
	 * @return void
	 */
	public static function register() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'             => array(
					'name'               => __( 'Temples', 'pooja-vidhi' ),
					'singular_name'      => __( 'Temple', 'pooja-vidhi' ),
					'menu_name'          => __( 'Temples', 'pooja-vidhi' ),
					'add_new'            => __( 'Add New', 'pooja-vidhi' ),
					'add_new_item'       => __( 'Add New Temple', 'pooja-vidhi' ),
					'edit_item'          => __( 'Edit Temple', 'pooja-vidhi' ),
					'new_item'           => __( 'New Temple', 'pooja-vidhi' ),
					'view_item'          => __( 'View Temple', 'pooja-vidhi' ),
					'all_items'          => __( 'All Temples', 'pooja-vidhi' ),
					'search_items'       => __( 'Search Temples', 'pooja-vidhi' ),
					'not_found'          => __( 'No temples found.', 'pooja-vidhi' ),
					'not_found_in_trash' => __( 'No temples found in Trash.', 'pooja-vidhi' ),
				),
				'public'             => true,
				'show_in_rest'       => true,
				'has_archive'        => false, // The "Temples" page (page template) is the listing.
				'menu_icon'          => 'dashicons-location-alt',
				'menu_position'      => 51,
				'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				'rewrite'            => array(
					'slug'       => 'temple',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			self::TAX_TYPE,
			self::POST_TYPE,
			array(
				'labels'            => array(
					'name'          => __( 'Temple Types', 'pooja-vidhi' ),
					'singular_name' => __( 'Temple Type', 'pooja-vidhi' ),
					'menu_name'     => __( 'Temple Types', 'pooja-vidhi' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'       => 'temple-type',
					'with_front' => false,
				),
			)
		);

		register_taxonomy(
			self::TAX_STATE,
			self::POST_TYPE,
			array(
				'labels'            => array(
					'name'          => __( 'Temple States', 'pooja-vidhi' ),
					'singular_name' => __( 'Temple State', 'pooja-vidhi' ),
					'menu_name'     => __( 'States', 'pooja-vidhi' ),
				),
				'hierarchical'      => false,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'       => 'temple-state',
					'with_front' => false,
				),
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * Admin meta box definition
	 * ------------------------------------------------------------------ */

	/**
	 * The meta box definition consumed by PV_Meta (render, save, REST meta).
	 *
	 * @return array[] Box id => box definition.
	 */
	public static function boxes() {
		return array(
			'temple' => array(
				'title'  => __( 'Temple Details', 'pooja-vidhi' ),
				'screen' => self::POST_TYPE,
				'prefix' => self::PREFIX,
				'tabs'   => self::tabs(),
				'fields' => self::fields(),
				'only'   => null,
			),
		);
	}

	/**
	 * Tabs of the temple box.
	 *
	 * @return array<string,string> Tab slug => label.
	 */
	public static function tabs() {
		return array(
			'overview' => __( 'Overview', 'pooja-vidhi' ),
			'story'    => __( 'History & significance', 'pooja-vidhi' ),
			'visit'    => __( 'Darshan & visit', 'pooja-vidhi' ),
			'reach'    => __( 'How to reach', 'pooja-vidhi' ),
			'media'    => __( 'Gallery & poojas', 'pooja-vidhi' ),
			'faq'      => __( 'FAQs', 'pooja-vidhi' ),
		);
	}

	/**
	 * Field definitions of the temple box.
	 *
	 * @return array[] Field definitions (id, type, label, tab...).
	 */
	public static function fields() {
		static $fields = null;
		if ( null !== $fields ) {
			return $fields;
		}

		$f = static function ( $id, $type, $label, $tab, array $extra = array() ) {
			return array_merge(
				array(
					'id'    => $id,
					'type'  => $type,
					'label' => $label,
					'tab'   => $tab,
				),
				$extra
			);
		};

		$fields = array(
			// Overview.
			$f( 'tagline', 'text', __( 'Tagline', 'pooja-vidhi' ), 'overview', array( 'maxlength' => 140, 'placeholder' => __( 'e.g. The abode of Lord Vishwanath on the banks of the Ganga', 'pooja-vidhi' ) ) ),
			$f( 'deity', 'text', __( 'Main deity', 'pooja-vidhi' ), 'overview', array( 'maxlength' => 80 ) ),
			$f( 'city', 'text', __( 'City / place', 'pooja-vidhi' ), 'overview', array( 'maxlength' => 80 ) ),
			$f( 'state', 'text', __( 'State', 'pooja-vidhi' ), 'overview', array( 'maxlength' => 60, 'desc' => __( 'Also creates the matching "State" filter automatically.', 'pooja-vidhi' ) ) ),
			$f( 'country', 'text', __( 'Country', 'pooja-vidhi' ), 'overview', array( 'maxlength' => 60, 'default' => 'India' ) ),
			$f( 'era', 'text', __( 'Built / era', 'pooja-vidhi' ), 'overview', array( 'maxlength' => 80, 'placeholder' => __( 'e.g. Rebuilt in 1780 CE', 'pooja-vidhi' ) ) ),
			$f( 'architecture', 'text', __( 'Architecture style', 'pooja-vidhi' ), 'overview', array( 'maxlength' => 120, 'placeholder' => __( 'e.g. Nagara, Dravidian, Kalinga', 'pooja-vidhi' ) ) ),
			$f( 'highlights', 'textarea', __( 'Highlights (one per line)', 'pooja-vidhi' ), 'overview', array( 'rows' => 4 ) ),
			$f( 'featured', 'toggle', __( 'Featured temple', 'pooja-vidhi' ), 'overview', array( 'default' => 0 ) ),

			// History.
			$f( 'history', 'html', __( 'History', 'pooja-vidhi' ), 'story', array( 'rows' => 8 ) ),
			$f( 'significance', 'html', __( 'Religious significance', 'pooja-vidhi' ), 'story', array( 'rows' => 6 ) ),
			$f( 'legend', 'html', __( 'Legend / sthala purana', 'pooja-vidhi' ), 'story', array( 'rows' => 6 ) ),

			// Visit.
			$f( 'timings', 'text', __( 'Darshan timings (summary)', 'pooja-vidhi' ), 'visit', array( 'maxlength' => 160 ) ),
			$f(
				'schedule',
				'repeater',
				__( 'Daily aarti & ritual schedule', 'pooja-vidhi' ),
				'visit',
				array(
					'max'       => 20,
					'add_label' => __( 'Add ritual', 'pooja-vidhi' ),
					'fields'    => array(
						$f( 'time', 'text', __( 'Time', 'pooja-vidhi' ), '', array( 'maxlength' => 30 ) ),
						$f( 'name', 'text', __( 'Ritual / aarti', 'pooja-vidhi' ), '', array( 'maxlength' => 80 ) ),
						$f( 'note', 'text', __( 'Note', 'pooja-vidhi' ), '', array( 'maxlength' => 120 ) ),
					),
				)
			),
			$f( 'best_time', 'text', __( 'Best time to visit', 'pooja-vidhi' ), 'visit', array( 'maxlength' => 160 ) ),
			$f( 'time_needed', 'text', __( 'Time needed', 'pooja-vidhi' ), 'visit', array( 'maxlength' => 60, 'placeholder' => __( '2 to 3 hours', 'pooja-vidhi' ) ) ),
			$f( 'festivals', 'textarea', __( 'Major festivals (one per line)', 'pooja-vidhi' ), 'visit', array( 'rows' => 4 ) ),
			$f( 'entry_fee', 'text', __( 'Entry / darshan fee', 'pooja-vidhi' ), 'visit', array( 'maxlength' => 120 ) ),
			$f( 'dress_code', 'text', __( 'Dress code', 'pooja-vidhi' ), 'visit', array( 'maxlength' => 160 ) ),
			$f( 'photography', 'text', __( 'Photography / phones', 'pooja-vidhi' ), 'visit', array( 'maxlength' => 160 ) ),
			$f( 'facilities', 'textarea', __( 'Facilities (one per line)', 'pooja-vidhi' ), 'visit', array( 'rows' => 4 ) ),

			// Reach.
			$f( 'address', 'textarea', __( 'Address', 'pooja-vidhi' ), 'reach', array( 'rows' => 2 ) ),
			$f( 'latitude', 'number', __( 'Latitude', 'pooja-vidhi' ), 'reach', array( 'min' => -90, 'max' => 90, 'step' => 'any' ) ),
			$f( 'longitude', 'number', __( 'Longitude', 'pooja-vidhi' ), 'reach', array( 'min' => -180, 'max' => 180, 'step' => 'any' ) ),
			$f( 'map_url', 'url', __( 'Map link', 'pooja-vidhi' ), 'reach' ),
			$f( 'website', 'url', __( 'Official website', 'pooja-vidhi' ), 'reach' ),
			$f( 'phone', 'text', __( 'Phone', 'pooja-vidhi' ), 'reach', array( 'maxlength' => 40 ) ),
			$f( 'by_air', 'textarea', __( 'By air', 'pooja-vidhi' ), 'reach', array( 'rows' => 2 ) ),
			$f( 'by_rail', 'textarea', __( 'By rail', 'pooja-vidhi' ), 'reach', array( 'rows' => 2 ) ),
			$f( 'by_road', 'textarea', __( 'By road', 'pooja-vidhi' ), 'reach', array( 'rows' => 2 ) ),
			$f(
				'nearby',
				'repeater',
				__( 'Nearby places', 'pooja-vidhi' ),
				'reach',
				array(
					'max'       => 10,
					'add_label' => __( 'Add place', 'pooja-vidhi' ),
					'fields'    => array(
						$f( 'name', 'text', __( 'Place', 'pooja-vidhi' ), '', array( 'maxlength' => 80 ) ),
						$f( 'distance', 'text', __( 'Distance', 'pooja-vidhi' ), '', array( 'maxlength' => 30 ) ),
						$f( 'text', 'text', __( 'Note', 'pooja-vidhi' ), '', array( 'maxlength' => 160 ) ),
					),
				)
			),

			// Media + poojas.
			$f(
				'gallery',
				'repeater',
				__( 'Photo gallery', 'pooja-vidhi' ),
				'media',
				array(
					'max'       => 24,
					'add_label' => __( 'Add photo', 'pooja-vidhi' ),
					'fields'    => array(
						$f( 'image', 'attachment', __( 'Photo', 'pooja-vidhi' ), '' ),
						$f( 'caption', 'text', __( 'Caption', 'pooja-vidhi' ), '', array( 'maxlength' => 120 ) ),
					),
				)
			),
			$f( 'video_url', 'url', __( 'Video link (YouTube / Vimeo)', 'pooja-vidhi' ), 'media' ),
			$f(
				'poojas',
				'repeater',
				__( 'Poojas & sevas offered', 'pooja-vidhi' ),
				'media',
				array(
					'max'       => 20,
					'add_label' => __( 'Add pooja', 'pooja-vidhi' ),
					'fields'    => array(
						$f( 'name', 'text', __( 'Pooja / seva', 'pooja-vidhi' ), '', array( 'maxlength' => 80 ) ),
						$f( 'price', 'text', __( 'Offering (indicative)', 'pooja-vidhi' ), '', array( 'maxlength' => 40 ) ),
						$f( 'text', 'textarea', __( 'Description', 'pooja-vidhi' ), '', array( 'rows' => 2 ) ),
					),
				)
			),

			// FAQ.
			$f(
				'faqs',
				'repeater',
				__( 'Frequently asked questions', 'pooja-vidhi' ),
				'faq',
				array(
					'max'       => 20,
					'add_label' => __( 'Add question', 'pooja-vidhi' ),
					'fields'    => array(
						$f( 'question', 'text', __( 'Question', 'pooja-vidhi' ), '', array( 'maxlength' => 200 ) ),
						$f( 'answer', 'textarea', __( 'Answer', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
					),
				)
			),
		);

		/**
		 * Filter the temple meta fields (child themes can add more).
		 *
		 * @param array[] $fields Field definitions.
		 */
		$fields = (array) apply_filters( 'pv_temple_fields', $fields );
		return $fields;
	}

	/* ---------------------------------------------------------------------
	 * Data helpers
	 * ------------------------------------------------------------------ */

	/**
	 * All temple fields of a post, keyed by field id.
	 *
	 * Repeaters are always arrays, everything else is a string (numbers too).
	 *
	 * @param int $post_id Temple post ID (default: current post).
	 * @return array<string,mixed>
	 */
	public static function data( $post_id = 0 ) {
		static $cache = array();
		$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
		if ( isset( $cache[ $post_id ] ) ) {
			return $cache[ $post_id ];
		}
		$data = array();
		foreach ( self::fields() as $field ) {
			$id    = $field['id'];
			$value = get_post_meta( $post_id, self::PREFIX . $id, true );
			if ( 'repeater' === $field['type'] ) {
				$data[ $id ] = is_array( $value ) ? array_values( array_filter( $value, 'is_array' ) ) : array();
			} else {
				$data[ $id ] = is_scalar( $value ) ? (string) $value : '';
			}
		}
		if ( '' === $data['country'] && ! metadata_exists( 'post', $post_id, self::PREFIX . 'country' ) ) {
			$data['country'] = 'India';
		}
		$cache[ $post_id ] = $data;
		return $data;
	}

	/**
	 * Distinct, non-empty values of a text field across published temples.
	 * Used to build filter buttons (states, deities).
	 *
	 * @param string $field Field id without prefix (state, deity, city).
	 * @return string[] Sorted unique values.
	 */
	public static function distinct( $field ) {
		global $wpdb;
		$key = self::PREFIX . sanitize_key( $field );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$rows = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT DISTINCT pm.meta_value FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = %s AND pm.meta_value <> '' AND p.post_type = %s AND p.post_status = 'publish' ORDER BY pm.meta_value ASC",
				$key,
				self::POST_TYPE
			)
		);
		return array_values( array_unique( array_map( 'strval', (array) $rows ) ) );
	}

	/**
	 * Temples query helper.
	 *
	 * @param array $args Extra WP_Query arguments.
	 * @return WP_Query
	 */
	public static function query( array $args = array() ) {
		return new WP_Query(
			wp_parse_args(
				$args,
				array(
					'post_type'      => self::POST_TYPE,
					'post_status'    => 'publish',
					'posts_per_page' => 48,
					'orderby'        => array(
						'menu_order' => 'ASC',
						'title'      => 'ASC',
					),
					'no_found_rows'  => true,
				)
			)
		);
	}

	/**
	 * Keep the "State" taxonomy in sync with the State field when a temple is saved.
	 *
	 * @param int $post_id Temple ID.
	 * @return void
	 */
	public static function sync_state_term( $post_id ) {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		$state = (string) get_post_meta( $post_id, self::PREFIX . 'state', true );
		wp_set_object_terms( $post_id, '' !== $state ? array( $state ) : array(), self::TAX_STATE );
	}

	/**
	 * Show every temple (alphabetical) on its archive and taxonomy pages.
	 *
	 * @param WP_Query $query The query.
	 * @return void
	 */
	public static function tune_archive_query( $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( $query->is_post_type_archive( self::POST_TYPE ) || $query->is_tax( array( self::TAX_TYPE, self::TAX_STATE ) ) ) {
			$query->set( 'posts_per_page', 60 );
			$query->set( 'orderby', 'title' );
			$query->set( 'order', 'ASC' );
		}
	}

	/* ---------------------------------------------------------------------
	 * Admin list table
	 * ------------------------------------------------------------------ */

	/**
	 * Add Deity / Location / Featured columns to the temples list.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public static function admin_columns( $columns ) {
		$new = array();
		foreach ( $columns as $key => $label ) {
			$new[ $key ] = $label;
			if ( 'title' === $key ) {
				$new['pv_deity']    = __( 'Deity', 'pooja-vidhi' );
				$new['pv_location'] = __( 'Location', 'pooja-vidhi' );
				$new['pv_featured'] = __( 'Featured', 'pooja-vidhi' );
			}
		}
		return $new;
	}

	/**
	 * Output a custom column cell.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Temple ID.
	 * @return void
	 */
	public static function admin_column_content( $column, $post_id ) {
		$d = self::data( $post_id );
		if ( 'pv_deity' === $column ) {
			echo esc_html( $d['deity'] );
		} elseif ( 'pv_location' === $column ) {
			echo esc_html( implode( ', ', array_filter( array( $d['city'], $d['state'] ) ) ) );
		} elseif ( 'pv_featured' === $column ) {
			echo '1' === $d['featured'] ? '&#9733;' : '&ndash;';
		}
	}
}

if ( ! function_exists( 'pv_temple_data' ) ) :
	/**
	 * Template helper: all fields of a temple.
	 *
	 * @param int $post_id Temple ID (default: current post).
	 * @return array<string,mixed>
	 */
	function pv_temple_data( $post_id = 0 ) {
		return PV_Temples::data( $post_id );
	}
endif;

if ( ! function_exists( 'pv_temple_sections' ) ) :
	/**
	 * The content sections a temple has data for (slug => label).
	 * Drives the tab navigation on the single temple page.
	 *
	 * @param int $post_id Temple ID.
	 * @return array<string,string>
	 */
	function pv_temple_sections( $post_id = 0 ) {
		$post_id  = $post_id ? (int) $post_id : (int) get_the_ID();
		$d        = PV_Temples::data( $post_id );
		$sections = array();
		$has_text = static function ( $html ) {
			return '' !== trim( wp_strip_all_tags( (string) $html ) );
		};

		if ( $has_text( get_post_field( 'post_content', $post_id ) ) || $has_text( $d['history'] ) || $has_text( $d['significance'] ) || $has_text( $d['legend'] ) ) {
			$sections['about'] = __( 'About', 'pooja-vidhi' );
		}
		if ( $d['schedule'] || '' !== $d['timings'] ) {
			$sections['darshan'] = __( 'Darshan & Aarti', 'pooja-vidhi' );
		}
		if ( $d['poojas'] ) {
			$sections['poojas'] = __( 'Poojas', 'pooja-vidhi' );
		}
		if ( '' !== $d['by_air'] . $d['by_rail'] . $d['by_road'] || $d['nearby'] ) {
			$sections['reach'] = __( 'How to reach', 'pooja-vidhi' );
		}
		if ( $d['gallery'] ) {
			$sections['gallery'] = __( 'Gallery', 'pooja-vidhi' );
		}
		if ( $d['faqs'] ) {
			$sections['faqs'] = __( 'FAQs', 'pooja-vidhi' );
		}

		/**
		 * Filter the sections of a single temple.
		 *
		 * @param array $sections Slug => label.
		 * @param int   $post_id  Temple ID.
		 */
		return (array) apply_filters( 'pv_temple_sections', $sections, $post_id );
	}
endif;

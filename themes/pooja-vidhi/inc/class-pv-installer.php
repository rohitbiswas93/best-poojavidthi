<?php
/**
 * Demo content + required pages, created automatically when the theme is
 * activated (and re-runnable from Tools > Pooja Vidhi Setup).
 *
 * The installer is idempotent: every created item is tagged with meta
 * (`_pv_demo_key` / `_pv_page_key`) so running it twice never duplicates content.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Installer
 */
class PV_Installer {

	const OPTION_VERSION = 'pv_installed_version';
	const ACTION         = 'pv_install_demo';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'after_switch_theme', array( __CLASS__, 'on_activate' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_upgrade' ) );
		add_action( 'admin_notices', array( __CLASS__, 'upgrade_notice' ) );
		add_action( 'admin_post_' . self::ACTION, array( __CLASS__, 'handle_request' ) );
	}

	/**
	 * First activation only: install everything.
	 *
	 * @return void
	 */
	public static function on_activate() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( get_option( self::OPTION_VERSION ) !== PV_VERSION ) {
			// First activation, or a newer theme version: create whatever is missing (never overwrites).
			self::run();
		} else {
			flush_rewrite_rules( false );
		}
	}

	/**
	 * After a theme update (files replaced while the theme stays active) top up the demo
	 * content once: new pages, temples and images are added, nothing is overwritten.
	 * Only runs for administrators on sites where the theme was installed before.
	 *
	 * @return void
	 */
	public static function maybe_upgrade() {
		$installed = get_option( self::OPTION_VERSION );
		if ( ! $installed || PV_VERSION === $installed || ! current_user_can( 'manage_options' ) || wp_doing_ajax() ) {
			return;
		}
		self::run();
		set_transient( 'pv_upgraded_notice', PV_VERSION, MINUTE_IN_SECONDS * 10 );
	}

	/**
	 * One-time notice after an automatic upgrade.
	 *
	 * @return void
	 */
	public static function upgrade_notice() {
		$version = get_transient( 'pv_upgraded_notice' );
		if ( ! $version || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		delete_transient( 'pv_upgraded_notice' );
		printf(
			'<div class="notice notice-success is-dismissible"><p>%s</p></div>',
			esc_html(
				sprintf(
					/* translators: %s: theme version. */
					__( 'Pooja Vidhi was updated to %s: missing pages, temples and the Ekadashi guide were added. Nothing you edited was changed. See Pooja Vidhi > Theme Settings.', 'pooja-vidhi' ),
					$version
				)
			)
		);
	}

	/**
	 * Tools page button handler.
	 *
	 * @return void
	 */
	public static function handle_request() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'pooja-vidhi' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( self::ACTION );
		self::run();
		wp_safe_redirect( add_query_arg( array( 'page' => PV_Admin::PAGE_SLUG, 'pv_done' => 1 ), admin_url( 'tools.php' ) ) );
		exit;
	}

	/**
	 * Load a data file (child theme first).
	 *
	 * @param string $name File name inside inc/data/.
	 * @return array
	 */
	private static function data( $name ) {
		$file = locate_template( 'inc/data/' . $name );
		$data = $file ? include $file : array();
		return apply_filters( 'pv_demo_' . sanitize_key( basename( $name, '.php' ) ), is_array( $data ) ? $data : array() );
	}

	/**
	 * Install everything.
	 *
	 * @return void
	 */
	public static function run() {
		if ( ! post_type_exists( PV_Post_Type::POST_TYPE ) ) {
			PV_Post_Type::register();
		}
		if ( ! post_type_exists( PV_Temples::POST_TYPE ) ) {
			PV_Temples::register();
		}
		$demo = self::data( 'demo-content.php' );

		self::install_terms( isset( $demo['terms'] ) ? $demo['terms'] : array() );
		$defs  = isset( $demo['pages'] ) ? $demo['pages'] : array();
		$extra = self::data( 'demo-pages.php' );
		foreach ( $extra as $key => $def ) {
			// Template pages: keep the classic title/content of an existing key, add template + meta.
			$defs[ $key ] = isset( $defs[ $key ] ) ? array_merge( $defs[ $key ], $def ) : array_merge( array( 'content' => '' ), $def );
		}
		$pages = self::install_pages( $defs );
		self::install_vidhis( isset( $demo['vidhis'] ) ? $demo['vidhis'] : array() );
		self::upgrade_vidhi_meta();
		self::install_temples();
		self::migrate_legacy_temples( $pages );
		self::set_front_page( $pages );
		self::install_menus( $pages );
		self::add_explore_menu( $pages );
		self::set_contact_defaults();
		if ( self::set_permalinks() ) {
			// Rewrite rules of post types registered earlier in this request were skipped
			// while permalinks were "plain": register them again now.
			PV_Post_Type::register();
			PV_Temples::register();
		}

		PV_Contact::ensure_form();

		update_option( self::OPTION_VERSION, PV_VERSION, false );
		flush_rewrite_rules( false );
	}

	/**
	 * Create taxonomy terms.
	 *
	 * @param array $terms Taxonomy => term definitions.
	 * @return void
	 */
	private static function install_terms( array $terms ) {
		foreach ( $terms as $taxonomy => $items ) {
			if ( ! taxonomy_exists( $taxonomy ) ) {
				continue;
			}
			foreach ( $items as $item ) {
				$existing = term_exists( $item['slug'], $taxonomy );
				if ( ! $existing ) {
					$existing = wp_insert_term(
						$item['name'],
						$taxonomy,
						array(
							'slug'        => $item['slug'],
							'description' => isset( $item['description'] ) ? $item['description'] : '',
						)
					);
				}
				if ( ! is_wp_error( $existing ) && ! empty( $item['icon'] ) ) {
					$term_id = is_array( $existing ) ? (int) $existing['term_id'] : (int) $existing;
					if ( '' === (string) get_term_meta( $term_id, 'pv_icon', true ) ) {
						update_term_meta( $term_id, 'pv_icon', PV_Post_Type::sanitize_icon( $item['icon'] ) );
					}
				}
			}
		}
	}

	/**
	 * Find a post by one of our tagging meta keys.
	 *
	 * @param string $meta_key  Meta key.
	 * @param string $meta_val  Meta value.
	 * @param string $post_type Post type.
	 * @return int Post ID or 0.
	 */
	private static function find( $meta_key, $meta_val, $post_type ) {
		$found = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'meta_key'       => $meta_key, // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $meta_val, // phpcs:ignore WordPress.DB.SlowDBQuery
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		return $found ? (int) $found[0] : 0;
	}

	/**
	 * Create the pages.
	 *
	 * @param array $pages Page definitions keyed by slug-key.
	 * @return array<string,int> key => page ID.
	 */
	private static function install_pages( array $pages ) {
		$ids = array();
		foreach ( $pages as $key => $page ) {
			$id      = self::find( '_pv_page_key', $key, 'page' );
			$created = false;
			if ( ! $id ) {
				// A page the site owner already made (e.g. an empty "Temple" page): use it instead of adding a duplicate.
				$id = self::adopt_page( $key );
				if ( $id ) {
					update_post_meta( $id, '_pv_page_key', $key );
					$created = true;
				}
			}
			if ( ! $id ) {
				$id = wp_insert_post(
					wp_slash(
						array(
							'post_type'    => 'page',
							'post_status'  => 'publish',
							'post_title'   => $page['title'],
							'post_name'    => sanitize_title( $page['title'] ),
							'post_content' => wp_kses_post( isset( $page['content'] ) ? $page['content'] : '' ),
							'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
						)
					)
				);
				if ( is_wp_error( $id ) || ! $id ) {
					continue;
				}
				update_post_meta( $id, '_pv_page_key', $key );
				$created = true;
			}
			if ( ! empty( $page['template'] ) ) {
				$has_template = '' !== (string) get_post_meta( $id, '_wp_page_template', true ) && 'default' !== get_post_meta( $id, '_wp_page_template', true );
				// New page, or an older install whose page still has the default template and no template content.
				if ( $created || ( ! $has_template && ! self::has_page_meta( $id ) ) ) {
					update_post_meta( $id, '_wp_page_template', $page['template'] );
					if ( ! empty( $page['meta'] ) ) {
						self::apply_page_meta( $id, $page['meta'] );
					}
				}
			}
			$ids[ $key ] = (int) $id;
			update_option( 'pv_page_' . $key, (int) $id, false );
		}
		return $ids;
	}

	/**
	 * Slugs under which a site owner may already have created a theme page.
	 *
	 * @return array<string,string[]> Page key => candidate slugs.
	 */
	private static function adoptable_slugs() {
		return array(
			'temples'  => array( 'temple', 'temples' ),
			'ekadashi' => array( 'ekadashi', 'ekadashi-guide', 'ekadashi-vrat' ),
			'gallery'  => array( 'gallery' ),
			'faq'      => array( 'faq', 'faqs' ),
			'services' => array( 'services' ),
			'calendar' => array( 'festival-calendar', 'calendar' ),
		);
	}

	/**
	 * Find an existing, untouched page (published, no template, empty body) that
	 * matches a theme page key, so it can be turned into that page.
	 *
	 * @param string $key Page key.
	 * @return int Page ID or 0.
	 */
	private static function adopt_page( $key ) {
		$slugs = self::adoptable_slugs();
		if ( empty( $slugs[ $key ] ) ) {
			return 0;
		}
		foreach ( $slugs[ $key ] as $slug ) {
			$page = get_page_by_path( $slug, OBJECT, 'page' );
			if ( ! $page || 'publish' !== $page->post_status ) {
				continue;
			}
			$template = (string) get_post_meta( $page->ID, '_wp_page_template', true );
			$empty    = '' === trim( wp_strip_all_tags( $page->post_content ) );
			if ( $empty && ( '' === $template || 'default' === $template ) && ! self::has_page_meta( $page->ID ) ) {
				return (int) $page->ID;
			}
		}
		return 0;
	}

	/**
	 * Create the demo temples (idempotent: each is tagged with `_pv_demo_key`).
	 *
	 * Sets the featured image, the temple type, all fields and the gallery.
	 *
	 * @return void
	 */
	private static function install_temples() {
		foreach ( self::data( 'demo-temples.php' ) as $temple ) {
			$existing = self::find( '_pv_demo_key', 'temple-' . $temple['key'], PV_Temples::POST_TYPE );
			if ( $existing ) {
				if ( ! has_post_thumbnail( $existing ) ) {
					$thumb = self::attachment( $temple['image'] );
					if ( $thumb ) {
						set_post_thumbnail( $existing, $thumb );
					}
				}
				continue;
			}
			$id = wp_insert_post(
				wp_slash(
					array(
						'post_type'    => PV_Temples::POST_TYPE,
						'post_status'  => 'publish',
						'post_title'   => $temple['title'],
						'post_name'    => sanitize_title( $temple['key'] ),
						'post_content' => wp_kses_post( isset( $temple['content'] ) ? $temple['content'] : '' ),
						'post_excerpt' => isset( $temple['tagline'] ) ? $temple['tagline'] : '',
						'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
					)
				)
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			update_post_meta( $id, '_pv_demo_key', 'temple-' . $temple['key'] );

			$skip   = array( 'key', 'title', 'type', 'image', 'content', 'gallery' );
			$fields = array();
			foreach ( $temple as $field => $value ) {
				if ( ! in_array( $field, $skip, true ) ) {
					$fields[ $field ] = $value;
				}
			}
			$gallery = array();
			foreach ( (array) $temple['gallery'] as $i => $file ) {
				$gallery[] = array(
					'image'   => self::attachment( $file ),
					/* translators: 1: temple name, 2: photo number. */
					'caption' => sprintf( '%1$s, view %2$d', $temple['title'], $i + 1 ),
				);
			}
			$fields['gallery'] = $gallery;
			foreach ( $fields as $field => $value ) {
				update_post_meta( $id, PV_Temples::PREFIX . $field, $value );
			}

			$thumb = self::attachment( $temple['image'] );
			if ( $thumb ) {
				set_post_thumbnail( $id, $thumb );
			}
			wp_set_object_terms( $id, array( $temple['type'] ), PV_Temples::TAX_TYPE );
			wp_set_object_terms( $id, array( $temple['state'] ), PV_Temples::TAX_STATE );
		}
	}

	/**
	 * One-time upgrade from theme 2.1, where temples lived in a repeater on the
	 * Temples page: turn those rows into Temple posts (only when no temple exists yet).
	 *
	 * @param array $pages Page IDs by key.
	 * @return void
	 */
	private static function migrate_legacy_temples( array $pages ) {
		if ( empty( $pages['temples'] ) || get_option( 'pv_temples_migrated' ) ) {
			return;
		}
		update_option( 'pv_temples_migrated', 1, false );
		$legacy = get_post_meta( $pages['temples'], '_pv_pg_tp_temples', true );
		if ( ! is_array( $legacy ) || ! $legacy ) {
			return;
		}
		$count = wp_count_posts( PV_Temples::POST_TYPE );
		if ( $count && (int) $count->publish > 0 ) {
			return;
		}
		foreach ( $legacy as $row ) {
			if ( empty( $row['name'] ) ) {
				continue;
			}
			$id = wp_insert_post(
				wp_slash(
					array(
						'post_type'    => PV_Temples::POST_TYPE,
						'post_status'  => 'publish',
						'post_title'   => $row['name'],
						'post_content' => wp_kses_post( isset( $row['text'] ) ? $row['text'] : '' ),
					)
				)
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			$map = array(
				'location'  => 'city',
				'state'     => 'state',
				'deity'     => 'deity',
				'timings'   => 'timings',
				'best_time' => 'best_time',
				'festival'  => 'festivals',
				'map_url'   => 'map_url',
			);
			foreach ( $map as $from => $to ) {
				if ( ! empty( $row[ $from ] ) ) {
					update_post_meta( $id, PV_Temples::PREFIX . $to, $row[ $from ] );
				}
			}
			if ( ! empty( $row['image'] ) ) {
				set_post_thumbnail( $id, absint( $row['image'] ) );
			}
			if ( ! empty( $row['category'] ) ) {
				wp_set_object_terms( $id, array( $row['category'] ), PV_Temples::TAX_TYPE );
			}
			if ( ! empty( $row['state'] ) ) {
				wp_set_object_terms( $id, array( $row['state'] ), PV_Temples::TAX_STATE );
			}
		}
	}

	/**
	 * Does a page already have any template field stored?
	 *
	 * @param int $id Page ID.
	 * @return bool
	 */
	private static function has_page_meta( $id ) {
		foreach ( array_keys( (array) get_post_meta( $id ) ) as $meta_key ) {
			if ( 0 === strpos( $meta_key, PV_Pages::PREFIX ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Store template field values, turning "img:file" and "in:N" placeholders into
	 * Media Library IDs and real dates. Values are sanitised by the registered meta callbacks.
	 *
	 * @param int   $id   Page ID.
	 * @param array $meta Field id => value.
	 * @return void
	 */
	private static function apply_page_meta( $id, array $meta ) {
		foreach ( $meta as $field => $value ) {
			update_post_meta( $id, PV_Pages::PREFIX . $field, self::resolve( $value ) );
		}
	}

	/**
	 * Resolve placeholders recursively.
	 *
	 * @param mixed $value Value.
	 * @return mixed
	 */
	private static function resolve( $value ) {
		if ( is_array( $value ) ) {
			return array_map( array( __CLASS__, 'resolve' ), $value );
		}
		if ( is_string( $value ) ) {
			if ( 0 === strpos( $value, 'img:' ) ) {
				return self::attachment( substr( $value, 4 ) );
			}
			if ( preg_match( '/^in:(\d+)$/', $value, $m ) ) {
				return current_datetime()->modify( '+' . (int) $m[1] . ' days' )->format( 'Y-m-d' );
			}
		}
		return $value;
	}

	/**
	 * Import a bundled demo image into the Media Library once (idempotent).
	 *
	 * @param string $file File name inside assets/img/demo/.
	 * @return int Attachment ID (0 on failure).
	 */
	private static function attachment( $file ) {
		static $cache = array();
		$file = sanitize_file_name( $file );
		if ( isset( $cache[ $file ] ) ) {
			return $cache[ $file ];
		}
		$found = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'meta_key'       => '_pv_demo_img', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $file, // phpcs:ignore WordPress.DB.SlowDBQuery
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( $found ) {
			$cache[ $file ] = (int) $found[0];
			return $cache[ $file ];
		}
		$src = get_theme_file_path( 'assets/img/demo/' . $file );
		if ( ! is_readable( $src ) ) {
			return 0;
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$bits = wp_upload_bits( $file, null, (string) file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! empty( $bits['error'] ) ) {
			return 0;
		}
		$title = ucwords( str_replace( array( '-', '_' ), ' ', preg_replace( '/\.[^.]+$/', '', $file ) ) );
		$id    = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/jpeg',
				'post_title'     => $title,
				'post_status'    => 'inherit',
			),
			$bits['file']
		);
		if ( is_wp_error( $id ) || ! $id ) {
			return 0;
		}
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $bits['file'] ) );
		update_post_meta( $id, '_pv_demo_img', $file );
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
		$cache[ $file ] = (int) $id;
		return $cache[ $file ];
	}

	/**
	 * Create the pooja vidhi posts.
	 *
	 * @param array $vidhis Definitions.
	 * @return void
	 */
	private static function install_vidhis( array $vidhis ) {
		$today = current_datetime();

		foreach ( $vidhis as $vidhi ) {
			$existing = self::find( '_pv_demo_key', $vidhi['key'], PV_Post_Type::POST_TYPE );
			if ( $existing ) {
				if ( ! has_post_thumbnail( $existing ) ) {
					$thumb = self::attachment( 'vidhi-' . sanitize_file_name( $vidhi['key'] ) . '.jpg' );
					if ( $thumb ) {
						set_post_thumbnail( $existing, $thumb );
					}
				}
				continue;
			}
			$id = wp_insert_post(
				wp_slash(
					array(
						'post_type'    => PV_Post_Type::POST_TYPE,
						'post_status'  => 'publish',
						'post_title'   => $vidhi['title'],
						'post_excerpt' => $vidhi['excerpt'],
						'post_content' => wp_kses_post( $vidhi['content'] ),
						'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
					)
				)
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			update_post_meta( $id, '_pv_demo_key', $vidhi['key'] );
			$thumb = self::attachment( 'vidhi-' . sanitize_file_name( $vidhi['key'] ) . '.jpg' );
			if ( $thumb ) {
				set_post_thumbnail( $id, $thumb );
			}

			$meta = $vidhi['meta'];
			if ( isset( $meta['festival_in'] ) ) {
				$meta['festival_date'] = $today->modify( '+' . (int) $meta['festival_in'] . ' days' )->format( 'Y-m-d' );
				unset( $meta['festival_in'] );
			}
			foreach ( $meta as $key => $value ) {
				update_post_meta( $id, PV_Meta::VIDHI_PREFIX . $key, $value ); // Sanitised by the registered meta callbacks.
			}
			wp_set_object_terms( $id, $vidhi['deities'], PV_Post_Type::TAX_DEITY );
			wp_set_object_terms( $id, $vidhi['types'], PV_Post_Type::TAX_TYPE );
			PV_Reading_Time::recalculate( $id ); // Reading time is calculated from all the fields above.
		}
	}

	/**
	 * One-time upgrade of existing vidhis to the 2.3 data format (runs once per site):
	 *  - the old "Reading time" text field is deleted and the automatic count is stored,
	 *  - a badge saved as one string (e.g. "Featured") becomes a list of badges.
	 *
	 * @return void
	 */
	private static function upgrade_vidhi_meta() {
		if ( get_option( 'pv_vidhi_meta_v23' ) ) {
			return;
		}
		$ids = get_posts(
			array(
				'post_type'      => PV_Post_Type::POST_TYPE,
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		foreach ( $ids as $id ) {
			$badge = get_post_meta( $id, PV_Meta::VIDHI_PREFIX . 'badge', true );
			if ( is_string( $badge ) && '' !== trim( $badge ) ) {
				update_post_meta( $id, PV_Meta::VIDHI_PREFIX . 'badge', array( $badge ) ); // Sanitised into the list format.
			}
		}
		PV_Reading_Time::upgrade_all();
		update_option( 'pv_vidhi_meta_v23', 1, false );
	}

	/**
	 * Use the Home page as the static front page (only when none is set).
	 *
	 * @param array $pages Page IDs.
	 * @return void
	 */
	private static function set_front_page( array $pages ) {
		if ( empty( $pages['home'] ) ) {
			return;
		}
		if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $pages['home'] );
		}
	}

	/**
	 * Placeholder contact details (only when empty).
	 *
	 * @return void
	 */
	private static function set_contact_defaults() {
		$host     = preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
		$defaults = array(
			'contact_phone'   => '+91 00000 00000',
			'contact_email'   => 'info@' . ( $host ? $host : 'example.com' ),
			'contact_address' => 'Your temple / office address here',
			'contact_hours'   => 'Mon – Sat, 9:00 AM – 7:00 PM',
		);
		foreach ( $defaults as $key => $value ) {
			if ( '' === (string) get_theme_mod( $key, '' ) ) {
				set_theme_mod( $key, $value );
			}
		}
	}

	/**
	 * Pretty permalinks if the site still uses "plain".
	 *
	 * @return bool True when the structure was changed.
	 */
	private static function set_permalinks() {
		global $wp_rewrite;
		if ( '' === (string) get_option( 'permalink_structure' ) && $wp_rewrite instanceof WP_Rewrite ) {
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			return true;
		}
		return false;
	}

	/**
	 * Add one menu item.
	 *
	 * @param int   $menu_id Menu ID.
	 * @param array $args    wp_update_nav_menu_item args.
	 * @param array $meta    Extra item meta.
	 * @return int Item ID.
	 */
	private static function add_item( $menu_id, array $args, array $meta = array() ) {
		$item_id = wp_update_nav_menu_item( $menu_id, 0, array_merge( array( 'menu-item-status' => 'publish' ), $args ) );
		if ( is_wp_error( $item_id ) ) {
			return 0;
		}
		foreach ( $meta as $key => $value ) {
			update_post_meta( $item_id, $key, $value );
		}
		return (int) $item_id;
	}

	/**
	 * Create the primary (mega) menu and the footer menu.
	 *
	 * @param array $pages Page IDs.
	 * @return void
	 */
	private static function install_menus( array $pages ) {
		$locations = get_nav_menu_locations();

		/* ----- Primary ----- */
		if ( empty( $locations['primary'] ) && ! wp_get_nav_menu_object( 'Pooja Vidhi Primary' ) ) {
			$menu_id = wp_create_nav_menu( 'Pooja Vidhi Primary' );
			if ( ! is_wp_error( $menu_id ) ) {
				self::add_item( $menu_id, array( 'menu-item-title' => __( 'Home', 'pooja-vidhi' ), 'menu-item-url' => home_url( '/' ), 'menu-item-type' => 'custom' ), array( 'pv_menu_icon' => 'home' ) );

				$parent = self::add_item(
					$menu_id,
					array( 'menu-item-title' => __( 'Pooja Vidhi', 'pooja-vidhi' ), 'menu-item-url' => pv_archive_url(), 'menu-item-type' => 'custom' ),
					array(
						'pv_mega_enable'            => '1',
						'pv_mega_columns'           => '3',
						'pv_mega_featured_show'     => '1',
						'pv_mega_featured_title'    => __( 'Start with the Daily Pooja', 'pooja-vidhi' ),
						'pv_mega_featured_text'     => __( 'A calm 15-minute routine for every morning.', 'pooja-vidhi' ),
						'pv_mega_featured_link_text' => __( 'View vidhi', 'pooja-vidhi' ),
						'pv_mega_featured_url'      => pv_archive_url(),
					)
				);

				self::mega_column( $menu_id, $parent, __( 'By Deity', 'pooja-vidhi' ), PV_Post_Type::TAX_DEITY );
				self::mega_column( $menu_id, $parent, __( 'By Pooja Type', 'pooja-vidhi' ), PV_Post_Type::TAX_TYPE );

				$col = self::add_item( $menu_id, array( 'menu-item-title' => __( 'Popular Vidhis', 'pooja-vidhi' ), 'menu-item-url' => '#', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent ) );
				$posts = get_posts(
					array(
						'post_type'      => PV_Post_Type::POST_TYPE,
						'posts_per_page' => 4,
						'meta_key'       => '_pv_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
						'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
						'no_found_rows'  => true,
					)
				);
				foreach ( $posts as $post ) {
					self::add_item(
						$menu_id,
						array(
							'menu-item-title'     => $post->post_title,
							'menu-item-type'      => 'post_type',
							'menu-item-object'    => PV_Post_Type::POST_TYPE,
							'menu-item-object-id' => $post->ID,
							'menu-item-parent-id' => $col,
						)
					);
				}

				foreach ( array( 'about' => 'about', 'contact' => 'contact' ) as $key => $unused ) {
					if ( ! empty( $pages[ $key ] ) ) {
						self::add_item( $menu_id, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $key ] ) );
					}
				}
				$locations['primary'] = (int) $menu_id;
			}
		}

		/* ----- Footer ----- */
		if ( empty( $locations['footer'] ) && ! wp_get_nav_menu_object( 'Pooja Vidhi Footer' ) ) {
			$menu_id = wp_create_nav_menu( 'Pooja Vidhi Footer' );
			if ( ! is_wp_error( $menu_id ) ) {
				self::add_item( $menu_id, array( 'menu-item-title' => __( 'Home', 'pooja-vidhi' ), 'menu-item-url' => home_url( '/' ), 'menu-item-type' => 'custom' ) );
				self::add_item( $menu_id, array( 'menu-item-title' => __( 'Pooja Vidhi', 'pooja-vidhi' ), 'menu-item-url' => pv_archive_url(), 'menu-item-type' => 'custom' ) );
				foreach ( array( 'about', 'privacy', 'terms', 'contact' ) as $key ) {
					if ( ! empty( $pages[ $key ] ) ) {
						self::add_item( $menu_id, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $key ] ) );
					}
				}
				$locations['footer'] = (int) $menu_id;
			}
		}

		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Add a mega-menu column listing the terms of a taxonomy.
	 *
	 * @param int    $menu_id  Menu ID.
	 * @param int    $parent   Parent item ID.
	 * @param string $title    Column title.
	 * @param string $taxonomy Taxonomy.
	 * @return void
	 */
	private static function mega_column( $menu_id, $parent, $title, $taxonomy ) {
		$col   = self::add_item( $menu_id, array( 'menu-item-title' => $title, 'menu-item-url' => '#', 'menu-item-type' => 'custom', 'menu-item-parent-id' => $parent ) );
		$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) );
		if ( is_wp_error( $terms ) ) {
			return;
		}
		foreach ( $terms as $term ) {
			self::add_item(
				$menu_id,
				array(
					'menu-item-title'     => $term->name,
					'menu-item-type'      => 'taxonomy',
					'menu-item-object'    => $taxonomy,
					'menu-item-object-id' => $term->term_id,
					'menu-item-parent-id' => $col,
				)
			);
		}
	}

	/**
	 * Add an "Explore" dropdown (Temples, Festival Calendar, Gallery, Services, FAQ) to the
	 * primary menu and the pages to the footer menu. Runs once per site (flag option) and
	 * only touches the menus this theme created.
	 *
	 * @param array $pages Page IDs by key.
	 * @return void
	 */
	private static function add_explore_menu( array $pages ) {
		if ( get_option( 'pv_menu_explore2' ) ) {
			return;
		}
		$keys    = array( 'temples', 'ekadashi', 'calendar', 'gallery', 'services', 'faq' );
		$primary = wp_get_nav_menu_object( 'Pooja Vidhi Primary' );
		if ( $primary ) {
			$parent = 0;
			foreach ( (array) wp_get_nav_menu_items( $primary->term_id ) as $item ) {
				if ( 'Explore' === $item->title ) {
					$parent = (int) $item->ID;
				}
			}
			if ( ! $parent ) {
				$parent = (int) self::add_item( $primary->term_id, array( 'menu-item-title' => __( 'Explore', 'pooja-vidhi' ), 'menu-item-url' => '#', 'menu-item-type' => 'custom' ), array( 'pv_menu_icon' => 'temple' ) );
			}
			foreach ( $keys as $key ) {
				if ( ! empty( $pages[ $key ] ) && $parent && ! self::menu_has_page( $primary->term_id, $pages[ $key ] ) ) {
					self::add_item( $primary->term_id, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $key ], 'menu-item-parent-id' => $parent ) );
				}
			}
		}
		$footer = wp_get_nav_menu_object( 'Pooja Vidhi Footer' );
		if ( $footer ) {
			foreach ( array( 'temples', 'ekadashi', 'services', 'gallery', 'faq' ) as $key ) {
				if ( ! empty( $pages[ $key ] ) && ! self::menu_has_page( $footer->term_id, $pages[ $key ] ) ) {
					self::add_item( $footer->term_id, array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $key ] ) );
				}
			}
		}
		update_option( 'pv_menu_explore2', 1, false );
	}

	/**
	 * Does a menu already link to a page?
	 *
	 * @param int $menu_id Menu term ID.
	 * @param int $page_id Page ID.
	 * @return bool
	 */
	private static function menu_has_page( $menu_id, $page_id ) {
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
			if ( (int) $item->object_id === (int) $page_id ) {
				return true;
			}
		}
		return false;
	}
}

<?php
/**
 * Template helpers and data accessors.
 *
 * Every function is wrapped in function_exists() so a child theme can
 * redefine it in its own functions.php (child functions.php loads first).
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Options & defaults
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'pv_defaults' ) ) :
	/**
	 * All default values (see inc/data/defaults.php). Filterable.
	 *
	 * @return array
	 */
	function pv_defaults() {
		static $defaults = null;
		if ( null === $defaults ) {
			$file     = locate_template( 'inc/data/defaults.php' );
			$defaults = apply_filters( 'pv_defaults', $file ? include $file : array() );
		}
		return $defaults;
	}
endif;

if ( ! function_exists( 'pv_option' ) ) :
	/**
	 * Read a Customizer (theme_mod) option with its built-in default.
	 *
	 * @param string $key     Option key.
	 * @param mixed  $default Optional override default.
	 * @return mixed
	 */
	function pv_option( $key, $default = null ) {
		$defaults = pv_defaults();
		if ( null === $default ) {
			$default = isset( $defaults['options'][ $key ] ) ? $defaults['options'][ $key ] : '';
		}
		return get_theme_mod( $key, $default );
	}
endif;

if ( ! function_exists( 'pv_option_bool' ) ) :
	/**
	 * Boolean theme option.
	 *
	 * @param string $key Option key.
	 * @return bool
	 */
	function pv_option_bool( $key ) {
		return (bool) pv_option( $key );
	}
endif;

if ( ! function_exists( 'pv_tokens' ) ) :
	/**
	 * Replace {year} in a string.
	 *
	 * @param string $text Input.
	 * @return string
	 */
	function pv_tokens( $text ) {
		return str_replace( '{year}', gmdate( 'Y' ), (string) $text );
	}
endif;

/* -------------------------------------------------------------------------
 * Front page ("Home Page Sections" meta box) accessors
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'pv_home_id' ) ) :
	/**
	 * ID of the static front page (0 when "latest posts" is used).
	 *
	 * @return int
	 */
	function pv_home_id() {
		return 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
	}
endif;

if ( ! function_exists( 'pv_home' ) ) :
	/**
	 * Value of a home-page meta field, falling back to the theme default.
	 *
	 * @param string $key Field key without the `_pv_home_` prefix.
	 * @return mixed
	 */
	function pv_home( $key ) {
		$defaults = pv_defaults();
		$default  = isset( $defaults['home'][ $key ] ) ? $defaults['home'][ $key ] : '';
		$id       = pv_home_id();
		if ( ! $id ) {
			return $default;
		}
		$value = get_post_meta( $id, '_pv_home_' . $key, true );
		return ( '' === $value || array() === $value || null === $value ) ? $default : $value;
	}
endif;

if ( ! function_exists( 'pv_home_on' ) ) :
	/**
	 * Is a home section switched on? Sections default to on.
	 *
	 * @param string $section Section slug.
	 * @return bool
	 */
	function pv_home_on( $section ) {
		$id = pv_home_id();
		if ( ! $id || ! metadata_exists( 'post', $id, '_pv_home_show_' . $section ) ) {
			return true;
		}
		return (bool) get_post_meta( $id, '_pv_home_show_' . $section, true );
	}
endif;

/* -------------------------------------------------------------------------
 * Generic helpers
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'pv_lines' ) ) :
	/**
	 * Split a textarea into trimmed, non-empty lines.
	 *
	 * @param string $text Multiline text.
	 * @return string[]
	 */
	function pv_lines( $text ) {
		$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
		return array_values( array_filter( array_map( 'trim', (array) $lines ), 'strlen' ) );
	}
endif;

if ( ! function_exists( 'pv_url' ) ) :
	/**
	 * Convert "#anchor" to a URL that works from any page.
	 *
	 * @param string $url URL or anchor.
	 * @return string
	 */
	function pv_url( $url ) {
		$url = (string) $url;
		if ( strlen( $url ) > 1 && '#' === $url[0] ) {
			return home_url( '/' ) . $url;
		}
		return $url;
	}
endif;

if ( ! function_exists( 'pv_btn' ) ) :
	/**
	 * Print a Bootstrap button link.
	 *
	 * @param string $url      Destination.
	 * @param string $label    Text.
	 * @param string $class    CSS classes.
	 * @param string $icon     Optional icon name.
	 * @param string $icon_pos 'before' or 'after'.
	 * @return void
	 */
	function pv_btn( $url, $label, $class = 'btn btn-saffron', $icon = '', $icon_pos = 'before' ) {
		$url = pv_url( $url );
		if ( '' === $url || '' === (string) $label ) {
			return;
		}
		$svg = $icon ? pv_icon( $icon, 'btn__icon', 18 ) : '';
		printf(
			'<a class="%1$s" href="%2$s">%3$s<span>%4$s</span>%5$s</a>',
			esc_attr( $class ),
			esc_url( $url ),
			'before' === $icon_pos ? $svg : '', // phpcs:ignore WordPress.Security.EscapeOutput -- pv_icon() output is escaped.
			esc_html( $label ),
			'after' === $icon_pos ? $svg : '' // phpcs:ignore WordPress.Security.EscapeOutput
		);
	}
endif;

if ( ! function_exists( 'pv_archive_url' ) ) :
	/**
	 * Archive URL of the Pooja Vidhi post type.
	 *
	 * @return string
	 */
	function pv_archive_url() {
		$url = get_post_type_archive_link( PV_Post_Type::POST_TYPE );
		return $url ? $url : home_url( '/' );
	}
endif;

if ( ! function_exists( 'pv_contact_url' ) ) :
	/**
	 * Permalink of the Contact Us page (created on activation).
	 *
	 * @return string
	 */
	function pv_contact_url() {
		$page_id = (int) get_option( 'pv_page_contact' );
		$url     = $page_id && 'publish' === get_post_status( $page_id ) ? get_permalink( $page_id ) : '';
		return $url ? $url : home_url( '/' );
	}
endif;

if ( ! function_exists( 'pv_format_date' ) ) :
	/**
	 * Format a stored Y-m-d date using the site's date format.
	 *
	 * @param string $ymd Date string.
	 * @return string Empty when invalid.
	 */
	function pv_format_date( $ymd ) {
		$dt = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $ymd, wp_timezone() );
		return $dt ? wp_date( get_option( 'date_format' ), $dt->getTimestamp() ) : '';
	}
endif;

/* -------------------------------------------------------------------------
 * Template tags
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'pv_brand' ) ) :
	/**
	 * Print the brand (custom logo or Om + site name).
	 *
	 * @param string $class Extra class ('footer' hides the logo image).
	 * @return void
	 */
	function pv_brand( $class = '' ) {
		$name = (string) pv_option( 'brand_text' );
		if ( '' === $name ) {
			$name = get_bloginfo( 'name' );
		}
		?>
		<a class="brand <?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() && 'footer' !== $class ) : ?>
				<?php echo wp_get_attachment_image( (int) get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'brand__logo' ) ); ?>
			<?php else : ?>
				<span class="brand__om" aria-hidden="true">ॐ</span>
				<span class="brand__name"><?php echo esc_html( $name ); ?></span>
			<?php endif; ?>
		</a>
		<?php
	}
endif;

if ( ! function_exists( 'pv_section_head' ) ) :
	/**
	 * Eyebrow + title block for home sections.
	 *
	 * @param string $eyebrow Small heading.
	 * @param string $title   Main heading.
	 * @return void
	 */
	function pv_section_head( $eyebrow, $title ) {
		?>
		<div class="section-head" data-reveal="up">
			<?php if ( $eyebrow ) : ?>
				<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'pv_pagination' ) ) :
	/**
	 * Bootstrap-styled pagination for the main query.
	 *
	 * @return void
	 */
	function pv_pagination() {
		$links = paginate_links(
			array(
				'type'      => 'array',
				'mid_size'  => 1,
				'prev_text' => pv_icon( 'chevron-left', '', 16 ) . '<span class="pagination-pre-next">' . esc_html__( 'Previous', 'pooja-vidhi' ) . '</span>',
				'next_text' => '<span class="pagination-pre-next">' . esc_html__( 'Next', 'pooja-vidhi' ) . '</span>' . pv_icon( 'chevron-right', '', 16 ),
			)
		);
		if ( empty( $links ) ) {
			return;
		}
		echo '<nav class="pv-pagination" aria-label="' . esc_attr__( 'Pagination', 'pooja-vidhi' ) . '"><ul class="pagination justify-content-center flex-wrap">';
		foreach ( $links as $link ) {
			$active = false !== strpos( $link, 'current' );
			echo '<li class="page-item' . ( $active ? ' active' : '' ) . '">' . str_replace( 'page-numbers', 'page-link', wp_kses_post( $link ) ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput -- sanitised with wp_kses_post().
		}
		echo '</ul></nav>';
	}
endif;

if ( ! function_exists( 'pv_term_badges' ) ) :
	/**
	 * Print linked deity / pooja-type badges for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return void
	 */
	function pv_term_badges( $post_id = 0 ) {
		$post_id = $post_id ? $post_id : get_the_ID();
		foreach ( array( PV_Post_Type::TAX_DEITY, PV_Post_Type::TAX_TYPE ) as $tax ) {
			$terms = get_the_terms( $post_id, $tax );
			if ( empty( $terms ) || is_wp_error( $terms ) ) {
				continue;
			}
			foreach ( $terms as $term ) {
				printf(
					'<a class="badge rounded-pill pv-badge me-1 mb-1" href="%1$s">%2$s</a>',
					esc_url( get_term_link( $term ) ),
					esc_html( $term->name )
				);
			}
		}
	}
endif;

/* -------------------------------------------------------------------------
 * Pooja Vidhi data accessors
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'pv_vidhi_data' ) ) :
	/**
	 * All meta of one Pooja Vidhi, normalised (arrays are always arrays).
	 *
	 * @param int $post_id Post ID (defaults to the current post).
	 * @return array
	 */
	function pv_vidhi_data( $post_id = 0 ) {
		static $cache = array();
		$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
		if ( isset( $cache[ $post_id ] ) ) {
			return $cache[ $post_id ];
		}
		$data = array();
		foreach ( PV_Meta::vidhi_fields() as $field ) {
			$key          = $field['id'];
			$value        = get_post_meta( $post_id, '_pv_' . $key, true );
			if ( 'repeater' === $field['type'] ) {
				$data[ $key ] = is_array( $value ) ? $value : array();
			} elseif ( 'multiselect' === $field['type'] ) {
				// Always an array (older sites stored one string, e.g. the badge "Featured").
				$data[ $key ] = PV_Fields::sanitize_multiselect( $value, $field );
			} else {
				$data[ $key ] = is_scalar( $value ) ? (string) $value : '';
			}
		}
		$cache[ $post_id ] = $data;
		return $data;
	}
endif;

if ( ! function_exists( 'pv_difficulty_label' ) ) :
	/**
	 * Human label for the difficulty select value.
	 *
	 * @param string $value easy|medium|advanced.
	 * @return string
	 */
	function pv_difficulty_label( $value ) {
		$labels = array(
			'easy'     => __( 'Easy', 'pooja-vidhi' ),
			'medium'   => __( 'Medium', 'pooja-vidhi' ),
			'advanced' => __( 'Advanced', 'pooja-vidhi' ),
		);
		return isset( $labels[ $value ] ) ? $labels[ $value ] : '';
	}
endif;

if ( ! function_exists( 'pv_badge_label' ) ) :
	/**
	 * Display label of a stored badge: the translated label of a known badge, or the
	 * custom text the editor typed.
	 *
	 * @param string $value Stored badge value (option key or custom text).
	 * @return string
	 */
	function pv_badge_label( $value ) {
		$options = PV_Meta::badge_options();
		return isset( $options[ $value ] ) ? (string) $options[ $value ] : (string) $value;
	}
endif;

if ( ! function_exists( 'pv_badges' ) ) :
	/**
	 * Badges of a vidhi for display.
	 *
	 * @param int|array $source Vidhi ID, or the array returned by pv_vidhi_data().
	 * @param int       $limit  Maximum number of badges (0 = all).
	 * @return array[] Each: `slug` (CSS-safe), `label`.
	 */
	function pv_badges( $source = 0, $limit = 0 ) {
		$data   = is_array( $source ) ? $source : pv_vidhi_data( (int) $source );
		$badges = array();
		foreach ( isset( $data['badge'] ) ? (array) $data['badge'] : array() as $value ) {
			$badges[] = array(
				'slug'  => sanitize_html_class( sanitize_title( $value ) ),
				'label' => pv_badge_label( $value ),
			);
		}
		return $limit > 0 ? array_slice( $badges, 0, $limit ) : $badges;
	}
endif;

if ( ! function_exists( 'pv_subtitle' ) ) :
	/**
	 * The short subtitle of a vidhi.
	 *
	 * @param int    $post_id Vidhi ID (default: current post).
	 * @param string $mode    "html" = formatted (bold, italic, links; already escaped),
	 *                        "text" = plain text for cards, schema and meta tags.
	 * @return string
	 */
	function pv_subtitle( $post_id = 0, $mode = 'html' ) {
		$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
		$raw     = (string) get_post_meta( $post_id, PV_Meta::VIDHI_PREFIX . 'subtitle', true );
		if ( 'text' === $mode ) {
			return trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( str_replace( array( '<br>', '<br/>', '<br />' ), ' ', $raw ) ) ) );
		}
		return wp_kses( $raw, PV_Fields::inline_html() );
	}
endif;

if ( ! function_exists( 'pv_best_days' ) ) :
	/**
	 * Best day(s) of a vidhi, marking the ones that match today.
	 *
	 * @param int|array $source Vidhi ID, or the array returned by pv_vidhi_data().
	 * @return array[] Each: `key`, `label`, `today` (bool, true when it is today's weekday).
	 */
	function pv_best_days( $source = 0 ) {
		$data    = is_array( $source ) ? $source : pv_vidhi_data( (int) $source );
		$options = PV_Meta::best_day_options();
		$today   = strtolower( current_datetime()->format( 'l' ) );
		$days    = array();
		foreach ( isset( $data['best_day'] ) ? (array) $data['best_day'] : array() as $value ) {
			$days[] = array(
				'key'   => (string) $value,
				'label' => isset( $options[ $value ] ) ? (string) $options[ $value ] : (string) $value,
				'today' => $today === $value,
			);
		}
		return $days;
	}
endif;

if ( ! function_exists( 'pv_vidhi_sections' ) ) :
	/**
	 * The content sections that have data for a vidhi (slug => label).
	 * Drives both the page body and the scroll-spy navigation.
	 *
	 * @param int $post_id Post ID.
	 * @return array<string,string>
	 */
	function pv_vidhi_sections( $post_id = 0 ) {
		$post_id  = $post_id ? (int) $post_id : (int) get_the_ID();
		$d        = pv_vidhi_data( $post_id );
		$sections = array();

		if ( '' !== trim( (string) get_post_field( 'post_content', $post_id ) ) ) {
			$sections['overview'] = __( 'Overview', 'pooja-vidhi' );
		}
		if ( pv_lines( $d['samagri'] ) ) {
			$sections['samagri'] = __( 'Samagri', 'pooja-vidhi' );
		}
		if ( $d['steps'] ) {
			$sections['steps'] = __( 'Vidhi', 'pooja-vidhi' );
		}
		if ( $d['mantras'] ) {
			$sections['mantras'] = __( 'Mantras', 'pooja-vidhi' );
		}
		if ( '' !== trim( $d['aarti'] ) ) {
			$sections['aarti'] = __( 'Aarti', 'pooja-vidhi' );
		}
		if ( '' !== trim( wp_strip_all_tags( $d['katha'] ) ) ) {
			$sections['katha'] = __( 'Katha', 'pooja-vidhi' );
		}
		if ( pv_lines( $d['benefits'] ) ) {
			$sections['benefits'] = __( 'Benefits', 'pooja-vidhi' );
		}
		if ( '' !== trim( $d['prayer'] ) ) {
			$sections['prayer'] = __( 'Prayer', 'pooja-vidhi' );
		}
		if ( $d['faqs'] ) {
			$sections['faqs'] = __( 'FAQs', 'pooja-vidhi' );
		}

		/**
		 * Filter the sections shown on a single Pooja Vidhi.
		 *
		 * Add a slug here and create template-parts/single/section-{slug}.php.
		 */
		return apply_filters( 'pv_vidhi_sections', $sections, $post_id );
	}
endif;

/* -------------------------------------------------------------------------
 * Home page data (all driven by the single post type)
 * ---------------------------------------------------------------------- */

if ( ! function_exists( 'pv_query_vidhi' ) ) :
	/**
	 * Small, cache-friendly WP_Query wrapper for the home sections.
	 *
	 * @param array $args Extra WP_Query args.
	 * @return WP_Query
	 */
	function pv_query_vidhi( array $args = array() ) {
		return new WP_Query(
			wp_parse_args(
				$args,
				array(
					'post_type'              => PV_Post_Type::POST_TYPE,
					'post_status'            => 'publish',
					'posts_per_page'         => 3,
					'ignore_sticky_posts'    => true,
					'no_found_rows'          => true,
					'update_post_term_cache' => false,
				)
			)
		);
	}
endif;

if ( ! function_exists( 'pv_hero_slides' ) ) :
	/**
	 * Hero slides: featured vidhis first, built-in fallback slides otherwise.
	 *
	 * @return array[] Each: badge_icon, badge, title, text, url, image.
	 */
	function pv_hero_slides() {
		$count  = max( 1, min( 6, (int) pv_home( 'hero_count' ) ) );
		$slides = array();
		$query  = pv_query_vidhi(
			array(
				'posts_per_page' => $count,
				'meta_key'       => '_pv_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		while ( $query->have_posts() ) {
			$query->the_post();
			$d        = pv_vidhi_data( get_the_ID() );
			$slides[] = array(
				'badge_icon' => 'lotus',
				'badge'      => pv_badges( $d, 1 ) ? pv_badges( $d, 1 )[0]['label'] : __( 'Pooja Vidhi', 'pooja-vidhi' ),
				'title'      => get_the_title(),
				'text'       => '' !== pv_subtitle( get_the_ID(), 'text' ) ? pv_subtitle( get_the_ID(), 'text' ) : wp_trim_words( get_the_excerpt(), 24 ),
				'url'        => get_permalink(),
				'image'      => get_the_post_thumbnail_url( get_the_ID(), 'pv-hero' ),
			);
		}
		wp_reset_postdata();

		if ( ! $slides ) {
			$defaults = pv_defaults();
			foreach ( (array) $defaults['hero_slides'] as $slide ) {
				$slides[] = array_merge( array( 'url' => pv_archive_url(), 'image' => '' ), $slide );
			}
		}
		return apply_filters( 'pv_hero_slides', $slides );
	}
endif;

if ( ! function_exists( 'pv_upcoming_festivals' ) ) :
	/**
	 * Vidhis with a festival date today or later, soonest first.
	 *
	 * @param int $limit Max posts.
	 * @return WP_Query
	 */
	function pv_upcoming_festivals( $limit = 3 ) {
		return pv_query_vidhi(
			array(
				'posts_per_page' => (int) $limit,
				'meta_key'       => '_pv_festival_date', // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'        => 'meta_value',
				'order'          => 'ASC', // Y-m-d strings sort chronologically.
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => '_pv_festival_date',
						'value'   => current_datetime()->format( 'Y-m-d' ),
						'compare' => '>=',
					),
				),
			)
		);
	}
endif;

if ( ! function_exists( 'pv_vidhi_with_meta' ) ) :
	/**
	 * Latest vidhis that have a non-empty value for a meta key (e.g. samagri, katha).
	 *
	 * @param string $key   Meta key without the `_pv_` prefix.
	 * @param int    $limit Max posts.
	 * @return WP_Query
	 */
	function pv_vidhi_with_meta( $key, $limit = 3 ) {
		return pv_query_vidhi(
			array(
				'posts_per_page' => (int) $limit,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'     => '_pv_' . sanitize_key( $key ),
						'value'   => '',
						'compare' => '!=',
					),
				),
			)
		);
	}
endif;

/**
 * Custom comment layout (callback of wp_list_comments()).
 *
 * @param WP_Comment $comment Comment to print.
 * @param array      $args    wp_list_comments() arguments.
 * @param int        $depth   Nesting depth of this comment.
 * @return void
 */
if ( ! function_exists( 'pv_theme_comment' ) ) {
	function pv_theme_comment( $comment, $args, $depth ) {
		$GLOBALS['comment'] = $comment;
		?>

		<li <?php comment_class( 'pv-comment-item' ); ?> id="comment-<?php comment_ID(); ?>">
			<div class="pv-comment-card">

				<div class="pv-comment-avatar">
					<?php
					echo get_avatar(
						$comment,
						48,
						'',
						esc_attr__( 'Comment author', 'pooja-vidhi' )
					);
					?>
				</div>

				<div class="pv-comment-body">
					<div class="pv-comment-top">
						<strong class="pv-comment-author">
							<?php echo esc_html( get_comment_author( $comment ) ); ?>
						</strong>

						<time
							class="pv-comment-date"
							datetime="<?php echo esc_attr( get_comment_date( 'c', $comment ) ); ?>"
						>
							<?php echo esc_html( get_comment_date( '', $comment ) ); ?>
						</time>
					</div>

					<div class="pv-comment-text">
						<?php
						if ( '0' === $comment->comment_approved ) {
							echo '<p class="pv-comment-pending">' .
								esc_html__( 'Your comment is awaiting moderation.', 'pooja-vidhi' ) .
								'</p>';
						}

						comment_text( $comment );
						?>
					</div>

					<div class="pv-comment-actions">
						<?php
						comment_reply_link(
							array_merge(
								$args,
								array(
									'depth'     => $depth,
									'max_depth' => $args['max_depth'],
									'reply_text' => '<i class="bi bi-reply" aria-hidden="true"></i> ' .
										esc_html__( 'Reply', 'pooja-vidhi' ),
								)
							)
						);
						?>
					</div>
				</div>

			</div>
		<?php
	}
}

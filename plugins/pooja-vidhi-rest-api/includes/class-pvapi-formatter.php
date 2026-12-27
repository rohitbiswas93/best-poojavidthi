<?php
/**
 * Turns posts, terms, attachments and page fields into clean API arrays.
 *
 * @package PoojaVidhiAPI
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PVAPI_Formatter
 *
 * The theme stores its content as post meta with a prefix (`_pv_` for vidhis,
 * `_pv_t_` for temples, `_pv_pg_` for page templates). This class reads that
 * meta directly, so the plugin does not need the theme's PHP code.
 */
class PVAPI_Formatter {

	/** Meta prefix of vidhi fields. */
	const VIDHI_PREFIX = '_pv_';

	/** Meta prefix of temple fields. */
	const TEMPLE_PREFIX = '_pv_t_';

	/** Meta prefix of page-template fields. */
	const PAGE_PREFIX = '_pv_pg_';

	/** Meta keys that are internal bookkeeping and never exposed. */
	const HIDDEN = array( 'demo_key', 'page_key', 'menu_icon', 'reading_words', 'reading_time' );

	/**
	 * Field ids whose value is a list of lines (returned as an array of strings).
	 *
	 * @return string[]
	 */
	public static function line_keys() {
		return array( 'samagri', 'benefits', 'highlights', 'festivals', 'facilities', 'ab_story_points', 'features', 'ek_do', 'ek_dont' );
	}

	/**
	 * Field ids that hold formatted HTML.
	 *
	 * @return string[]
	 */
	public static function html_keys() {
		return array( 'history', 'significance', 'legend', 'katha', 'ab_story_text', 'ek_about', 'aarti', 'prayer' );
	}

	/**
	 * Describe an attachment: id, alt and URLs of the common sizes.
	 *
	 * @param int $attachment_id Attachment ID.
	 * @return array|null Null when it is not an image.
	 */
	public static function image( $attachment_id ) {
		$attachment_id = absint( $attachment_id );
		if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
			return null;
		}
		$sizes = array();
		foreach ( array( 'thumbnail', 'medium', 'large', 'full' ) as $size ) {
			$src = wp_get_attachment_image_src( $attachment_id, $size );
			if ( $src ) {
				$sizes[ $size ] = array(
					'url'    => $src[0],
					'width'  => (int) $src[1],
					'height' => (int) $src[2],
				);
			}
		}
		return array(
			'id'    => $attachment_id,
			'alt'   => (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ),
			'url'   => isset( $sizes['full'] ) ? $sizes['full']['url'] : '',
			'sizes' => $sizes,
		);
	}

	/**
	 * Featured image of a post.
	 *
	 * @param int $post_id Post ID.
	 * @return array|null
	 */
	public static function featured_image( $post_id ) {
		return self::image( (int) get_post_thumbnail_id( $post_id ) );
	}

	/**
	 * Terms of a post in a taxonomy.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $taxonomy Taxonomy.
	 * @return array[] Each: id, slug, name, url.
	 */
	public static function terms( $post_id, $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );
		if ( ! is_array( $terms ) ) {
			return array();
		}
		return array_map( array( __CLASS__, 'term' ), array_values( $terms ) );
	}

	/**
	 * One term.
	 *
	 * @param WP_Term $term Term.
	 * @return array
	 */
	public static function term( $term ) {
		$link = get_term_link( $term );
		return array(
			'id'    => (int) $term->term_id,
			'slug'  => $term->slug,
			'name'  => $term->name,
			'count' => (int) $term->count,
			'url'   => is_wp_error( $link ) ? '' : $link,
		);
	}

	/**
	 * All meta of a post that starts with a prefix, cleaned for output.
	 *
	 * Image fields become image objects, multi-line fields arrays of lines and
	 * HTML fields are filtered with wp_kses_post().
	 *
	 * @param int    $post_id Post ID.
	 * @param string $prefix  Meta prefix.
	 * @return array<string,mixed>
	 */
	public static function meta( $post_id, $prefix ) {
		$out = array();
		foreach ( (array) get_post_meta( $post_id ) as $key => $values ) {
			if ( 0 !== strpos( $key, $prefix ) ) {
				continue;
			}
			$id = substr( $key, strlen( $prefix ) );
			// "_pv_" also prefixes "_pv_t_" and "_pv_pg_" keys: skip those on vidhis.
			if ( self::VIDHI_PREFIX === $prefix && ( 0 === strpos( $id, 't_' ) || 0 === strpos( $id, 'pg_' ) ) ) {
				continue;
			}
			if ( in_array( $id, self::HIDDEN, true ) || '' === $id ) {
				continue;
			}
			$out[ $id ] = self::clean( $id, maybe_unserialize( $values[0] ) );
		}
		ksort( $out );
		return $out;
	}

	/**
	 * Clean one stored value (recursive for repeater rows).
	 *
	 * @param string $id    Field id.
	 * @param mixed  $value Stored value.
	 * @return mixed
	 */
	public static function clean( $id, $value ) {
		if ( is_array( $value ) ) {
			$clean = array();
			foreach ( $value as $k => $v ) {
				$clean[ $k ] = self::clean( is_int( $k ) ? $id : (string) $k, $v );
			}
			return $clean;
		}
		if ( preg_match( '/(^|_)(image|photo)$/', $id ) && is_numeric( $value ) ) {
			$image = self::image( (int) $value );
			return $image ? $image : null;
		}
		if ( in_array( $id, self::line_keys(), true ) && is_string( $value ) ) {
			return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $value ) ), 'strlen' ) );
		}
		if ( in_array( $id, self::html_keys(), true ) && is_string( $value ) ) {
			return wp_kses_post( $value );
		}
		if ( is_numeric( $value ) && ! is_string( $value ) ) {
			return $value + 0;
		}
		if ( is_string( $value ) && preg_match( '/^-?\d+(\.\d+)?$/', $value ) && preg_match( '/(latitude|longitude|number)$/', $id ) ) {
			return $value + 0;
		}
		return $value;
	}

	/**
	 * Common fields of a post shown in lists.
	 *
	 * @param WP_Post $post Post.
	 * @return array
	 */
	public static function base( $post ) {
		return array(
			'id'       => (int) $post->ID,
			'slug'     => $post->post_name,
			'title'    => get_the_title( $post ),
			'url'      => get_permalink( $post ),
			'excerpt'  => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'image'    => self::featured_image( $post->ID ),
			'date'     => mysql_to_rfc3339( $post->post_date_gmt ),
			'modified' => mysql_to_rfc3339( $post->post_modified_gmt ),
		);
	}

	/**
	 * Turn a stored badge / best-day value into a label. Known slugs ("festival-special")
	 * become "Festival Special"; custom text the editor typed is returned unchanged.
	 *
	 * @param string $value Stored value.
	 * @return string
	 */
	public static function label_of( $value ) {
		$value = (string) $value;
		return preg_match( '/^[a-z0-9-]+$/', $value ) ? ucwords( str_replace( '-', ' ', $value ) ) : $value;
	}

	/**
	 * A list of stored values (always an array; older sites stored one string) as
	 * `array( value, label )` pairs.
	 *
	 * @param mixed $values Stored value(s).
	 * @return array[]
	 */
	public static function value_list( $values ) {
		if ( is_string( $values ) ) {
			$values = '' === trim( $values ) ? array() : array( $values );
		}
		$out = array();
		foreach ( (array) $values as $value ) {
			if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
				$value = sanitize_title( (string) $value ) === strtolower( (string) $value ) ? strtolower( (string) $value ) : (string) $value;
				$out[] = array(
					'value' => $value,
					'label' => self::label_of( $value ),
				);
			}
		}
		return $out;
	}

	/**
	 * Automatic reading time of a vidhi, from the word count the theme stores on save.
	 *
	 * @param int $post_id Vidhi ID.
	 * @return array{minutes:int,words:int,label:string}
	 */
	public static function reading_time( $post_id ) {
		$words   = (int) get_post_meta( $post_id, '_pv_reading_words', true );
		$wpm     = max( 100, min( 400, (int) get_theme_mod( 'reading_speed', 200 ) ) );
		$minutes = $words > 0 ? max( 1, (int) ceil( $words / $wpm ) ) : 0;
		return array(
			'minutes' => $minutes,
			'words'   => $words,
			/* translators: %d: minutes. */
			'label'   => $minutes ? sprintf( _n( '%d min read', '%d min read', $minutes, 'pooja-vidhi-api' ), $minutes ) : '',
		);
	}

	/**
	 * A pooja vidhi.
	 *
	 * @param WP_Post $post Vidhi post.
	 * @param bool    $full Include all fields and the content.
	 * @return array
	 */
	public static function vidhi( $post, $full = false ) {
		$meta = self::meta( $post->ID, self::VIDHI_PREFIX );
		$item = self::base( $post );

		$item['deities']       = self::terms( $post->ID, 'deity' );
		$item['types']         = self::terms( $post->ID, 'pooja_type' );
		$badges                = self::value_list( isset( $meta['badge'] ) ? $meta['badge'] : array() );
		$subtitle_html         = isset( $meta['subtitle'] ) ? wp_kses( (string) $meta['subtitle'], array( 'a' => array( 'href' => true ), 'strong' => array(), 'b' => array(), 'em' => array(), 'i' => array(), 'mark' => array(), 'span' => array( 'class' => true ), 'br' => array() ) ) : '';
		$item['badge']         = $badges ? $badges[0]['label'] : ''; // First badge (kept for older apps).
		$item['badges']        = $badges;
		$item['subtitle']      = trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( array( '<br>', '<br/>', '<br />' ), ' ', $subtitle_html ) ) ) );
		$item['subtitle_html'] = $subtitle_html;
		$item['muhurat']       = isset( $meta['muhurat'] ) ? $meta['muhurat'] : '';
		$item['best_day']      = self::value_list( isset( $meta['best_day'] ) ? $meta['best_day'] : array() );
		$item['reading_time']  = self::reading_time( $post->ID );
		$item['duration']      = isset( $meta['duration'] ) ? $meta['duration'] : '';
		$item['difficulty']    = isset( $meta['difficulty'] ) ? $meta['difficulty'] : '';
		$item['festival_date'] = isset( $meta['festival_date'] ) ? $meta['festival_date'] : '';
		$item['featured']      = ! empty( $meta['featured'] );

		if ( $full ) {
			$item['content'] = apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			$item['fields']  = $meta;
		}
		return $item;
	}

	/**
	 * A temple.
	 *
	 * @param WP_Post $post Temple post.
	 * @param bool    $full Include all fields and the content.
	 * @return array
	 */
	public static function temple( $post, $full = false ) {
		$meta = self::meta( $post->ID, self::TEMPLE_PREFIX );
		$item = self::base( $post );

		$item['tagline']  = isset( $meta['tagline'] ) ? $meta['tagline'] : '';
		$item['deity']    = isset( $meta['deity'] ) ? $meta['deity'] : '';
		$item['city']     = isset( $meta['city'] ) ? $meta['city'] : '';
		$item['state']    = isset( $meta['state'] ) ? $meta['state'] : '';
		$item['country']  = isset( $meta['country'] ) ? $meta['country'] : 'India';
		$item['types']    = self::terms( $post->ID, 'temple_type' );
		$item['featured'] = ! empty( $meta['featured'] );
		$item['timings']  = isset( $meta['timings'] ) ? $meta['timings'] : '';
		$item['best_time'] = isset( $meta['best_time'] ) ? $meta['best_time'] : '';
		$item['location'] = null;
		if ( isset( $meta['latitude'], $meta['longitude'] ) && '' !== $meta['latitude'] && '' !== $meta['longitude'] ) {
			$item['location'] = array(
				'latitude'  => (float) $meta['latitude'],
				'longitude' => (float) $meta['longitude'],
			);
		}

		if ( $full ) {
			$item['content'] = apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			$item['fields']  = $meta;
		}
		return $item;
	}

	/**
	 * Page (template) fields: every `_pv_pg_*` value of a page, cleaned.
	 *
	 * @param WP_Post $page Page.
	 * @return array
	 */
	public static function page( $page ) {
		$template = (string) get_page_template_slug( $page );
		return array(
			'id'       => (int) $page->ID,
			'slug'     => $page->post_name,
			'title'    => get_the_title( $page ),
			'url'      => get_permalink( $page ),
			'template' => $template ? basename( $template, '.php' ) : 'default',
			'content'  => apply_filters( 'the_content', $page->post_content ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			'fields'   => self::meta( $page->ID, self::PAGE_PREFIX ),
		);
	}

	/**
	 * The page that uses a theme page template (about, temples, ekadashi...).
	 *
	 * @param string $key Template key (file name without "template-" and ".php").
	 * @return WP_Post|null
	 */
	public static function page_by_template( $key ) {
		$key = sanitize_key( $key );
		$id  = (int) get_option( 'pv_page_' . $key );
		if ( $id && 'publish' === get_post_status( $id ) && 'page' === get_post_type( $id ) ) {
			return get_post( $id );
		}
		$found = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'no_found_rows'  => true,
				'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 'page-templates/template-' . $key . '.php', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		return $found ? $found[0] : null;
	}

	/**
	 * The 24 Ekadashis (rows of the Ekadashi page), with computed fields.
	 *
	 * Adds: index (1-based), slug, paksha_label and days_until (null when no date).
	 *
	 * @return array[]
	 */
	public static function ekadashi_rows() {
		$page = self::page_by_template( 'ekadashi' );
		if ( ! $page ) {
			return array();
		}
		$rows = maybe_unserialize( get_post_meta( $page->ID, self::PAGE_PREFIX . 'ek_list', true ) );
		if ( ! is_array( $rows ) ) {
			return array();
		}
		$today = current_datetime()->format( 'Y-m-d' );
		$out   = array();
		foreach ( array_values( array_filter( $rows, 'is_array' ) ) as $i => $row ) {
			$date   = isset( $row['date'] ) ? (string) $row['date'] : '';
			$name   = isset( $row['name'] ) ? (string) $row['name'] : '';
			$out[]  = array(
				'index'         => $i + 1,
				'slug'          => sanitize_title( $name ),
				'name'          => $name,
				'also_known_as' => isset( $row['aka'] ) ? (string) $row['aka'] : '',
				'month'         => isset( $row['month'] ) ? (string) $row['month'] : '',
				'paksha'        => ( isset( $row['paksha'] ) && 'krishna' === $row['paksha'] ) ? 'krishna' : 'shukla',
				'paksha_label'  => ( isset( $row['paksha'] ) && 'krishna' === $row['paksha'] ) ? 'Krishna Paksha' : 'Shukla Paksha',
				'deity'         => 'Lord Vishnu',
				'next_date'     => $date,
				'days_until'    => '' === $date ? null : (int) floor( ( strtotime( $date . ' 12:00:00 UTC' ) - strtotime( $today . ' 12:00:00 UTC' ) ) / DAY_IN_SECONDS ),
				'summary'       => isset( $row['summary'] ) ? (string) $row['summary'] : '',
				'katha'         => isset( $row['katha'] ) ? (string) $row['katha'] : '',
				'benefit'       => isset( $row['benefit'] ) ? (string) $row['benefit'] : '',
			);
		}
		return $out;
	}
}

<?php
/**
 * Automatic reading time for pooja vidhis.
 *
 * There is no "reading time" field in the admin any more. Whenever a vidhi is saved,
 * every piece of text in the "Pooja Vidhi Details" box (subtitle, badges, samagri, steps,
 * mantras, aarti, katha, prayer, FAQs ...) plus the editor content is collected into
 * one text, words are counted and the number is stored. The minutes are worked out when
 * the page is shown, so changing the reading speed in Theme Settings takes effect
 * immediately without re-saving anything.
 *
 * How the count works:
 *  - Fields set `reading => false` (audio, video, links...) are skipped; only text-like
 *    fields (text, textarea, html, select, multiselect and repeaters of them) are read.
 *  - A field can set `reading_weight` (default 1). Sanskrit mantra text uses 2 because it
 *    is read about twice as slowly.
 *  - Words are counted with a Unicode pattern, so Devanagari and accented text work.
 *  - minutes = ceil( weighted words / words per minute ), at least 1.
 *
 * Filters: `pv_reading_time_segments` (adjust the collected text), `pv_reading_speed`.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Reading_Time
 */
class PV_Reading_Time {

	/** Post meta key holding the stored weighted word count. */
	const META_WORDS = '_pv_reading_words';

	/** Legacy meta key of the removed "Reading time" text field. */
	const LEGACY_META = '_pv_reading_time';

	/**
	 * Hook the recalculation and the admin list column.
	 *
	 * @return void
	 */
	public static function init() {
		// "save_post" runs after PV_Meta has saved the fields (priority 99 = last).
		add_action( 'save_post', array( __CLASS__, 'on_save' ), 99, 2 );
		add_action( 'rest_after_insert_' . PV_Post_Type::POST_TYPE, array( __CLASS__, 'on_rest_save' ) );
		add_filter( 'manage_' . PV_Post_Type::POST_TYPE . '_posts_columns', array( __CLASS__, 'admin_column' ) );
		add_action( 'manage_' . PV_Post_Type::POST_TYPE . '_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
	}

	/* ---------------------------------------------------------------------
	 * Collecting the text
	 * ------------------------------------------------------------------ */

	/**
	 * Collect all readable text of a vidhi as segments.
	 *
	 * Each segment is `array( 'field' => id, 'text' => plain text, 'weight' => float )`.
	 * The post editor content is added as the segment "content".
	 *
	 * @param int $post_id Vidhi ID.
	 * @return array[] Segments.
	 */
	public static function segments( $post_id ) {
		$segments = array();

		foreach ( PV_Meta::vidhi_fields() as $field ) {
			$field = PV_Fields::normalize( $field );
			$value = get_post_meta( $post_id, PV_Meta::VIDHI_PREFIX . $field['id'], true );
			self::walk( $field, $value, $segments );
		}

		$content = (string) get_post_field( 'post_content', $post_id );
		if ( '' !== trim( $content ) ) {
			$segments[] = array(
				'field'  => 'content',
				'text'   => self::plain( strip_shortcodes( $content ) ),
				'weight' => 1.0,
			);
		}

		/**
		 * Filter the segments that make up the reading time.
		 *
		 * @param array[] $segments Segments (field, text, weight).
		 * @param int     $post_id  Vidhi ID.
		 */
		return (array) apply_filters( 'pv_reading_time_segments', $segments, $post_id );
	}

	/**
	 * Add the text of one field (and its repeater rows) to the segment list.
	 *
	 * @param array $field    Normalised field definition.
	 * @param mixed $value    Stored value.
	 * @param array $segments Segment list (by reference).
	 * @param float $parent   Weight inherited from a parent repeater.
	 * @return void
	 */
	private static function walk( array $field, $value, array &$segments, $parent = 1.0 ) {
		if ( ! $field['reading'] ) {
			return;
		}
		$weight = $parent * max( 0.1, (float) $field['reading_weight'] );

		switch ( $field['type'] ) {
			case 'text':
			case 'textarea':
			case 'html':
				if ( is_scalar( $value ) && '' !== trim( (string) $value ) ) {
					$segments[] = array(
						'field'  => $field['id'],
						'text'   => self::plain( (string) $value ),
						'weight' => $weight,
					);
				}
				break;

			case 'select':
				$options = (array) $field['options'];
				if ( is_scalar( $value ) && isset( $options[ $value ] ) && '' !== (string) $value ) {
					$segments[] = array(
						'field'  => $field['id'],
						'text'   => (string) $options[ $value ],
						'weight' => $weight,
					);
				}
				break;

			case 'multiselect':
				$options = (array) $field['options'];
				$labels  = array();
				foreach ( PV_Fields::sanitize_multiselect( $value, $field ) as $item ) {
					$labels[] = isset( $options[ $item ] ) ? (string) $options[ $item ] : (string) $item;
				}
				if ( $labels ) {
					$segments[] = array(
						'field'  => $field['id'],
						'text'   => implode( ' ', $labels ),
						'weight' => $weight,
					);
				}
				break;

			case 'repeater':
				foreach ( is_array( $value ) ? $value : array() as $row ) {
					if ( ! is_array( $row ) ) {
						continue;
					}
					foreach ( $field['fields'] as $sub ) {
						$sub = PV_Fields::normalize( $sub );
						self::walk( $sub, isset( $row[ $sub['id'] ] ) ? $row[ $sub['id'] ] : '', $segments, $weight );
					}
				}
				break;
		}
	}

	/**
	 * Plain text of an HTML or text value: tags removed, entities decoded, spaces collapsed.
	 *
	 * @param string $html Raw value.
	 * @return string
	 */
	private static function plain( $html ) {
		$text = wp_strip_all_tags( str_replace( array( '<br>', '<br/>', '<br />', '</p>', '</li>' ), ' ', $html ) );
		$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
	}

	/**
	 * Everything on the edit screen as ONE text (segments joined with line breaks).
	 * Handy for previews, exports and the `pv_reading_time_text` filter.
	 *
	 * @param int $post_id Vidhi ID.
	 * @return string
	 */
	public static function text( $post_id ) {
		$parts = array();
		foreach ( self::segments( $post_id ) as $segment ) {
			$parts[] = $segment['text'];
		}
		/**
		 * Filter the combined text.
		 *
		 * @param string $text    All text of the vidhi.
		 * @param int    $post_id Vidhi ID.
		 */
		return (string) apply_filters( 'pv_reading_time_text', implode( "\n", $parts ), $post_id );
	}

	/* ---------------------------------------------------------------------
	 * Counting
	 * ------------------------------------------------------------------ */

	/**
	 * Count words in a text (Unicode aware; "don't" and "well-known" count once).
	 *
	 * @param string $text Plain text.
	 * @return int
	 */
	public static function count_words( $text ) {
		$found = preg_match_all( "/[\p{L}\p{M}\p{N}]+(?:['’\-][\p{L}\p{M}\p{N}]+)*/u", (string) $text, $matches );
		return $found ? (int) $found : 0;
	}

	/**
	 * Weighted word count of a vidhi (words x weight of each field, rounded up).
	 *
	 * @param int $post_id Vidhi ID.
	 * @return int
	 */
	public static function calculate( $post_id ) {
		$total = 0.0;
		foreach ( self::segments( $post_id ) as $segment ) {
			$total += self::count_words( $segment['text'] ) * (float) $segment['weight'];
		}
		return (int) ceil( $total );
	}

	/**
	 * Calculate and store the word count of a vidhi.
	 *
	 * @param int $post_id Vidhi ID.
	 * @return int The stored weighted word count.
	 */
	public static function recalculate( $post_id ) {
		$words = self::calculate( $post_id );
		update_post_meta( $post_id, self::META_WORDS, $words );
		return $words;
	}

	/* ---------------------------------------------------------------------
	 * Reading
	 * ------------------------------------------------------------------ */

	/**
	 * Words per minute used for the estimate (Theme Settings, 100-400, default 200).
	 *
	 * @return int
	 */
	public static function speed() {
		$wpm = function_exists( 'pv_option' ) ? (int) pv_option( 'reading_speed' ) : 200;
		$wpm = $wpm > 0 ? $wpm : 200;
		return max( 100, min( 400, (int) apply_filters( 'pv_reading_speed', $wpm ) ) );
	}

	/**
	 * Weighted word count: the stored value, calculated (and stored) when missing.
	 *
	 * @param int $post_id Vidhi ID.
	 * @return int
	 */
	public static function words( $post_id ) {
		$stored = get_post_meta( $post_id, self::META_WORDS, true );
		if ( '' !== $stored && false !== $stored ) {
			return (int) $stored;
		}
		return 'publish' === get_post_status( $post_id ) ? self::recalculate( $post_id ) : self::calculate( $post_id );
	}

	/**
	 * Reading time in whole minutes (0 when the vidhi has no text at all).
	 *
	 * @param int $post_id Vidhi ID (default: current post).
	 * @return int
	 */
	public static function minutes( $post_id = 0 ) {
		$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
		$words   = self::words( $post_id );
		return $words > 0 ? max( 1, (int) ceil( $words / self::speed() ) ) : 0;
	}

	/**
	 * "8 min read" (translated), or an empty string when there is nothing to read.
	 *
	 * @param int $post_id Vidhi ID (default: current post).
	 * @return string
	 */
	public static function label( $post_id = 0 ) {
		$minutes = self::minutes( $post_id );
		if ( ! $minutes ) {
			return '';
		}
		/* translators: %d: estimated reading time in minutes. */
		return sprintf( _n( '%d min read', '%d min read', $minutes, 'pooja-vidhi' ), $minutes );
	}

	/* ---------------------------------------------------------------------
	 * Hooks
	 * ------------------------------------------------------------------ */

	/**
	 * Recalculate after a vidhi is saved in the admin.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @return void
	 */
	public static function on_save( $post_id, $post ) {
		if ( PV_Post_Type::POST_TYPE !== $post->post_type || wp_is_post_revision( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return;
		}
		self::recalculate( $post_id );
	}

	/**
	 * Recalculate after a save through the REST API (meta is written after save_post there).
	 *
	 * @param WP_Post $post Saved post.
	 * @return void
	 */
	public static function on_rest_save( $post ) {
		self::recalculate( $post->ID );
	}

	/**
	 * One-time upgrade: remove the old "Reading time" field values and calculate the new
	 * count for every vidhi.
	 *
	 * @return int Number of vidhis processed.
	 */
	public static function upgrade_all() {
		delete_post_meta_by_key( self::LEGACY_META );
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
			self::recalculate( (int) $id );
		}
		return count( $ids );
	}

	/* ---------------------------------------------------------------------
	 * Admin list column
	 * ------------------------------------------------------------------ */

	/**
	 * Add a read-only "Reading time" column to the vidhi list.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public static function admin_column( $columns ) {
		$columns['pv_reading'] = __( 'Reading time', 'pooja-vidhi' );
		return $columns;
	}

	/**
	 * Output the reading-time cell.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Vidhi ID.
	 * @return void
	 */
	public static function admin_column_content( $column, $post_id ) {
		if ( 'pv_reading' !== $column ) {
			return;
		}
		$label = self::label( $post_id );
		echo '' !== $label ? esc_html( $label ) . ' <span class="description">(' . esc_html( number_format_i18n( self::words( $post_id ) ) ) . ' ' . esc_html__( 'words', 'pooja-vidhi' ) . ')</span>' : '&ndash;';
	}
}

if ( ! function_exists( 'pv_reading_time' ) ) :
	/**
	 * Reading time of a vidhi: minutes, weighted words and a translated label.
	 *
	 * @param int $post_id Vidhi ID (default: current post).
	 * @return array{minutes:int,words:int,label:string}
	 */
	function pv_reading_time( $post_id = 0 ) {
		$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
		return array(
			'minutes' => PV_Reading_Time::minutes( $post_id ),
			'words'   => PV_Reading_Time::words( $post_id ),
			'label'   => PV_Reading_Time::label( $post_id ),
		);
	}
endif;

<?php
/**
 * Meta boxes + core meta registration for:
 *  - the Pooja Vidhi post type ("Pooja Vidhi Details")
 *  - the static front page ("Home Page Sections")
 *
 * Field definitions live here so a child theme can extend them with the
 * `pv_vidhi_fields` and `pv_home_fields` filters.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Meta
 */
class PV_Meta {

	const VIDHI_PREFIX = '_pv_';
	const HOME_PREFIX  = '_pv_home_';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_meta' ), 11 );
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_boxes' ), 10, 2 );
		add_action( 'save_post', array( __CLASS__, 'save' ), 10, 2 );
	}

	/* ---------------------------------------------------------------------
	 * Field definitions
	 * ------------------------------------------------------------------ */

	/**
	 * Tabs shown in the Pooja Vidhi box.
	 *
	 * @return array<string,string>
	 */
	public static function vidhi_tabs() {
		return array(
			'overview' => __( 'Overview', 'pooja-vidhi' ),
			'samagri'  => __( 'Samagri', 'pooja-vidhi' ),
			'vidhi'    => __( 'Vidhi & Benefits', 'pooja-vidhi' ),
			'mantras'  => __( 'Mantras', 'pooja-vidhi' ),
			'aarti'    => __( 'Aarti', 'pooja-vidhi' ),
			'katha'    => __( 'Katha & Prayer', 'pooja-vidhi' ),
			'faq'      => __( 'FAQs', 'pooja-vidhi' ),
		);
	}

	/**
	 * Badge choices (stored value => label) for the Badges field.
	 *
	 * Editors can also type their own badge. Child themes can change the list with the
	 * `pv_badge_options` filter.
	 *
	 * @return array<string,string>
	 */
	public static function badge_options() {
		return (array) apply_filters(
			'pv_badge_options',
			array(
				'featured'          => __( 'Featured', 'pooja-vidhi' ),
				'popular'           => __( 'Popular', 'pooja-vidhi' ),
				'upcoming'          => __( 'Upcoming', 'pooja-vidhi' ),
				'new'               => __( 'New', 'pooja-vidhi' ),
				'trending'          => __( 'Trending', 'pooja-vidhi' ),
				'festival-special'  => __( 'Festival Special', 'pooja-vidhi' ),
				'beginner-friendly' => __( 'Beginner Friendly', 'pooja-vidhi' ),
				'must-do'           => __( 'Must Do', 'pooja-vidhi' ),
				'family'            => __( 'For the Family', 'pooja-vidhi' ),
			)
		);
	}

	/**
	 * Best-day choices (stored value => label): the seven weekdays and common tithis.
	 * Filter: `pv_best_day_options`. Weekday keys are monday..sunday (used for the
	 * "Auspicious today" highlight).
	 *
	 * @return array<string,string>
	 */
	public static function best_day_options() {
		return (array) apply_filters(
			'pv_best_day_options',
			array(
				'monday'    => __( 'Monday', 'pooja-vidhi' ),
				'tuesday'   => __( 'Tuesday', 'pooja-vidhi' ),
				'wednesday' => __( 'Wednesday', 'pooja-vidhi' ),
				'thursday'  => __( 'Thursday', 'pooja-vidhi' ),
				'friday'    => __( 'Friday', 'pooja-vidhi' ),
				'saturday'  => __( 'Saturday', 'pooja-vidhi' ),
				'sunday'    => __( 'Sunday', 'pooja-vidhi' ),
				'purnima'   => __( 'Purnima (full moon)', 'pooja-vidhi' ),
				'amavasya'  => __( 'Amavasya (new moon)', 'pooja-vidhi' ),
				'ekadashi'  => __( 'Ekadashi', 'pooja-vidhi' ),
				'pradosh'   => __( 'Pradosh', 'pooja-vidhi' ),
				'chaturthi' => __( 'Chaturthi', 'pooja-vidhi' ),
				'ashtami'   => __( 'Ashtami', 'pooja-vidhi' ),
				'navami'    => __( 'Navami', 'pooja-vidhi' ),
			)
		);
	}

	/**
	 * Fields of a Pooja Vidhi (flat list; `tab` groups them in the UI).
	 *
	 * @return array[]
	 */
	public static function vidhi_fields() {
		static $fields = null;
		if ( null !== $fields ) {
			return $fields;
		}

		$fields = array(

			/*
			 * ---------------------------------------------------------------------
			 * OVERVIEW tab
			 * ---------------------------------------------------------------------
			 */

			/**
			 * Short subtitle.
			 *
			 * Meta key : `_pv_subtitle`
			 * Type     : html, compact editor (bold, italic, links) saved as inline HTML.
			 * Output   : hero text on the single page and in the home slider (formatting
			 *            kept); plain text on cards, search results, schema.org and the REST API.
			 */
			array(
				'id'           => 'subtitle',
				'tab'          => 'overview',
				'type'         => 'html',
				'editor'       => 'inline',
				'allowed_html' => 'inline',
				'rows'         => 3,
				'label'        => __( 'Short subtitle', 'pooja-vidhi' ),
				'desc'         => __( 'A line or two under the title. Bold, italic and links are allowed.', 'pooja-vidhi' ),
			),

			/**
			 * Badges.
			 *
			 * Meta key : `_pv_badge` (array of strings; older sites stored one string)
			 * Type     : multiselect (Select2) with the option to type your own badge.
			 * Output   : coloured chips on cards and the hero eyebrow; `badges` in the REST API.
			 * Options  : see PV_Meta::badge_options() / filter `pv_badge_options`.
			 */
			array(
				'id'          => 'badge',
				'tab'         => 'overview',
				'type'        => 'multiselect',
				'tags'        => true,
				'limit'       => 5,
				'options'     => self::badge_options(),
				'label'       => __( 'Badges', 'pooja-vidhi' ),
				'placeholder' => __( 'Choose or type a badge', 'pooja-vidhi' ),
				'desc'        => __( 'Up to five. Pick from the list or type your own and press Enter.', 'pooja-vidhi' ),
			),

			/**
			 * Duration.
			 *
			 * Meta key : `_pv_duration`
			 * Type     : text (max 60 characters), e.g. "45 minutes".
			 * Output   : "Quick facts" card on the single page; `duration` in the REST API.
			 */
			array(
				'id'          => 'duration',
				'tab'         => 'overview',
				'type'        => 'text',
				'label'       => __( 'Duration', 'pooja-vidhi' ),
				'placeholder' => __( 'e.g. 45 minutes', 'pooja-vidhi' ),
				'maxlength'   => 60,
			),

			/**
			 * Difficulty.
			 *
			 * Meta key : `_pv_difficulty`
			 * Type     : select (easy, medium, advanced).
			 * Output   : "Quick facts" card; `difficulty` in the REST API.
			 */
			array(
				'id'      => 'difficulty',
				'tab'     => 'overview',
				'type'    => 'select',
				'label'   => __( 'Difficulty', 'pooja-vidhi' ),
				'options' => array(
					''         => __( '— Select —', 'pooja-vidhi' ),
					'easy'     => __( 'Easy', 'pooja-vidhi' ),
					'medium'   => __( 'Medium', 'pooja-vidhi' ),
					'advanced' => __( 'Advanced', 'pooja-vidhi' ),
				),
			),

			/**
			 * Best muhurat (time of day).
			 *
			 * Meta key : `_pv_muhurat`
			 * Type     : text (max 120 characters), e.g. "Brahma Muhurat, before sunrise".
			 * Output   : "Best muhurat" in the quick facts; `muhurat` in the REST API.
			 * Note     : the best day(s) are a separate field, `_pv_best_day`.
			 */
			array(
				'id'          => 'muhurat',
				'tab'         => 'overview',
				'type'        => 'text',
				'label'       => __( 'Best muhurat (time)', 'pooja-vidhi' ),
				'placeholder' => __( 'e.g. Brahma Muhurat, before sunrise', 'pooja-vidhi' ),
				'maxlength'   => 120,
			),

			/**
			 * Best day(s).
			 *
			 * Meta key : `_pv_best_day` (array of strings)
			 * Type     : multiselect (Select2): weekdays and common tithis, or type your own.
			 * Output   : "Best day" chips in the quick facts, with an "Auspicious today"
			 *            highlight when today's weekday is listed; `best_day` in the REST API.
			 * Options  : see PV_Meta::best_day_options() / filter `pv_best_day_options`.
			 */
			array(
				'id'          => 'best_day',
				'tab'         => 'overview',
				'type'        => 'multiselect',
				'tags'        => true,
				'limit'       => 8,
				'options'     => self::best_day_options(),
				'label'       => __( 'Best day(s)', 'pooja-vidhi' ),
				'placeholder' => __( 'Choose or type a day or tithi', 'pooja-vidhi' ),
				'desc'        => __( 'Weekdays or tithis such as Ekadashi or Purnima. Separate from the muhurat above.', 'pooja-vidhi' ),
			),

			/**
			 * Festival / pooja date.
			 *
			 * Meta key : `_pv_festival_date` (Y-m-d)
			 * Type     : date.
			 * Output   : "upcoming" list on the home page, Festival Calendar page, quick facts,
			 *            `festival_date` in the REST API.
			 */
			array(
				'id'    => 'festival_date',
				'tab'   => 'overview',
				'type'  => 'date',
				'label' => __( 'Festival / pooja date', 'pooja-vidhi' ),
				'desc'  => __( 'Used to list "upcoming" vidhis on the home page and the festival calendar.', 'pooja-vidhi' ),
			),

			/**
			 * Video URL.
			 *
			 * Meta key : `_pv_video_url`
			 * Type     : url (YouTube, Vimeo or a media file).
			 * Output   : embedded video in the overview section.
			 */
			array(
				'id'      => 'video_url',
				'tab'     => 'overview',
				'type'    => 'url',
				'label'   => __( 'Video URL (YouTube / Vimeo / file)', 'pooja-vidhi' ),
				'reading' => false,
			),

			/**
			 * Featured toggle.
			 *
			 * Meta key : `_pv_featured` ("1" / "0")
			 * Type     : toggle.
			 * Output   : featured vidhis fill the home hero slider; `featured` in the REST API.
			 *
			 * Reading time has no field: it is calculated automatically from all the text on
			 * this screen (see PV_Reading_Time).
			 */
			array(
				'id'    => 'featured',
				'tab'   => 'overview',
				'type'  => 'toggle',
				'label' => __( 'Featured (shown in the home hero slider)', 'pooja-vidhi' ),
			),

			/*
			 * ---------------------------------------------------------------------
			 * SAMAGRI tab
			 * ---------------------------------------------------------------------
			 */

			/**
			 * Samagri list.
			 *
			 * Meta key : `_pv_samagri`
			 * Type     : textarea, one item per line.
			 * Output   : tick-off checklist (printable); `samagri` array in the REST API.
			 */
			array(
				'id'    => 'samagri',
				'tab'   => 'samagri',
				'type'  => 'textarea',
				'rows'  => 12,
				'label' => __( 'Samagri list (one item per line)', 'pooja-vidhi' ),
			),

			/*
			 * ---------------------------------------------------------------------
			 * VIDHI tab
			 * ---------------------------------------------------------------------
			 */

			/**
			 * Vidhi steps.
			 *
			 * Meta key : `_pv_steps` (array of rows: title, details)
			 * Type     : repeater, up to 40 steps; details allow basic HTML.
			 * Output   : numbered step cards; `steps` in the REST API.
			 */
			array(
				'id'        => 'steps',
				'tab'       => 'vidhi',
				'type'      => 'repeater',
				'label'     => __( 'Vidhi steps', 'pooja-vidhi' ),
				'add_label' => __( 'Add step', 'pooja-vidhi' ),
				'max'       => 40,
				'fields'    => array(
					/** Step title. Text, max 120 characters. */
					array( 'id' => 'title', 'type' => 'text', 'label' => __( 'Step title', 'pooja-vidhi' ), 'maxlength' => 120 ),
					/** Step details. Basic HTML (wp_kses_post). */
					array( 'id' => 'details', 'type' => 'html', 'rows' => 4, 'label' => __( 'Details (basic HTML allowed)', 'pooja-vidhi' ) ),
				),
			),

			/**
			 * Benefits.
			 *
			 * Meta key : `_pv_benefits`
			 * Type     : textarea, one benefit per line.
			 * Output   : benefits checklist; `benefits` array in the REST API.
			 */
			array(
				'id'    => 'benefits',
				'tab'   => 'vidhi',
				'type'  => 'textarea',
				'rows'  => 6,
				'label' => __( 'Benefits (one per line)', 'pooja-vidhi' ),
			),

			/*
			 * ---------------------------------------------------------------------
			 * MANTRAS tab
			 * ---------------------------------------------------------------------
			 */

			/**
			 * Mantras.
			 *
			 * Meta key : `_pv_mantras` (array of rows)
			 * Type     : repeater, up to 20. Sanskrit text counts double in the reading time
			 *            because it is read more slowly.
			 * Output   : mantra cards with audio player; `mantras` in the REST API.
			 */
			array(
				'id'        => 'mantras',
				'tab'       => 'mantras',
				'type'      => 'repeater',
				'label'     => __( 'Mantras', 'pooja-vidhi' ),
				'add_label' => __( 'Add mantra', 'pooja-vidhi' ),
				'max'       => 20,
				'fields'    => array(
					/** Mantra title. Text, max 120 characters. */
					array( 'id' => 'title', 'type' => 'text', 'label' => __( 'Title', 'pooja-vidhi' ), 'maxlength' => 120 ),
					/** Sanskrit (Devanagari) text. Reading weight 2. */
					array( 'id' => 'sanskrit', 'type' => 'textarea', 'rows' => 3, 'label' => __( 'Sanskrit (Devanagari)', 'pooja-vidhi' ), 'reading_weight' => 2 ),
					/** Roman transliteration. */
					array( 'id' => 'transliteration', 'type' => 'textarea', 'rows' => 3, 'label' => __( 'Transliteration', 'pooja-vidhi' ) ),
					/** Meaning in simple language. */
					array( 'id' => 'meaning', 'type' => 'textarea', 'rows' => 3, 'label' => __( 'Meaning', 'pooja-vidhi' ) ),
					/** Audio file URL (MP3 / OGG). Not counted in the reading time. */
					array( 'id' => 'audio', 'type' => 'media', 'label' => __( 'Audio (MP3 / OGG)', 'pooja-vidhi' ), 'reading' => false ),
				),
			),

			/*
			 * ---------------------------------------------------------------------
			 * AARTI tab
			 * ---------------------------------------------------------------------
			 */

			/**
			 * Aarti title.
			 *
			 * Meta key : `_pv_aarti_title`
			 * Type     : text (max 120 characters).
			 */
			array( 'id' => 'aarti_title', 'tab' => 'aarti', 'type' => 'text', 'label' => __( 'Aarti title', 'pooja-vidhi' ), 'maxlength' => 120 ),

			/**
			 * Aarti lyrics.
			 *
			 * Meta key : `_pv_aarti`
			 * Type     : textarea; a blank line starts a new verse.
			 */
			array( 'id' => 'aarti', 'tab' => 'aarti', 'type' => 'textarea', 'rows' => 14, 'label' => __( 'Aarti lyrics (blank line = new verse)', 'pooja-vidhi' ) ),

			/**
			 * Aarti audio.
			 *
			 * Meta key : `_pv_aarti_audio`
			 * Type     : media (URL of an audio file). Not part of the reading time.
			 */
			array( 'id' => 'aarti_audio', 'tab' => 'aarti', 'type' => 'media', 'label' => __( 'Aarti audio', 'pooja-vidhi' ), 'reading' => false ),

			/*
			 * ---------------------------------------------------------------------
			 * KATHA + PRAYER tab
			 * ---------------------------------------------------------------------
			 */

			/**
			 * Katha title.
			 *
			 * Meta key : `_pv_katha_title`
			 * Type     : text (max 120 characters).
			 */
			array( 'id' => 'katha_title', 'tab' => 'katha', 'type' => 'text', 'label' => __( 'Katha title', 'pooja-vidhi' ), 'maxlength' => 120 ),

			/**
			 * Katha (story).
			 *
			 * Meta key : `_pv_katha`
			 * Type     : html with the classic editor; the longest text on most pages and the
			 *            biggest part of the reading time.
			 */
			array( 'id' => 'katha', 'tab' => 'katha', 'type' => 'html', 'editor' => true, 'label' => __( 'Katha (story)', 'pooja-vidhi' ) ),

			/**
			 * Closing prayer.
			 *
			 * Meta key : `_pv_prayer`
			 * Type     : textarea.
			 */
			array( 'id' => 'prayer', 'tab' => 'katha', 'type' => 'textarea', 'rows' => 5, 'label' => __( 'Closing prayer', 'pooja-vidhi' ) ),

			/*
			 * ---------------------------------------------------------------------
			 * FAQ tab
			 * ---------------------------------------------------------------------
			 */

			/**
			 * Frequently asked questions.
			 *
			 * Meta key : `_pv_faqs` (array of rows: question, answer)
			 * Type     : repeater, up to 20 questions.
			 * Output   : FAQ accordion + FAQPage schema.org data; `faqs` in the REST API.
			 */
			array(
				'id'        => 'faqs',
				'tab'       => 'faq',
				'type'      => 'repeater',
				'label'     => __( 'Frequently asked questions', 'pooja-vidhi' ),
				'add_label' => __( 'Add question', 'pooja-vidhi' ),
				'max'       => 20,
				'fields'    => array(
					/** Question. Text, max 200 characters. */
					array( 'id' => 'question', 'type' => 'text', 'label' => __( 'Question', 'pooja-vidhi' ), 'maxlength' => 200 ),
					/** Answer. Plain text. */
					array( 'id' => 'answer', 'type' => 'textarea', 'rows' => 3, 'label' => __( 'Answer', 'pooja-vidhi' ) ),
				),
			),
		);

		/**
		 * Filter the Pooja Vidhi meta fields (child themes can add more).
		 *
		 * @param array[] $fields Field definitions. Each needs: id, type, tab.
		 */
		$fields = apply_filters( 'pv_vidhi_fields', $fields );
		return $fields;
	}

	/**
	 * Tabs of the home page box.
	 *
	 * @return array<string,string>
	 */
	public static function home_tabs() {
		return array(
			'hero'       => __( 'Hero slider', 'pooja-vidhi' ),
			'categories' => __( 'Categories', 'pooja-vidhi' ),
			'panchang'   => __( 'Panchang', 'pooja-vidhi' ),
			'steps'      => __( 'Pooja steps', 'pooja-vidhi' ),
			'festivals'  => __( 'Festivals', 'pooja-vidhi' ),
			'temples'    => __( 'Temples', 'pooja-vidhi' ),
			'mantras'    => __( 'Mantras', 'pooja-vidhi' ),
			'samagri'    => __( 'Samagri', 'pooja-vidhi' ),
			'kathas'     => __( 'Kathas', 'pooja-vidhi' ),
			'booking'    => __( 'Booking banner', 'pooja-vidhi' ),
		);
	}

	/**
	 * Fields of the home page box.
	 *
	 * @return array[]
	 */
	public static function home_fields() {
		static $fields = null;
		if ( null !== $fields ) {
			return $fields;
		}

		$fields   = array();
		$toggle   = static function ( $tab ) {
			return array( 'id' => 'show_' . $tab, 'tab' => $tab, 'type' => 'toggle', 'default' => 1, 'label' => __( 'Show this section', 'pooja-vidhi' ) );
		};
		$headings = static function ( $tab ) {
			return array(
				array( 'id' => $tab . '_eyebrow', 'tab' => $tab, 'type' => 'text', 'label' => __( 'Small heading', 'pooja-vidhi' ), 'maxlength' => 60 ),
				array( 'id' => $tab . '_title', 'tab' => $tab, 'type' => 'text', 'label' => __( 'Heading', 'pooja-vidhi' ), 'maxlength' => 120 ),
			);
		};

		// Hero.
		$fields[] = $toggle( 'hero' );
		$fields[] = array( 'id' => 'hero_autoplay', 'tab' => 'hero', 'type' => 'toggle', 'default' => 1, 'label' => __( 'Autoplay', 'pooja-vidhi' ) );
		$fields[] = array( 'id' => 'hero_interval', 'tab' => 'hero', 'type' => 'number', 'min' => 3, 'max' => 20, 'default' => 6, 'label' => __( 'Seconds per slide', 'pooja-vidhi' ) );
		$fields[] = array( 'id' => 'hero_count', 'tab' => 'hero', 'type' => 'number', 'min' => 1, 'max' => 6, 'default' => 3, 'label' => __( 'Number of slides', 'pooja-vidhi' ), 'desc' => __( 'Slides are built from the vidhis marked "Featured".', 'pooja-vidhi' ) );

		// Categories (pooja types), festivals, temples, samagri, kathas: headings only, content comes from posts.
		foreach ( array( 'categories', 'festivals', 'temples', 'samagri', 'kathas' ) as $tab ) {
			$fields[] = $toggle( $tab );
			$fields   = array_merge( $fields, $headings( $tab ) );
		}

		// Panchang repeater.
		$fields[] = $toggle( 'panchang' );
		$fields   = array_merge( $fields, $headings( 'panchang' ) );
		$fields[] = array(
			'id'        => 'panchang_items',
			'tab'       => 'panchang',
			'type'      => 'repeater',
			'label'     => __( 'Panchang details (update daily)', 'pooja-vidhi' ),
			'add_label' => __( 'Add detail', 'pooja-vidhi' ),
			'max'       => 8,
			'fields'    => array(
				array( 'id' => 'icon', 'type' => 'select', 'label' => __( 'Icon', 'pooja-vidhi' ), 'options' => pv_icon_choices() ),
				array( 'id' => 'label', 'type' => 'text', 'label' => __( 'Label', 'pooja-vidhi' ), 'maxlength' => 60 ),
				array( 'id' => 'value', 'type' => 'text', 'label' => __( 'Value', 'pooja-vidhi' ), 'maxlength' => 80 ),
			),
		);

		// Steps repeater.
		$fields[] = $toggle( 'steps' );
		$fields   = array_merge( $fields, $headings( 'steps' ) );
		$fields[] = array(
			'id'        => 'steps_items',
			'tab'       => 'steps',
			'type'      => 'repeater',
			'label'     => __( 'Steps', 'pooja-vidhi' ),
			'add_label' => __( 'Add step', 'pooja-vidhi' ),
			'max'       => 6,
			'fields'    => array(
				array( 'id' => 'title', 'type' => 'text', 'label' => __( 'Title', 'pooja-vidhi' ), 'maxlength' => 80 ),
				array( 'id' => 'text', 'type' => 'textarea', 'rows' => 2, 'label' => __( 'Text', 'pooja-vidhi' ) ),
			),
		);

		// Mantras repeater.
		$fields[] = $toggle( 'mantras' );
		$fields   = array_merge( $fields, $headings( 'mantras' ) );
		$fields[] = array(
			'id'        => 'mantras_items',
			'tab'       => 'mantras',
			'type'      => 'repeater',
			'label'     => __( 'Mantras', 'pooja-vidhi' ),
			'add_label' => __( 'Add mantra', 'pooja-vidhi' ),
			'max'       => 8,
			'fields'    => array(
				array( 'id' => 'icon', 'type' => 'select', 'label' => __( 'Icon', 'pooja-vidhi' ), 'options' => pv_icon_choices() ),
				array( 'id' => 'title', 'type' => 'text', 'label' => __( 'Title', 'pooja-vidhi' ), 'maxlength' => 80 ),
				array( 'id' => 'text', 'type' => 'textarea', 'rows' => 3, 'label' => __( 'Mantra text', 'pooja-vidhi' ) ),
				array( 'id' => 'audio', 'type' => 'media', 'label' => __( 'Audio (MP3 / OGG)', 'pooja-vidhi' ) ),
			),
		);

		// Booking banner.
		$fields[] = $toggle( 'booking' );
		$fields[] = array( 'id' => 'booking_title', 'tab' => 'booking', 'type' => 'text', 'label' => __( 'Heading', 'pooja-vidhi' ), 'maxlength' => 120 );
		$fields[] = array( 'id' => 'booking_text', 'tab' => 'booking', 'type' => 'textarea', 'rows' => 3, 'label' => __( 'Text', 'pooja-vidhi' ) );
		$fields[] = array( 'id' => 'booking_button_text', 'tab' => 'booking', 'type' => 'text', 'label' => __( 'Button text', 'pooja-vidhi' ), 'maxlength' => 40 );
		$fields[] = array( 'id' => 'booking_button_url', 'tab' => 'booking', 'type' => 'url', 'label' => __( 'Button URL', 'pooja-vidhi' ), 'desc' => __( 'Leave empty to link to the Contact page.', 'pooja-vidhi' ) );

		/**
		 * Filter the home page meta fields.
		 *
		 * @param array[] $fields Field definitions.
		 */
		$fields = apply_filters( 'pv_home_fields', $fields );
		return $fields;
	}

	/**
	 * Box configuration.
	 *
	 * @return array[]
	 */
	private static function boxes() {
		return array_merge( self::core_boxes(), PV_Pages::boxes(), PV_Temples::boxes() );
	}

	/**
	 * The vidhi and home page boxes.
	 *
	 * @return array[]
	 */
	private static function core_boxes() {
		return array(
			'vidhi' => array(
				'title'  => __( 'Pooja Vidhi Details', 'pooja-vidhi' ),
				'screen' => PV_Post_Type::POST_TYPE,
				'prefix' => self::VIDHI_PREFIX,
				'tabs'   => self::vidhi_tabs(),
				'fields' => self::vidhi_fields(),
				'only'   => null,
			),
			'home'  => array(
				'title'  => __( 'Home Page Sections', 'pooja-vidhi' ),
				'screen' => 'page',
				'prefix' => self::HOME_PREFIX,
				'tabs'   => self::home_tabs(),
				'fields' => self::home_fields(),
				'only'   => array( __CLASS__, 'is_front_page_post' ),
			),
		);
	}

	/**
	 * Is the post the static front page?
	 *
	 * @param WP_Post $post Post.
	 * @return bool
	 */
	public static function is_front_page_post( $post ) {
		return 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === (int) $post->ID;
	}

	/* ---------------------------------------------------------------------
	 * Hooks
	 * ------------------------------------------------------------------ */

	/**
	 * Register all fields as REST-enabled post meta.
	 *
	 * @return void
	 */
	public static function register_meta() {
		foreach ( self::boxes() as $box ) {
			PV_Fields::register_meta( $box['screen'], $box['prefix'], $box['fields'] );
		}
	}

	/**
	 * Add the meta boxes.
	 *
	 * @param string       $post_type Post type.
	 * @param WP_Post|null $post      Post being edited.
	 * @return void
	 */
	public static function add_boxes( $post_type = '', $post = null ) {
		foreach ( self::boxes() as $id => $box ) {
			// Template boxes only appear on pages that use their template.
			if ( ! empty( $box['hide'] ) && is_callable( $box['only'] ) && ( ! $post instanceof WP_Post || ! call_user_func( $box['only'], $post ) ) ) {
				continue;
			}
			add_meta_box(
				'pv-' . $id,
				$box['title'],
				static function ( $post ) use ( $id, $box ) {
					PV_Meta::render_box( $post, $id, $box );
				},
				$box['screen'],
				'normal',
				'high'
			);
		}
	}

	/**
	 * Render a tabbed box.
	 *
	 * @param WP_Post $post Post.
	 * @param string  $id   Box id.
	 * @param array   $box  Box config.
	 * @return void
	 */
	public static function render_box( $post, $id, array $box ) {
		if ( is_callable( $box['only'] ) && ! call_user_func( $box['only'], $post ) ) {
			echo '<p>' . esc_html__( 'This box is only available on the page selected as "Homepage" in Settings → Reading.', 'pooja-vidhi' ) . '</p>';
			return;
		}
		wp_nonce_field( 'pv_save_' . $id, 'pv_nonce_' . $id );

		echo '<div class="pv-tabs" data-pv-tabs>';
		echo '<div class="pv-tabs__nav" role="tablist">';
		$first = true;
		foreach ( $box['tabs'] as $slug => $label ) {
			printf(
				'<button type="button" role="tab" class="pv-tabs__btn%1$s" data-pv-tab="%2$s" aria-selected="%3$s">%4$s</button>',
				$first ? ' is-active' : '',
				esc_attr( $slug ),
				$first ? 'true' : 'false',
				esc_html( $label )
			);
			$first = false;
		}
		echo '</div>';

		$first = true;
		foreach ( $box['tabs'] as $slug => $label ) {
			echo '<div class="pv-tabs__panel' . ( $first ? ' is-active' : '' ) . '" role="tabpanel" data-pv-panel="' . esc_attr( $slug ) . '">';
			foreach ( $box['fields'] as $field ) {
				$field = PV_Fields::normalize( $field );
				if ( $field['tab'] !== $slug ) {
					continue;
				}
				$key   = $box['prefix'] . $field['id'];
				$value = metadata_exists( 'post', $post->ID, $key ) ? get_post_meta( $post->ID, $key, true ) : $field['default'];
				PV_Fields::render( $field, $value, 'pv_meta[' . $key . ']' );
			}
			echo '</div>';
			$first = false;
		}
		echo '</div>';
	}

	/**
	 * Save every box that belongs to the post (nonce, capability, autosave checks).
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post.
	 * @return void
	 */
	public static function save( $post_id, $post ) {
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( self::boxes() as $id => $box ) {
			if ( $post->post_type !== $box['screen'] ) {
				continue;
			}
			$nonce = isset( $_POST[ 'pv_nonce_' . $id ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'pv_nonce_' . $id ] ) ) : '';
			if ( ! $nonce || ! wp_verify_nonce( $nonce, 'pv_save_' . $id ) ) {
				continue;
			}
			if ( is_callable( $box['only'] ) && ! call_user_func( $box['only'], $post ) ) {
				continue;
			}

			// Raw input is unslashed here and sanitised field-by-field below.
			$input = isset( $_POST['pv_meta'] ) && is_array( $_POST['pv_meta'] ) ? wp_unslash( $_POST['pv_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

			foreach ( $box['fields'] as $field ) {
				$field = PV_Fields::normalize( $field );
				$key   = $box['prefix'] . $field['id'];
				if ( ! array_key_exists( $key, $input ) ) {
					continue; // Field not rendered: leave stored value alone.
				}
				$value = PV_Fields::sanitize( $input[ $key ], $field );

				if ( 'toggle' === $field['type'] ) {
					update_post_meta( $post_id, $key, $value ? '1' : '0' );
				} elseif ( '' === $value || array() === $value || ( 0 === $value && 'attachment' === $field['type'] ) ) {
					delete_post_meta( $post_id, $key );
				} else {
					update_post_meta( $post_id, $key, $value );
				}
			}
		}
	}
}

<?php
/**
 * Page templates and their admin-managed content.
 *
 * Every page template (About, Temples, Services, Gallery, FAQ, Festival
 * Calendar) has a tabbed meta box on the page edit screen. The boxes reuse the
 * theme's own field engine (PV_Fields): the same definition registers the meta
 * for the REST API, renders the control and sanitises the value on save.
 *
 * A box is only shown on pages that use the matching template. Meta keys are
 * `_pv_pg_{field id}`. Add or change fields from a child theme with the
 * `pv_page_fields` filter.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class PV_Pages
 */
class PV_Pages {

	const PREFIX = '_pv_pg_';

	/**
	 * Hooks are registered by PV_Meta (boxes, saving, REST meta); nothing to add here.
	 *
	 * @return void
	 */
	public static function init() {}

	/**
	 * Template key => theme file.
	 *
	 * @return array<string,string>
	 */
	public static function templates() {
		return apply_filters(
			'pv_page_templates',
			array(
				'about'    => 'page-templates/template-about.php',
				'temples'  => 'page-templates/template-temples.php',
				'services' => 'page-templates/template-services.php',
				'gallery'  => 'page-templates/template-gallery.php',
				'faq'      => 'page-templates/template-faq.php',
				'calendar' => 'page-templates/template-calendar.php',
				'ekadashi' => 'page-templates/template-ekadashi.php',
			)
		);
	}

	/**
	 * Template key (about, temples, ...) used by a page, or '' for any other template.
	 *
	 * @param int|WP_Post $post Page.
	 * @return string
	 */
	public static function key_for( $post ) {
		$post = get_post( $post );
		if ( ! $post || 'page' !== $post->post_type ) {
			return '';
		}
		$slug = (string) get_page_template_slug( $post );
		$key  = array_search( $slug, self::templates(), true );
		return false === $key ? '' : (string) $key;
	}

	/**
	 * Meta boxes for PV_Meta (one per template, shown only on matching pages).
	 *
	 * @return array[]
	 */
	public static function boxes() {
		$labels = array(
			'about'    => __( 'About Page Content', 'pooja-vidhi' ),
			'temples'  => __( 'Temples Page Content', 'pooja-vidhi' ),
			'services' => __( 'Services Page Content', 'pooja-vidhi' ),
			'gallery'  => __( 'Gallery Page Content', 'pooja-vidhi' ),
			'faq'      => __( 'FAQ Page Content', 'pooja-vidhi' ),
			'calendar' => __( 'Festival Calendar Content', 'pooja-vidhi' ),
			'ekadashi' => __( 'Ekadashi Guide Content', 'pooja-vidhi' ),
		);
		$boxes  = array();
		foreach ( self::templates() as $key => $file ) {
			$boxes[ 'page_' . $key ] = array(
				'title'  => isset( $labels[ $key ] ) ? $labels[ $key ] : ucfirst( $key ),
				'screen' => 'page',
				'prefix' => self::PREFIX,
				'tabs'   => self::tabs( $key ),
				'fields' => self::fields( $key ),
				'only'   => static function ( $post ) use ( $key ) {
					return PV_Pages::key_for( $post ) === $key;
				},
				'hide'   => true,
			);
		}
		return $boxes;
	}

	/* ---------------------------------------------------------------------
	 * Field helpers
	 * ------------------------------------------------------------------ */

	/**
	 * Build a field definition.
	 *
	 * @param string $id    Field id.
	 * @param string $type  Field type.
	 * @param string $label Label.
	 * @param string $tab   Tab slug.
	 * @param array  $extra Extra definition keys.
	 * @return array
	 */
	private static function f( $id, $type, $label, $tab, array $extra = array() ) {
		return array_merge(
			array(
				'id'    => $id,
				'type'  => $type,
				'label' => $label,
				'tab'   => $tab,
			),
			$extra
		);
	}

	/**
	 * Banner fields shared by every template.
	 *
	 * @param string $tab      Tab slug.
	 * @param string $eyebrow  Default small heading.
	 * @param string $text     Default banner text.
	 * @return array[]
	 */
	private static function hero_fields( $tab, $eyebrow, $text ) {
		return array(
			self::f( 'hero_eyebrow', 'text', __( 'Small heading', 'pooja-vidhi' ), $tab, array( 'default' => $eyebrow, 'maxlength' => 60 ) ),
			self::f( 'hero_title', 'text', __( 'Banner title (empty = page title)', 'pooja-vidhi' ), $tab, array( 'maxlength' => 120 ) ),
			self::f( 'hero_text', 'textarea', __( 'Banner text', 'pooja-vidhi' ), $tab, array( 'default' => $text, 'rows' => 3 ) ),
			self::f( 'hero_image', 'attachment', __( 'Banner background image', 'pooja-vidhi' ), $tab, array( 'desc' => __( 'Empty = the default banner image from Theme Settings.', 'pooja-vidhi' ) ) ),
		);
	}

	/**
	 * Closing call-to-action fields shared by every template.
	 *
	 * @param string $tab  Tab slug.
	 * @param string $title Default title.
	 * @param string $text  Default text.
	 * @return array[]
	 */
	private static function cta_fields( $tab, $title, $text ) {
		return array(
			self::f( 'cta_show', 'toggle', __( 'Show the call-to-action banner', 'pooja-vidhi' ), $tab, array( 'default' => 1 ) ),
			self::f( 'cta_title', 'text', __( 'Title', 'pooja-vidhi' ), $tab, array( 'default' => $title ) ),
			self::f( 'cta_text', 'textarea', __( 'Text', 'pooja-vidhi' ), $tab, array( 'default' => $text, 'rows' => 3 ) ),
			self::f( 'cta_button_text', 'text', __( 'Button text', 'pooja-vidhi' ), $tab, array( 'default' => __( 'Contact Us', 'pooja-vidhi' ) ) ),
			self::f( 'cta_button_url', 'url', __( 'Button link (empty = Contact page)', 'pooja-vidhi' ), $tab ),
		);
	}

	/**
	 * Section heading fields (small heading + heading + optional text).
	 *
	 * @param string $prefix Field id prefix.
	 * @param string $tab    Tab.
	 * @param string $eyebrow Default small heading.
	 * @param string $title   Default heading.
	 * @param bool   $text    Add a text field.
	 * @return array[]
	 */
	private static function head_fields( $prefix, $tab, $eyebrow, $title, $text = false ) {
		$fields = array(
			self::f( $prefix . '_eyebrow', 'text', __( 'Small heading', 'pooja-vidhi' ), $tab, array( 'default' => $eyebrow, 'maxlength' => 60 ) ),
			self::f( $prefix . '_title', 'text', __( 'Heading', 'pooja-vidhi' ), $tab, array( 'default' => $title, 'maxlength' => 140 ) ),
		);
		if ( $text ) {
			$fields[] = self::f( $prefix . '_text', 'textarea', __( 'Intro text', 'pooja-vidhi' ), $tab, array( 'rows' => 3 ) );
		}
		return $fields;
	}

	/* ---------------------------------------------------------------------
	 * Tabs + fields per template
	 * ------------------------------------------------------------------ */

	/**
	 * Tabs of a template box.
	 *
	 * @param string $key Template key.
	 * @return array<string,string>
	 */
	public static function tabs( $key ) {
		$tabs = array(
			'about'    => array(
				'hero'     => __( 'Banner', 'pooja-vidhi' ),
				'stats'    => __( 'Numbers', 'pooja-vidhi' ),
				'story'    => __( 'Our story', 'pooja-vidhi' ),
				'values'   => __( 'Values', 'pooja-vidhi' ),
				'team'     => __( 'Team', 'pooja-vidhi' ),
				'timeline' => __( 'Journey', 'pooja-vidhi' ),
				'cta'      => __( 'Call to action', 'pooja-vidhi' ),
			),
			'temples'  => array(
				'hero'  => __( 'Banner', 'pooja-vidhi' ),
				'intro' => __( 'Intro & listing', 'pooja-vidhi' ),
				'guide' => __( 'Visiting guide', 'pooja-vidhi' ),
				'cta'   => __( 'Call to action', 'pooja-vidhi' ),
			),
			'services' => array(
				'hero'     => __( 'Banner', 'pooja-vidhi' ),
				'services' => __( 'Services', 'pooja-vidhi' ),
				'process'  => __( 'How it works', 'pooja-vidhi' ),
				'why'      => __( 'Why us', 'pooja-vidhi' ),
				'reviews'  => __( 'Devotee reviews', 'pooja-vidhi' ),
				'cta'      => __( 'Call to action', 'pooja-vidhi' ),
			),
			'gallery'  => array(
				'hero'    => __( 'Banner', 'pooja-vidhi' ),
				'gallery' => __( 'Photos', 'pooja-vidhi' ),
				'cta'     => __( 'Call to action', 'pooja-vidhi' ),
			),
			'faq'      => array(
				'hero' => __( 'Banner', 'pooja-vidhi' ),
				'faqs' => __( 'Questions', 'pooja-vidhi' ),
				'side' => __( 'Side card', 'pooja-vidhi' ),
				'cta'  => __( 'Call to action', 'pooja-vidhi' ),
			),
			'calendar' => array(
				'hero'   => __( 'Banner', 'pooja-vidhi' ),
				'events' => __( 'Festivals', 'pooja-vidhi' ),
				'cta'    => __( 'Call to action', 'pooja-vidhi' ),
			),
			'ekadashi' => array(
				'hero'   => __( 'Banner', 'pooja-vidhi' ),
				'intro'  => __( 'Introduction', 'pooja-vidhi' ),
				'list'   => __( 'All 24 Ekadashis', 'pooja-vidhi' ),
				'types'  => __( 'Types of fast', 'pooja-vidhi' ),
				'rules'  => __( 'Do & don\'t', 'pooja-vidhi' ),
				'steps'  => __( 'Vrat vidhi', 'pooja-vidhi' ),
				'faqs'   => __( 'FAQs', 'pooja-vidhi' ),
				'cta'    => __( 'Call to action', 'pooja-vidhi' ),
			),
		);
		return isset( $tabs[ $key ] ) ? $tabs[ $key ] : array();
	}

	/**
	 * Fields of a template box.
	 *
	 * @param string $key Template key.
	 * @return array[]
	 */
	public static function fields( $key ) {
		static $cache = array();
		if ( isset( $cache[ $key ] ) ) {
			return $cache[ $key ];
		}
		$method = 'fields_' . $key;
		$fields = method_exists( __CLASS__, $method ) ? self::$method() : array();
		/**
		 * Filter the fields of a page-template box.
		 *
		 * @param array  $fields Field definitions.
		 * @param string $key    Template key.
		 */
		$cache[ $key ] = (array) apply_filters( 'pv_page_fields', $fields, $key );
		return $cache[ $key ];
	}

	/**
	 * About.
	 *
	 * @return array[]
	 */
	private static function fields_about() {
		$icons = pv_icon_choices();
		return array_merge(
			self::hero_fields( 'hero', __( 'About us', 'pooja-vidhi' ), __( 'A digital companion for devotees, built with devotion and guided by tradition.', 'pooja-vidhi' ) ),
			array(
				self::f( 'ab_stats_show', 'toggle', __( 'Show the numbers strip', 'pooja-vidhi' ), 'stats', array( 'default' => 1 ) ),
				self::f(
					'ab_stats',
					'repeater',
					__( 'Numbers', 'pooja-vidhi' ),
					'stats',
					array(
						'max'       => 6,
						'add_label' => __( 'Add number', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'icon', 'select', __( 'Icon', 'pooja-vidhi' ), '', array( 'options' => $icons ) ),
							self::f( 'number', 'number', __( 'Number', 'pooja-vidhi' ), '', array( 'min' => 0 ) ),
							self::f( 'suffix', 'text', __( 'Suffix (+, K, %)', 'pooja-vidhi' ), '', array( 'maxlength' => 4 ) ),
							self::f( 'label', 'text', __( 'Label', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
						),
					)
				),
			),
			self::head_fields( 'ab_story', 'story', __( 'Our story', 'pooja-vidhi' ), __( 'Keeping Vedic traditions alive, one home at a time', 'pooja-vidhi' ) ),
			array(
				self::f( 'ab_story_text', 'html', __( 'Story text', 'pooja-vidhi' ), 'story', array( 'rows' => 7 ) ),
				self::f( 'ab_story_points', 'textarea', __( 'Highlights (one per line)', 'pooja-vidhi' ), 'story', array( 'rows' => 4 ) ),
				self::f( 'ab_story_image', 'attachment', __( 'Story image', 'pooja-vidhi' ), 'story' ),
				self::f( 'ab_story_badge_title', 'text', __( 'Image badge: big text', 'pooja-vidhi' ), 'story', array( 'maxlength' => 24 ) ),
				self::f( 'ab_story_badge_text', 'text', __( 'Image badge: small text', 'pooja-vidhi' ), 'story', array( 'maxlength' => 40 ) ),
				self::f( 'ab_show_editor', 'toggle', __( 'Also show the text written in the main page editor', 'pooja-vidhi' ), 'story', array( 'default' => 1 ) ),
			),
			self::head_fields( 'ab_values', 'values', __( 'What guides us', 'pooja-vidhi' ), __( 'Our values', 'pooja-vidhi' ) ),
			array(
				self::f(
					'ab_values',
					'repeater',
					__( 'Values', 'pooja-vidhi' ),
					'values',
					array(
						'max'       => 8,
						'add_label' => __( 'Add value', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'icon', 'select', __( 'Icon', 'pooja-vidhi' ), '', array( 'options' => $icons ) ),
							self::f( 'title', 'text', __( 'Title', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'text', 'textarea', __( 'Text', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
						),
					)
				),
				self::f( 'ab_team_show', 'toggle', __( 'Show the team section', 'pooja-vidhi' ), 'team', array( 'default' => 1 ) ),
			),
			self::head_fields( 'ab_team', 'team', __( 'The people behind the portal', 'pooja-vidhi' ), __( 'Meet our team', 'pooja-vidhi' ) ),
			array(
				self::f(
					'ab_team',
					'repeater',
					__( 'Team members', 'pooja-vidhi' ),
					'team',
					array(
						'max'       => 12,
						'add_label' => __( 'Add member', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'photo', 'attachment', __( 'Photo', 'pooja-vidhi' ), '' ),
							self::f( 'name', 'text', __( 'Name', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'role', 'text', __( 'Role', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'bio', 'textarea', __( 'Short bio', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
						),
					)
				),
			),
			self::head_fields( 'ab_timeline', 'timeline', __( 'Our journey', 'pooja-vidhi' ), __( 'How we grew', 'pooja-vidhi' ) ),
			array(
				self::f(
					'ab_timeline',
					'repeater',
					__( 'Milestones', 'pooja-vidhi' ),
					'timeline',
					array(
						'max'       => 10,
						'add_label' => __( 'Add milestone', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'year', 'text', __( 'Year', 'pooja-vidhi' ), '', array( 'maxlength' => 12 ) ),
							self::f( 'title', 'text', __( 'Title', 'pooja-vidhi' ), '', array( 'maxlength' => 80 ) ),
							self::f( 'text', 'textarea', __( 'Text', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
						),
					)
				),
			),
			self::cta_fields( 'cta', __( 'Walk this path with us', 'pooja-vidhi' ), __( 'Questions about a pooja, a muhurat or booking a pandit? We are happy to help.', 'pooja-vidhi' ) )
		);
	}

	/**
	 * Temples listing page. The temples themselves are the "Temple" post type
	 * (Temples menu in the admin); this page only holds the banner, intro,
	 * listing options and the visiting guide.
	 *
	 * @return array[]
	 */
	private static function fields_temples() {
		$icons = pv_icon_choices();
		return array_merge(
			self::hero_fields( 'hero', __( 'Sacred places', 'pooja-vidhi' ), __( 'Explore revered temples across Bharat: their deity, timings, festivals and the best time to visit.', 'pooja-vidhi' ) ),
			self::head_fields( 'tp_intro', 'intro', __( 'Pilgrimage guide', 'pooja-vidhi' ), __( 'Temples of India', 'pooja-vidhi' ), true ),
			array(
				self::f( 'tp_show_search', 'toggle', __( 'Show search box and type filter', 'pooja-vidhi' ), 'intro', array( 'default' => 1 ) ),
				self::f( 'tp_per_page', 'number', __( 'Temples to show (max)', 'pooja-vidhi' ), 'intro', array( 'default' => 48, 'min' => 3, 'max' => 120, 'desc' => __( 'Add and edit temples under Temples in the admin menu.', 'pooja-vidhi' ) ) ),
			),
			self::head_fields( 'tp_guide', 'guide', __( 'Before you go', 'pooja-vidhi' ), __( 'Temple visiting guide', 'pooja-vidhi' ) ),
			array(
				self::f(
					'tp_guide',
					'repeater',
					__( 'Tips', 'pooja-vidhi' ),
					'guide',
					array(
						'max'       => 9,
						'add_label' => __( 'Add tip', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'icon', 'select', __( 'Icon', 'pooja-vidhi' ), '', array( 'options' => $icons ) ),
							self::f( 'title', 'text', __( 'Title', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'text', 'textarea', __( 'Text', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
						),
					)
				),
			),
			self::cta_fields( 'cta', __( 'Planning a temple visit or a pooja at home?', 'pooja-vidhi' ), __( 'Our pandits can guide you on muhurat, samagri and the right vidhi.', 'pooja-vidhi' ) )
		);
	}

	/**
	 * Ekadashi guide page: all 24 Ekadashis, fasting types, rules, vidhi and FAQs.
	 *
	 * @return array[]
	 */
	private static function fields_ekadashi() {
		$icons = pv_icon_choices();
		return array_merge(
			self::hero_fields( 'hero', __( 'Ekadashi vrat', 'pooja-vidhi' ), __( 'The complete guide to all 24 Ekadashis: names, significance, katha, fasting rules and parana.', 'pooja-vidhi' ) ),
			self::head_fields( 'ek_intro', 'intro', __( 'Sacred fast of Lord Vishnu', 'pooja-vidhi' ), __( 'What is Ekadashi?', 'pooja-vidhi' ) ),
			array(
				self::f( 'ek_about', 'html', __( 'Introduction text', 'pooja-vidhi' ), 'intro', array( 'rows' => 7 ) ),
				self::f( 'ek_next_show', 'toggle', __( 'Show the "next Ekadashi" highlight', 'pooja-vidhi' ), 'intro', array( 'default' => 1 ) ),
				self::f( 'ek_vidhi_url', 'url', __( 'Link to the Ekadashi pooja vidhi (empty = automatic)', 'pooja-vidhi' ), 'intro' ),
			),
			self::head_fields( 'ek_list', 'list', __( 'Through the year', 'pooja-vidhi' ), __( 'All 24 Ekadashis', 'pooja-vidhi' ), true ),
			array(
				self::f(
					'ek_list',
					'repeater',
					__( 'Ekadashis', 'pooja-vidhi' ),
					'list',
					array(
						'max'       => 26,
						'add_label' => __( 'Add Ekadashi', 'pooja-vidhi' ),
						'desc'      => __( 'The next date drives the "next Ekadashi" highlight and the countdown. Update it every year from your panchang.', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'name', 'text', __( 'Name', 'pooja-vidhi' ), '', array( 'maxlength' => 80 ) ),
							self::f( 'aka', 'text', __( 'Also known as', 'pooja-vidhi' ), '', array( 'maxlength' => 100 ) ),
							self::f( 'month', 'text', __( 'Hindu month', 'pooja-vidhi' ), '', array( 'maxlength' => 40 ) ),
							self::f( 'paksha', 'select', __( 'Paksha', 'pooja-vidhi' ), '', array( 'options' => array( 'shukla' => __( 'Shukla (waxing moon)', 'pooja-vidhi' ), 'krishna' => __( 'Krishna (waning moon)', 'pooja-vidhi' ) ) ) ),
							self::f( 'date', 'date', __( 'Next date', 'pooja-vidhi' ), '' ),
							self::f( 'summary', 'textarea', __( 'Significance (short)', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
							self::f( 'katha', 'textarea', __( 'Katha (story summary)', 'pooja-vidhi' ), '', array( 'rows' => 5 ) ),
							self::f( 'benefit', 'text', __( 'Main benefit', 'pooja-vidhi' ), '', array( 'maxlength' => 140 ) ),
						),
					)
				),
			),
			self::head_fields( 'ek_types', 'types', __( 'Choose your way', 'pooja-vidhi' ), __( 'Types of Ekadashi fast', 'pooja-vidhi' ) ),
			array(
				self::f(
					'ek_types',
					'repeater',
					__( 'Fasting styles', 'pooja-vidhi' ),
					'types',
					array(
						'max'       => 6,
						'add_label' => __( 'Add style', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'icon', 'select', __( 'Icon', 'pooja-vidhi' ), '', array( 'options' => $icons ) ),
							self::f( 'title', 'text', __( 'Title', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'text', 'textarea', __( 'Text', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
						),
					)
				),
			),
			self::head_fields( 'ek_rules', 'rules', __( 'Observe with care', 'pooja-vidhi' ), __( 'Do and don\'t on Ekadashi', 'pooja-vidhi' ) ),
			array(
				self::f( 'ek_do', 'textarea', __( 'Do (one per line)', 'pooja-vidhi' ), 'rules', array( 'rows' => 7 ) ),
				self::f( 'ek_dont', 'textarea', __( 'Don\'t (one per line)', 'pooja-vidhi' ), 'rules', array( 'rows' => 7 ) ),
			),
			self::head_fields( 'ek_steps', 'steps', __( 'Step by step', 'pooja-vidhi' ), __( 'Ekadashi vrat vidhi', 'pooja-vidhi' ) ),
			array(
				self::f(
					'ek_steps',
					'repeater',
					__( 'Steps', 'pooja-vidhi' ),
					'steps',
					array(
						'max'       => 12,
						'add_label' => __( 'Add step', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'title', 'text', __( 'Title', 'pooja-vidhi' ), '', array( 'maxlength' => 80 ) ),
							self::f( 'text', 'textarea', __( 'Text', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
						),
					)
				),
			),
			self::head_fields( 'ek_faqs', 'faqs', __( 'Good to know', 'pooja-vidhi' ), __( 'Ekadashi questions answered', 'pooja-vidhi' ) ),
			array(
				self::f(
					'ek_faqs',
					'repeater',
					__( 'Questions', 'pooja-vidhi' ),
					'faqs',
					array(
						'max'       => 20,
						'add_label' => __( 'Add question', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'question', 'text', __( 'Question', 'pooja-vidhi' ), '', array( 'maxlength' => 200 ) ),
							self::f( 'answer', 'textarea', __( 'Answer', 'pooja-vidhi' ), '', array( 'rows' => 4 ) ),
						),
					)
				),
			),
			self::cta_fields( 'cta', __( 'Observing Ekadashi for the first time?', 'pooja-vidhi' ), __( 'Our pandits will guide you on the right date, parana time and pooja vidhi.', 'pooja-vidhi' ) )
		);
	}

	/**
	 * Services.
	 *
	 * @return array[]
	 */
	private static function fields_services() {
		$icons = pv_icon_choices();
		return array_merge(
			self::hero_fields( 'hero', __( 'Book a pandit', 'pooja-vidhi' ), __( 'Home poojas, virtual e-poojas and muhurat consultation by experienced Vedic pandits.', 'pooja-vidhi' ) ),
			self::head_fields( 'sv_services', 'services', __( 'Our services', 'pooja-vidhi' ), __( 'Choose the pooja that fits your occasion', 'pooja-vidhi' ), true ),
			array(
				self::f(
					'sv_services',
					'repeater',
					__( 'Services', 'pooja-vidhi' ),
					'services',
					array(
						'max'       => 12,
						'add_label' => __( 'Add service', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'icon', 'select', __( 'Icon', 'pooja-vidhi' ), '', array( 'options' => $icons ) ),
							self::f( 'title', 'text', __( 'Title', 'pooja-vidhi' ), '', array( 'maxlength' => 80 ) ),
							self::f( 'text', 'textarea', __( 'Short description', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
							self::f( 'price', 'text', __( 'Price (e.g. Rs 2,100)', 'pooja-vidhi' ), '', array( 'maxlength' => 24 ) ),
							self::f( 'price_note', 'text', __( 'Price note (e.g. per pooja)', 'pooja-vidhi' ), '', array( 'maxlength' => 40 ) ),
							self::f( 'features', 'textarea', __( 'What is included (one per line)', 'pooja-vidhi' ), '', array( 'rows' => 4 ) ),
							self::f( 'popular', 'toggle', __( 'Mark as most popular', 'pooja-vidhi' ), '' ),
							self::f( 'button_text', 'text', __( 'Button text', 'pooja-vidhi' ), '', array( 'maxlength' => 30 ) ),
							self::f( 'button_url', 'url', __( 'Button link (empty = Contact page)', 'pooja-vidhi' ), '' ),
						),
					)
				),
			),
			self::head_fields( 'sv_process', 'process', __( 'Simple process', 'pooja-vidhi' ), __( 'How booking works', 'pooja-vidhi' ) ),
			array(
				self::f(
					'sv_process',
					'repeater',
					__( 'Steps', 'pooja-vidhi' ),
					'process',
					array(
						'max'       => 6,
						'add_label' => __( 'Add step', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'title', 'text', __( 'Title', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'text', 'textarea', __( 'Text', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
						),
					)
				),
			),
			self::head_fields( 'sv_why', 'why', __( 'Why devotees trust us', 'pooja-vidhi' ), __( 'Authentic, punctual and respectful', 'pooja-vidhi' ) ),
			array(
				self::f(
					'sv_why',
					'repeater',
					__( 'Reasons', 'pooja-vidhi' ),
					'why',
					array(
						'max'       => 8,
						'add_label' => __( 'Add reason', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'icon', 'select', __( 'Icon', 'pooja-vidhi' ), '', array( 'options' => $icons ) ),
							self::f( 'title', 'text', __( 'Title', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'text', 'textarea', __( 'Text', 'pooja-vidhi' ), '', array( 'rows' => 3 ) ),
						),
					)
				),
			),
			self::head_fields( 'sv_reviews', 'reviews', __( 'Kind words', 'pooja-vidhi' ), __( 'What devotees say', 'pooja-vidhi' ) ),
			array(
				self::f(
					'sv_reviews',
					'repeater',
					__( 'Reviews', 'pooja-vidhi' ),
					'reviews',
					array(
						'max'       => 9,
						'add_label' => __( 'Add review', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'name', 'text', __( 'Name', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'place', 'text', __( 'City', 'pooja-vidhi' ), '', array( 'maxlength' => 60 ) ),
							self::f( 'text', 'textarea', __( 'Review', 'pooja-vidhi' ), '', array( 'rows' => 4 ) ),
						),
					)
				),
			),
			self::cta_fields( 'cta', __( 'Not sure which pooja is right for you?', 'pooja-vidhi' ), __( 'Tell us the occasion and we will suggest the vidhi and an auspicious muhurat.', 'pooja-vidhi' ) )
		);
	}

	/**
	 * Gallery.
	 *
	 * @return array[]
	 */
	private static function fields_gallery() {
		return array_merge(
			self::hero_fields( 'hero', __( 'Gallery', 'pooja-vidhi' ), __( 'Moments of devotion: temples, altars, festivals and ceremonies.', 'pooja-vidhi' ) ),
			self::head_fields( 'gl', 'gallery', __( 'Photo gallery', 'pooja-vidhi' ), __( 'Glimpses of the divine', 'pooja-vidhi' ), true ),
			array(
				self::f(
					'gl_items',
					'repeater',
					__( 'Photos', 'pooja-vidhi' ),
					'gallery',
					array(
						'max'       => 60,
						'add_label' => __( 'Add photo', 'pooja-vidhi' ),
						'desc'      => __( 'The category becomes a filter button above the gallery.', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'image', 'attachment', __( 'Photo', 'pooja-vidhi' ), '' ),
							self::f( 'caption', 'text', __( 'Caption', 'pooja-vidhi' ), '', array( 'maxlength' => 100 ) ),
							self::f( 'category', 'text', __( 'Category', 'pooja-vidhi' ), '', array( 'maxlength' => 40 ) ),
						),
					)
				),
			),
			self::cta_fields( 'cta', __( 'Share your own pooja moments', 'pooja-vidhi' ), __( 'Send us photos of your home altar or temple visit and we may feature them.', 'pooja-vidhi' ) )
		);
	}

	/**
	 * FAQ.
	 *
	 * @return array[]
	 */
	private static function fields_faq() {
		return array_merge(
			self::hero_fields( 'hero', __( 'Help centre', 'pooja-vidhi' ), __( 'Answers to the questions devotees ask us most often.', 'pooja-vidhi' ) ),
			self::head_fields( 'fq', 'faqs', __( 'Frequently asked questions', 'pooja-vidhi' ), __( 'Everything you wanted to know', 'pooja-vidhi' ) ),
			array(
				self::f(
					'fq_items',
					'repeater',
					__( 'Questions', 'pooja-vidhi' ),
					'faqs',
					array(
						'max'       => 60,
						'add_label' => __( 'Add question', 'pooja-vidhi' ),
						'desc'      => __( 'The category becomes a filter button on the page.', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'category', 'text', __( 'Category', 'pooja-vidhi' ), '', array( 'maxlength' => 40 ) ),
							self::f( 'question', 'text', __( 'Question', 'pooja-vidhi' ), '', array( 'maxlength' => 200 ) ),
							self::f( 'answer', 'textarea', __( 'Answer', 'pooja-vidhi' ), '', array( 'rows' => 4 ) ),
						),
					)
				),
				self::f( 'fq_side_show', 'toggle', __( 'Show the side card', 'pooja-vidhi' ), 'side', array( 'default' => 1 ) ),
				self::f( 'fq_side_title', 'text', __( 'Title', 'pooja-vidhi' ), 'side', array( 'default' => __( 'Still have a question?', 'pooja-vidhi' ) ) ),
				self::f( 'fq_side_text', 'textarea', __( 'Text', 'pooja-vidhi' ), 'side', array( 'default' => __( 'Our team replies within one working day.', 'pooja-vidhi' ), 'rows' => 3 ) ),
				self::f( 'fq_side_button', 'text', __( 'Button text', 'pooja-vidhi' ), 'side', array( 'default' => __( 'Ask us', 'pooja-vidhi' ) ) ),
				self::f( 'fq_side_url', 'url', __( 'Button link (empty = Contact page)', 'pooja-vidhi' ), 'side' ),
			),
			self::cta_fields( 'cta', __( 'Need personal guidance?', 'pooja-vidhi' ), __( 'Speak to a pandit about your pooja, muhurat or samagri.', 'pooja-vidhi' ) )
		);
	}

	/**
	 * Festival calendar.
	 *
	 * @return array[]
	 */
	private static function fields_calendar() {
		return array_merge(
			self::hero_fields( 'hero', __( 'Festival calendar', 'pooja-vidhi' ), __( 'Upcoming festivals, vrats and auspicious days with links to the full pooja vidhi.', 'pooja-vidhi' ) ),
			self::head_fields( 'cl', 'events', __( 'Mark your calendar', 'pooja-vidhi' ), __( 'Upcoming festivals & vrats', 'pooja-vidhi' ), true ),
			array(
				self::f( 'cl_show_vidhis', 'toggle', __( 'Include pooja vidhis that have a festival date', 'pooja-vidhi' ), 'events', array( 'default' => 1 ) ),
				self::f( 'cl_show_past', 'toggle', __( 'Also show dates that have passed', 'pooja-vidhi' ), 'events', array( 'default' => 0 ) ),
				self::f(
					'cl_events',
					'repeater',
					__( 'Extra festivals / auspicious days', 'pooja-vidhi' ),
					'events',
					array(
						'max'       => 60,
						'add_label' => __( 'Add festival', 'pooja-vidhi' ),
						'fields'    => array(
							self::f( 'date', 'date', __( 'Date', 'pooja-vidhi' ), '' ),
							self::f( 'title', 'text', __( 'Festival', 'pooja-vidhi' ), '', array( 'maxlength' => 90 ) ),
							self::f( 'text', 'textarea', __( 'Note', 'pooja-vidhi' ), '', array( 'rows' => 2 ) ),
							self::f( 'url', 'url', __( 'Link (optional)', 'pooja-vidhi' ), '' ),
						),
					)
				),
			),
			self::cta_fields( 'cta', __( 'Never miss an auspicious day', 'pooja-vidhi' ), __( 'Subscribe to the newsletter for festival and muhurat reminders.', 'pooja-vidhi' ) )
		);
	}

	/* ---------------------------------------------------------------------
	 * Front-end accessors
	 * ------------------------------------------------------------------ */

	/**
	 * Definition (incl. default) of a field of the page's template.
	 *
	 * @param string $key     Template key.
	 * @param string $field_id Field id.
	 * @return array
	 */
	private static function definition( $key, $field_id ) {
		foreach ( self::fields( $key ) as $field ) {
			if ( isset( $field['id'] ) && $field['id'] === $field_id ) {
				return $field;
			}
		}
		return array();
	}

	/**
	 * Value of a page-template field (stored value, else the field default).
	 *
	 * @param string $field_id Field id (without prefix).
	 * @param int    $post_id  Page ID (default: current page).
	 * @return mixed
	 */
	public static function get( $field_id, $post_id = 0 ) {
		$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
		if ( ! $post_id ) {
			return '';
		}
		$meta_key = self::PREFIX . $field_id;
		if ( metadata_exists( 'post', $post_id, $meta_key ) ) {
			return get_post_meta( $post_id, $meta_key, true );
		}
		$key = self::key_for( $post_id );
		$def = $key ? self::definition( $key, $field_id ) : array();
		return isset( $def['default'] ) ? $def['default'] : '';
	}
}

if ( ! function_exists( 'pv_pg' ) ) :
	/**
	 * Page-template field value (see PV_Pages::get()).
	 *
	 * @param string $field_id Field id without prefix.
	 * @param int    $post_id  Page ID (default: current page).
	 * @return mixed
	 */
	function pv_pg( $field_id, $post_id = 0 ) {
		return PV_Pages::get( $field_id, $post_id );
	}
endif;

if ( ! function_exists( 'pv_pg_rows' ) ) :
	/**
	 * Repeater rows of a page-template field (always an array).
	 *
	 * @param string $field_id Field id without prefix.
	 * @return array[]
	 */
	function pv_pg_rows( $field_id ) {
		$rows = pv_pg( $field_id );
		return is_array( $rows ) ? array_values( array_filter( $rows, 'is_array' ) ) : array();
	}
endif;

if ( ! function_exists( 'pv_pg_on' ) ) :
	/**
	 * Is a toggle field on? Missing toggles use the field default.
	 *
	 * @param string $field_id Field id without prefix.
	 * @return bool
	 */
	function pv_pg_on( $field_id ) {
		return (bool) pv_pg( $field_id );
	}
endif;

if ( ! function_exists( 'pv_pg_image' ) ) :
	/**
	 * Image URL of an attachment-ID value ('' when none).
	 *
	 * @param int    $attachment_id Attachment ID.
	 * @param string $size          Image size.
	 * @return string
	 */
	function pv_pg_image( $attachment_id, $size = 'large' ) {
		$attachment_id = absint( $attachment_id );
		if ( ! $attachment_id ) {
			return '';
		}
		$url = wp_get_attachment_image_url( $attachment_id, $size );
		return $url ? $url : '';
	}
endif;

if ( ! function_exists( 'pv_pg_img' ) ) :
	/**
	 * <img> markup of an attachment ID (lazy-loaded, responsive).
	 *
	 * @param int    $attachment_id Attachment ID.
	 * @param string $size          Image size.
	 * @param array  $attr          Extra attributes.
	 * @return string
	 */
	function pv_pg_img( $attachment_id, $size = 'large', array $attr = array() ) {
		$attachment_id = absint( $attachment_id );
		if ( ! $attachment_id ) {
			return '';
		}
		return wp_get_attachment_image( $attachment_id, $size, false, array_merge( array( 'loading' => 'lazy' ), $attr ) );
	}
endif;

if ( ! function_exists( 'pv_pg_hero' ) ) :
	/**
	 * Print the page banner from the page's template fields.
	 *
	 * @return void
	 */
	function pv_pg_hero() {
		$image = pv_pg_image( pv_pg( 'hero_image' ), 'pv-hero' );
		if ( ! $image ) {
			$image = (string) pv_option( 'default_hero_image' );
		}
		$title = (string) pv_pg( 'hero_title' );
		get_template_part(
			'template-parts/content/page-hero',
			null,
			array(
				'eyebrow'          => (string) pv_pg( 'hero_eyebrow' ),
				'title'            => '' !== $title ? $title : get_the_title(),
				'text'             => (string) pv_pg( 'hero_text' ),
				'background_image' => $image,
			)
		);
	}
endif;

if ( ! function_exists( 'pv_pg_cta' ) ) :
	/**
	 * Print the closing call-to-action banner of a template page.
	 *
	 * @return void
	 */
	function pv_pg_cta() {
		if ( ! pv_pg_on( 'cta_show' ) || '' === (string) pv_pg( 'cta_title' ) ) {
			return;
		}
		$url = (string) pv_pg( 'cta_button_url' );
		$url = $url ? $url : pv_contact_url();
		?>
		<section class="section pg-cta">
			<div class="container">
				<div class="booking-banner" data-reveal="up">
					<div class="row align-items-center g-4">
						<div class="col-lg-8">
							<h2 class="booking-banner__title"><?php echo esc_html( pv_pg( 'cta_title' ) ); ?></h2>
							<?php if ( pv_pg( 'cta_text' ) ) : ?>
								<p class="booking-banner__text mb-0"><?php echo esc_html( pv_pg( 'cta_text' ) ); ?></p>
							<?php endif; ?>
						</div>
						<div class="col-lg-4 text-lg-end">
							<?php pv_btn( $url, (string) pv_pg( 'cta_button_text' ), 'btn btn-light btn-lg', 'arrow-right', 'after' ); ?>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
endif;

if ( ! function_exists( 'pv_pg_head' ) ) :
	/**
	 * Print a section heading from `{prefix}_eyebrow / _title / _text` fields.
	 *
	 * @param string $prefix Field id prefix.
	 * @return void
	 */
	function pv_pg_head( $prefix ) {
		$eyebrow = (string) pv_pg( $prefix . '_eyebrow' );
		$title   = (string) pv_pg( $prefix . '_title' );
		$text    = (string) pv_pg( $prefix . '_text' );
		if ( '' === $eyebrow && '' === $title ) {
			return;
		}
		?>
		<div class="pg-head" data-reveal="up">
			<?php if ( $eyebrow ) : ?>
				<span class="eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>
			<?php if ( $text ) : ?>
				<p class="pg-lead mt-3 mb-0"><?php echo esc_html( $text ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'pv_page_url' ) ) :
	/**
	 * Permalink of a theme page by key (temples, ekadashi, services, gallery, faq,
	 * calendar, about, contact). Uses the page created by the installer, else the
	 * first published page that uses the matching template.
	 *
	 * @param string $key Page key.
	 * @return string Empty string when no such page exists.
	 */
	function pv_page_url( $key ) {
		$key     = sanitize_key( $key );
		$page_id = (int) get_option( 'pv_page_' . $key );
		if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
			return (string) get_permalink( $page_id );
		}
		$templates = PV_Pages::templates();
		if ( isset( $templates[ $key ] ) ) {
			$found = get_posts(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'meta_key'       => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
					'meta_value'     => $templates[ $key ], // phpcs:ignore WordPress.DB.SlowDBQuery
				)
			);
			if ( $found ) {
				return (string) get_permalink( $found[0] );
			}
		}
		return '';
	}
endif;

<?php
/**
 * Default option values and fallback home-page content.
 *
 * Everything here is used only until the site owner saves their own value in
 * the Customizer or on the front page. Filter `pv_defaults` to change them
 * from a child theme.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

return array(
	/* ---------- Customizer option defaults ---------- */
	'options'      => array(
		'brand_text'              => '',
		'show_preloader'          => 1,
		'preloader_text'          => __( 'Loading Sacred Experience...', 'pooja-vidhi' ),
		'enable_particles'        => 1,
		'enable_smooth_scroll'    => 1,
		'show_progress_bar'       => 1,
		'show_back_to_top'        => 1,
		/* Reading time (calculated automatically) */
		'show_reading_time'       => 1,
		'reading_speed'           => 200,
		/* Dark / light mode */
		'enable_theme_toggle'     => 1,
		'theme_default'           => 'dark',
		'color_dark_bg'           => '#120c08',
		'color_dark_surface'      => '#1e1510',
		'color_dark_text'         => '#f5ece2',
		/* Scrollbar */
		'scrollbar_thumb'         => '#e65100',
		'scrollbar_thumb_end'     => '#d4af37',
		'scrollbar_track'         => '#fff3e0',
		'scrollbar_track_dark'    => '#1a110c',
		'scrollbar_width'         => 10,
		'scrollbar_dynamic'       => 1,
		/* Inner page banners */
		'default_hero_image'      => '',
		'hero_overlay'            => 55,
		'color_saffron'           => '#e65100',
		'color_gold'              => '#d4af37',
		'color_bg'                => '#fffcf7',
		'color_dark'              => '#1a0f0a',
		'show_search'             => 1,
		'show_header_cta'         => 1,
		'header_cta_text'         => __( 'Book E-Pooja', 'pooja-vidhi' ),
		'header_cta_url'          => '',
		'search_placeholder'      => __( 'Search vidhi, samagri, mantra or katha...', 'pooja-vidhi' ),
		'footer_about'            => __( 'Your divine digital companion for authentic Hindu rituals, mantras, and auspicious timings.', 'pooja-vidhi' ),
		'footer_nav_title'        => __( 'Quick Navigation', 'pooja-vidhi' ),
		'newsletter_title'        => __( 'Newsletter', 'pooja-vidhi' ),
		'newsletter_text'         => __( 'Get monthly updates on upcoming festivals and Muhurats.', 'pooja-vidhi' ),
		'newsletter_shortcode'    => '',
		'newsletter_notify_email' => '',
		/* translators: {year} is replaced with the current year. */
		'copyright'               => __( '© {year} Pooja Vidhi Portal. All rights reserved.', 'pooja-vidhi' ),
		'contact_phone'           => '',
		'contact_email'           => '',
		'contact_address'         => '',
		'contact_hours'           => '',
		'social_facebook'         => '',
		'social_instagram'        => '',
		'social_youtube'          => '',
		'social_x'                => '',
		'social_whatsapp'         => '',
		'social_telegram'         => '',
	),

	/* ---------- Home page fallbacks (used when a field is empty) ---------- */
	'home'         => array(
		'hero_autoplay'        => 1,
		'hero_interval'        => 6,
		'hero_count'           => 3,
		'categories_eyebrow'   => __( 'Explore Rituals', 'pooja-vidhi' ),
		'categories_title'     => __( 'Categories', 'pooja-vidhi' ),
		'panchang_eyebrow'     => __( 'Auspicious Timings', 'pooja-vidhi' ),
		'panchang_title'       => __( "Today's Panchang & Muhurat", 'pooja-vidhi' ),
		'steps_eyebrow'        => __( 'Standard Sequence', 'pooja-vidhi' ),
		'steps_title'          => __( 'Standard 4-Step Flow', 'pooja-vidhi' ),
		'festivals_eyebrow'    => __( 'Seasonal Celebrations', 'pooja-vidhi' ),
		'festivals_title'      => __( 'Upcoming Festival', 'pooja-vidhi' ),
		'mantras_eyebrow'      => __( 'Sacred Verses', 'pooja-vidhi' ),
		'mantras_title'        => __( 'Daily Mantras & Chants', 'pooja-vidhi' ),
		'samagri_eyebrow'      => __( 'Essential Preparation', 'pooja-vidhi' ),
		'samagri_title'        => __( 'Pooja Samagri Checklists', 'pooja-vidhi' ),
		'kathas_eyebrow'       => __( 'Divine Tales', 'pooja-vidhi' ),
		'kathas_title'         => __( 'Popular Vrat Kathas', 'pooja-vidhi' ),
		'booking_title'        => __( 'Book Virtual E-Pooja or Pandit Consultation', 'pooja-vidhi' ),
		'booking_text'         => __( 'Connect with experienced Vedic Pandits for personalised home Pujas, Griha Pravesh, or Muhurat guidance.', 'pooja-vidhi' ),
		'booking_button_text'  => __( 'Book Now', 'pooja-vidhi' ),
		'booking_button_url'   => '',
		'panchang_items'       => array(
			array( 'icon' => 'sun', 'label' => __( 'Tithi', 'pooja-vidhi' ), 'value' => __( 'Shukla Paksha', 'pooja-vidhi' ) ),
			array( 'icon' => 'star', 'label' => __( 'Nakshatra', 'pooja-vidhi' ), 'value' => __( 'Rohini Nakshatra', 'pooja-vidhi' ) ),
			array( 'icon' => 'clock', 'label' => __( 'Abhijit Muhurat', 'pooja-vidhi' ), 'value' => '11:45 AM - 12:35 PM' ),
			array( 'icon' => 'moon', 'label' => __( 'Rahu Kaal', 'pooja-vidhi' ), 'value' => '04:30 PM - 06:00 PM' ),
		),
		'steps_items'          => array(
			array( 'title' => __( 'Sankalp (Oath)', 'pooja-vidhi' ), 'text' => __( 'Purify mind and body, holding water and rice to declare intent before the deity.', 'pooja-vidhi' ) ),
			array( 'title' => __( 'Aavahan (Invocation)', 'pooja-vidhi' ), 'text' => __( 'Welcome the divine presence into the altar with sacred mantras and flowers.', 'pooja-vidhi' ) ),
			array( 'title' => __( 'Abhishekam & Offerings', 'pooja-vidhi' ), 'text' => __( 'Offer water, Panchamrit, sandalwood paste, Akshat, and fresh prasad.', 'pooja-vidhi' ) ),
			array( 'title' => __( 'Aarti & Pushpanjali', 'pooja-vidhi' ), 'text' => __( 'Perform camphor lamp lighting, sing Aartis, and offer the final flower tribute.', 'pooja-vidhi' ) ),
		),
		'mantras_items'        => array(
			array( 'icon' => 'om', 'title' => __( 'Gayatri Mantra', 'pooja-vidhi' ), 'text' => 'Om Bhur Bhuvaḥ Svaḥ Tat Savitur Vareṇyaṃ Bhargo Devasya Dhīmahi Dhiyo Yo Naḥ Pracodayāt', 'audio' => '' ),
			array( 'icon' => 'lotus', 'title' => __( 'Mahamrityunjaya Mantra', 'pooja-vidhi' ), 'text' => "Om Tryambakam Yajamahe Sugandhim Pushti-Vardhanam Urvarukamiva Bandhanan Mrityor Mukshiya Ma'mritat", 'audio' => '' ),
		),
	),

	/* ---------- Hero slides used when no vidhi is marked "featured" ---------- */
	'hero_slides'  => array(
		array(
			'badge_icon' => 'sun',
			'badge'      => __( 'Vedic Wisdom', 'pooja-vidhi' ),
			'title'      => __( 'Authentic Step-by-Step Pooja Vidhis', 'pooja-vidhi' ),
			'text'       => __( 'Detailed rituals, sacred chants and mantras for daily devotion and special ceremonies.', 'pooja-vidhi' ),
		),
		array(
			'badge_icon' => 'calendar',
			'badge'      => __( 'Festivals & Muhurat', 'pooja-vidhi' ),
			'title'      => __( 'Celebrate Festivals with Divine Precision', 'pooja-vidhi' ),
			'text'       => __( 'Complete festive puja checklists, auspicious timings and guided procedures.', 'pooja-vidhi' ),
		),
	),
);

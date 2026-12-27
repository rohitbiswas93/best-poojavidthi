<?php
/**
 * Demo content installed on theme activation (terms, pooja vidhis, pages).
 *
 * `festival_in` is "days from today" so "upcoming" sections always have data.
 * These dates are placeholders: edit them to the real festival dates.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

$s = static function ( array $rows ) {
	$out = array();
	foreach ( $rows as $r ) {
		$out[] = array( 'title' => $r[0], 'details' => $r[1] );
	}
	return $out;
};

$durga_katha = '<p>Long ago, there lived a powerful demon named Mahishasura. Through intense penance, he pleased Lord Brahma and received a boon that no man or god could kill him. Believing himself invincible, Mahishasura began troubling the gods and innocent people.</p>'
	. '<p>He attacked heaven and defeated the gods, forcing them to leave their celestial kingdom. The gods became deeply worried and prayed to Lord Brahma, Lord Vishnu, and Lord Shiva for help.</p>'
	. '<p>In response to their prayers, the divine energy of all the gods combined and took the form of Goddess Durga. She appeared with ten arms, carrying divine weapons and riding a lion. Her magnificent form radiated courage, strength, and divine power.</p>'
	. '<p>The gods offered her their weapons and blessings. Goddess Durga then went to battle against Mahishasura and his army. A fierce battle continued for several days. Mahishasura repeatedly changed his form to escape the Goddess. Finally, Goddess Durga defeated and killed Mahishasura, restoring peace and righteousness to the universe.</p>'
	. '<p>The gods praised the Goddess and celebrated her victory. From that time onward, Goddess Durga became revered as the protector of the universe and the destroyer of evil.</p>'
	. '<p><strong>Moral of the story:</strong> Truth and righteousness ultimately triumph over evil. With faith, courage, and devotion, we can overcome difficulties in life.</p>';

return array(

	'terms' => array(
		'deity'      => array(
			array( 'name' => 'Durga', 'slug' => 'durga', 'description' => 'Maa Durga, the divine mother and protector.' ),
			array( 'name' => 'Ganesha', 'slug' => 'ganesha', 'description' => 'Lord Ganesha, remover of obstacles.' ),
			array( 'name' => 'Shiva', 'slug' => 'shiva', 'description' => 'Lord Shiva, the auspicious one.' ),
			array( 'name' => 'Vishnu', 'slug' => 'vishnu', 'description' => 'Lord Vishnu, preserver of the universe.' ),
			array( 'name' => 'Lakshmi', 'slug' => 'lakshmi', 'description' => 'Goddess Lakshmi, giver of prosperity.' ),
			array( 'name' => 'Hanuman', 'slug' => 'hanuman', 'description' => 'Lord Hanuman, symbol of strength and devotion.' ),
		),
		'pooja_type' => array(
			array( 'name' => 'Daily Pooja', 'slug' => 'daily-pooja', 'icon' => 'temple', 'description' => 'Short, regular worship for everyday home devotion.' ),
			array( 'name' => 'Festival Pooja', 'slug' => 'festival-pooja', 'icon' => 'flame', 'description' => 'Navratri, Diwali, Mahashivratri and other festival vidhis.' ),
			array( 'name' => 'Vrat & Katha', 'slug' => 'vrat-katha', 'icon' => 'lotus', 'description' => 'Fasting rules, vrat vidhi and the sacred stories.' ),
			array( 'name' => 'Home & Samskara', 'slug' => 'home-samskara', 'icon' => 'home', 'description' => 'Griha Pravesh and other household ceremonies.' ),
		),
	),

	'vidhis' => array(

		/* ------------------------------------------------------------ Durga */
		array(
			'key'      => 'durga-puja',
			'title'    => 'Durga Puja Vidhi',
			'excerpt'  => 'A simple, complete home puja for Goddess Durga with samagri list, 12-step vidhi, mantra, aarti, katha and prayer.',
			'content'  => '<p>This Durga Puja Vidhi is written for devotees who want to worship Maa Durga at home with a clear, step-by-step sequence. It works for the nine days of Navratri as well as for a daily or weekly puja.</p><p>Gather the samagri first, keep the puja area clean, and perform each step with a calm mind. A sincere offering matters more than an elaborate one.</p>',
			'deities'  => array( 'durga' ),
			'types'    => array( 'festival-pooja' ),
			'meta'     => array(
				'subtitle'     => 'Step-by-step home puja for <strong>Maa Durga</strong>, with aarti, mantra and katha.',
				'badge'        => array( 'featured', 'festival-special' ),
				'duration'     => '45 minutes',
				'difficulty'   => 'easy',
				'muhurat'      => 'Morning; Brahma Muhurat is ideal',
				'best_day'     => array( 'ashtami', 'navami' ),
				'featured'     => '1',
				'samagri'      => "Durga idol or photo, and a low wooden chowki draped with a red cloth\nGangajal, and a kalash (copper or brass pot) with clean water, mango leaves and a coconut on top, if you are doing a sthapana\nRoli or kumkum, chandan (sandalwood paste), and akshat (whole, unbroken rice)\nA red chunri or red cloth as an offering to the goddess\nRed flowers, hibiscus (gudhal) if available, and a flower garland\nAgarbatti (incense sticks) and dhoop\nA small deepak (lamp) with ghee or oil and cotton wicks, plus a matchbox\nNaivedya: seasonal fruits, kheer, halwa or coconut barfi\nPanchamrit ingredients: milk, curd, honey, ghee and sugar\nBetel leaves (paan), supari (areca nut) and a few coins\nCamphor (kapoor) and a small bell (ghanti) for aarti\nA copy of the Durga Chalisa or Durga Saptashati, if you wish to recite from it",
				'steps'        => $s(
					array(
						array( 'Clean and bathe', 'Tidy the puja area and bathe before you begin.' ),
						array( 'Sankalp', 'Sit facing east or north, take a little water in your right hand, and silently state your intention for the puja.' ),
						array( 'Aavahan', 'With folded hands, invite Durga into the idol, photo or kalash with a simple prayer.' ),
						array( 'Snan', 'If you have a metal idol, bathe it gently with water and then panchamrit, followed by clean water again; for a photo, just sprinkle a few drops of Gangajal before it.' ),
						array( 'Vastra', 'Offer the red chunri or cloth.' ),
						array( 'Chandan-tilak', 'Apply kumkum and chandan.' ),
						array( 'Pushpa', 'Offer flowers and the garland.' ),
						array( 'Dhoop-deep', 'Light the incense and lamp, offering their fragrance and light to the goddess.' ),
						array( 'Naivedya', 'Offer the bhog, then sprinkle a little water around the plate as is customary.' ),
						array( 'Mantra jaap', 'Recite “Om Dum Durgayei Namah” or read the Durga Chalisa.' ),
						array( 'Aarti', 'Perform aarti with a lit lamp or camphor, ringing the bell gently.' ),
						array( 'Closing', 'Do a pradakshina (circumambulation) if space allows, ask forgiveness for any mistake made during the puja, and distribute the prasad. If you installed a kalash or idol for Navratri, immerse it respectfully on the final day; for a daily home puja, simply put the items away with care.' ),
					)
				),
				'benefits'     => "Strength, courage and a calm mind\nProtection of the family\nRemoval of fear and obstacles\nPeace and prosperity at home",
				'mantras'      => array(
					array(
						'title'           => 'Sarva Mangala Mantra',
						'sanskrit'        => "सर्वमङ्गलमाङ्गल्ये शिवे सर्वार्थसाधिके ।\nशरण्ये त्र्यम्बके गौरि नारायणि नमोऽस्तु ते ॥",
						'transliteration' => "Om Sarvamangala Mangalye Shive Sarvartha Sadhike |\nSharanye Tryambake Gauri Narayani Namoastute ||",
						'meaning'         => 'To her who is the auspiciousness of all auspiciousness, the auspicious Shiva, the accomplisher of all objectives, the giver of refuge, the three-eyed Gauri, to Narayani we bow to you again and again.',
						'audio'           => '',
					),
					array(
						'title'           => 'Durga Beej Mantra',
						'sanskrit'        => 'ॐ दुं दुर्गायै नमः ॥',
						'transliteration' => 'Om Dum Durgayei Namah',
						'meaning'         => 'Salutations to Goddess Durga. Chant 11 or 108 times with a calm mind.',
						'audio'           => '',
					),
				),
				'aarti_title'  => 'Jai Ambe Gauri Aarti',
				'aarti'        => include __DIR__ . '/demo-aarti.php',
				'katha_title'  => 'Story of Goddess Durga (Maa Durga Katha)',
				'katha'        => $durga_katha,
				'prayer'       => 'O Mother Durga, you are the source of strength, wisdom, courage, and compassion. Please remove the darkness of ignorance from our lives. Protect our families, guide us toward truth, and give us the strength to overcome every difficulty. May peace, happiness, prosperity, and righteousness flourish in our homes. Jai Mata Di!',
				'faqs'         => array(
					array( 'question' => 'Can I perform Durga Puja at home without a pandit?', 'answer' => 'Yes. A sincere puja with the steps above is perfectly valid at home. For a large kalash sthapana or havan, you may prefer to take a pandit’s guidance.' ),
					array( 'question' => 'Which colour should I offer to the goddess?', 'answer' => 'Red is traditional: a red chunri, red flowers and kumkum are all offered to Maa Durga.' ),
					array( 'question' => 'How long should the puja take?', 'answer' => 'A simple home puja takes about 45 minutes. A shorter version with just aavahan, flowers, deepak and aarti can be done in 15 minutes.' ),
				),
			),
		),

		/* ----------------------------------------------------------- Ganesha */
		array(
			'key'      => 'ganesh-puja',
			'title'    => 'Ganesh Puja Vidhi',
			'excerpt'  => 'Begin every new work with Ganesh puja: samagri, easy 8-step vidhi and Ganesh mantras.',
			'content'  => '<p>Lord Ganesha is worshipped first in every ritual because he removes obstacles. This vidhi suits Wednesdays, Sankashti Chaturthi, Ganesh Chaturthi and the start of any new venture.</p>',
			'deities'  => array( 'ganesha' ),
			'types'    => array( 'daily-pooja', 'festival-pooja' ),
			'meta'     => array(
				'subtitle'     => 'The first puja before <em>any</em> new beginning.',
				'badge'        => array( 'popular', 'beginner-friendly' ),
				'duration'     => '30 minutes',
				'difficulty'   => 'easy',
				'muhurat'      => 'Morning',
				'best_day'     => array( 'wednesday', 'chaturthi' ),
				'featured'     => '1',
				'samagri'      => "Ganesh idol or picture\nRed cloth for the chowki\nDurva grass (21 blades)\nRed hibiscus flowers\nModak or laddu as naivedya\nRoli, chandan and akshat\nGhee lamp and incense\nCoconut and a few coins\nGangajal or clean water",
				'steps'        => $s(
					array(
						array( 'Purify the space', 'Clean the altar, bathe and sit facing east or north.' ),
						array( 'Sankalp', 'Hold water and rice in your right hand and state the purpose of the puja.' ),
						array( 'Aavahan', 'Invite Ganesha with folded hands and a short prayer.' ),
						array( 'Snan and vastra', 'Sprinkle Gangajal on the idol and offer a clean red cloth.' ),
						array( 'Tilak and flowers', 'Apply roli and chandan, then offer flowers and 21 durva blades.' ),
						array( 'Dhoop and deep', 'Light the incense and the ghee lamp.' ),
						array( 'Naivedya', 'Offer modak or laddu and a little fruit.' ),
						array( 'Aarti and pradakshina', 'Perform aarti, circle the idol once and share the prasad.' ),
					)
				),
				'benefits'     => "Removal of obstacles\nSuccess in new work\nClarity and good judgement",
				'mantras'      => array(
					array( 'title' => 'Ganesh Beej Mantra', 'sanskrit' => 'ॐ गं गणपतये नमः ॥', 'transliteration' => 'Om Gam Ganapataye Namah', 'meaning' => 'Salutations to Lord Ganapati, remover of obstacles.', 'audio' => '' ),
					array( 'title' => 'Vakratunda Mahakaya', 'sanskrit' => "वक्रतुण्ड महाकाय सूर्यकोटि समप्रभ ।\nनिर्विघ्नं कुरु मे देव सर्वकार्येषु सर्वदा ॥", 'transliteration' => "Vakratunda Mahakaya Suryakoti Samaprabha |\nNirvighnam Kuru Me Deva Sarva-Karyeshu Sarvada ||", 'meaning' => 'O Lord with the curved trunk and mighty body, shining like a million suns, make all my undertakings free of obstacles, always.', 'audio' => '' ),
				),
				'prayer'       => 'O Lord Ganesha, remover of obstacles, bless our work with success and our home with peace. Grant us wisdom to choose well and courage to begin again.',
				'faqs'         => array(
					array( 'question' => 'Why is Ganesha worshipped first?', 'answer' => 'He is the remover of obstacles, so invoking him first is believed to clear the way for every other ritual.' ),
					array( 'question' => 'Why 21 blades of durva?', 'answer' => 'Twenty-one durva blades are a traditional offering that is said to please Lord Ganesha.' ),
				),
			),
		),

		/* ------------------------------------------------------------- Shiva */
		array(
			'key'      => 'shiv-puja',
			'title'    => 'Mahashivratri Shiv Puja Vidhi',
			'excerpt'  => 'Abhishek, bilva patra and the four-prahar worship of Lord Shiva on Mahashivratri.',
			'content'  => '<p>Mahashivratri is the great night of Lord Shiva. Devotees fast, stay awake and perform abhishek, ideally in four prahars through the night. This guide gives a simple version for home.</p>',
			'deities'  => array( 'shiva' ),
			'types'    => array( 'festival-pooja', 'vrat-katha' ),
			'meta'     => array(
				'subtitle'     => 'Abhishek, bilva patra and night-long worship.',
				'badge'        => array( 'upcoming', 'festival-special' ),
				'duration'     => '60 minutes (per prahar)',
				'difficulty'   => 'medium',
				'muhurat'      => 'Nishita Kaal (midnight)',
				'best_day'     => array( 'monday', 'pradosh' ),
				'festival_in'  => 45,
				'featured'     => '1',
				'samagri'      => "Shivling or Shiv picture\nWater, raw milk, curd, honey, ghee and sugar for abhishek\nBilva (bel) leaves\nWhite flowers, dhatura and akshat\nChandan and bhasma\nIncense, ghee lamp and camphor\nFruits and a simple sattvik naivedya",
				'steps'        => $s(
					array(
						array( 'Sankalp', 'Bathe, wear clean clothes and take the vrat sankalp with water in hand.' ),
						array( 'Jal abhishek', 'Pour water over the Shivling while chanting “Om Namah Shivaya”.' ),
						array( 'Panchamrit abhishek', 'Offer milk, curd, honey, ghee and sugar in turn, with clean water between offerings.' ),
						array( 'Bilva patra', 'Offer three-leaved bilva leaves with the smooth side touching the Shivling.' ),
						array( 'Chandan, flowers and dhoop', 'Apply chandan, offer white flowers and light the incense.' ),
						array( 'Mantra jaap', 'Chant the Panchakshari mantra or the Mahamrityunjaya mantra 108 times.' ),
						array( 'Aarti', 'Perform aarti with ghee lamp and camphor. Repeat the worship in each prahar if you stay awake.' ),
					)
				),
				'benefits'     => "Inner peace and focus\nBlessings for health and long life\nVictory over fear",
				'mantras'      => array(
					array( 'title' => 'Panchakshari Mantra', 'sanskrit' => 'ॐ नमः शिवाय ॥', 'transliteration' => 'Om Namah Shivaya', 'meaning' => 'I bow to Lord Shiva.', 'audio' => '' ),
					array( 'title' => 'Mahamrityunjaya Mantra', 'sanskrit' => "ॐ त्र्यम्बकं यजामहे सुगन्धिं पुष्टिवर्धनम् ।\nउर्वारुकमिव बन्धनान्मृत्योर्मुक्षीय मामृतात् ॥", 'transliteration' => "Om Tryambakam Yajamahe Sugandhim Pushti-Vardhanam |\nUrvarukamiva Bandhanan Mrityor Mukshiya Mamritat ||", 'meaning' => 'We worship the three-eyed Lord who nourishes all beings. May he free us from the bondage of death, as a ripe cucumber is freed from its vine, and grant us immortality.', 'audio' => '' ),
				),
				'katha_title'  => 'The hunter and the bilva tree',
				'katha'        => '<p>A hunter once lost his way in the forest and climbed a bilva tree to spend the night. To stay awake he kept plucking leaves and dropping them down, and they fell on a Shivling below the tree. Without knowing it, he had also fasted and kept vigil the whole night.</p><p>Lord Shiva, pleased by this unintended devotion, blessed the hunter with liberation. The story teaches that sincerity and wakefulness matter more than ritual perfection.</p>',
				'prayer'       => 'Om Namah Shivaya. O Mahadev, destroyer of fear and giver of peace, forgive our mistakes and bless us with strength, health and a steady mind.',
				'faqs'         => array(
					array( 'question' => 'Can I keep the fast without staying awake all night?', 'answer' => 'Many devotees perform the main puja at night and rest afterwards. Do what your health allows with devotion.' ),
				),
			),
		),

		/* ----------------------------------------------------------- Vishnu */
		array(
			'key'      => 'satyanarayan',
			'title'    => 'Satyanarayan Katha & Puja Vidhi',
			'excerpt'  => 'Complete Satyanarayan puja: samagri, vidhi, katha summary and aarti guidance.',
			'content'  => '<p>The Satyanarayan puja is performed on Purnima and on auspicious occasions such as a housewarming, a wedding or a new job. It honours Lord Vishnu as the embodiment of truth.</p>',
			'deities'  => array( 'vishnu' ),
			'types'    => array( 'vrat-katha' ),
			'meta'     => array(
				'subtitle'     => 'Worship of Lord Vishnu as the form of truth.',
				'badge'        => array( 'popular', 'family' ),
				'duration'     => '90 minutes',
				'difficulty'   => 'medium',
				'muhurat'      => 'Evening',
				'best_day'     => array( 'purnima', 'thursday' ),
				'festival_in'  => 30,
				'samagri'      => "Satyanarayan picture or idol\nBanana leaves or banana plant for decoration\nPanchamrit and tulsi leaves\nSheera (prasad made of wheat flour, ghee and sugar)\nYellow flowers and garland\nKalash with mango leaves and coconut\nIncense, ghee lamp and camphor\nBetel leaves, supari and coins",
				'steps'        => $s(
					array(
						array( 'Set up the altar', 'Decorate a chowki with a yellow cloth, place the picture and the kalash.' ),
						array( 'Sankalp and Ganesh pujan', 'Take the sankalp and offer a short prayer to Ganesha first.' ),
						array( 'Satyanarayan pujan', 'Offer panchamrit, tulsi, flowers, dhoop and deep to Lord Vishnu.' ),
						array( 'Katha', 'Listen to or read the Satyanarayan katha with the family.' ),
						array( 'Aarti and prasad', 'Perform aarti and distribute the sheera and panchamrit to everyone present.' ),
					)
				),
				'mantras'      => array(
					array( 'title' => 'Vishnu Mantra', 'sanskrit' => 'ॐ नमो भगवते वासुदेवाय ॥', 'transliteration' => 'Om Namo Bhagavate Vasudevaya', 'meaning' => 'I bow to Lord Vasudeva, the all-pervading divine.', 'audio' => '' ),
				),
				'katha_title'  => 'Satyanarayan Katha (summary)',
				'katha'        => '<p>The katha tells of people who vowed to perform the Satyanarayan puja in return for a blessing, then delayed it once their wish was fulfilled. Each time, hardship followed until they remembered and completed the vow with sincerity.</p><p>The lesson is simple: keep your promises to the divine, and speak and live truthfully.</p>',
				'faqs'         => array(
					array( 'question' => 'Is a pandit required?', 'answer' => 'Not strictly. Many families read the katha themselves. A pandit helps with the sankalp and traditional recitations.' ),
				),
			),
		),
		array(
			'key'      => 'ekadashi',
			'title'    => 'Ekadashi Vrat Vidhi',
			'excerpt'  => 'How to observe Ekadashi: rules of fasting, puja steps and parana (breaking the fast).',
			'content'  => '<p>Ekadashi falls on the eleventh day of each lunar fortnight and is dedicated to Lord Vishnu. Devotees fast from grains, worship Vishnu and break the fast the next morning during parana time.</p>',
			'deities'  => array( 'vishnu' ),
			'types'    => array( 'vrat-katha', 'daily-pooja' ),
			'meta'     => array(
				'subtitle'     => 'Fasting rules, puja and <em>parana</em>.',
				'badge'        => array( 'must-do' ),
				'duration'     => '30 minutes',
				'difficulty'   => 'easy',
				'muhurat'      => 'Sunrise; break the fast in the parana window',
				'best_day'     => array( 'ekadashi' ),
				'festival_in'  => 11,
				'samagri'      => "Vishnu picture or idol\nTulsi leaves\nYellow flowers\nFruits and water for the vrat\nIncense and ghee lamp\nPanchamrit",
				'steps'        => $s(
					array(
						array( 'Morning resolve', 'Bathe and take the vrat sankalp.' ),
						array( 'Vishnu pujan', 'Offer tulsi, yellow flowers, dhoop and deep.' ),
						array( 'Japa and katha', 'Chant the Vishnu mantra and read the Ekadashi katha.' ),
						array( 'Fast', 'Avoid grains and pulses; take fruits and water if needed.' ),
						array( 'Parana', 'Break the fast the next morning in the parana window with a simple meal.' ),
					)
				),
				'benefits'     => "Self-discipline\nMental clarity\nBlessings of Lord Vishnu",
				'mantras'      => array(
					array( 'title' => 'Vishnu Mantra', 'sanskrit' => 'ॐ नमो भगवते वासुदेवाय ॥', 'transliteration' => 'Om Namo Bhagavate Vasudevaya', 'meaning' => 'I bow to Lord Vasudeva.', 'audio' => '' ),
				),
				'faqs'         => array(
					array( 'question' => 'Can I drink water on Ekadashi?', 'answer' => 'Yes. Many people take water, fruits and milk. A strict nirjala fast is for those who are able to do so safely.' ),
				),
			),
		),

		/* ----------------------------------------------------------- Lakshmi */
		array(
			'key'      => 'lakshmi-puja',
			'title'    => 'Lakshmi Puja Vidhi (Diwali)',
			'excerpt'  => 'Diwali Lakshmi–Ganesh puja with samagri, step-by-step vidhi and mantras.',
			'content'  => '<p>On Diwali evening families worship Goddess Lakshmi together with Lord Ganesha for prosperity and wisdom. Clean the home, light diyas and perform the puja in the Pradosh period.</p>',
			'deities'  => array( 'lakshmi', 'ganesha' ),
			'types'    => array( 'festival-pooja' ),
			'meta'     => array(
				'subtitle'     => 'Lakshmi–Ganesh worship for prosperity.',
				'badge'        => array( 'upcoming', 'trending' ),
				'duration'     => '60 minutes',
				'difficulty'   => 'medium',
				'muhurat'      => 'Pradosh Kaal, after sunset',
				'best_day'     => array( 'friday', 'amavasya' ),
				'festival_in'  => 14,
				'featured'     => '1',
				'samagri'      => "Lakshmi and Ganesh idols or picture\nRed or yellow cloth for the chowki\nLotus or marigold flowers\nRoli, kumkum, akshat and chandan\nGhee diyas and incense\nSweets, fruits and puffed rice (khil)\nCoins or silver coin\nKalash with water and coconut",
				'steps'        => $s(
					array(
						array( 'Prepare the home', 'Clean the house, decorate the entrance and light diyas.' ),
						array( 'Set the altar', 'Place the idols on the chowki with the kalash beside them.' ),
						array( 'Ganesh pujan', 'Begin with a short worship of Lord Ganesha.' ),
						array( 'Lakshmi pujan', 'Offer flowers, roli, akshat, sweets and the lit diya to Goddess Lakshmi.' ),
						array( 'Mantra', 'Chant the Lakshmi mantra 108 times.' ),
						array( 'Aarti', 'Perform aarti and share the prasad with family and neighbours.' ),
					)
				),
				'mantras'      => array(
					array( 'title' => 'Lakshmi Mantra', 'sanskrit' => 'ॐ श्रीं महालक्ष्म्यै नमः ॥', 'transliteration' => 'Om Shreem Mahalakshmyai Namah', 'meaning' => 'Salutations to Mahalakshmi, giver of prosperity.', 'audio' => '' ),
				),
				'prayer'       => 'O Goddess Lakshmi, bless our home with prosperity, health and harmony. May we use wealth with gratitude and share it with kindness.',
				'faqs'         => array(
					array( 'question' => 'What is the best time for Lakshmi Puja?', 'answer' => 'The Pradosh period after sunset on Diwali is traditional. Check a local panchang for the exact muhurat for your city.' ),
				),
			),
		),

		/* ----------------------------------------------------------- Hanuman */
		array(
			'key'      => 'hanuman-puja',
			'title'    => 'Hanuman Puja Vidhi',
			'excerpt'  => 'Tuesday and Saturday Hanuman puja with sindoor, chola and Hanuman Chalisa.',
			'content'  => '<p>Lord Hanuman is worshipped on Tuesdays and Saturdays for strength, courage and protection. The puja is simple and can be done daily.</p>',
			'deities'  => array( 'hanuman' ),
			'types'    => array( 'daily-pooja' ),
			'meta'     => array(
				'subtitle'     => 'Strength and protection through devotion.',
				'badge'        => array( 'new' ),
				'duration'     => '30 minutes',
				'difficulty'   => 'easy',
				'muhurat'      => 'Morning',
				'best_day'     => array( 'tuesday', 'saturday' ),
				'festival_in'  => 6,
				'samagri'      => "Hanuman picture or idol\nSindoor mixed with sesame or mustard oil\nRed flowers\nBoondi laddu or jaggery with roasted gram\nIncense and a ghee or oil lamp\nHanuman Chalisa book",
				'steps'        => $s(
					array(
						array( 'Clean and sankalp', 'Bathe, sit facing the idol and take a simple sankalp.' ),
						array( 'Offer sindoor', 'Offer sindoor, red flowers and a lit lamp.' ),
						array( 'Hanuman Chalisa', 'Recite the Hanuman Chalisa once or seven times.' ),
						array( 'Naivedya and aarti', 'Offer laddu or jaggery and perform aarti.' ),
					)
				),
				'mantras'      => array(
					array( 'title' => 'Hanuman Mantra', 'sanskrit' => 'ॐ हनुमते नमः ॥', 'transliteration' => 'Om Hanumate Namah', 'meaning' => 'Salutations to Lord Hanuman.', 'audio' => '' ),
				),
				'faqs'         => array(
					array( 'question' => 'Can everyone worship Hanuman on Tuesday?', 'answer' => 'Yes. Devotees of every age and background may offer a simple puja with sincerity.' ),
				),
			),
		),

		/* ------------------------------------------------------ Griha Pravesh */
		array(
			'key'      => 'griha-pravesh',
			'title'    => 'Griha Pravesh Puja Vidhi',
			'excerpt'  => 'Housewarming ceremony: samagri, vastu puja steps and the first entry rituals.',
			'content'  => '<p>Griha Pravesh is performed when you first enter a new home. A pandit usually guides the havan, but the main steps below let you prepare and understand the ceremony.</p>',
			'deities'  => array( 'ganesha', 'lakshmi' ),
			'types'    => array( 'home-samskara' ),
			'meta'     => array(
				'subtitle'     => 'Bless a new home with the right beginning.',
				'badge'        => array( 'must-do', 'family' ),
				'duration'     => '2–3 hours',
				'difficulty'   => 'advanced',
				'muhurat'      => 'Fixed with a pandit or local panchang',
				'best_day'     => array( 'thursday', 'Shukla Paksha' ),
				'samagri'      => "Kalash with mango leaves and coconut\nHavan kund, mango wood and havan samagri\nRice, turmeric and kumkum\nFlowers, garlands and toran for the door\nMilk for boiling at the entrance\nFruits, sweets and coins\nGanesh and Lakshmi picture",
				'steps'        => $s(
					array(
						array( 'Clean and decorate', 'Clean the home and hang a toran at the main door.' ),
						array( 'Kalash entry', 'Enter with the kalash and the family’s elder, right foot first.' ),
						array( 'Ganesh and Vastu puja', 'Worship Ganesha and the Vastu deities.' ),
						array( 'Havan', 'Perform the havan with mantras guided by a pandit.' ),
						array( 'Boil milk', 'Boil milk in the kitchen until it overflows as a sign of abundance.' ),
						array( 'Prasad', 'Share prasad with family, friends and neighbours.' ),
					)
				),
				'mantras'      => array(
					array( 'title' => 'Vastu Purusha Mantra', 'sanskrit' => 'ॐ वास्तुपुरुषाय नमः ॥', 'transliteration' => 'Om Vastu Purushaya Namah', 'meaning' => 'Salutations to Vastu Purusha, the spirit of the dwelling.', 'audio' => '' ),
				),
				'faqs'         => array(
					array( 'question' => 'Do we need a pandit for Griha Pravesh?', 'answer' => 'A pandit is recommended for the havan and muhurat. You can contact us from the Contact page for guidance.' ),
				),
			),
		),

		/* ------------------------------------------------------------- Daily */
		array(
			'key'      => 'nitya-puja',
			'title'    => 'Daily (Nitya) Pooja Vidhi',
			'excerpt'  => 'A 15-minute morning puja routine for everyday worship at home, with the Gayatri Mantra.',
			'content'  => '<p>A short daily puja keeps the mind steady. This version takes about fifteen minutes and needs very little samagri.</p>',
			'deities'  => array( 'ganesha' ),
			'types'    => array( 'daily-pooja' ),
			'meta'     => array(
				'subtitle'     => 'A calm 15-minute morning routine.',
				'badge'        => array( 'beginner-friendly' ),
				'duration'     => '15 minutes',
				'difficulty'   => 'easy',
				'muhurat'      => 'Sunrise or Brahma Muhurat',
				'best_day'     => array( 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday' ),
				'samagri'      => "Diya, ghee and cotton wicks\nIncense sticks (agarbatti)\nSandalwood paste and akshat\nFresh flowers and camphor\nClean water in a small vessel",
				'steps'        => $s(
					array(
						array( 'Clean and sit', 'Bathe, tidy the altar and sit with a straight back.' ),
						array( 'Light the lamp', 'Light the diya and the incense.' ),
						array( 'Offer', 'Offer flowers, a little water and tilak.' ),
						array( 'Chant', 'Chant the Gayatri Mantra 11 times.' ),
						array( 'Aarti and thanks', 'Perform a short aarti and bow in gratitude.' ),
					)
				),
				'mantras'      => array(
					array( 'title' => 'Gayatri Mantra', 'sanskrit' => "ॐ भूर्भुवः स्वः तत्सवितुर्वरेण्यं ।\nभर्गो देवस्य धीमहि धियो यो नः प्रचोदयात् ॥", 'transliteration' => "Om Bhur Bhuvah Svah Tat Savitur Varenyam |\nBhargo Devasya Dhimahi Dhiyo Yo Nah Prachodayat ||", 'meaning' => 'We meditate on the radiant light of the divine sun. May it inspire our understanding.', 'audio' => '' ),
				),
				'faqs'         => array(
					array( 'question' => 'Can I do the puja after sunrise?', 'answer' => 'Yes. Any quiet, clean time of day is fine; sunrise is simply traditional.' ),
				),
			),
		),
	),

	'pages' => array(
		'home'    => array(
			'title'   => 'Home',
			'content' => '',
		),
		'about'   => array(
			'title'   => 'About Us',
			'content' => '<p>Pooja Vidhi is a digital companion for devotees. We publish clear, step-by-step procedures for daily worship, festivals and vrats, together with samagri lists, mantras, aartis and kathas.</p><h2>What we offer</h2><ul><li>Step-by-step vidhi for every major pooja</li><li>Complete samagri checklists you can print</li><li>Mantras with meaning and transliteration</li><li>Aarti, katha and closing prayers</li></ul><h2>Our approach</h2><p>Traditions vary by family and region. We present widely followed practices in simple language, so that anyone can begin with devotion. Where a ceremony is large or specific, we recommend guidance from a qualified pandit.</p>',
		),
		'contact'  => array(
			'title'    => 'Contact Us',
			'template' => 'page-templates/template-contact.php',
			'content'  => '<p>Have a question about a pooja, want to book a virtual e-pooja, or need Muhurat guidance? Send us a message and we will reply as soon as we can.</p>',
		),
		'privacy'  => array(
			'title'   => 'Privacy Policy',
			'content' => '<p>We respect your privacy. This page explains what information we collect and how we use it.</p><h2>Information we collect</h2><p>When you use the contact form or newsletter, we receive your name, email address and message. We use this only to reply to you or to send the updates you asked for.</p><h2>Cookies</h2><p>The site may use essential cookies for security and basic functionality. Third-party plugins may add their own cookies.</p><h2>Your choices</h2><p>You can ask us to correct or delete the information you sent us by using the Contact page.</p>',
		),
		'terms'    => array(
			'title'   => 'Terms & Conditions',
			'content' => '<p>By using this website you agree to these terms.</p><h2>Content</h2><p>The pooja procedures on this site are general guidance based on widely followed traditions. Customs differ between families and regions.</p><h2>Use of the site</h2><p>You may read and share our content for personal, non-commercial use with a link back to the original page.</p><h2>Changes</h2><p>We may update these terms from time to time. Continued use of the site means you accept the updated terms.</p>',
		),
	),
);

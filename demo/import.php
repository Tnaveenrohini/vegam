<?php
/**
 * Vegam demo content for WordPress Playground.
 *
 * Run once by blueprint.json after the theme is active. It is NOT part of
 * the theme zip sent to WordPress.org (demo content is plugin territory).
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( get_option( 'vegam_demo_imported' ) ) {
	return;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/post.php';

/* ---------- Site settings ---------- */
update_option( 'blogname', 'Vegam Demo' );
update_option( 'blogdescription', 'Fast WordPress theme for Indian small businesses' );
update_option( 'posts_per_page', 9 );
update_option( 'timezone_string', 'Asia/Kolkata' );
global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );

$vegam_admin = get_user_by( 'id', 1 );
if ( $vegam_admin ) {
	wp_update_user(
		array(
			'ID'           => 1,
			'display_name' => 'Vegam Team',
			'description'  => 'We build fast, simple websites for local shops, tiffin centres, coaching centres and clinics.',
		)
	);
}

/* Run as the admin so page designs keep their SVG icons. */
wp_set_current_user( 1 );

/* Remove WordPress's sample post and page. */
foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $vegam_slug => $vegam_type ) {
	$vegam_old = get_page_by_path( $vegam_slug, OBJECT, $vegam_type );
	if ( $vegam_old ) {
		wp_delete_post( $vegam_old->ID, true );
	}
}

/* ---------- Featured image maker (abstract shapes, no text) ---------- */
function vegam_demo_image( $name, $from, $to ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}
	$w   = 1200;
	$h   = 675;
	$img = imagecreatetruecolor( $w, $h );
	$c1  = sscanf( $from, '#%02x%02x%02x' );
	$c2  = sscanf( $to, '#%02x%02x%02x' );
	for ( $x = 0; $x < $w; $x++ ) {
		$t   = $x / $w;
		$col = imagecolorallocate(
			$img,
			(int) ( $c1[0] + ( $c2[0] - $c1[0] ) * $t ),
			(int) ( $c1[1] + ( $c2[1] - $c1[1] ) * $t ),
			(int) ( $c1[2] + ( $c2[2] - $c1[2] ) * $t )
		);
		imageline( $img, $x, 0, $x, $h, $col );
	}
	imagealphablending( $img, true );
	$seed = crc32( $name );
	mt_srand( $seed );
	for ( $i = 0; $i < 7; $i++ ) {
		$white = imagecolorallocatealpha( $img, 255, 255, 255, mt_rand( 90, 115 ) );
		$r     = mt_rand( 80, 320 );
		imagefilledellipse( $img, mt_rand( 0, $w ), mt_rand( 0, $h ), $r, $r, $white );
	}
	ob_start();
	imagepng( $img );
	$data = ob_get_clean();
	imagedestroy( $img );

	$upload = wp_upload_bits( sanitize_title( $name ) . '.png', null, $data );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => $name,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $name );
	return $id;
}

/* ---------- Block content helpers ---------- */
function vegam_p( $text ) {
	return "<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->\n\n";
}
function vegam_h( $text, $level = 2 ) {
	return '<!-- wp:heading' . ( 2 === $level ? '' : ' {"level":' . $level . '}' ) . " -->\n<h{$level} class=\"wp-block-heading\">" . $text . "</h{$level}>\n<!-- /wp:heading -->\n\n";
}
function vegam_ul( $items ) {
	$out = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
	foreach ( $items as $item ) {
		$out .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->";
	}
	return $out . "</ul>\n<!-- /wp:list -->\n\n";
}
function vegam_quote( $text, $cite ) {
	return "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph --><cite>" . $cite . "</cite></blockquote>\n<!-- /wp:quote -->\n\n";
}

/* ---------- Categories and posts ---------- */
$vegam_cats = array(
	'Tech News'      => array( 'Phones, apps, AI and gadgets explained simply.', '#a5b4fc', '#3730a3' ),
	'News'           => array( 'Local and state news, results and alerts.', '#fca5a5', '#b91c1c' ),
	'Music'          => array( 'New songs, shows and studio stories.', '#c4b5fd', '#6d28d9' ),
	'Tiffin Centre'  => array( 'Breakfast, tiffin and meals: menus, offers and kitchen stories.', '#ffb38a', '#e4572e' ),
	'Kirana Store'   => array( 'Groceries, weekly offers and tips for monthly shopping.', '#9be3b8', '#1f7a5a' ),
	'Coaching Centre' => array( 'Exam tips, batch timings and results for students and parents.', '#a7c4ff', '#3a5bd9' ),
	'Clinic'         => array( 'Health tips, clinic timings and camp updates.', '#b5f0ef', '#138a8a' ),
	'Beauty Salon'   => array( 'Hair, skin and bridal looks, with seasonal packages.', '#ffc2dc', '#c2185b' ),
	'Telugu Blog'    => array( 'తెలుగులో కథలు, చిట్కాలు, వార్తలు. Posts written in Telugu.', '#ffe08a', '#d98e04' ),
);

$vegam_posts = array(
	'Tech News'       => array(
		array( 'Best 5G phones under ₹15,000 this month', array( vegam_p( 'Sample tech news post. Budget 5G phones now come with big batteries and fast charging. Here is what to look for before you buy.' ), vegam_ul( array( 'At least 5,000 mAh battery', '6 GB RAM for smooth apps', 'Two years of updates' ) ) ) ),
		array( 'UPI Lite: pay small amounts without a PIN', array( vegam_p( 'Sample post: UPI Lite lets you pay small amounts quickly from a wallet inside your UPI app.' ), vegam_h( 'How to turn it on' ), vegam_ul( array( 'Open your UPI app', 'Find UPI Lite in settings', 'Add money to the Lite balance' ) ) ) ),
		array( '5 free AI tools for students', array( vegam_p( 'Sample post: these free tools help with notes, maths practice and English writing.' ), vegam_ul( array( 'Note summaries', 'Maths step-by-step help', 'Grammar check' ) ) ) ),
		array( 'How to make your old phone faster', array( vegam_p( 'Sample post: a few settings can make an old phone feel new again.' ), vegam_ul( array( 'Clear app cache', 'Turn off animations', 'Remove apps you never open' ) ) ) ),
	),
	'News'            => array(
		array( 'Heavy rain alert for coastal districts', array( vegam_p( 'Sample news post. This is how a news story looks in Vegam: a short first paragraph with the main fact, then the details.' ), vegam_h( 'What to do' ), vegam_ul( array( 'Stay indoors during heavy rain', 'Keep phones charged', 'Follow local alerts' ) ) ) ),
		array( 'Inter results to be announced this week', array( vegam_p( 'Sample news post: students can check results on the official website and by SMS.' ) ) ),
		array( 'New city bus routes start from Monday', array( vegam_p( 'Sample news post: five new routes connect colleges and the railway station.' ), vegam_ul( array( 'Route 5K: Station to university', 'Route 12: Bus stand to IT park' ) ) ) ),
		array( 'Farmers market opens every Sunday', array( vegam_p( 'Sample news post: fresh vegetables direct from farmers, 6 AM to 11 AM.' ) ) ),
	),
	'Music'           => array(
		array( 'Our new single is out now', array( vegam_p( 'Sample music post: tell fans about a new song, where to listen and the story behind it.' ) ) ),
		array( 'Behind the scenes at the studio', array( vegam_p( 'Sample music post: photos and notes from a recording day.' ) ) ),
	),
	'Tiffin Centre'   => array(
		array( 'Our new pesarattu upma is here', array( vegam_p( 'Every Andhra breakfast lover knows pesarattu. We now serve it the classic way: green gram dosa, hot upma inside, ginger chutney on the side.' ), vegam_h( 'Why green gram?' ), vegam_p( 'Green gram is light on the stomach and full of protein. It keeps you going until lunch.' ), vegam_ul( array( 'Batter ground fresh at 5 AM', 'Served with ginger and coconut chutney', 'Available every day till 11 AM' ) ) ) ),
		array( '5 ways we keep our kitchen clean', array( vegam_p( 'Customers often ask how we keep food fresh. Here is what we do every single day.' ), vegam_ul( array( 'Fresh batter every morning', 'Filtered water for cooking and drinking', 'Floors and counters washed twice a day', 'Gloves and caps for every cook', 'Old oil never reused' ) ), vegam_quote( 'Clean kitchen, happy customers.', 'Our head cook' ) ) ),
	),
	'Kirana Store'    => array(
		array( 'How to plan your monthly grocery list', array( vegam_p( 'A good list saves money and extra trips. Start with what you use every day, then add the once-a-month items.' ), vegam_h( 'Daily items' ), vegam_ul( array( 'Rice and atta', 'Oil and ghee', 'Dal and spices', 'Tea, coffee, sugar' ) ), vegam_h( 'Monthly items' ), vegam_p( 'Soaps, detergent, cleaning liquids and dry fruits can be bought once a month.' ) ) ),
		array( 'Festival offers on dry fruits', array( vegam_p( 'Sample post: this is how an offer post looks in the Vegam theme. Write your real offer, price and last date here.' ), vegam_ul( array( 'Cashew, almond, raisins in stock', 'Gift boxes for functions', 'Free delivery above ₹500' ) ) ) ),
	),
	'Coaching Centre' => array(
		array( 'EAMCET: a 60-day study plan', array( vegam_p( 'Sixty days is enough to improve your rank if you study with a plan. Split each day into three blocks.' ), vegam_h( 'The daily plan' ), vegam_ul( array( 'Morning: new topic in Maths', 'Afternoon: Physics problems', 'Evening: Chemistry revision and one test' ) ), vegam_quote( 'Practice daily, not just before the exam.', 'Our Maths teacher' ) ) ),
		array( 'New batch timings for January', array( vegam_p( 'Sample post: list your batch timings, fees and the last date to join. Students can message you on WhatsApp from the button below every page.' ), vegam_ul( array( 'Morning batch: 6:30 AM to 8:30 AM', 'Evening batch: 5:30 PM to 7:30 PM', 'Weekend batch: Saturday and Sunday' ) ) ) ),
	),
	'Clinic'          => array(
		array( 'Staying healthy in the summer heat', array( vegam_p( 'Sample post with general tips. For medical advice, always speak to your doctor.' ), vegam_ul( array( 'Drink water often, even if you are not thirsty', 'Avoid going out between 12 and 3 PM', 'Wear light cotton clothes' ) ) ) ),
		array( 'Free health check-up camp this Sunday', array( vegam_p( 'Sample post: use this layout to announce a camp. Give the date, time, place and what checks are free.' ), vegam_h( 'What is included', 3 ), vegam_ul( array( 'BP and sugar check', 'Eye check', 'Doctor consultation' ) ) ) ),
	),
	'Beauty Salon'    => array(
		array( 'Bridal packages for the wedding season', array( vegam_p( 'Sample post: describe your bridal packages, what each includes, and how early brides should book.' ), vegam_ul( array( 'Trial makeup session', 'Hair styling with flowers', 'Saree draping' ) ) ) ),
		array( 'Simple hair care tips for the monsoon', array( vegam_p( 'Rain and humidity make hair frizzy. A few small habits help a lot.' ), vegam_ul( array( 'Wash with a mild shampoo', 'Dry hair fully before tying it', 'Oil once a week' ) ) ) ),
	),
	'Telugu Blog'     => array(
		array( 'మా ఊరి సంక్రాంతి సంబరాలు', array( vegam_p( 'సంక్రాంతి వచ్చిందంటే మా ఊరంతా పండుగే. ముగ్గులు, గొబ్బెమ్మలు, గాలిపటాలు, హరిదాసుల పాటలతో ప్రతి ఇల్లు కళకళలాడుతుంది.' ), vegam_h( 'మూడు రోజుల పండుగ' ), vegam_ul( array( 'భోగి: భోగి మంటలు, భోగి పళ్ళు', 'సంక్రాంతి: పొంగలి, కొత్త బట్టలు', 'కనుమ: పశువుల పండుగ' ) ), vegam_quote( 'పండుగ అంటే కలిసి ఉండటమే.', 'మా అమ్మమ్మ' ) ) ),
		array( 'Style guide: how every element looks', array(
			vegam_p( 'This post shows every common block in Vegam, so you can see headings, lists, quotes, tables and buttons in one place. ఇక్కడ తెలుగు అక్షరాలు కూడా ఎలా కనిపిస్తాయో చూడొచ్చు.' ),
			vegam_h( 'Heading level 2' ),
			vegam_h( 'Heading level 3', 3 ),
			vegam_h( 'Heading level 4', 4 ),
			vegam_p( 'A normal paragraph with <strong>bold text</strong>, <em>italic text</em> and <a href="#">a link</a>.' ),
			vegam_ul( array( 'First list item', 'Second list item', 'మూడవ అంశం' ) ),
			"<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\"><!-- wp:list-item -->\n<li>Step one</li>\n<!-- /wp:list-item --><!-- wp:list-item -->\n<li>Step two</li>\n<!-- /wp:list-item --></ol>\n<!-- /wp:list -->\n\n",
			vegam_quote( 'A quote stands out with a coloured line.', 'Someone wise' ),
			"<!-- wp:table {\"className\":\"is-style-stripes\"} -->\n<figure class=\"wp-block-table is-style-stripes\"><table><thead><tr><th>Item</th><th>Price</th></tr></thead><tbody><tr><td>Idli</td><td>₹40</td></tr><tr><td>Dosa</td><td>₹60</td></tr></tbody></table></figure>\n<!-- /wp:table -->\n\n",
			"<!-- wp:code -->\n<pre class=\"wp-block-code\"><code>add_action( 'vegam_after_footer', 'my_function' );</code></pre>\n<!-- /wp:code -->\n\n",
			"<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"#\">Primary button</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->\n\n",
			"<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->\n\n",
			vegam_p( 'That is the end of the style guide.' ),
		) ),
	),
);

$vegam_day   = 0;
$vegam_first = 0;
foreach ( $vegam_cats as $vegam_cat_name => $vegam_cat ) {
	$vegam_term = wp_insert_term( $vegam_cat_name, 'category', array( 'description' => $vegam_cat[0] ) );
	$vegam_tid  = is_wp_error( $vegam_term ) ? (int) $vegam_term->get_error_data() : (int) $vegam_term['term_id'];
	foreach ( $vegam_posts[ $vegam_cat_name ] as $vegam_post ) {
		$vegam_day += 2;
		$vegam_pid  = wp_insert_post(
			array(
				'post_title'    => $vegam_post[0],
				'post_content'  => implode( '', $vegam_post[1] ),
				'post_status'   => 'publish',
				'post_author'   => 1,
				'post_category' => array( $vegam_tid ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - $vegam_day * DAY_IN_SECONDS ),
				'tags_input'    => array( strtolower( strtok( $vegam_cat_name, ' ' ) ), 'local business' ),
			)
		);
		$vegam_img = vegam_demo_image( $vegam_post[0], $vegam_cat[1], $vegam_cat[2] );
		if ( $vegam_img ) {
			set_post_thumbnail( $vegam_pid, $vegam_img );
		}
		if ( ! $vegam_first ) {
			$vegam_first = $vegam_pid;
		}
	}
}

/* Uncategorized stays but is hidden from the menu. One sample comment. */
if ( $vegam_first ) {
	wp_insert_comment(
		array(
			'comment_post_ID'  => $vegam_first,
			'comment_author'   => 'Demo visitor',
			'comment_content'  => 'Sample comment: this is how comments look on a post.',
			'comment_approved' => 1,
		)
	);
}

/* ---------- Pages ---------- */
function vegam_pattern_markup( $file ) {
	ob_start();
	include get_theme_file_path( 'patterns/' . $file . '.php' );
	return ob_get_clean();
}
function vegam_demo_page( $title, $content, $template = 'page-wide', $parent = 0 ) {
	$id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_content' => $content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_parent'  => $parent,
		)
	);
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return $id;
}

$vegam_designs = array(
	'page-tiffin'   => array( 'Tiffin Centre design', 'pot', 'Menu, timings and WhatsApp orders.' ),
	'page-kirana'   => array( 'Kirana Store design', 'pkg', 'Weekly offers and grocery list orders.' ),
	'page-coaching' => array( 'Coaching Centre design', 'book', 'Courses, fees and demo class booking.' ),
	'page-clinic'   => array( 'Clinic design', 'heart', 'Services, timings and appointments.' ),
	'page-salon'    => array( 'Beauty Salon design', 'scissors', 'Services, prices and slot booking.' ),
	'page-restaurant'  => array( 'Restaurant design', 'flame', 'Specials, timings and table booking.' ),
	'page-gym'         => array( 'Gym design', 'bolt', 'Plans, classes and free trial.' ),
	'page-real-estate' => array( 'Real Estate design', 'house', 'Listings and site visit booking.' ),
	'page-temple'      => array( 'Temple design', 'sun', 'Darshan timings, sevas and festivals.' ),
	'page-tech-news'   => array( 'Tech News design', 'mobile', 'Top story, trending strip and reviews.' ),
	'page-news'        => array( 'News Portal design', 'news', 'Breaking news, top stories and sections.' ),
	'page-shop'        => array( 'Online Shop design', 'cart', 'Categories, products and WhatsApp orders.' ),
	'page-music'       => array( 'Music Artist design', 'music', 'Releases, shows and event booking.' ),
	'page-agency'      => array( 'Digital Agency design', 'rocket', 'Services, plans and client results.' ),
	'page-portfolio'   => array( 'Portfolio design', 'image', 'Work tiles, services and reviews.' ),
	'page-blog'        => array( 'Personal Blog design', 'pen', 'Latest post, topics and more to read.' ),
	'page-travel'      => array( 'Travel Agency design', 'map', 'Tour packages and trip planning.' ),
	'page-events'      => array( 'Event Planner design', 'cake', 'Weddings, functions and packages.' ),
	'page-home-services' => array( 'Home Services design', 'wrench', 'Plumber, electrician and AC repair.' ),
	'page-premium-jobs'           => array( 'Sarkari Jobs design', 'briefcase', 'Premium: jobs table, admit cards, results.' ),
	'page-premium-results'        => array( 'Exam Results design', 'trophy', 'Premium: hall ticket search, boards, results.' ),
	'page-premium-sports'         => array( 'Sports design', 'bat', 'Premium: live scores, top story, points table.' ),
	'page-premium-affiliate'      => array( 'Affiliate Reviews design', 'star', 'Premium: winner card, compare table.' ),
	'page-premium-finance'        => array( 'Finance Blog design', 'trend', 'Premium: SIP calculator card, topics.' ),
	'page-premium-entertainment'  => array( 'Entertainment design', 'film', 'Premium: movie posters, box office.' ),
	'page-premium-tools'          => array( 'Online Tools design', 'toolbox', 'Premium: tool tiles, working EMI calculator.' ),
	'page-premium-quotes'         => array( 'Quotes and Shayari design', 'quote', 'Premium: quote cards with WhatsApp share.' ),
	'page-premium-regional-news'  => array( 'Regional News design', 'globe', 'Premium: Telugu, Hindi, Bengali news.' ),
	'page-premium-marketing-blog' => array( 'Marketing Blog design', 'megaphone', 'Premium: newsletter, guides, topics.' ),
	'page-premium-digital-store'  => array( 'Digital Store design', 'layers', 'Premium: products, offer timer, downloads.' ),
	'page-premium-software'       => array( 'Software Downloads design', 'download', 'Premium: apps, versions, safe downloads.' ),
);
$vegam_designs_parent = vegam_demo_page( 'Designs', vegam_p( 'Each page below is a ready home page design that ships with Vegam. Open one, then pick it for your own site from the pattern library.' ), '' );
$vegam_design_ids     = array();
foreach ( $vegam_designs as $vegam_file => $vegam_d ) {
	$vegam_design_ids[ $vegam_file ] = vegam_demo_page( $vegam_d[0], vegam_pattern_markup( $vegam_file ), 'page-wide', $vegam_designs_parent );
}

wp_update_post(
	array(
		'ID'           => $vegam_designs_parent,
		'post_content' => vegam_p( 'Each page below is a ready home page design that ships with Vegam. Open one, then pick it for your own site from the pattern library.' ) . '<!-- wp:page-list {"parentPageID":' . (int) $vegam_designs_parent . '} /-->',
	)
);

$vegam_about   = vegam_demo_page( 'About', vegam_pattern_markup( 'page-about' ) );
$vegam_contact = vegam_demo_page( 'Contact', vegam_pattern_markup( 'page-contact' ) );
$vegam_blog    = vegam_demo_page( 'Blog', '', '' );

/* Home page: intro, links to every design, and latest posts. */
$vegam_cards = '';
foreach ( $vegam_designs as $vegam_file => $vegam_d ) {
	$vegam_link   = get_permalink( $vegam_design_ids[ $vegam_file ] );
	$vegam_cards .= '<!-- wp:column {"backgroundColor":"surface","style":{"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}}} -->
<div class="wp-block-column has-surface-background-color has-background" style="border-radius:14px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:html -->
<span class="vegam-card-icon">' . vegam_icon( $vegam_d[1] ) . '</span>
<!-- /wp:html -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="' . esc_url( $vegam_link ) . '">' . esc_html( str_replace( ' design', '', $vegam_d[0] ) ) . '</a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size">' . esc_html( $vegam_d[2] ) . '</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

';
}
$vegam_home = vegam_block_hero(
	array(
		'eyebrow'   => 'Vegam · వేగం',
		'title'     => 'A fast WordPress theme for Indian small businesses',
		'text'      => 'Loads quickly on cheap hosting and slow mobile data. Telugu, Hindi and Tamil look clean. Ready designs for shops, news sites, blogs, tiffin centres, clinics and more.',
		'primary'   => 'See the designs',
		'secondary' => 'Read the blog',
		'emoji'     => '⚡',
	)
) . '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">' . vegam_block_section_title( 'Ready designs for every business', 'Tap a design to see the full page.' ) . '

<!-- wp:columns {"className":"vegam-cards vegam-cards-5"} -->
<div class="wp-block-columns vegam-cards vegam-cards-5">' . $vegam_cards . '</div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

' . vegam_block_features(
	'Why Vegam',
	array(
		array( '⚡', 'Very light', 'No jQuery, no web fonts, one small stylesheet.' ),
		array( '🇮🇳', 'Made for India', 'Indian scripts, ₹ prices, Call and WhatsApp buttons.' ),
		array( '🧱', 'Block editor ready', 'Change colours, fonts and layouts without code.' ),
	)
) . vegam_block_latest_posts( 'Latest from the demo blog' );
$vegam_home    = str_replace( array( 'href="#call"', 'href="#whatsapp"' ), array( 'href="' . esc_url( get_permalink( $vegam_designs_parent ) ) . '"', 'href="' . esc_url( get_permalink( $vegam_blog ) ) . '"' ), $vegam_home );
$vegam_home_id = vegam_demo_page( 'Home', $vegam_home );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $vegam_home_id );
update_option( 'page_for_posts', $vegam_blog );

/* ---------- Navigation menu ---------- */
function vegam_nav_link( $label, $url ) {
	return '<!-- wp:navigation-link {"label":"' . esc_attr( $label ) . '","url":"' . esc_url( $url ) . '"} /-->';
}
$vegam_sub  = '';
$vegam_sub2 = '';
$vegam_sub3 = '';
$vegam_n    = 0;
foreach ( $vegam_designs as $vegam_file => $vegam_d ) {
	$vegam_link = vegam_nav_link( str_replace( ' design', '', $vegam_d[0] ), get_permalink( $vegam_design_ids[ $vegam_file ] ) );
	++$vegam_n;
	if ( $vegam_n <= 9 ) {
		$vegam_sub .= $vegam_link;
	} elseif ( $vegam_n <= 19 ) {
		$vegam_sub2 .= $vegam_link;
	} else {
		$vegam_sub3 .= $vegam_link;
	}
}
$vegam_catsub = '';
foreach ( array_keys( $vegam_cats ) as $vegam_cat_name ) {
	$vegam_term    = get_term_by( 'name', $vegam_cat_name, 'category' );
	$vegam_catsub .= vegam_nav_link( $vegam_cat_name, get_term_link( $vegam_term ) );
}
$vegam_nav = vegam_nav_link( 'Home', home_url( '/' ) )
	. '<!-- wp:navigation-submenu {"label":"Designs","url":"' . esc_url( get_permalink( $vegam_designs_parent ) ) . '"} -->' . $vegam_sub . '<!-- /wp:navigation-submenu -->'
	. '<!-- wp:navigation-submenu {"label":"Sites","url":"' . esc_url( get_permalink( $vegam_designs_parent ) ) . '"} -->' . $vegam_sub2 . '<!-- /wp:navigation-submenu -->'
	. '<!-- wp:navigation-submenu {"label":"Premium","url":"' . esc_url( get_permalink( $vegam_designs_parent ) ) . '"} -->' . $vegam_sub3 . '<!-- /wp:navigation-submenu -->'
	. '<!-- wp:navigation-submenu {"label":"Blog","url":"' . esc_url( get_permalink( $vegam_blog ) ) . '"} -->' . $vegam_catsub . '<!-- /wp:navigation-submenu -->'
	. vegam_nav_link( 'About', get_permalink( $vegam_about ) )
	. vegam_nav_link( 'Contact', get_permalink( $vegam_contact ) );
wp_insert_post(
	array(
		'post_title'   => 'Main menu',
		'post_content' => $vegam_nav,
		'post_status'  => 'publish',
		'post_type'    => 'wp_navigation',
	)
);

flush_rewrite_rules();
update_option( 'vegam_demo_imported', 1 );

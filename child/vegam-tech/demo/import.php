<?php
/**
 * Vegam Tech demo content. Runs from Appearance > Demo content (inc/demo.php), or from blueprint-tech.json.
 * Brands, products, prices and test results are invented. Pictures are our own drawings.
 *
 * @package VegamTech
 */

if ( ! defined( 'ABSPATH' ) || get_option( 'vegam_tech_demo' ) ) {
	return;
}

if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_set_current_user( 1 );
}
vegam_tech_first_terms();

update_option( 'blogname', 'Vegam Tech' );
update_option( 'blogdescription', 'Tech news in plain words, and reviews from people who used the thing for two weeks.' );
update_option( 'posts_per_page', 6 );
update_option( 'vegam_tech_note', 'Demo site. The brands, products, prices and test results are invented.' );
if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_update_user( array( 'ID' => 1, 'display_name' => 'Sahithi Rao', 'user_nicename' => 'sahithi-rao', 'description' => 'Reviews phones and laptops for Vegam Tech. Carries two chargers and trusts neither.' ) );
}

$vt_k = vegam_tech_kinds();
foreach ( array( 'review' => 'We use every product for two weeks before we score it.', 'news' => 'What happened in tech, in plain words.', 'howto' => 'Short guides that fix one thing at a time.' ) as $vt_kind => $vt_text ) {
	if ( get_category_by_slug( $vt_k[ $vt_kind ][0] )->description ) {
		continue;
	}
	wp_update_term( get_category_by_slug( $vt_k[ $vt_kind ][0] )->term_id, 'category', array( 'description' => $vt_text ) );
}

$vt_p   = function ( $t, $class = '' ) {
	return '<!-- wp:paragraph ' . ( $class ? '{"className":"' . $class . '"} ' : '' ) . "-->\n<p" . ( $class ? ' class="' . $class . '"' : '' ) . '>' . esc_html( $t ) . "</p>\n<!-- /wp:paragraph -->\n\n";
};
$vt_h   = function ( $t ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $t ) . "</h2>\n<!-- /wp:heading -->\n\n";
};
$vt_att = array();

foreach ( json_decode( file_get_contents( __DIR__ . '/content.json' ), true ) as $vt_n => $vt_i ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
	$vt_id = wp_insert_post(
		wp_slash(
			array(
				'post_title'     => $vt_i['title'],
				'post_name'      => $vt_i['slug'],
				'post_content'   => $vt_p( $vt_i['body'][0] ) . $vt_p( $vt_i['body'][1] ) . $vt_p( 'Advertisement', 'ad' ) . $vt_p( $vt_i['body'][2] ),
				'post_excerpt'   => $vt_i['excerpt'],
				'post_status'    => 'publish',
				'post_date'      => $vt_i['on'] ? current_datetime()->modify( $vt_i['on'] . ' days' )->format( 'Y-m-d' ) . sprintf( ' 09:%02d:00', 59 - $vt_n ) : current_datetime()->format( 'Y-m-d' ) . ' 00:00:00',
				'post_author'    => 1,
				'post_category'  => array( get_category_by_slug( $vt_k[ $vt_i['kind'] ][0] )->term_id ),
				'comment_status' => 'open',
			)
		)
	);
	wp_set_object_terms( $vt_id, isset( $vt_i['type'] ) ? $vt_i['type'] : array(), 'vt_type' );
	vegam_tech_save( $vt_id, $vt_i['meta'] );
	if ( ! empty( $vt_i['sticky'] ) ) {
		stick_post( $vt_id );
	}
	$vt_img = isset( $vt_i['image'] ) ? $vt_i['image'] : $vt_i['slug'];
	if ( ! isset( $vt_att[ $vt_img ] ) ) {
		$vt_up = wp_upload_bits( $vt_img . '.webp', null, file_get_contents( __DIR__ . '/images/' . $vt_img . '.webp' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! empty( $vt_up['error'] ) ) {
			continue;
		}
		$vt_att[ $vt_img ] = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $vt_i['title'], 'post_status' => 'inherit' ), $vt_up['file'], $vt_id );
		// Small files already, so skip making extra sizes: the demo opens faster.
		wp_update_attachment_metadata( $vt_att[ $vt_img ], array( 'width' => 'review' === $vt_i['kind'] ? 1000 : 1200, 'height' => 'review' === $vt_i['kind'] ? 1000 : 900, 'file' => _wp_relative_upload_path( $vt_up['file'] ), 'sizes' => array() ) );
	}
	set_post_thumbnail( $vt_id, $vt_att[ $vt_img ] );
}

$vt_pages = array(
	'home'        => array( 'Home', '', '' ),
	'compare'     => array( 'Compare phones', '', 'Pick any two. The better number is marked on each line.' ),
	'best-phones' => array( 'Best phones by budget', '', 'Ranked by our own test score.' ),
	'about'       => array( 'How we test', $vt_p( 'We use each product as our main one for two weeks. A review goes up only after that.' ) . $vt_h( 'The score' ) . $vt_p( 'Five parts get a mark out of ten. The big number is their average, so you can see exactly where it comes from.' ) . $vt_h( 'The battery test' ) . $vt_p( 'Every phone plays the same video at the same brightness with Wi-Fi on. We run it twice and use the lower result.' ) . $vt_h( 'Who pays' ) . $vt_p( 'Brands do not see a review before you do, and they cannot pay to change a score. Shopping links may earn us a small fee.' ), '' ),
	'contact'     => array( 'Contact us', $vt_p( 'Send a tip, a correction or a product for review. You can also write to hello@example.com.', 'lead' ) . "<!-- wp:shortcode -->\n[vegam_tech_contact]\n<!-- /wp:shortcode -->", '' ),
	'disclaimer'  => array( 'Disclaimer', $vt_p( 'This is sample text for the theme demo. Replace it before you publish your own site.' ) . $vt_h( 'Prices' ) . $vt_p( 'Prices change often. Check the shop before you buy.' ) . $vt_h( 'Shopping links' ) . $vt_p( 'Say here if you earn a fee when a reader buys through a link.' ), '' ),
	'privacy'     => array( 'Privacy policy', $vt_p( 'This is sample text for the theme demo. Replace it with a policy that fits your site and local law.' ) . $vt_h( 'Compare tool' ) . $vt_p( 'The phones you compare are remembered in your own browser only.' ) . $vt_h( 'Comments and cookies' ) . $vt_p( 'List here what your comment form, analytics and advertising services store.' ), '' ),
);
$vt_home = 0;
foreach ( $vt_pages as $vt_slug => $vt_pg ) {
	$vt_id   = wp_insert_post( wp_slash( array( 'post_title' => $vt_pg[0], 'post_name' => $vt_slug, 'post_content' => $vt_pg[1], 'post_excerpt' => $vt_pg[2], 'post_status' => 'publish', 'post_type' => 'page', 'post_author' => 1, 'comment_status' => 'closed' ) ) );
	$vt_home = 'home' === $vt_slug ? $vt_id : $vt_home;
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $vt_home );

flush_rewrite_rules();
update_option( 'vegam_tech_demo', 1 );

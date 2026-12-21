<?php
/**
 * Vegam Sports demo content. Runs from Appearance > Demo content (inc/demo.php), or from blueprint.json.
 * Teams, players, matches and scores are invented. Pictures are our own drawings.
 *
 * @package VegamSports
 */

if ( ! defined( 'ABSPATH' ) || get_option( 'vegam_sports_demo' ) ) {
	return;
}

if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_set_current_user( 1 );
}
require_once ABSPATH . 'wp-admin/includes/taxonomy.php';

update_option( 'blogname', 'Vegam Sports' );
update_option( 'blogdescription', 'Fast, clean sports news layouts for WordPress. Teams, players, matches and scores in this demo are invented.' );
update_option( 'posts_per_page', 6 );
if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_update_user(
		array(
			'ID'            => 1,
			'display_name'  => 'Arjun Varma',
			'user_nicename' => 'arjun-varma',
			'description'   => 'Covers cricket and local leagues for Vegam Sports. Likes low-scoring matches and good tea.',
		)
	);
}

$vs_dir  = __DIR__;
$vs_data = json_decode( file_get_contents( $vs_dir . '/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions

/* Categories. */
$vs_cats = array();
foreach ( $vs_data['cats'] as $vs_slug => $vs_c ) {
	$vs_have = get_category_by_slug( $vs_slug );
	if ( $vs_have ) {
		$vs_cats[ $vs_slug ] = $vs_have->term_id;
		continue;
	}
	$vs_cats[ $vs_slug ] = wp_insert_category(
		array(
			'cat_name'             => $vs_c[0],
			'category_nicename'    => $vs_slug,
			'category_description' => $vs_c[1],
		)
	);
}

/* First pass: posts and pictures. */
$vs_new = array();
foreach ( $vs_data['posts'] as $vs_i => $vs_p ) {
	$vs_date = gmdate( 'Y-m-d', strtotime( $vs_p['date'] . ' UTC' ) ) . sprintf( ' 18:%02d:00', 59 - $vs_i );
	$vs_id   = wp_insert_post(
		array(
			'post_title'     => $vs_p['title'],
			'post_name'      => $vs_p['slug'],
			'post_excerpt'   => $vs_p['excerpt'],
			'post_content'   => $vs_p['excerpt'],
			'post_status'    => 'publish',
			'post_date'      => $vs_date,
			'post_author'    => 1,
			'post_category'  => array( $vs_cats[ $vs_p['cat'] ] ),
			'comment_status' => 'open',
		)
	);
	$vs_up   = wp_upload_bits( $vs_p['slug'] . '.webp', null, file_get_contents( $vs_dir . '/images/' . $vs_p['slug'] . '.webp' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$vs_url  = '';
	if ( empty( $vs_up['error'] ) ) {
		$vs_att = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/webp',
				'post_title'     => $vs_p['title'],
				'post_excerpt'   => 'Illustration by Vegam Sports',
				'post_status'    => 'inherit',
			),
			$vs_up['file'],
			$vs_id
		);
		// Small files already, so skip making extra sizes: the demo opens faster.
		wp_update_attachment_metadata(
			$vs_att,
			array(
				'width'  => 1200,
				'height' => 675,
				'file'   => _wp_relative_upload_path( $vs_up['file'] ),
				'sizes'  => array(),
			)
		);
		update_post_meta( $vs_att, '_wp_attachment_image_alt', 'Illustration: ' . $vs_data['cats'][ $vs_p['cat'] ][0] );
		set_post_thumbnail( $vs_id, $vs_att );
		$vs_url = $vs_up['url'];
	}
	$vs_new[] = array(
		'id'  => $vs_id,
		'img' => $vs_url,
	) + $vs_p;
}

/* Second pass: post text, now that "Also read" can link. */
$vs_par = function ( $text, $class = '' ) {
	return '<!-- wp:paragraph ' . ( $class ? '{"className":"' . $class . '"} ' : '' ) . "-->\n<p" . ( $class ? ' class="' . $class . '"' : '' ) . '>' . $text . "</p>\n<!-- /wp:paragraph -->\n\n";
};
foreach ( $vs_new as $vs_p ) {
	$vs_also = null;
	foreach ( $vs_new as $vs_o ) {
		if ( $vs_o['id'] !== $vs_p['id'] && $vs_o['cat'] === $vs_p['cat'] ) {
			$vs_also = $vs_o;
			break;
		}
	}
	$vs_li = '';
	foreach ( $vs_p['highlights'] as $vs_h ) {
		$vs_li .= "<!-- wp:list-item -->\n<li>" . esc_html( $vs_h ) . "</li>\n<!-- /wp:list-item -->\n";
	}
	$vs_html  = "<!-- wp:group {\"className\":\"hl\"} -->\n<div class=\"wp-block-group hl\"><!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Highlights</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul class=\"wp-block-list\">" . $vs_li . "</ul>\n<!-- /wp:list --></div>\n<!-- /wp:group -->\n\n";
	$vs_html .= $vs_par( esc_html( $vs_p['body'][0] ) );
	if ( $vs_also ) {
		$vs_link  = esc_url( get_permalink( $vs_also['id'] ) );
		$vs_html .= "<!-- wp:group {\"className\":\"also\"} -->\n<div class=\"wp-block-group also\">" . $vs_par( 'Also read' ) . "<!-- wp:group {\"className\":\"ar\"} -->\n<div class=\"wp-block-group ar\"><!-- wp:image {\"linkDestination\":\"custom\"} -->\n<figure class=\"wp-block-image\"><a href=\"" . $vs_link . '"><img src="' . esc_url( $vs_also['img'] ) . "\" alt=\"\"/></a></figure>\n<!-- /wp:image -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\"><a href=\"" . $vs_link . '">' . esc_html( $vs_also['title'] ) . "</a></h3>\n<!-- /wp:heading --></div>\n<!-- /wp:group --></div>\n<!-- /wp:group -->\n\n";
	}
	$vs_html .= $vs_par( esc_html( $vs_p['body'][1] ) ) . $vs_par( 'Advertisement', 'ad' ) . $vs_par( esc_html( $vs_p['body'][2] ) );
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $vs_p['id'],
				'post_content' => $vs_html,
			)
		)
	);
}

/* Pages. */
$vs_h2   = function ( $text ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $text . "</h2>\n<!-- /wp:heading -->\n\n";
};
$vs_pic  = '';
foreach ( $vs_new as $vs_p ) {
	if ( 'academy-stadium-opens' === $vs_p['slug'] ) {
		$vs_pic = "<!-- wp:image -->\n<figure class=\"wp-block-image\"><img src=\"" . esc_url( $vs_p['img'] ) . "\" alt=\"Illustration: a cricket stadium\"/></figure>\n<!-- /wp:image -->\n\n";
	}
}
$vs_pages = array(
	'home'        => array( 'Home', '' ),
	'latest'      => array( 'Latest news', '' ),
	'web-stories' => array( 'Web stories', '' ),
	'contact'     => array( 'Contact us', $vs_par( 'Send a news tip, a correction or an advertising question. You can also write to hello@example.com.', 'lead' ) . "<!-- wp:shortcode -->\n[vegam_sports_contact]\n<!-- /wp:shortcode -->" ),
	'about'       => array( 'About us', $vs_pic . $vs_par( 'Vegam Sports covers the games people in our towns actually play: cricket, football, kabaddi and badminton.' ) . $vs_h2( 'What we publish' ) . $vs_par( 'Match reports soon after the finish, plain explainers for new fans and practice tips you can use the same evening.' ) . $vs_h2( 'How we work' ) . $vs_par( 'We check scores against the official sheet before publishing. If we get something wrong, we correct the post and say so at the end.' ) . "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_url( home_url( '/contact/' ) ) . "\">Contact us</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->" ),
	'disclaimer'  => array( 'Disclaimer', $vs_par( 'This is sample text for the theme demo. Replace it before you publish your own site.' ) . $vs_h2( 'Accuracy' ) . $vs_par( 'We try to keep every score and date correct, but we cannot promise that a page is complete or up to date.' ) . $vs_h2( 'External links' ) . $vs_par( 'Some posts link to other websites. We do not control what they publish.' ) . $vs_h2( 'Advertising' ) . $vs_par( 'Advertisements are marked and kept apart from our reports.' ) ),
	'privacy'     => array( 'Privacy policy', $vs_par( 'This is sample text for the theme demo. Replace it with a policy that matches your own site and local law.' ) . $vs_h2( 'What we collect' ) . $vs_par( 'When you comment, we store the name and text you enter.' ) . $vs_h2( 'Cookies' ) . $vs_par( 'List here the cookies, analytics and advertising services your site uses.' ) . $vs_h2( 'Your choices' ) . $vs_par( 'Explain how a reader can ask to see or delete their data, and give a contact address.' ) ),
);
$vs_ids   = array();
foreach ( $vs_pages as $vs_slug => $vs_p ) {
	$vs_ids[ $vs_slug ] = wp_insert_post(
		wp_slash(
			array(
				'post_title'     => $vs_p[0],
				'post_name'      => $vs_slug,
				'post_content'   => $vs_p[1],
				'post_status'    => 'publish',
				'post_type'      => 'page',
				'post_author'    => 1,
				'comment_status' => 'closed',
			)
		)
	);
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $vs_ids['home'] );
update_option( 'page_for_posts', $vs_ids['latest'] );

flush_rewrite_rules();
update_option( 'vegam_sports_demo', 1 );

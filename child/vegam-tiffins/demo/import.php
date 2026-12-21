<?php
/**
 * Vegam Tiffins demo content. Runs from Appearance > Demo content (inc/demo.php), or from blueprint-tiffins.json.
 * The hotel, prices and policies are invented. Drawings are our own.
 *
 * @package VegamTiffins
 */

if ( ! defined( 'ABSPATH' ) || get_option( 'vegam_tiffins_demo' ) ) {
	return;
}

if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_set_current_user( 1 );
}
vegam_tiffins_first_run();

update_option( 'blogname', 'Vegam Tiffins' );
update_option( 'blogdescription', 'Hot tiffins from six in the morning, meals at noon, and coffee whenever the kitchen is open.' );
update_option( 'posts_per_page', 9 );
update_option(
	'vegam_tiffins',
	array(
		'note'    => 'Demo site. The hotel, prices and timings are samples.',
		'phone'   => '+91 00000 00000',
		'email'   => 'hello@example.com',
		'address' => 'Main Road, Your Town',
	)
);

$vf_all = json_decode( file_get_contents( __DIR__ . '/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions

foreach ( $vf_all['dishes'] as $vf_n => $vf_i ) {
	$vf_id = wp_insert_post( wp_slash( array( 'post_type' => 'vf_dish', 'post_title' => $vf_i['title'], 'post_name' => $vf_i['slug'], 'post_excerpt' => $vf_i['excerpt'], 'post_status' => 'publish', 'post_author' => 1, 'menu_order' => $vf_n + 1 ) ) );
	wp_set_object_terms( $vf_id, $vf_i['kind'], 'vf_kind' );
	vegam_tiffins_save( $vf_id, $vf_i['meta'] );
}

foreach ( $vf_all['posts'] as $vf_n => $vf_i ) {
	$vf_body = '';
	foreach ( $vf_i['body'] as $vf_p ) {
		$vf_body .= "<!-- wp:paragraph -->\n<p>" . esc_html( $vf_p ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	$vf_id = wp_insert_post( wp_slash( array( 'post_title' => $vf_i['title'], 'post_name' => $vf_i['slug'], 'post_excerpt' => $vf_i['excerpt'], 'post_content' => trim( $vf_body ), 'post_status' => 'publish', 'post_author' => 1, 'post_date' => current_datetime()->modify( '-' . ( $vf_n + 1 ) . ' days' )->format( 'Y-m-d H:i:s' ) ) ) );
	vegam_tiffins_save( $vf_id, array( 'picture' => $vf_i['picture'] ) );
}

$vf_ids = array();
foreach ( $vf_all['pages'] as $vf_slug => $vf_pg ) {
	$vf_ids[ $vf_slug ] = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_title' => $vf_pg[0], 'post_name' => $vf_slug, 'post_content' => $vf_pg[1], 'post_excerpt' => $vf_pg[2], 'post_status' => 'publish', 'post_author' => 1, 'comment_status' => 'closed' ) ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $vf_ids['home'] );
update_option( 'page_for_posts', $vf_ids['kitchen'] );

flush_rewrite_rules();
update_option( 'vegam_tiffins_demo', 1 );

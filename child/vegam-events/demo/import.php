<?php
/**
 * Vegam Events demo content. Runs from Appearance > Demo content (inc/demo.php), or from blueprint-events.json.
 * The business, designs, prices and policies are invented. Drawings are our own.
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) || get_option( 'vegam_events_demo' ) ) {
	return;
}

if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_set_current_user( 1 );
}
vegam_events_first_run();

update_option( 'blogname', 'Vegam Events' );
update_option( 'blogdescription', 'Flowers, cloth and lamps for every family function, from the first cradle to the wedding mandapam.' );
update_option( 'posts_per_page', 9 );
update_option(
	'vegam_events',
	array(
		'note'    => 'Demo site. The business, prices and packages are samples.',
		'phone'   => '+91 00000 00000',
		'hours'   => '9 AM to 8 PM',
		'email'   => 'hello@example.com',
		'address' => 'Main Road, Your Town',
	)
);

$ve_all = json_decode( file_get_contents( __DIR__ . '/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions

foreach ( $ve_all['designs'] as $ve_n => $ve_i ) {
	$ve_id = wp_insert_post( wp_slash( array( 'post_type' => 've_design', 'post_title' => $ve_i['title'], 'post_name' => $ve_i['slug'], 'post_excerpt' => $ve_i['excerpt'], 'post_status' => 'publish', 'post_author' => 1, 'menu_order' => $ve_n + 1 ) ) );
	wp_set_object_terms( $ve_id, $ve_i['function'], 've_function' );
	vegam_events_save( $ve_id, $ve_i['meta'] );
}

foreach ( $ve_all['tips'] as $ve_n => $ve_i ) {
	$ve_body = '';
	foreach ( $ve_i['body'] as $ve_p ) {
		$ve_body .= "<!-- wp:paragraph -->\n<p>" . esc_html( $ve_p ) . "</p>\n<!-- /wp:paragraph -->\n\n";
	}
	$ve_id = wp_insert_post( wp_slash( array( 'post_title' => $ve_i['title'], 'post_name' => $ve_i['slug'], 'post_excerpt' => $ve_i['excerpt'], 'post_content' => trim( $ve_body ), 'post_status' => 'publish', 'post_author' => 1, 'post_date' => current_datetime()->modify( '-' . ( $ve_n + 1 ) . ' days' )->format( 'Y-m-d H:i:s' ) ) ) );
	vegam_events_save( $ve_id, array( 'scene' => $ve_i['scene'], 'wall' => '#ffdf8e', 'cloth' => 'rani-pink', 'flowers' => 'marigold' ) );
}

$ve_ids = array();
foreach ( $ve_all['pages'] as $ve_slug => $ve_pg ) {
	$ve_ids[ $ve_slug ] = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_title' => $ve_pg[0], 'post_name' => $ve_slug, 'post_content' => $ve_pg[1], 'post_excerpt' => $ve_pg[2], 'post_status' => 'publish', 'post_author' => 1, 'comment_status' => 'closed' ) ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ve_ids['home'] );
update_option( 'page_for_posts', $ve_ids['tips'] );

flush_rewrite_rules();
update_option( 'vegam_events_demo', 1 );

<?php
/**
 * Vegam demo content for WordPress Playground.
 *
 * Run once by blueprint.json after the theme is active. Sets up an empty site. It is NOT part of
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

wp_set_current_user( 1 );

/* Remove WordPress's sample post and page. */
foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $vegam_slug => $vegam_type ) {
	$vegam_old = get_page_by_path( $vegam_slug, OBJECT, $vegam_type );
	if ( $vegam_old ) {
		wp_delete_post( $vegam_old->ID, true );
	}
}

/* ---------- Empty site: no sample pages or posts ---------- */
update_option( 'show_on_front', 'posts' );
update_option( 'page_on_front', 0 );
update_option( 'page_for_posts', 0 );

/* Menu with only Home, so the header looks complete. */
wp_insert_post(
	array(
		'post_title'   => 'Main menu',
		'post_content' => '<!-- wp:navigation-link {"label":"Home","url":"' . esc_url( home_url( '/' ) ) . '"} /-->',
		'post_status'  => 'publish',
		'post_type'    => 'wp_navigation',
	)
);

flush_rewrite_rules();
update_option( 'vegam_demo_imported', 1 );

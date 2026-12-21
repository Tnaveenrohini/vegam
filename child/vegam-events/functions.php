<?php
/**
 * Vegam Events: an event decoration child theme for Vegam.
 *
 * inc/setup.php    designs, functions (wedding, haldi and so on), menu
 * inc/settings.php Settings > Vegam Events: colours, sizes, extras, phone
 * inc/fields.php   the "Design details" form under each design
 * inc/data.php     queries and small helpers
 * inc/render.php   what each page part looks like
 * inc/blocks.php   makes those parts blocks for the Site Editor
 * inc/demo.php    the one-click demo
 * inc/contact.php  contact form
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_EVENTS_VERSION', '1.1.0' );

foreach ( array( 'setup', 'settings', 'fields', 'data', 'render', 'blocks', 'contact', 'demo' ) as $vegam_events_file ) {
	require_once get_stylesheet_directory() . '/inc/' . $vegam_events_file . '.php';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		// The parent already loads this theme's style.css as "vegam-style".
		wp_enqueue_script( 'vegam-events', get_stylesheet_directory_uri() . '/assets/events.js', array(), VEGAM_EVENTS_VERSION, array( 'strategy' => 'defer' ) );
		wp_add_inline_script( 'vegam-events', 'window.vegamEvents=' . wp_json_encode( vegam_events_js_data() ) . ';', 'before' );
	}
);

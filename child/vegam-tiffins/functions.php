<?php
/**
 * Vegam Tiffins: a tiffin centre and restaurant child theme for Vegam.
 *
 * inc/setup.php    dishes, kinds (tiffins, meals and so on), menu
 * inc/settings.php Settings > Vegam Tiffins: phone, opening times, specials, extras
 * inc/fields.php   the "Dish details" form under each dish
 * inc/data.php     queries and small helpers
 * inc/render.php   what each page part looks like
 * inc/blocks.php   makes those parts blocks for the Site Editor
 * inc/demo.php    the one-click demo
 * inc/contact.php  contact form
 *
 * @package VegamTiffins
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_TIFFINS_VERSION', '1.1.0' );

foreach ( array( 'setup', 'settings', 'fields', 'data', 'render', 'blocks', 'contact', 'demo' ) as $vegam_tiffins_file ) {
	require_once get_stylesheet_directory() . '/inc/' . $vegam_tiffins_file . '.php';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		// The parent already loads this theme's style.css as "vegam-style".
		wp_enqueue_script( 'vegam-tiffins', get_stylesheet_directory_uri() . '/assets/tiffins.js', array(), VEGAM_TIFFINS_VERSION, array( 'strategy' => 'defer' ) );
		wp_add_inline_script( 'vegam-tiffins', 'window.vegamTiffins=' . wp_json_encode( vegam_tiffins_js_data() ) . ';', 'before' );
	}
);

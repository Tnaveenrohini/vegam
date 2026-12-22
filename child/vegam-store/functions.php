<?php
/**
 * Vegam Store: sells WordPress templates with WooCommerce. A child theme for Vegam.
 *
 * inc/setup.php    WooCommerce support, menu, missing file warning
 * inc/settings.php Settings > Vegam Store: phone, texts, steps, questions
 * inc/fields.php   the "Template details" form under each product
 * inc/data.php     queries and small helpers
 * inc/shop.php     buying: one plan at a time, a short pay form
 * inc/render.php   what each page part looks like
 * inc/blocks.php   makes those parts blocks for the Site Editor
 * inc/contact.php  contact form
 * inc/demo.php     the one-click demo
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_STORE_VERSION', '1.0.0' );

foreach ( array( 'setup', 'settings', 'fields', 'data', 'shop', 'render', 'blocks', 'contact', 'demo' ) as $vegam_store_file ) {
	require_once get_stylesheet_directory() . '/inc/' . $vegam_store_file . '.php';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		// The parent already loads this theme's style.css as "vegam-style".
		wp_enqueue_script( 'vegam-store', get_stylesheet_directory_uri() . '/assets/store.js', array(), VEGAM_STORE_VERSION, array( 'strategy' => 'defer' ) );
	}
);

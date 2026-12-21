<?php
/**
 * Vegam Tech: a tech news and review child theme for Vegam.
 *
 * inc/setup.php   product types, menu, settings
 * inc/fields.php  the "Post details" form under each post
 * inc/data.php    queries and small helpers
 * inc/render.php  what each page part looks like
 * inc/blocks.php  makes those parts blocks for the Site Editor
 * inc/demo.php    the one-click demo
 * inc/contact.php contact form
 *
 * @package VegamTech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_TECH_VERSION', '1.1.0' );

foreach ( array( 'setup', 'fields', 'data', 'render', 'blocks', 'contact', 'demo' ) as $vegam_tech_file ) {
	require_once get_stylesheet_directory() . '/inc/' . $vegam_tech_file . '.php';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		// The parent already loads this theme's style.css as "vegam-style".
		wp_enqueue_script( 'vegam-tech', get_stylesheet_directory_uri() . '/assets/tech.js', array(), VEGAM_TECH_VERSION, array( 'strategy' => 'defer' ) );
		wp_localize_script(
			'vegam-tech',
			'vegamTech',
			array(
				'api'    => esc_url_raw( rest_url( 'vegam-tech/v1/compare' ) ),
				'copied' => __( 'Link copied', 'vegam-tech' ),
				'copy'   => __( 'Copy the link from the address bar', 'vegam-tech' ),
				'soon'   => __( 'This shop link has not been added yet.', 'vegam-tech' ),
			)
		);
	}
);

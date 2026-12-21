<?php
/**
 * Vegam Classes: a coaching centre and school child theme for Vegam.
 *
 * inc/setup.php    courses, practice tests, menu
 * inc/settings.php Settings > Vegam Classes: phone, class times, subjects, marks, teachers
 * inc/fields.php   the forms under each course, test and note
 * inc/data.php     timetable, queries and small helpers
 * inc/render.php   what each page part looks like
 * inc/blocks.php   makes those parts blocks for the Site Editor
 * inc/demo.php    the one-click demo
 * inc/contact.php  contact form
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_CLASSES_VERSION', '1.1.0' );

foreach ( array( 'setup', 'settings', 'fields', 'data', 'render', 'blocks', 'contact', 'demo' ) as $vegam_classes_file ) {
	require_once get_stylesheet_directory() . '/inc/' . $vegam_classes_file . '.php';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		// The parent already loads this theme's style.css as "vegam-style".
		wp_enqueue_script( 'vegam-classes', get_stylesheet_directory_uri() . '/assets/classes.js', array(), VEGAM_CLASSES_VERSION, array( 'strategy' => 'defer' ) );
		wp_add_inline_script( 'vegam-classes', 'window.vegamClasses=' . wp_json_encode( vegam_classes_js_data() ) . ';', 'before' );
	}
);

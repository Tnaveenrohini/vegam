<?php
/**
 * Courses, practice tests and the menu.
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vegam_classes_types() {
	register_post_type(
		'vc_course',
		array(
			'labels'        => array(
				'name'          => __( 'Courses', 'vegam-classes' ),
				'singular_name' => __( 'Course', 'vegam-classes' ),
				'all_items'     => __( 'All courses', 'vegam-classes' ),
				'add_new_item'  => __( 'Add a course', 'vegam-classes' ),
				'edit_item'     => __( 'Edit course', 'vegam-classes' ),
			),
			'description'   => __( 'From Class 8 to entrance exams. Fees include notes and tests.', 'vegam-classes' ),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'courses',
			'rewrite'       => array(
				'slug'       => 'course',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
	register_post_type(
		'vc_test',
		array(
			'labels'        => array(
				'name'          => __( 'Practice tests', 'vegam-classes' ),
				'singular_name' => __( 'Practice test', 'vegam-classes' ),
				'all_items'     => __( 'All practice tests', 'vegam-classes' ),
				'add_new_item'  => __( 'Add a practice test', 'vegam-classes' ),
				'edit_item'     => __( 'Edit practice test', 'vegam-classes' ),
			),
			'description'   => __( 'You see the reason after every answer, and nothing is saved.', 'vegam-classes' ),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'practice',
			'rewrite'       => array(
				'slug'       => 'test',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-forms',
			'menu_position' => 6,
			'supports'      => array( 'title', 'excerpt', 'page-attributes', 'revisions' ),
		)
	);
	add_post_type_support( 'page', 'excerpt' );
	register_nav_menus( array( 'classes-main' => __( 'Classes: main menu', 'vegam-classes' ) ) );
}
add_action( 'init', 'vegam_classes_types' );

add_action(
	'after_switch_theme',
	function () {
		vegam_classes_types();
		flush_rewrite_rules();
	}
);

/** Courses and tests: all on one page, in the person's own order. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_post_type_archive( array( 'vc_course', 'vc_test' ) ) ) {
			$q->set( 'posts_per_page', 60 );
			$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		}
	}
);

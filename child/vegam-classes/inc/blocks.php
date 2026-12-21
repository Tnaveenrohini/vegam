<?php
/**
 * Makes each part a block, so it can be moved or removed in the Site Editor.
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Blocks: name => title, default attributes. */
function vegam_classes_blocks() {
	return array(
		'header' => array( __( 'Classes: header', 'vegam-classes' ), array() ),
		'footer' => array( __( 'Classes: footer', 'vegam-classes' ), array() ),
		'hero' => array( __( 'Classes: see your week', 'vegam-classes' ), array( 'small' => 'మీ వారం ఎలా ఉంటుందో ముందే చూడండి', 'title' => __( 'See your week before you join', 'vegam-classes' ), 'course' => 'class-10' ) ),
		'courses' => array( __( 'Classes: row of courses', 'vegam-classes' ), array( 'title' => __( 'Courses', 'vegam-classes' ), 'courses' => 'class-10, inter-mpc, inter-bipc, eapcet, neet, spoken-english' ) ),
		'today' => array( __( 'Classes: question for today', 'vegam-classes' ), array( 'title' => __( 'Question for today', 'vegam-classes' ) ) ),
		'week' => array( __( 'Classes: marks and how a week works', 'vegam-classes' ), array( 'title' => __( 'How a week works', 'vegam-classes' ), 'points' => __( "New lessons from Monday to Friday\nA written test every Saturday\nChecked papers back on Monday\nParents get the marks the same day\nA doubt hour for anyone who needs it", 'vegam-classes' ) ) ),
		'notes' => array( __( 'Classes: study notes', 'vegam-classes' ), array( 'title' => __( 'Study notes', 'vegam-classes' ) ) ),
		'go' => array( __( 'Classes: invitation', 'vegam-classes' ), array( 'title' => __( 'Sit in for two days, free', 'vegam-classes' ), 'text' => __( 'Choose a batch, bring a notebook, and decide after that.', 'vegam-classes' ), 'button' => __( 'Book the two days', 'vegam-classes' ) ) ),
		'timetable' => array( __( 'Classes: timetable to choose', 'vegam-classes' ), array( 'course' => 'class-10' ) ),
		'results' => array( __( 'Classes: results', 'vegam-classes' ), array() ),
		'teachers' => array( __( 'Classes: teachers', 'vegam-classes' ), array() ),
		'fees' => array( __( 'Classes: list of fees', 'vegam-classes' ), array() ),
		'contact' => array( __( 'Classes: contact form and details', 'vegam-classes' ), array() ),
		'join' => array( __( 'Classes: admission form', 'vegam-classes' ), array() ),
		'head' => array( __( 'Classes: page heading', 'vegam-classes' ), array() ),
		'list' => array( __( 'Classes: list of this page', 'vegam-classes' ), array() ),
		'course' => array( __( 'Classes: full course', 'vegam-classes' ), array() ),
		'test' => array( __( 'Classes: full practice test', 'vegam-classes' ), array() ),
		'note' => array( __( 'Classes: full study note', 'vegam-classes' ), array() ),
	);
}

add_action(
	'init',
	function () {
		wp_register_script( 'vegam-classes-editor', get_stylesheet_directory_uri() . '/assets/editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), VEGAM_CLASSES_VERSION, true );
		$list = array();
		foreach ( vegam_classes_blocks() as $name => $b ) {
			$attrs = array();
			foreach ( $b[1] as $k => $v ) {
				$attrs[ $k ] = array(
					'type'    => 'string',
					'default' => $v,
				);
			}
			register_block_type(
				'vegam-classes/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $b[0],
					'category'        => 'theme',
					'attributes'      => $attrs,
					'supports'        => array( 'html' => false ),
					'editor_script'   => 'vegam-classes-editor',
					'render_callback' => function ( $a ) use ( $name ) {
						return call_user_func( 'vegam_classes_b_' . $name, $a );
					},
				)
			);
			$list[] = array(
				'name'   => 'vegam-classes/' . $name,
				'title'  => $b[0],
				'attrs'  => (object) $attrs,
				'follow' => in_array( $name, array( 'head', 'list', 'course', 'test', 'note' ), true ),
			);
		}
		wp_add_inline_script( 'vegam-classes-editor', 'window.vegamClassesBlocks=' . wp_json_encode( $list ) . ';', 'before' );
	}
);

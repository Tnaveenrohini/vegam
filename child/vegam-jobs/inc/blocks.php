<?php
/**
 * Makes each part a block, so it can be moved or removed in the Site Editor.
 *
 * @package VegamJobs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Blocks: name => title, default attributes. */
function vegam_jobs_blocks() {
	return array(
		'header'  => array( __( 'Jobs: header', 'vegam-jobs' ), array() ),
		'footer'  => array( __( 'Jobs: footer', 'vegam-jobs' ), array() ),
		'sheet'   => array( __( 'Jobs: answer sheet and matches', 'vegam-jobs' ), array( 'title' => __( 'Fill the sheet. See the jobs you can apply for.', 'vegam-jobs' ), 'text' => __( 'Mark your study, age and place, just like in the exam hall. The list below changes as you mark.', 'vegam-jobs' ) ) ),
		'boards'  => array( __( 'Jobs: admit cards, results, syllabus', 'vegam-jobs' ), array() ),
		'sectors' => array( __( 'Jobs: sectors', 'vegam-jobs' ), array() ),
		'tips'    => array( __( 'Jobs: tips', 'vegam-jobs' ), array() ),
		'join'    => array( __( 'Jobs: join channel', 'vegam-jobs' ), array( 'title' => __( 'Get new jobs on your phone', 'vegam-jobs' ), 'text' => __( 'One message a day with new notifications and last dates. No calls, no fees.', 'vegam-jobs' ) ) ),
		'side'    => array( __( 'Jobs: closing soon', 'vegam-jobs' ), array() ),
		'head'    => array( __( 'Jobs: page heading', 'vegam-jobs' ), array() ),
		'list'    => array( __( 'Jobs: list of this page', 'vegam-jobs' ), array() ),
		'post'    => array( __( 'Jobs: full post', 'vegam-jobs' ), array() ),
		'saved'   => array( __( 'Jobs: saved jobs', 'vegam-jobs' ), array() ),
	);
}

add_action(
	'init',
	function () {
		wp_register_script( 'vegam-jobs-editor', get_stylesheet_directory_uri() . '/assets/editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), VEGAM_JOBS_VERSION, true );
		$list = array();
		foreach ( vegam_jobs_blocks() as $name => $b ) {
			$attrs = array();
			foreach ( $b[1] as $k => $v ) {
				$attrs[ $k ] = array(
					'type'    => 'string',
					'default' => $v,
				);
			}
			register_block_type(
				'vegam-jobs/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $b[0],
					'category'        => 'theme',
					'attributes'      => $attrs,
					'supports'        => array( 'html' => false ),
					'editor_script'   => 'vegam-jobs-editor',
					'render_callback' => function ( $a ) use ( $name ) {
						return call_user_func( 'vegam_jobs_b_' . $name, $a );
					},
				)
			);
			$list[] = array(
				'name'   => 'vegam-jobs/' . $name,
				'title'  => $b[0],
				'attrs'  => (object) $attrs,
				'follow' => in_array( $name, array( 'head', 'list', 'post' ), true ),
			);
		}
		wp_add_inline_script( 'vegam-jobs-editor', 'window.vegamJobsBlocks=' . wp_json_encode( $list ) . ';', 'before' );
	}
);

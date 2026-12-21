<?php
/**
 * Makes each part a block, so it can be moved or removed in the Site Editor.
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Blocks: name => title, default attributes. */
function vegam_events_blocks() {
	return array(
		'header' => array( __( 'Events: header', 'vegam-events' ), array() ),
		'footer' => array( __( 'Events: footer', 'vegam-events' ), array() ),
		'hero' => array( __( 'Events: change the mandapam', 'vegam-events' ), array( 'design' => 'banana-marigold-mandapam', 'small' => 'మీ ఇంటి పండుగ, మా పూల అలంకరణ', 'title' => __( 'Make the mandapam yours', 'vegam-events' ), 'text' => __( 'Pick the cloth and the flowers. See your mandapam and its price change.', 'vegam-events' ) ) ),
		'functions' => array( __( 'Events: row of functions', 'vegam-events' ), array( 'title' => __( 'What are you celebrating?', 'vegam-events' ), 'text' => __( 'Eight kinds of functions, one team', 'vegam-events' ) ) ),
		'row' => array( __( 'Events: row of designs', 'vegam-events' ), array( 'title' => __( 'Designs', 'vegam-events' ), 'designs' => '', 'function' => '', 'label' => __( 'All designs', 'vegam-events' ), 'soft' => '' ) ),
		'steps' => array( __( 'Events: three steps', 'vegam-events' ), array( 'step1' => __( 'Choose a design | Change the cloth and flowers until it feels right. The price changes with you.', 'vegam-events' ), 'step2' => __( 'Send your date | Add it to your list and send the ready message on WhatsApp. We reply with yes or no for that day.', 'vegam-events' ), 'step3' => __( 'We set it up | Our team arrives before your guests, finishes on time and clears everything after.', 'vegam-events' ) ) ),
		'tips' => array( __( 'Events: tips', 'vegam-events' ), array( 'title' => __( 'Before you book', 'vegam-events' ), 'number' => '3' ) ),
		'faq' => array( __( 'Events: questions', 'vegam-events' ), array( 'more' => '', 'soft' => 'yes' ) ),
		'contact' => array( __( 'Events: contact form and details', 'vegam-events' ), array() ),
		'mylist' => array( __( 'Events: my list and booking', 'vegam-events' ), array() ),
		'head' => array( __( 'Events: page heading', 'vegam-events' ), array() ),
		'list' => array( __( 'Events: list of this page', 'vegam-events' ), array() ),
		'item' => array( __( 'Events: full design', 'vegam-events' ), array() ),
		'related' => array( __( 'Events: related designs', 'vegam-events' ), array() ),
		'tip' => array( __( 'Events: full tip', 'vegam-events' ), array() ),
	);
}

add_action(
	'init',
	function () {
		wp_register_script( 'vegam-events-editor', get_stylesheet_directory_uri() . '/assets/editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), VEGAM_EVENTS_VERSION, true );
		$list = array();
		foreach ( vegam_events_blocks() as $name => $b ) {
			$attrs = array();
			foreach ( $b[1] as $k => $v ) {
				$attrs[ $k ] = array(
					'type'    => 'string',
					'default' => $v,
				);
			}
			register_block_type(
				'vegam-events/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $b[0],
					'category'        => 'theme',
					'attributes'      => $attrs,
					'supports'        => array( 'html' => false ),
					'editor_script'   => 'vegam-events-editor',
					'render_callback' => function ( $a ) use ( $name ) {
						return call_user_func( 'vegam_events_b_' . $name, $a );
					},
				)
			);
			$list[] = array(
				'name'   => 'vegam-events/' . $name,
				'title'  => $b[0],
				'attrs'  => (object) $attrs,
				'follow' => in_array( $name, array( 'head', 'list', 'item', 'related', 'tip', 'mylist' ), true ),
			);
		}
		wp_add_inline_script( 'vegam-events-editor', 'window.vegamEventsBlocks=' . wp_json_encode( $list ) . ';', 'before' );
	}
);

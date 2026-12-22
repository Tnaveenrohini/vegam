<?php
/**
 * Makes each part a block, so it can be moved or removed in the Site Editor.
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Blocks: name => title, default attributes. */
function vegam_store_blocks() {
	return array(
		'header' => array( __( 'Store: header', 'vegam-store' ), array() ),
		'footer' => array( __( 'Store: footer', 'vegam-store' ), array() ),
		'hero' => array( __( 'Store: type your shop name', 'vegam-store' ), array( 'title' => __( "Type your shop name.\nSee your website.", 'vegam-store' ), 'small' => 'మీ షాపు పేరు టైప్ చేయండి, మీ వెబ్‌సైట్ చూడండి.', 'example' => 'Sri Lakshmi' ) ),
		'templates' => array( __( 'Store: all templates in a row', 'vegam-store' ), array( 'title' => __( 'Six templates, six kinds of work', 'vegam-store' ) ) ),
		'tools' => array( __( 'Store: what a visitor can do', 'vegam-store' ), array( 'title' => __( 'What your visitor can do', 'vegam-store' ), 'text' => __( 'Each template has one tool made for that business.', 'vegam-store' ) ) ),
		'setup' => array( __( 'Store: setup steps', 'vegam-store' ), array( 'title' => __( 'Set up from your phone', 'vegam-store' ), 'text' => __( 'No computer and no code. If you can post on Instagram, you can run this.', 'vegam-store' ) ) ),
		'plans' => array( __( 'Store: prices', 'vegam-store' ), array( 'title' => __( 'Prices', 'vegam-store' ), 'text' => __( 'Pay once. No monthly fee.', 'vegam-store' ) ) ),
		'before' => array( __( 'Store: questions', 'vegam-store' ), array( 'title' => __( 'Before you buy', 'vegam-store' ) ) ),
		'prices' => array( __( 'Store: full prices page', 'vegam-store' ), array() ),
		'guide' => array( __( 'Store: full setup page', 'vegam-store' ), array() ),
		'help' => array( __( 'Store: full help page', 'vegam-store' ), array() ),
		'order' => array( __( 'Store: choose a plan', 'vegam-store' ), array() ),
		'head' => array( __( 'Store: page heading', 'vegam-store' ), array() ),
		'list' => array( __( 'Store: list of this page', 'vegam-store' ), array() ),
		'item' => array( __( 'Store: full template page', 'vegam-store' ), array() ),
	);
}

add_action(
	'init',
	function () {
		wp_register_script( 'vegam-store-editor', get_stylesheet_directory_uri() . '/assets/editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), VEGAM_STORE_VERSION, true );
		$list = array();
		foreach ( vegam_store_blocks() as $name => $b ) {
			$attrs = array();
			foreach ( $b[1] as $k => $v ) {
				$attrs[ $k ] = array(
					'type'    => 'string',
					'default' => $v,
				);
			}
			register_block_type(
				'vegam-store/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $b[0],
					'category'        => 'theme',
					'attributes'      => $attrs,
					'supports'        => array( 'html' => false ),
					'editor_script'   => 'vegam-store-editor',
					'render_callback' => function ( $a ) use ( $name ) {
						return call_user_func( 'vegam_store_b_' . $name, $a );
					},
				)
			);
			$list[] = array(
				'name'   => 'vegam-store/' . $name,
				'title'  => $b[0],
				'attrs'  => (object) $attrs,
				'follow' => in_array( $name, array( 'head', 'list', 'item', 'order' ), true ),
			);
		}
		wp_add_inline_script( 'vegam-store-editor', 'window.vegamStoreBlocks=' . wp_json_encode( $list ) . ';', 'before' );
	}
);

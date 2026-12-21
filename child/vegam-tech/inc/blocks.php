<?php
/**
 * Makes each part a block, so it can be moved or removed in the Site Editor.
 *
 * @package VegamTech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Blocks: name => title, default attributes. */
function vegam_tech_blocks() {
	return array(
		'header'  => array( __( 'Tech: header', 'vegam-tech' ), array() ),
		'footer'  => array( __( 'Tech: footer', 'vegam-tech' ), array() ),
		'hero'    => array( __( 'Tech: top reviews', 'vegam-tech' ), array() ),
		'news'    => array( __( 'Tech: latest news', 'vegam-tech' ), array() ),
		'reviews' => array( __( 'Tech: reviews row', 'vegam-tech' ), array() ),
		'compare' => array( __( 'Tech: compare two phones', 'vegam-tech' ), array( 'full' => '' ) ),
		'picks'   => array( __( 'Tech: best phones and how-to', 'vegam-tech' ), array( 'budgets' => '15000, 25000, 40000' ) ),
		'budget'  => array( __( 'Tech: best phones by budget', 'vegam-tech' ), array( 'budgets' => '15000, 25000, 40000' ) ),
		'join'    => array( __( 'Tech: join channel', 'vegam-tech' ), array( 'title' => __( 'One tech message a day', 'vegam-tech' ), 'text' => __( 'New reviews, price drops and one useful tip.', 'vegam-tech' ) ) ),
		'side'    => array( __( 'Tech: sidebar', 'vegam-tech' ), array() ),
		'head'    => array( __( 'Tech: page heading', 'vegam-tech' ), array() ),
		'list'    => array( __( 'Tech: list of this page', 'vegam-tech' ), array() ),
		'post'    => array( __( 'Tech: full post', 'vegam-tech' ), array() ),
	);
}

add_action(
	'init',
	function () {
		wp_register_script( 'vegam-tech-editor', get_stylesheet_directory_uri() . '/assets/editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), VEGAM_TECH_VERSION, true );
		$list = array();
		foreach ( vegam_tech_blocks() as $name => $b ) {
			$attrs = array();
			foreach ( $b[1] as $k => $v ) {
				$attrs[ $k ] = array(
					'type'    => 'string',
					'default' => $v,
				);
			}
			register_block_type(
				'vegam-tech/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $b[0],
					'category'        => 'theme',
					'attributes'      => $attrs,
					'supports'        => array( 'html' => false ),
					'editor_script'   => 'vegam-tech-editor',
					'render_callback' => function ( $a ) use ( $name ) {
						return call_user_func( 'vegam_tech_b_' . $name, $a );
					},
				)
			);
			$list[] = array(
				'name'   => 'vegam-tech/' . $name,
				'title'  => $b[0],
				'attrs'  => (object) $attrs,
				'follow' => in_array( $name, array( 'head', 'list', 'post' ), true ),
			);
		}
		wp_add_inline_script( 'vegam-tech-editor', 'window.vegamTechBlocks=' . wp_json_encode( $list ) . ';', 'before' );
	}
);

<?php
/**
 * Makes each part a block, so it can be moved or removed in the Site Editor.
 *
 * @package VegamTiffins
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Blocks: name => title, default attributes. */
function vegam_tiffins_blocks() {
	return array(
		'header' => array( __( 'Tiffins: header', 'vegam-tiffins' ), array() ),
		'footer' => array( __( 'Tiffins: footer', 'vegam-tiffins' ), array() ),
		'leaf' => array( __( 'Tiffins: serve food on the leaf', 'vegam-tiffins' ), array( 'small' => 'ఆకు వేశాం, ఏం వడ్డించమంటారు?', 'title' => __( 'Your leaf is ready', 'vegam-tiffins' ), 'text' => __( 'Tap a dish to serve it. Tap the food on the leaf to take it off.', 'vegam-tiffins' ), 'dishes' => 'idli, garelu, plain-dosa, masala-dosa, poori-curry, ghee-pongal, punugulu, filter-coffee', 'start' => 'idli, garelu, masala-dosa, ghee-pongal, filter-coffee' ) ),
		'now' => array( __( 'Tiffins: dishes for this time of day', 'vegam-tiffins' ), array( 'closed' => __( 'First out in the morning', 'vegam-tiffins' ) ) ),
		'board' => array( __( 'Tiffins: price board', 'vegam-tiffins' ), array( 'title' => __( 'The board on our wall', 'vegam-tiffins' ) ) ),
		'days' => array( __( 'Tiffins: special for each day', 'vegam-tiffins' ), array() ),
		'party' => array( __( 'Tiffins: food for a function', 'vegam-tiffins' ), array( 'title' => __( 'Feeding a function?', 'vegam-tiffins' ), 'text' => __( 'Move the line to your number of guests. This is idli, vada, pongal and coffee for everyone.', 'vegam-tiffins' ), 'dishes' => 'idli, garelu, ghee-pongal, filter-coffee', 'skip' => 'andhra-meals', 'full' => '' ) ),
		'posts' => array( __( 'Tiffins: from the kitchen', 'vegam-tiffins' ), array( 'title' => __( 'From the kitchen', 'vegam-tiffins' ) ) ),
		'come' => array( __( 'Tiffins: come and eat', 'vegam-tiffins' ), array( 'title' => __( 'Come and eat', 'vegam-tiffins' ), 'text' => __( 'Parking is behind the shop.', 'vegam-tiffins' ) ) ),
		'visit' => array( __( 'Tiffins: opening times and contact form', 'vegam-tiffins' ), array( 'text' => __( 'Every day. On festival days we close after lunch.', 'vegam-tiffins' ) ) ),
		'order' => array( __( 'Tiffins: my order', 'vegam-tiffins' ), array() ),
		'head' => array( __( 'Tiffins: page heading', 'vegam-tiffins' ), array() ),
		'menu' => array( __( 'Tiffins: full menu', 'vegam-tiffins' ), array() ),
		'list' => array( __( 'Tiffins: list of this page', 'vegam-tiffins' ), array() ),
		'dish' => array( __( 'Tiffins: full dish', 'vegam-tiffins' ), array() ),
		'goes' => array( __( 'Tiffins: goes well with it', 'vegam-tiffins' ), array() ),
		'post' => array( __( 'Tiffins: full post', 'vegam-tiffins' ), array() ),
	);
}

add_action(
	'init',
	function () {
		wp_register_script( 'vegam-tiffins-editor', get_stylesheet_directory_uri() . '/assets/editor.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ), VEGAM_TIFFINS_VERSION, true );
		$list = array();
		foreach ( vegam_tiffins_blocks() as $name => $b ) {
			$attrs = array();
			foreach ( $b[1] as $k => $v ) {
				$attrs[ $k ] = array(
					'type'    => 'string',
					'default' => $v,
				);
			}
			register_block_type(
				'vegam-tiffins/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $b[0],
					'category'        => 'theme',
					'attributes'      => $attrs,
					'supports'        => array( 'html' => false ),
					'editor_script'   => 'vegam-tiffins-editor',
					'render_callback' => function ( $a ) use ( $name ) {
						return call_user_func( 'vegam_tiffins_b_' . $name, $a );
					},
				)
			);
			$list[] = array(
				'name'   => 'vegam-tiffins/' . $name,
				'title'  => $b[0],
				'attrs'  => (object) $attrs,
				'follow' => in_array( $name, array( 'head', 'list', 'dish', 'goes', 'post', 'order' ), true ),
			);
		}
		wp_add_inline_script( 'vegam-tiffins-editor', 'window.vegamTiffinsBlocks=' . wp_json_encode( $list ) . ';', 'before' );
	}
);

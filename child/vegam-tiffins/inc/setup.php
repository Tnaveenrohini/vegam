<?php
/**
 * Dishes, kinds of dish and the menu.
 *
 * @package VegamTiffins
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vegam_tiffins_types() {
	register_post_type(
		'vf_dish',
		array(
			'labels'        => array(
				'name'          => __( 'Dishes', 'vegam-tiffins' ),
				'singular_name' => __( 'Dish', 'vegam-tiffins' ),
				'all_items'     => __( 'All dishes', 'vegam-tiffins' ),
				'add_new_item'  => __( 'Add a dish', 'vegam-tiffins' ),
				'edit_item'     => __( 'Edit dish', 'vegam-tiffins' ),
			),
			'description'   => __( 'Everything is vegetarian and made the same day.', 'vegam-tiffins' ),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'menu',
			'rewrite'       => array(
				'slug'       => 'dish',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-food',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
	register_taxonomy(
		'vf_kind',
		'vf_dish',
		array(
			'labels'            => array(
				'name'          => __( 'Kinds', 'vegam-tiffins' ),
				'singular_name' => __( 'Kind', 'vegam-tiffins' ),
				'add_new_item'  => __( 'Add a kind', 'vegam-tiffins' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'kind',
				'with_front' => false,
			),
		)
	);
	add_post_type_support( 'page', 'excerpt' );
	register_nav_menus( array( 'tiffins-main' => __( 'Tiffins: main menu', 'vegam-tiffins' ) ) );
}
add_action( 'init', 'vegam_tiffins_types' );

/** Extra fields on each kind: key => label, input type. */
function vegam_tiffins_kind_fields() {
	return array(
		'name2'  => array( __( 'Name in a second language', 'vegam-tiffins' ), 'text' ),
		'when'   => array( __( 'When it is served', 'vegam-tiffins' ), 'text' ),
		'colour' => array( __( 'Colour behind the plate', 'vegam-tiffins' ), 'color' ),
		'pairs'  => array( __( 'Goes well with (dish addresses, with commas)', 'vegam-tiffins' ), 'text' ),
		'extras' => array( __( 'Offer extras such as ghee', 'vegam-tiffins' ), 'checkbox' ),
		'order'  => array( __( 'Place on the menu (1 is first)', 'vegam-tiffins' ), 'number' ),
	);
}

function vegam_tiffins_save_kind( $id, $data ) {
	foreach ( vegam_tiffins_kind_fields() as $key => $f ) {
		$v = isset( $data[ $key ] ) ? (string) $data[ $key ] : '';
		if ( 'color' === $f[1] ) {
			$v = (string) sanitize_hex_color( $v );
		} elseif ( 'number' === $f[1] ) {
			$v = (string) absint( $v );
		} else {
			$v = sanitize_text_field( $v );
		}
		update_term_meta( $id, 'vf_' . $key, wp_slash( $v ) );
	}
}

/** The kinds a new site starts with. */
function vegam_tiffins_first_run() {
	vegam_tiffins_types();
	$other = 'filter-coffee, garelu, ghee-pongal, punugulu, ginger-tea';
	$n     = 0;
	foreach ( array(
		'tiffins' => array( 'Tiffins', 'టిఫిన్లు', '6 to 11:30 AM, 4:30 to 9:30 PM', '#dcebb8', $other, '1' ),
		'meals'   => array( 'Rice and meals', 'భోజనం', '12 to 3:30 PM', '#ffd9c4', 'buttermilk, bobbatlu, mirchi-bajji, pulihora, curd-rice', '' ),
		'snacks'  => array( 'Evening snacks', 'సాయంత్రం', '4:30 to 9:30 PM', '#ffe59a', $other, '' ),
		'drinks'  => array( 'Coffee and drinks', 'కాఫీ, టీ', '6 AM to 9:30 PM', '#d5e2e8', $other, '' ),
		'sweets'  => array( 'Sweets', 'స్వీట్లు', '12 to 9:30 PM', '#f3cfdc', $other, '' ),
	) as $slug => $k ) {
		++$n;
		if ( term_exists( $slug, 'vf_kind' ) ) {
			continue;
		}
		$t = wp_insert_term( $k[0], 'vf_kind', array( 'slug' => $slug ) );
		if ( ! is_wp_error( $t ) ) {
			vegam_tiffins_save_kind( $t['term_id'], array( 'name2' => $k[1], 'when' => $k[2], 'colour' => $k[3], 'pairs' => $k[4], 'extras' => $k[5], 'order' => $n ) );
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'vegam_tiffins_first_run' );

add_action(
	'vf_kind_edit_form_fields',
	function ( $term ) {
		wp_nonce_field( 'vegam_tiffins_term', 'vf_term_nonce' );
		foreach ( vegam_tiffins_kind_fields() as $key => $f ) {
			$v   = (string) get_term_meta( $term->term_id, 'vf_' . $key, true );
			$box = 'checkbox' === $f[1];
			printf( '<tr class="form-field"><th><label for="vf_%1$s">%2$s</label></th><td><input id="vf_%1$s" name="vf_kind[%1$s]" type="%3$s" value="%4$s"%5$s></td></tr>', esc_attr( $key ), esc_html( $f[0] ), esc_attr( $f[1] ), esc_attr( $box ? '1' : $v ), $box ? checked( $v, '1', false ) : '' );
		}
	}
);
add_action(
	'edited_vf_kind',
	function ( $id ) {
		if ( ! isset( $_POST['vf_term_nonce'], $_POST['vf_kind'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vf_term_nonce'] ), 'vegam_tiffins_term' ) || ! current_user_can( 'edit_term', $id ) ) {
			return;
		}
		vegam_tiffins_save_kind( $id, map_deep( wp_unslash( (array) $_POST['vf_kind'] ), 'strval' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is cleaned by its type.
	}
);

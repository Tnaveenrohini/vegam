<?php
/**
 * Designs, functions and the menu.
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vegam_events_types() {
	register_post_type(
		've_design',
		array(
			'labels'        => array(
				'name'          => __( 'Designs', 'vegam-events' ),
				'singular_name' => __( 'Design', 'vegam-events' ),
				'all_items'     => __( 'All designs', 'vegam-events' ),
				'add_new_item'  => __( 'Add a design', 'vegam-events' ),
				'edit_item'     => __( 'Edit design', 'vegam-events' ),
			),
			'description'   => __( 'Every price is for the size shown. Travel is extra outside town.', 'vegam-events' ),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'designs',
			'rewrite'       => array(
				'slug'       => 'design',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-palmtree',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
	register_taxonomy(
		've_function',
		've_design',
		array(
			'labels'            => array(
				'name'          => __( 'Functions', 'vegam-events' ),
				'singular_name' => __( 'Function', 'vegam-events' ),
				'add_new_item'  => __( 'Add a function', 'vegam-events' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'       => 'function',
				'with_front' => false,
			),
		)
	);
	add_post_type_support( 'page', 'excerpt' );
	register_nav_menus( array( 'events-main' => __( 'Events: main menu', 'vegam-events' ) ) );
}
add_action( 'init', 'vegam_events_types' );

/** The functions a new site starts with. */
function vegam_events_first_functions() {
	return array(
		'mandapam'   => array( 'Mandapam', 'పెళ్లి మండపం', 'For the wedding itself, with room for the couple, parents and priest.' ),
		'stage'      => array( 'Reception stage', 'రిసెప్షన్', 'A bright seat for the couple and a clean background for photos.' ),
		'entrance'   => array( 'Entrance', 'గుమ్మం', 'Mango leaves, flower gates and walkways that greet every guest.' ),
		'haldi'      => array( 'Haldi', 'పసుపు', 'Yellow cloth, a flower swing and brass bowls of petals.' ),
		'seemantham' => array( 'Seemantham', 'సీమంతం', 'Bangles, lotus shapes and a comfortable seat for the mother.' ),
		'cradle'     => array( 'Cradle and birthday', 'ఊయల, పుట్టినరోజు', 'First cradle, first rice and first birthday.' ),
		'car'        => array( 'Wedding car', 'కారు', 'Fresh flowers tied so that they stay on through town.' ),
		'home'       => array( 'Gruhapravesam', 'గృహప్రవేశం', 'Door flowers, muggu and lamps for a new home.' ),
	);
}

function vegam_events_first_run() {
	vegam_events_types();
	$n = 0;
	foreach ( vegam_events_first_functions() as $slug => $f ) {
		++$n;
		if ( term_exists( $slug, 've_function' ) ) {
			continue;
		}
		$t = wp_insert_term( $f[0], 've_function', array( 'slug' => $slug, 'description' => $f[2] ) );
		if ( ! is_wp_error( $t ) ) {
			update_term_meta( $t['term_id'], 've_name2', $f[1] );
			update_term_meta( $t['term_id'], 've_order', $n );
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'vegam_events_first_run' );

/* Two extra fields on each function: the name in a second language, and its place in the row. */
add_action(
	've_function_edit_form_fields',
	function ( $term ) {
		wp_nonce_field( 'vegam_events_term', 've_term_nonce' );
		printf( '<tr class="form-field"><th><label for="ve_name2">%s</label></th><td><input id="ve_name2" name="ve_name2" type="text" value="%s"></td></tr>', esc_html__( 'Name in a second language', 'vegam-events' ), esc_attr( get_term_meta( $term->term_id, 've_name2', true ) ) );
		printf( '<tr class="form-field"><th><label for="ve_order">%s</label></th><td><input id="ve_order" name="ve_order" type="number" value="%s"></td></tr>', esc_html__( 'Place in the row (1 is first)', 'vegam-events' ), esc_attr( get_term_meta( $term->term_id, 've_order', true ) ) );
	}
);
add_action(
	'edited_ve_function',
	function ( $id ) {
		if ( ! isset( $_POST['ve_term_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['ve_term_nonce'] ), 'vegam_events_term' ) || ! current_user_can( 'edit_term', $id ) ) {
			return;
		}
		update_term_meta( $id, 've_name2', isset( $_POST['ve_name2'] ) ? sanitize_text_field( wp_unslash( $_POST['ve_name2'] ) ) : '' );
		update_term_meta( $id, 've_order', isset( $_POST['ve_order'] ) ? absint( $_POST['ve_order'] ) : 0 );
	}
);

/** Order of designs: the person's own order, or by price. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! ( $q->is_post_type_archive( 've_design' ) || $q->is_tax( 've_function' ) ) ) {
			return;
		}
		$q->set( 'posts_per_page', 24 );
		foreach ( vegam_events_order( vegam_events_sort() ) as $k => $v ) {
			$q->set( $k, $v );
		}
	}
);

function vegam_events_sort() {
	$s = isset( $_GET['sort'] ) ? sanitize_key( $_GET['sort'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks an order.
	return in_array( $s, array( 'low', 'high' ), true ) ? $s : '';
}

function vegam_events_order( $sort = '' ) {
	if ( $sort ) {
		return array(
			'meta_key' => 've_price', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'  => 'meta_value_num',
			'order'    => 'low' === $sort ? 'ASC' : 'DESC',
		);
	}
	return array(
		'orderby' => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	);
}

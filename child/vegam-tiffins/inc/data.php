<?php
/**
 * Queries and small helpers.
 *
 * @package VegamTiffins
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 1234567 -> ₹12,34,567 */
function vegam_tiffins_rs( $n ) {
	$n    = (string) round( (float) $n );
	$last = substr( $n, -3 );
	$rest = substr( $n, 0, -3 );
	return '₹' . ( $rest ? preg_replace( '/\B(?=(\d{2})+(?!\d))/', ',', $rest ) . ',' : '' ) . $last;
}

function vegam_tiffins_kind_get( $t, $key ) {
	return $t ? (string) get_term_meta( $t->term_id, 'vf_' . $key, true ) : '';
}

/** Kinds in the person's order. */
function vegam_tiffins_kinds() {
	$t = get_terms( array( 'taxonomy' => 'vf_kind', 'hide_empty' => true ) );
	if ( is_wp_error( $t ) ) {
		return array();
	}
	usort(
		$t,
		function ( $a, $b ) {
			$x = (int) vegam_tiffins_kind_get( $a, 'order' );
			$y = (int) vegam_tiffins_kind_get( $b, 'order' );
			return ( $x ? $x : 999 ) <=> ( $y ? $y : 999 );
		}
	);
	return $t;
}

function vegam_tiffins_kind( $id ) {
	$t = get_the_terms( $id, 'vf_kind' );
	return $t && ! is_wp_error( $t ) ? $t[0] : null;
}

/** All dishes in menu order. $more goes to get_posts(). */
function vegam_tiffins_dishes( $n = 500, $more = array() ) {
	return get_posts( array_merge( array( 'post_type' => 'vf_dish', 'numberposts' => $n, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ), $more ) );
}

/** Dishes of one kind. */
function vegam_tiffins_in( $term_id ) {
	return vegam_tiffins_dishes( 500, array( 'tax_query' => array( array( 'taxonomy' => 'vf_kind', 'terms' => $term_id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}

/** Dishes from "idli, garelu". Falls back to the first $n dishes. */
function vegam_tiffins_named( $text, $n = 4 ) {
	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', (string) $text ) ) );
	$posts = $slugs ? get_posts( array( 'post_type' => 'vf_dish', 'post_name__in' => $slugs, 'orderby' => 'post_name__in', 'numberposts' => 50 ) ) : array();
	return $posts ? $posts : ( $n ? vegam_tiffins_dishes( $n ) : array() );
}

/** "Idli, 2 pieces" */
function vegam_tiffins_name( $id ) {
	$u = vegam_tiffins_get( $id, 'unit' );
	return html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) . ( $u ? ', ' . $u : '' );
}

function vegam_tiffins_price( $id ) {
	return (int) vegam_tiffins_get( $id, 'price' );
}

/** Facts the page script needs about one dish. */
function vegam_tiffins_facts( $id ) {
	return array(
		'id' => (int) $id,
		's'  => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
		'n'  => vegam_tiffins_name( $id ),
		'p'  => vegam_tiffins_price( $id ),
	);
}

/** Special for a day, 0 is Sunday. */
function vegam_tiffins_special( $day ) {
	$r = vegam_tiffins_lines( vegam_tiffins_opt( 'special' ) );
	if ( empty( $r[ $day ] ) ) {
		return null;
	}
	$p = vegam_tiffins_named( end( $r[ $day ] ), 0 );
	return $p ? $p[0] : null;
}

/** Search: every word must be somewhere in the names, text, kind or what it comes with. */
function vegam_tiffins_find( $s ) {
	$low   = function ( $t ) {
		return function_exists( 'mb_strtolower' ) ? mb_strtolower( $t ) : strtolower( $t );
	};
	$words = preg_split( '/\s+/u', $low( trim( $s ) ), -1, PREG_SPLIT_NO_EMPTY );
	if ( ! $words ) {
		return array();
	}
	return array_values(
		array_filter(
			vegam_tiffins_dishes(),
			function ( $p ) use ( $words, $low ) {
				$k   = vegam_tiffins_kind( $p->ID );
				$all = $low( implode( ' ', array( vegam_tiffins_name( $p->ID ), vegam_tiffins_get( $p->ID, 'name2' ), $p->post_excerpt, wp_strip_all_tags( $p->post_content ), vegam_tiffins_get( $p->ID, 'comes' ), $k ? $k->name . ' ' . vegam_tiffins_kind_get( $k, 'name2' ) : '' ) ) );
				foreach ( $words as $w ) {
					if ( false === strpos( $all, $w ) ) {
						return false;
					}
				}
				return true;
			}
		)
	);
}

function vegam_tiffins_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p && 'publish' === $p->post_status ? get_permalink( $p ) : '';
}

function vegam_tiffins_posts_url() {
	$p = (int) get_option( 'page_for_posts' );
	return $p ? get_permalink( $p ) : home_url( '/' );
}

/** Ways to order that are switched on. */
function vegam_tiffins_ways() {
	$all = array(
		'parcel'   => __( 'Parcel', 'vegam-tiffins' ),
		'delivery' => __( 'Delivery', 'vegam-tiffins' ),
		'table'    => __( 'At a table', 'vegam-tiffins' ),
	);
	$on  = array_intersect_key( $all, array_flip( array_map( 'sanitize_key', explode( ',', vegam_tiffins_opt( 'ways' ) ) ) ) );
	return $on ? $on : array( 'parcel' => $all['parcel'] );
}

/** Settings and words for assets/tiffins.js. */
function vegam_tiffins_js_data() {
	return array(
		'api'    => esc_url_raw( rest_url( 'vegam-tiffins/v1/dishes' ) ),
		'wa'     => 'https://wa.me/' . vegam_tiffins_opt( 'whatsapp' ),
		'order'  => vegam_tiffins_page_url( 'order' ),
		'extras' => (object) vegam_tiffins_extras(),
		'slots'  => array_map(
			function ( $s ) {
				return array( $s['from'], $s['to'] );
			},
			vegam_tiffins_slots()
		),
		'zone'   => (int) round( wp_timezone()->getOffset( new DateTimeImmutable() ) / 60 ),
		'fee'    => (int) vegam_tiffins_opt( 'fee' ),
		'from'   => (int) vegam_tiffins_opt( 'from' ),
		'off'    => min( 100, (int) vegam_tiffins_opt( 'off' ) ),
		't'      => array(
			'add'      => __( 'Add', 'vegam-tiffins' ),
			'less'     => __( 'One less', 'vegam-tiffins' ),
			'more'     => __( 'One more', 'vegam-tiffins' ),
			/* translators: %s: dish */
			'added'    => __( '%s added', 'vegam-tiffins' ),
			'put'      => __( 'Added to your order', 'vegam-tiffins' ),
			'full'     => __( 'The leaf is full. Take something off first.', 'vegam-tiffins' ),
			'empty'    => __( 'Serve something first.', 'vegam-tiffins' ),
			/* translators: %s: dish */
			'take'     => __( 'Take one %s off the leaf', 'vegam-tiffins' ),
			'one'      => __( 'Keep at least one dish.', 'vegam-tiffins' ),
			/* translators: %s: number */
			'plates'   => __( '%s plates', 'vegam-tiffins' ),
			'plate'    => __( 'One plate', 'vegam-tiffins' ),
			/* translators: %s: percent */
			'off'      => __( 'One plate, with %s%% off', 'vegam-tiffins' ),
			/* translators: %s: number */
			'people'   => __( 'for %s people', 'vegam-tiffins' ),
			/* translators: 1: guests, 2: dishes, 3: price */
			'party'    => __( "Hello, I need food for %1\$s people.\nEach plate: %2\$s\nThe site shows %3\$s. Which dates are free?", 'vegam-tiffins' ),
			/* translators: 1: name, 2: phone */
			'hello'    => __( 'Hello, I am %1$s (%2$s).', 'vegam-tiffins' ),
			'parcel'   => __( 'Parcel, I will collect it', 'vegam-tiffins' ),
			/* translators: %s: address */
			'delivery' => __( 'Delivery to: %s', 'vegam-tiffins' ),
			/* translators: %s: table number */
			'table'    => __( 'Table %s', 'vegam-tiffins' ),
			'time'     => __( 'Time', 'vegam-tiffins' ),
			'total'    => __( 'Total', 'vegam-tiffins' ),
			'note'     => __( 'Note', 'vegam-tiffins' ),
			'copied'   => __( 'Message copied', 'vegam-tiffins' ),
			'copy'     => __( 'Select the message and copy it', 'vegam-tiffins' ),
			'fail'     => __( 'Your order could not be loaded. Check your connection and open this page again.', 'vegam-tiffins' ),
		),
	);
}

/** Read-only list of dishes for "My order", so prices are always today's. */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'vegam-tiffins/v1',
			'/dishes',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array( 'ids' => array( 'type' => 'array', 'items' => array( 'type' => 'integer' ), 'maxItems' => 60, 'required' => true ) ),
				'callback'            => function ( $r ) {
					$out = array();
					$ids = array_filter( array_map( 'absint', $r['ids'] ) );
					foreach ( $ids ? get_posts( array( 'post_type' => 'vf_dish', 'post__in' => $ids, 'numberposts' => 60 ) ) : array() as $p ) {
						$out[] = vegam_tiffins_facts( $p->ID ) + array( 'te' => vegam_tiffins_get( $p->ID, 'name2' ), 'url' => get_permalink( $p ), 'pic' => vegam_tiffins_pic( $p->ID ) );
					}
					return $out;
				},
			)
		);
	}
);

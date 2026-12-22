<?php
/**
 * Queries and small helpers.
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 1234567 -> ₹12,34,567 */
function vegam_events_rs( $n ) {
	$n    = (string) round( (float) $n );
	$last = substr( $n, -3 );
	$rest = substr( $n, 0, -3 );
	return '₹' . ( $rest ? preg_replace( '/\B(?=(\d{2})+(?!\d))/', ',', $rest ) . ',' : '' ) . $last;
}

/** Functions in the person's order. */
function vegam_events_functions() {
	$t = get_terms( array( 'taxonomy' => 've_function', 'hide_empty' => false ) );
	if ( is_wp_error( $t ) ) {
		return array();
	}
	usort(
		$t,
		function ( $a, $b ) {
			$x = (int) get_term_meta( $a->term_id, 've_order', true );
			$y = (int) get_term_meta( $b->term_id, 've_order', true );
			return ( $x ? $x : 999 ) <=> ( $y ? $y : 999 );
		}
	);
	return $t;
}

function vegam_events_function( $id ) {
	$t = get_the_terms( $id, 've_function' );
	return $t && ! is_wp_error( $t ) ? $t[0] : null;
}

/** Designs, newest settings first. $more goes to get_posts(). */
function vegam_events_designs( $n, $more = array() ) {
	return get_posts( array_merge( array( 'post_type' => 've_design', 'numberposts' => $n ), vegam_events_order(), $more ) );
}

function vegam_events_in( $slug, $n, $more = array() ) {
	return vegam_events_designs( $n, $more + array( 'tax_query' => array( array( 'taxonomy' => 've_function', 'field' => 'slug', 'terms' => $slug ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
}

/** Cloth and flower choice of a design, falling back to the first in the list. */
function vegam_events_pick( $id, $what ) {
	$all = vegam_events_choices( $what );
	$v   = vegam_events_get( $id, $what );
	return isset( $all[ $v ] ) ? $v : (string) array_key_first( $all );
}

/** Facts the page script needs about one design. */
function vegam_events_facts( $id ) {
	return array(
		'id' => (int) $id,
		'n'  => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
		'p'  => (int) vegam_events_get( $id, 'price' ),
		'cl' => vegam_events_pick( $id, 'cloth' ),
		'fl' => vegam_events_pick( $id, 'flowers' ),
	);
}

/** Search: every word must be somewhere in the name, text, function, colours or what is included. */
function vegam_events_find( $s ) {
	$low   = function ( $t ) {
		return function_exists( 'mb_strtolower' ) ? mb_strtolower( $t ) : strtolower( $t );
	};
	$words = preg_split( '/\s+/u', $low( trim( $s ) ), -1, PREG_SPLIT_NO_EMPTY );
	if ( ! $words ) {
		return array();
	}
	$cloth = vegam_events_choices( 'cloth' );
	$flow  = vegam_events_choices( 'flowers' );
	return array_values(
		array_filter(
			vegam_events_designs( 500 ),
			function ( $p ) use ( $words, $cloth, $flow, $low ) {
				$t   = vegam_events_function( $p->ID );
				$all = $low( implode( ' ', array( $p->post_title, $p->post_excerpt, wp_strip_all_tags( $p->post_content ), vegam_events_get( $p->ID, 'included' ), $t ? $t->name . ' ' . $t->description . ' ' . get_term_meta( $t->term_id, 've_name2', true ) : '', $cloth[ vegam_events_pick( $p->ID, 'cloth' ) ][0], $flow[ vegam_events_pick( $p->ID, 'flowers' ) ][0] ) ) );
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

function vegam_events_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p && 'publish' === $p->post_status ? get_permalink( $p ) : '';
}

function vegam_events_tips_url() {
	$p = (int) get_option( 'page_for_posts' );
	return $p ? get_permalink( $p ) : home_url( '/' );
}

function vegam_events_wa( $text = '' ) {
	$text = $text ? $text : __( 'Hi', 'vegam-events' ); // Without a number or a text, WhatsApp shows an error page.
	return 'https://wa.me/' . vegam_events_opt( 'whatsapp' ) . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

/** Settings and words for assets/events.js. */
function vegam_events_js_data() {
	return array(
		'api'     => esc_url_raw( rest_url( 'vegam-events/v1/designs' ) ),
		'wa'      => 'https://wa.me/' . vegam_events_opt( 'whatsapp' ),
		'cloth'   => (object) vegam_events_choices( 'cloth' ),
		'flowers' => (object) vegam_events_choices( 'flowers' ),
		'sizes'   => (object) vegam_events_choices( 'sizes' ),
		'extras'  => (object) vegam_events_choices( 'extras' ),
		'parts'   => (object) vegam_events_choices( 'parts' ),
		'advance' => (int) vegam_events_opt( 'advance' ),
		'days'    => (int) vegam_events_opt( 'days' ),
		't'       => array(
			'added'   => __( 'Added to your list', 'vegam-events' ),
			'copied'  => __( 'Message copied', 'vegam-events' ),
			'copy'    => __( 'Select the message and copy it', 'vegam-events' ),
			'remove'  => __( 'Remove', 'vegam-events' ),
			/* translators: %s: colour name */
			'cloth'   => __( '%s cloth', 'vegam-events' ),
			/* translators: %s: flower name */
			'flowers' => __( '%s flowers', 'vegam-events' ),
			/* translators: %s: part, such as tall lamps */
			'without' => __( 'without %s', 'vegam-events' ),
			/* translators: 1: design, 2: choices, 3: price */
			'ask'     => __( 'Hello, I like the %1$s (%2$s). The site shows %3$s. Is my date free?', 'vegam-events' ),
			/* translators: 1: name, 2: phone */
			'hello'   => __( 'Hello, I am %1$s (%2$s).', 'vegam-events' ),
			'date'    => __( 'Date', 'vegam-events' ),
			'place'   => __( 'Place', 'vegam-events' ),
			'total'   => __( 'Estimate', 'vegam-events' ),
			'note'    => __( 'Note', 'vegam-events' ),
			'end'     => __( 'Is this date free?', 'vegam-events' ),
			'fail'    => __( 'Your list could not be loaded. Check your connection and open this page again.', 'vegam-events' ),
		),
	);
}

/** Read-only list of designs for "My list", so prices are always today's. */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'vegam-events/v1',
			'/designs',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array( 'ids' => array( 'type' => 'array', 'items' => array( 'type' => 'integer' ), 'maxItems' => 50, 'required' => true ) ),
				'callback'            => function ( $r ) {
					$out = array();
					$ids = array_filter( array_map( 'absint', $r['ids'] ) );
					foreach ( $ids ? get_posts( array( 'post_type' => 've_design', 'post__in' => $ids, 'numberposts' => 50 ) ) : array() as $p ) {
						$out[] = vegam_events_facts( $p->ID ) + array( 'url' => get_permalink( $p ), 'pic' => vegam_events_pic( $p->ID ) );
					}
					return $out;
				},
			)
		);
	}
);

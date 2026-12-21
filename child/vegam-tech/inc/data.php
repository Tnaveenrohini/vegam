<?php
/**
 * Queries and small helpers.
 *
 * @package VegamTech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 142400 -> 1,42,400. */
function vegam_tech_num( $n ) {
	$n = (string) (int) $n;
	return strlen( $n ) > 3 ? preg_replace( '/\B(?=(\d{2})+$)/', ',', substr( $n, 0, -3 ) ) . ',' . substr( $n, -3 ) : $n;
}

function vegam_tech_total( $id ) {
	$t = vegam_tech_get( $id, 'total' );
	return '' === $t ? '' : number_format( (float) $t, 1 );
}

/** Product name, or the title when none was typed. */
function vegam_tech_name( $id ) {
	$n = vegam_tech_get( $id, 'product' );
	return $n ? $n : get_the_title( $id );
}

function vegam_tech_type( $id ) {
	$t = get_the_terms( $id, 'vt_type' );
	return $t && ! is_wp_error( $t ) ? $t[0] : null;
}

/** Product types in the order they were made. */
function vegam_tech_types() {
	$t = get_terms(
		array(
			'taxonomy'   => 'vt_type',
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);
	return is_wp_error( $t ) ? array() : $t;
}

function vegam_tech_cat_url( $kind ) {
	$k = vegam_tech_kinds();
	$c = get_category_by_slug( $k[ $kind ][0] );
	return $c ? get_category_link( $c ) : home_url( '/' );
}

function vegam_tech_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : '';
}

/** Newest posts of one kind. */
function vegam_tech_of( $kind, $n, $args = array() ) {
	$k = vegam_tech_kinds();
	return get_posts(
		$args + array(
			'numberposts'   => $n,
			'category_name' => $k[ $kind ][0],
		)
	);
}

/** Reviewed phones, best score first. */
function vegam_tech_phones() {
	static $p = null;
	if ( null === $p ) {
		$p = vegam_tech_of(
			'review',
			100,
			array(
				'tax_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy' => 'vt_type',
						'field'    => 'slug',
						'terms'    => 'phones',
					),
				),
				'meta_key'  => 'vt_total', // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'   => 'meta_value_num',
				'order'     => 'DESC',
			)
		);
	}
	return $p;
}

/** Two different phones to compare: the asked ones, or else the two best. */
function vegam_tech_pair( $a, $b ) {
	$ids  = wp_list_pluck( vegam_tech_phones(), 'ID' );
	$pick = array_values( array_unique( array_intersect( array( (int) $a, (int) $b ), $ids ) ) );
	foreach ( $ids as $id ) {
		if ( count( $pick ) < 2 && ! in_array( $id, $pick, true ) ) {
			$pick[] = $id;
		}
	}
	return count( $pick ) < 2 ? array() : $pick;
}

/** Product type pages list reviews; their news is added below the list. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_tax( 'vt_type' ) ) {
			$q->set( 'category_name', 'reviews' );
		}
	}
);

/** Public read-only address used by the compare tool. */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'vegam-tech/v1',
			'/compare',
			array(
				'permission_callback' => '__return_true',
				'callback'            => function ( $r ) {
					$pair = vegam_tech_pair( $r->get_param( 'a' ), $r->get_param( 'b' ) );
					return array( 'html' => $pair ? vegam_tech_table( $pair, (bool) $r->get_param( 'full' ) ) : '' );
				},
			)
		);
	}
);

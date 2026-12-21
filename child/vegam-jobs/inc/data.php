<?php
/**
 * Queries and small helpers.
 *
 * @package VegamJobs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 142400 -> 1,42,400. */
function vegam_jobs_num( $n ) {
	$n = (string) (int) $n;
	return strlen( $n ) > 3 ? preg_replace( '/\B(?=(\d{2})+$)/', ',', substr( $n, 0, -3 ) ) . ',' . substr( $n, -3 ) : $n;
}

function vegam_jobs_today() {
	return current_datetime()->format( 'Y-m-d' );
}

/** 2027-01-02 -> 2 Jan 2027. */
function vegam_jobs_date( $ymd ) {
	return $ymd ? date_i18n( 'j M Y', strtotime( $ymd . ' 12:00:00' ) ) : '';
}

/** Days from today, or null when there is no date. */
function vegam_jobs_days( $ymd ) {
	if ( ! $ymd ) {
		return null;
	}
	return (int) round( ( strtotime( $ymd . ' UTC' ) - strtotime( vegam_jobs_today() . ' UTC' ) ) / DAY_IN_SECONDS );
}

function vegam_jobs_left( $days ) {
	if ( $days < 0 ) {
		return __( 'Closed', 'vegam-jobs' );
	}
	if ( 0 === $days ) {
		return __( 'Last day today', 'vegam-jobs' );
	}
	/* translators: %s: number of days */
	return sprintf( _n( '%s day left', '%s days left', $days, 'vegam-jobs' ), $days );
}

/** Terms in the order they were made. */
function vegam_jobs_terms( $tax ) {
	$t = get_terms(
		array(
			'taxonomy'   => $tax,
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);
	return is_wp_error( $t ) ? array() : $t;
}

function vegam_jobs_names( $id, $tax ) {
	$t = get_the_terms( $id, $tax );
	if ( ! $t || is_wp_error( $t ) ) {
		return array();
	}
	return wp_list_pluck( wp_list_sort( $t, 'term_id' ), 'name' );
}

function vegam_jobs_first_term( $id, $tax ) {
	$t = get_the_terms( $id, $tax );
	return $t && ! is_wp_error( $t ) ? $t[0] : null;
}

function vegam_jobs_cat_url( $kind ) {
	$k = vegam_jobs_kinds();
	$c = get_category_by_slug( $k[ $kind ][0] );
	return $c ? get_category_link( $c ) : home_url( '/' );
}

/** Newest posts of one kind. */
function vegam_jobs_of( $kind, $n, $args = array() ) {
	$k = vegam_jobs_kinds();
	return get_posts(
		$args + array(
			'numberposts'   => $n,
			'category_name' => $k[ $kind ][0],
		)
	);
}

/** Open jobs, nearest last date first. */
function vegam_jobs_open( $n = 500, $args = array() ) {
	$args['meta_query'][] = array(
		'key'     => 'vj_sort',
		'value'   => vegam_jobs_today(),
		'compare' => '>=',
	);
	return vegam_jobs_of(
		'job',
		$n,
		$args + array(
			'meta_key' => 'vj_sort', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'  => 'meta_value',
			'order'    => 'ASC',
		)
	);
}

function vegam_jobs_ages() {
	return array(
		'a' => array( __( '18 to 25', 'vegam-jobs' ), 18, 25 ),
		'b' => array( __( '26 to 32', 'vegam-jobs' ), 26, 32 ),
		'c' => array( __( '33 to 40', 'vegam-jobs' ), 33, 40 ),
	);
}

/** Answers on the sheet, from a request or the defaults. */
function vegam_jobs_answers( $in ) {
	$study = wp_list_pluck( vegam_jobs_terms( 'vj_study' ), 'slug' );
	$place = wp_list_pluck( vegam_jobs_terms( 'vj_place' ), 'slug' );
	$s     = isset( $in['study'] ) ? sanitize_title( $in['study'] ) : 'degree';
	$a     = isset( $in['age'] ) ? sanitize_key( $in['age'] ) : 'a';
	$p     = isset( $in['place'] ) ? sanitize_title( $in['place'] ) : 'all';
	return array(
		'study' => in_array( $s, $study, true ) ? $s : ( $study ? $study[0] : '' ),
		'age'   => isset( vegam_jobs_ages()[ $a ] ) ? $a : 'a',
		'place' => in_array( $p, $place, true ) ? $p : 'all',
	);
}

/** Jobs that fit the sheet. */
function vegam_jobs_match( $f ) {
	$age = vegam_jobs_ages()[ $f['age'] ];
	$tax = array(
		array(
			'taxonomy' => 'vj_study',
			'field'    => 'slug',
			'terms'    => $f['study'],
		),
	);
	if ( 'all' !== $f['place'] ) {
		$tax[] = array(
			'taxonomy' => 'vj_place',
			'field'    => 'slug',
			'terms'    => array( 'all-india', $f['place'] ),
		);
	}
	return vegam_jobs_open(
		30,
		array(
			'tax_query'  => $tax, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'vj_lo',
					'value'   => $age[2],
					'compare' => '<=',
					'type'    => 'NUMERIC',
				),
				array(
					'key'     => 'vj_hi',
					'value'   => $age[1],
					'compare' => '>=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);
}

/** Study and place pages list open jobs, nearest last date first. */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! ( $q->is_tax( 'vj_study' ) || $q->is_tax( 'vj_place' ) ) ) {
			return;
		}
		$q->set( 'category_name', 'jobs' );
		$q->set( 'meta_key', 'vj_sort' );
		$q->set( 'orderby', 'meta_value' );
		$q->set( 'order', 'ASC' );
		$q->set(
			'meta_query',
			array(
				array(
					'key'     => 'vj_sort',
					'value'   => vegam_jobs_today(),
					'compare' => '>=',
				),
			)
		);
	}
);

/** Public read-only addresses used by the answer sheet and the saved page. */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'vegam-jobs/v1',
			'/match',
			array(
				'permission_callback' => '__return_true',
				'callback'            => function ( $r ) {
					$jobs = vegam_jobs_match( vegam_jobs_answers( $r->get_query_params() ) );
					return array(
						'count' => vegam_jobs_count_text( count( $jobs ) ),
						'html'  => vegam_jobs_found( $jobs ),
					);
				},
			)
		);
		register_rest_route(
			'vegam-jobs/v1',
			'/rows',
			array(
				'permission_callback' => '__return_true',
				'callback'            => function ( $r ) {
					$ids = array_slice( wp_parse_id_list( (string) $r->get_param( 'ids' ) ), 0, 100 );
					$out = $ids ? get_posts(
						array(
							'post__in'    => $ids,
							'numberposts' => 100,
							'meta_key'    => 'vj_sort', // phpcs:ignore WordPress.DB.SlowDBQuery
							'orderby'     => 'meta_value',
							'order'       => 'ASC',
						)
					) : array();
					return array( 'html' => implode( '', array_map( 'vegam_jobs_row', $out ) ) );
				},
			)
		);
	}
);

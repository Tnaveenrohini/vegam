<?php
/**
 * Timetable, queries and small helpers.
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 1234567 -> ₹12,34,567 */
function vegam_classes_rs( $n ) {
	$n    = (string) round( (float) $n );
	$last = substr( $n, -3 );
	$rest = substr( $n, 0, -3 );
	return '₹' . ( $rest ? preg_replace( '/\B(?=(\d{2})+(?!\d))/', ',', $rest ) . ',' : '' ) . $last;
}

/** Monday to Saturday: English, Telugu. */
function vegam_classes_days() {
	return array( array( __( 'Mon', 'vegam-classes' ), 'సోమ' ), array( __( 'Tue', 'vegam-classes' ), 'మంగళ' ), array( __( 'Wed', 'vegam-classes' ), 'బుధ' ), array( __( 'Thu', 'vegam-classes' ), 'గురు' ), array( __( 'Fri', 'vegam-classes' ), 'శుక్ర' ), array( __( 'Sat', 'vegam-classes' ), 'శని' ) );
}

/** Courses or tests in the person's order. $more goes to get_posts(). */
function vegam_classes_posts( $type, $n = 200, $more = array() ) {
	return get_posts( array_merge( array( 'post_type' => $type, 'numberposts' => $n, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ), $more ) );
}

/** Courses from "class-10, neet". Falls back to the first $n. */
function vegam_classes_named( $text, $n = 6 ) {
	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', (string) $text ) ) );
	$posts = $slugs ? get_posts( array( 'post_type' => 'vc_course', 'post_name__in' => $slugs, 'orderby' => 'post_name__in', 'numberposts' => 30 ) ) : array();
	return $posts ? $posts : vegam_classes_posts( 'vc_course', $n );
}

function vegam_classes_title( $id ) {
	return html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' );
}

/** Classes a day, never more than the times of the longest batch. */
function vegam_classes_periods( $id ) {
	$most = 1;
	foreach ( vegam_classes_batches() as $b ) {
		$most = max( $most, count( $b[1] ) );
	}
	return min( $most, max( 1, (int) vegam_classes_get( $id, 'periods' ) ) );
}

/** Week of a course: six days, each a list of subject keys. */
function vegam_classes_week( $id, $batch ) {
	$all   = vegam_classes_subjects();
	$own   = vegam_classes_lines( str_replace( ',', '|', vegam_classes_get( $id, 'week' ) ) );
	$many  = vegam_classes_batches();
	$n     = min( vegam_classes_periods( $id ), isset( $many[ $batch ] ) ? count( $many[ $batch ][1] ) : 1 );
	$keys  = vegam_classes_keys( $id );
	$keys  = $keys ? $keys : array( (string) array_key_first( $all ) );
	$count = count( $keys );
	$out   = array();
	for ( $d = 0; $d < 6; $d++ ) {
		$day = array();
		for ( $p = 0; $p < $n; $p++ ) {
			if ( $own ) {
				$k     = isset( $own[ $d ][ $p ] ) ? sanitize_title( $own[ $d ][ $p ] ) : '';
				$day[] = isset( $all[ $k ] ) ? $k : '';
			} elseif ( 5 === $d && $p === $n - 1 ) {
				$day[] = 'test';
			} else {
				// Go through the subjects in turn, and change their order inside the day each round.
				$round = intdiv( $d * $n, $count ) + ( 'evening' === $batch ? 1 : 0 );
				$day[] = $keys[ ( $d * $n + ( $p + $round ) % $n ) % $count ];
			}
		}
		$out[] = $day;
	}
	return $out;
}

/** "4 January", or "Ask us" when there is no date or it has passed. */
function vegam_classes_start( $id ) {
	$d = vegam_classes_get( $id, 'start' );
	return $d && $d >= current_time( 'Y-m-d' ) ? wp_date( 'j F', strtotime( $d . ' 12:00:00' ), new DateTimeZone( 'UTC' ) ) : '';
}

function vegam_classes_months( $id ) {
	$m = (int) vegam_classes_get( $id, 'months' );
	/* translators: %d: months */
	return $m ? sprintf( _n( '%d month', '%d months', $m, 'vegam-classes' ), $m ) : '';
}

/** "for 10 months, in three parts" */
function vegam_classes_terms( $id ) {
	$m     = vegam_classes_months( $id );
	$n     = max( 1, (int) vegam_classes_get( $id, 'parts' ) );
	$words = array( 1 => __( 'in one part', 'vegam-classes' ), 2 => __( 'in two parts', 'vegam-classes' ), 3 => __( 'in three parts', 'vegam-classes' ), 4 => __( 'in four parts', 'vegam-classes' ) );
	/* translators: %d: parts */
	$w = isset( $words[ $n ] ) ? $words[ $n ] : sprintf( __( 'in %d parts', 'vegam-classes' ), $n );
	/* translators: 1: length, 2: in how many parts */
	return $m ? sprintf( __( 'for %1$s, %2$s', 'vegam-classes' ), $m, $w ) : $w;
}

/** Facts the page script needs about each course, by address. */
function vegam_classes_facts( $p ) {
	$week = array();
	foreach ( array_keys( vegam_classes_batches() ) as $b ) {
		$week[ $b ] = vegam_classes_week( $p->ID, $b );
	}
	return array(
		'n'      => vegam_classes_title( $p->ID ),
		'fee'    => (int) vegam_classes_get( $p->ID, 'fee' ),
		'terms'  => vegam_classes_terms( $p->ID ),
		'months' => vegam_classes_months( $p->ID ),
		'seats'  => (int) vegam_classes_get( $p->ID, 'seats' ),
		'start'  => vegam_classes_start( $p->ID ),
		'week'   => $week,
	);
}

/** Questions from the text box: question, answers, right answer, reason. */
function vegam_classes_questions( $id ) {
	$out = array();
	foreach ( preg_split( '/\n\s*\n/', str_replace( "\r", '', html_entity_decode( vegam_classes_get( $id, 'questions' ), ENT_QUOTES, 'UTF-8' ) ) ) as $part ) {
		$lines = array_values( array_filter( array_map( 'trim', explode( "\n", $part ) ), 'strlen' ) );
		$q     = array( array_shift( $lines ), array(), -1, '' );
		foreach ( $lines as $l ) {
			if ( '=' === $l[0] ) {
				$q[3] = trim( substr( $l, 1 ) );
				continue;
			}
			if ( '*' === $l[0] ) {
				$q[2] = count( $q[1] );
				$l    = trim( substr( $l, 1 ) );
			}
			$q[1][] = $l;
		}
		if ( $q[0] && count( $q[1] ) > 1 && $q[2] >= 0 ) {
			$out[] = $q;
		}
	}
	return $out;
}

/** Every word must be somewhere in the text. */
function vegam_classes_has( $words, $text ) {
	$text = function_exists( 'mb_strtolower' ) ? mb_strtolower( $text ) : strtolower( $text );
	foreach ( $words as $w ) {
		if ( false === strpos( $text, $w ) ) {
			return false;
		}
	}
	return true;
}

/** Courses or tests that match a search. */
function vegam_classes_find( $s, $type ) {
	$s     = function_exists( 'mb_strtolower' ) ? mb_strtolower( trim( $s ) ) : strtolower( trim( $s ) );
	$words = preg_split( '/\s+/u', $s, -1, PREG_SPLIT_NO_EMPTY );
	$all   = vegam_classes_subjects();
	return $words ? array_values(
		array_filter(
			vegam_classes_posts( $type ),
			function ( $p ) use ( $words, $all ) {
				$text = array( $p->post_title, $p->post_excerpt, wp_strip_all_tags( $p->post_content ) );
				foreach ( array( 'short', 'name2', 'gets', 'questions' ) as $k ) {
					$text[] = vegam_classes_get( $p->ID, $k );
				}
				foreach ( vegam_classes_keys( $p->ID ) as $k ) {
					$text[] = implode( ' ', array_slice( $all[ $k ], 0, 3 ) );
				}
				return vegam_classes_has( $words, implode( ' ', $text ) );
			}
		)
	) : array();
}

function vegam_classes_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p && 'publish' === $p->post_status ? get_permalink( $p ) : '';
}

function vegam_classes_notes_url() {
	$p = (int) get_option( 'page_for_posts' );
	return $p ? get_permalink( $p ) : home_url( '/' );
}

function vegam_classes_wa( $text = '' ) {
	$text = $text ? $text : __( 'Hi', 'vegam-classes' ); // Without a number or a text, WhatsApp shows an error page.
	return 'https://wa.me/' . vegam_classes_opt( 'whatsapp' ) . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

/** Admission page with the course already chosen. */
function vegam_classes_join_url( $course = '', $batch = '' ) {
	$u = vegam_classes_page_url( 'join' );
	return $u ? add_query_arg( array_filter( array( 'course' => $course, 'batch' => $batch ) ), $u ) : vegam_classes_wa();
}

/** Settings and words for assets/classes.js. */
function vegam_classes_js_data() {
	return array(
		'wa'       => 'https://wa.me/' . vegam_classes_opt( 'whatsapp' ),
		'join'     => vegam_classes_page_url( 'join' ),
		'days'     => vegam_classes_days(),
		'subjects' => (object) vegam_classes_subjects(),
		'batches'  => (object) vegam_classes_batches(),
		't'        => array(
			'time'    => __( 'Time', 'vegam-classes' ),
			/* translators: 1: start, 2: end */
			'span'    => __( '%1$s to %2$s', 'vegam-classes' ),
			'right'   => __( 'Right.', 'vegam-classes' ),
			'wrong'   => __( 'Not this one.', 'vegam-classes' ),
			/* translators: 1: number, 2: total */
			'count'   => __( 'Question %1$s of %2$s', 'vegam-classes' ),
			'next'    => __( 'Next question', 'vegam-classes' ),
			'marks'   => __( 'See my marks', 'vegam-classes' ),
			/* translators: 1: right answers, 2: total */
			'score'   => __( '%1$s of %2$s right', 'vegam-classes' ),
			'all'     => __( 'All correct. Ask us for a harder set.', 'vegam-classes' ),
			'good'    => __( 'Good base. Look again at the ones in red, then try once more.', 'vegam-classes' ),
			'low'     => __( 'This is where a small batch helps. Read the reasons once more and try again tomorrow.', 'vegam-classes' ),
			'again'   => __( 'Try again', 'vegam-classes' ),
			'other'   => __( 'Another subject', 'vegam-classes' ),
			/* translators: 1: course, 2: batch */
			'want'    => __( 'Hello, I want a seat in %1$s, %2$s batch.', 'vegam-classes' ),
			'student' => __( 'Student', 'vegam-classes' ),
			'parent'  => __( 'Parent’s phone', 'vegam-classes' ),
			'school'  => __( 'School or college', 'vegam-classes' ),
			'hard'    => __( 'Difficult right now', 'vegam-classes' ),
			'try'     => __( 'We would like the two free days first.', 'vegam-classes' ),
			/* translators: 1: fee, 2: date */
			'endDate' => __( 'The site shows %1$s and %2$s as the next batch. Is a seat free?', 'vegam-classes' ),
			/* translators: %s: fee */
			'end'     => __( 'The site shows %s. When does the next batch start?', 'vegam-classes' ),
			'ask'     => __( 'Ask us', 'vegam-classes' ),
			'copied'  => __( 'Message copied', 'vegam-classes' ),
			'copy'    => __( 'Select the message and copy it', 'vegam-classes' ),
		),
	);
}

<?php
/**
 * What each part of the site looks like. Every function returns escaped HTML.
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** A bundled SVG file: our own, fixed markup. */
function vegam_classes_file( $name ) {
	static $seen = array();
	if ( ! isset( $seen[ $name ] ) ) {
		$file          = get_stylesheet_directory() . '/assets/subjects/' . $name . '.svg';
		$seen[ $name ] = is_readable( $file ) ? trim( file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $seen[ $name ];
}

function vegam_classes_icon( $key ) {
	$s = vegam_classes_subjects();
	return '<svg viewBox="0 0 100 100" aria-hidden="true">' . vegam_classes_file( isset( $s[ $key ] ) ? $s[ $key ][4] : 'english' ) . '</svg>';
}

/** Picture of a post: its photo, or else its subjects side by side. */
function vegam_classes_pic( $id, $h = 160 ) {
	if ( has_post_thumbnail( $id ) ) {
		return get_the_post_thumbnail( $id, 'large', array( 'class' => 'art', 'alt' => '' ) );
	}
	$all  = vegam_classes_subjects();
	$keys = array_slice( vegam_classes_keys( $id ), 0, 4 );
	$keys = $keys ? $keys : array( (string) array_key_first( $all ) );
	$n    = count( $keys );
	$w    = 300 / $n;
	$k    = $n > 3 ? .62 : ( $n > 2 ? .82 : 1.05 );
	$out  = '';
	foreach ( $keys as $i => $key ) {
		$out .= '<rect x="' . round( $i * $w - .5, 2 ) . '" y="-20" width="' . round( $w + 1, 2 ) . '" height="' . ( $h + 40 ) . '" fill="' . esc_attr( $all[ $key ][3] ) . '"/><g transform="translate(' . round( $i * $w + $w / 2 - $k * 50, 2 ) . ' ' . round( $h / 2 - $k * 50, 2 ) . ') scale(' . $k . ')">' . vegam_classes_file( $all[ $key ][4] ) . '</g>';
	}
	return '<svg class="art" viewBox="0 0 300 ' . (int) $h . '" preserveAspectRatio="xMidYMid slice" aria-hidden="true">' . $out . '</svg>';
}

function vegam_classes_card( $p ) {
	$u = esc_url( get_permalink( $p ) );
	return '<article class="co"><a class="p" href="' . $u . '" tabindex="-1" aria-hidden="true">' . vegam_classes_pic( $p->ID ) . '</a><h3><a href="' . $u . '">' . esc_html( get_the_title( $p ) ) . '</a></h3><p>' . esc_html( has_excerpt( $p ) ? get_the_excerpt( $p ) : '' ) . '</p><p class="ft"><b>' . esc_html( vegam_classes_rs( vegam_classes_get( $p->ID, 'fee' ) ) ) . '</b><span>' . esc_html( vegam_classes_months( $p->ID ) ) . '</span></p></article>';
}

function vegam_classes_cards( $posts ) {
	return '<div class="cs">' . implode( '', array_map( 'vegam_classes_card', $posts ) ) . '</div>';
}

function vegam_classes_note_cards( $posts ) {
	$out = '';
	foreach ( $posts as $p ) {
		$u    = esc_url( get_permalink( $p ) );
		$out .= '<article><a class="p" href="' . $u . '" tabindex="-1" aria-hidden="true">' . vegam_classes_pic( $p->ID ) . '</a><h3><a href="' . $u . '">' . esc_html( get_the_title( $p ) ) . '</a></h3><p>' . esc_html( wp_trim_words( get_the_excerpt( $p ), 24 ) ) . '</p></article>';
	}
	return '<div class="nt">' . $out . '</div>';
}

function vegam_classes_test_cards( $posts ) {
	$all = vegam_classes_subjects();
	$out = '';
	foreach ( $posts as $p ) {
		$keys = vegam_classes_keys( $p->ID );
		$out .= '<a href="' . esc_url( get_permalink( $p ) ) . '" style="--k:' . esc_attr( $keys ? $all[ $keys[0] ][3] : '#9fe3d6' ) . '">' . vegam_classes_pic( $p->ID, 150 ) . '<div><h3>' . esc_html( preg_replace( '/ test$/i', '', get_the_title( $p ) ) ) . '</h3><p>' . esc_html( has_excerpt( $p ) ? get_the_excerpt( $p ) : '' ) . '</p></div></a>';
	}
	return '<div class="pt">' . $out . '</div>';
}

function vegam_classes_hd( $title, $url = '', $label = '' ) {
	return '<div class="hd"><div><h2>' . esc_html( $title ) . '</h2></div>' . ( $url && $label ? '<a class="lk" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>' : '' ) . '</div>';
}

function vegam_classes_svg( $path ) {
	return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>';
}

/* ---------- Header and footer ---------- */

function vegam_classes_logo() {
	return '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '">' . vegam_logo( vegam_classes_file( '_logo' ), esc_html( get_bloginfo( 'name' ) ) ) . '</a>';
}

function vegam_classes_b_header() {
	$note = vegam_classes_opt( 'note' );
	if ( has_nav_menu( 'classes-main' ) ) {
		$menu = wp_nav_menu( array( 'theme_location' => 'classes-main', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>', 'depth' => 1, 'echo' => false ) );
	} else {
		$menu = '';
		$join = vegam_classes_page_url( 'join' );
		foreach ( array(
			array( get_post_type_archive_link( 'vc_course' ), __( 'Courses', 'vegam-classes' ), is_post_type_archive( 'vc_course' ) || is_singular( 'vc_course' ) ),
			array( vegam_classes_page_url( 'timetable' ), __( 'Timetable', 'vegam-classes' ), is_page( 'timetable' ) ),
			array( get_post_type_archive_link( 'vc_test' ), __( 'Practice tests', 'vegam-classes' ), is_post_type_archive( 'vc_test' ) || is_singular( 'vc_test' ) ),
			array( vegam_classes_page_url( 'results' ), __( 'Results', 'vegam-classes' ), is_page( 'results' ) ),
			array( get_option( 'page_for_posts' ) ? vegam_classes_notes_url() : '', __( 'Study notes', 'vegam-classes' ), is_home() || is_singular( 'post' ) ),
			array( vegam_classes_page_url( 'about' ), __( 'About', 'vegam-classes' ), is_page( 'about' ) ),
		) as $i ) {
			$menu .= $i[0] ? '<li><a href="' . esc_url( $i[0] ) . '"' . ( $i[2] ? ' class="on"' : '' ) . '>' . esc_html( $i[1] ) . '</a></li>' : '';
		}
		$menu = '<ul>' . $menu . ( $join ? '<li class="go2"><a class="btn" href="' . esc_url( $join ) . '">' . esc_html__( 'Admission', 'vegam-classes' ) . '</a></li>' : '' ) . '</ul>';
	}
	return ( $note ? '<p class="note">' . esc_html( $note ) . '</p>' : '' )
		. '<div class="vc-top"><div class="w">' . vegam_classes_logo() . '<nav class="vc-nav" aria-label="' . esc_attr__( 'Main', 'vegam-classes' ) . '">' . $menu . '</nav>'
		. '<button class="ib" type="button" data-vc="find" aria-label="' . esc_attr__( 'Search', 'vegam-classes' ) . '" aria-expanded="false">' . vegam_classes_svg( '<circle cx="10.500" cy="10.500" r="6.500"/><path d="M15.500 15.500 21 21"/>' ) . '</button>'
		. '<button class="ib burger" type="button" data-vc="menu" aria-label="' . esc_attr__( 'Menu', 'vegam-classes' ) . '" aria-expanded="false">' . vegam_classes_svg( '<path d="M4 7h16M4 12h16M4 17h16"/>' ) . '</button></div>'
		. '<div class="vc-find"><form class="w" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><input name="s" type="search" value="' . esc_attr( get_search_query( false ) ) . '" placeholder="' . esc_attr__( 'Class 10, NEET, maths', 'vegam-classes' ) . '" aria-label="' . esc_attr__( 'Search', 'vegam-classes' ) . '"><button class="btn">' . esc_html__( 'Search', 'vegam-classes' ) . '</button></form></div></div>';
}

function vegam_classes_b_footer() {
	$box = function ( $title, $links ) {
		$out = '';
		foreach ( $links as $l ) {
			if ( is_string( $l ) ) {
				$l = array( vegam_classes_page_url( $l ), get_the_title( get_page_by_path( $l ) ) );
			}
			$out .= $l[0] ? '<a href="' . esc_url( $l[0] ) . '">' . esc_html( $l[1] ) . '</a>' : '';
		}
		return $out ? '<div><h2>' . esc_html( $title ) . '</h2>' . $out . '</div>' : '';
	};
	$find = implode( '<br>', array_map( 'esc_html', array_filter( array( vegam_classes_opt( 'address' ), vegam_classes_opt( 'phone' ), vegam_classes_opt( 'email' ) ) ) ) );
	return '<div class="w g"><div>' . vegam_classes_logo() . '<p class="tl">' . esc_html( get_bloginfo( 'description' ) ) . '</p></div>'
		. $box( __( 'Learn', 'vegam-classes' ), array( array( get_post_type_archive_link( 'vc_course' ), __( 'Courses', 'vegam-classes' ) ), 'timetable', array( get_post_type_archive_link( 'vc_test' ), __( 'Practice tests', 'vegam-classes' ) ), 'notes' ) )
		. $box( __( 'Centre', 'vegam-classes' ), array( 'about', 'results', 'join', 'contact', 'fees', 'privacy' ) )
		. ( $find ? '<div><h2>' . esc_html__( 'Visit', 'vegam-classes' ) . '</h2><p>' . $find . '</p></div>' : '' )
		. '</div><div class="end">© ' . esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '. ' . esc_html__( 'Built with the Vegam theme.', 'vegam-classes' ) . '</div>';
}

/* ---------- Choosing a course and a batch ---------- */

function vegam_classes_radios( $name, $list, $on ) {
	$out = '';
	foreach ( $list as $k => $label ) {
		$out .= '<label><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $k ) . '"' . checked( (string) $k, (string) $on, false ) . '>' . esc_html( $label ) . '</label>';
	}
	return '<div class="op">' . $out . '</div>';
}

/** The course and batch shown first. */
function vegam_classes_first( $courses, $slug ) {
	$c = $courses[0];
	foreach ( $courses as $p ) {
		$c = $p->post_name === $slug ? $p : $c;
	}
	$b = vegam_classes_batches();
	return array( $c, isset( $b['evening'] ) ? 'evening' : (string) array_key_first( $b ) );
}

function vegam_classes_picker( $courses, $c, $b, $short ) {
	$names = array();
	foreach ( $courses as $p ) {
		$s = $short ? vegam_classes_get( $p->ID, 'short' ) : '';

		$names[ $p->post_name ] = $s ? $s : vegam_classes_title( $p->ID );
	}
	return '<form><p class="lab">' . esc_html__( 'Course', 'vegam-classes' ) . '</p>' . vegam_classes_radios( 'c', $names, $c->post_name ) . '<p class="lab">' . esc_html__( 'Batch', 'vegam-classes' ) . '</p>' . vegam_classes_radios( 'b', wp_list_pluck( vegam_classes_batches(), 0 ), $b ) . '</form>';
}

function vegam_classes_data( $courses ) {
	$d = array();
	foreach ( $courses as $p ) {
		$d[ $p->post_name ] = vegam_classes_facts( $p );
	}
	return esc_attr( wp_json_encode( (object) $d ) );
}

/** Coloured blocks for the week. */
function vegam_classes_grid( $id, $b ) {
	$all   = vegam_classes_subjects();
	$times = vegam_classes_batches()[ $b ][1];
	$week  = vegam_classes_week( $id, $b );
	$out   = '';
	foreach ( vegam_classes_days() as $d ) {
		$out .= '<div class="d">' . esc_html( $d[1] ) . '<small>' . esc_html( $d[0] ) . '</small></div>';
	}
	foreach ( array_keys( $week[0] ) as $p ) {
		foreach ( $week as $d => $day ) {
			$k    = $day[ $p ];
			$out .= $k ? '<div class="c" style="--k:' . esc_attr( 'test' === $k ? '#fff' : $all[ $k ][3] ) . ';--i:' . ( $p * 6 + $d ) . '">' . vegam_classes_icon( $k ) . '<span>' . esc_html( $all[ $k ][1] ) . '<small>' . esc_html( $times[ $p ][0] ) . '</small></span></div>' : '<div></div>';
		}
	}
	return $out;
}

function vegam_classes_table( $id, $b ) {
	$all   = vegam_classes_subjects();
	$times = vegam_classes_batches()[ $b ][1];
	$week  = vegam_classes_week( $id, $b );
	$out   = '';
	foreach ( vegam_classes_days() as $d ) {
		$out .= '<th>' . esc_html( $d[0] ) . '<br><span style="font-weight:400">' . esc_html( $d[1] ) . '</span></th>';
	}
	$out = '<thead><tr><th>' . esc_html__( 'Time', 'vegam-classes' ) . '</th>' . $out . '</tr></thead><tbody>';
	foreach ( array_keys( $week[0] ) as $p ) {
		/* translators: 1: start, 2: end */
		$out .= '<tr><th style="white-space:nowrap">' . esc_html( $times[ $p ][1] ? sprintf( __( '%1$s to %2$s', 'vegam-classes' ), $times[ $p ][0], $times[ $p ][1] ) : $times[ $p ][0] ) . '</th>';
		foreach ( $week as $day ) {
			$k    = $day[ $p ];
			$out .= $k ? '<td style="--k:' . esc_attr( $all[ $k ][3] ) . '">' . esc_html( $all[ $k ][0] ) . '</td>' : '<td style="background:none"></td>';
		}
		$out .= '</tr>';
	}
	return '<div class="tb" tabindex="0" role="region" aria-label="' . esc_attr__( 'Weekly timetable', 'vegam-classes' ) . '"><table>' . $out . '</tbody></table></div>';
}

/* ---------- Home ---------- */

function vegam_classes_b_hero( $a ) {
	$all = vegam_classes_posts( 'vc_course', 12 );
	if ( ! $all ) {
		return '';
	}
	list( $c, $b ) = vegam_classes_first( $all, $a['course'] );
	$icons         = '';
	foreach ( array_keys( vegam_classes_subjects() ) as $k ) {
		$icons .= '<template data-icon="' . esc_attr( $k ) . '">' . vegam_classes_icon( $k ) . '</template>';
	}
	return '<section class="hero" data-pick="' . vegam_classes_data( $all ) . '">' . vegam_classes_file( '_doodle' ) . '<div class="w"><div>' . ( $a['small'] ? '<p class="tel">' . esc_html( $a['small'] ) . '</p>' : '' ) . '<h1>' . esc_html( $a['title'] ) . '</h1>' . vegam_classes_picker( $all, $c, $b, true )
		. '<div class="fee"><span role="status"><b><span data-fee>' . esc_html( vegam_classes_rs( vegam_classes_get( $c->ID, 'fee' ) ) ) . '</span><small style="font-weight:400;letter-spacing:0" data-terms>' . esc_html( vegam_classes_terms( $c->ID ) ) . '</small></b></span><a class="btn y" data-join href="' . esc_url( vegam_classes_join_url( $c->post_name, $b ) ) . '">' . esc_html__( 'Ask for a seat', 'vegam-classes' ) . '</a></div></div><div class="tt" data-grid>' . vegam_classes_grid( $c->ID, $b ) . '</div></div>' . $icons . '</section>';
}

function vegam_classes_b_courses( $a ) {
	$p = vegam_classes_named( $a['courses'] );
	return $p ? '<section class="w sec">' . vegam_classes_hd( $a['title'], get_post_type_archive_link( 'vc_course' ), __( 'Compare all courses', 'vegam-classes' ) ) . vegam_classes_cards( $p ) . '</section>' : '';
}

/** Answer buttons. The page script marks them. */
function vegam_classes_answers( $q ) {
	$out = '';
	foreach ( $q[1] as $i => $o ) {
		$out .= '<button type="button" data-a="' . (int) $i . '"><i>' . esc_html( chr( 65 + $i ) ) . '</i><span>' . esc_html( $o ) . '</span></button>';
	}
	return '<div class="an">' . $out . '</div>';
}

function vegam_classes_b_today( $a ) {
	$all = array();
	foreach ( vegam_classes_posts( 'vc_test' ) as $p ) {
		foreach ( vegam_classes_questions( $p->ID ) as $q ) {
			$all[] = array( $p, $q );
		}
	}
	if ( ! $all ) {
		return '';
	}
	list( $p, $q ) = $all[ intdiv( time() + (int) wp_timezone()->getOffset( new DateTimeImmutable() ), DAY_IN_SECONDS ) % count( $all ) ];
	/* translators: %s: name of the test */
	return '<section class="soft"><div class="w sec"><div class="qz"><div><h2>' . esc_html( $a['title'] ) . '</h2><p class="q" style="margin-top:14px">' . esc_html( $q[0] ) . '</p><p style="margin-top:14px"><a class="lk" href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( sprintf( __( 'Take the full %s', 'vegam-classes' ), vegam_classes_title( $p->ID ) ) ) . '</a></p></div><div data-one="' . esc_attr( wp_json_encode( array( $q[2], $q[3] ) ) ) . '">' . vegam_classes_answers( $q ) . '</div></div></div></section>';
}

/** Bars for the first and the latest test. */
function vegam_classes_marks() {
	$all = vegam_classes_subjects();
	$out = '';
	foreach ( vegam_classes_lines( vegam_classes_opt( 'marks' ) ) as $r ) {
		if ( isset( $r[2] ) ) {
			$k    = sanitize_title( $r[0] );
			$x    = min( 100, max( 0, (float) $r[1] ) );
			$y    = min( 100, max( 0, (float) $r[2] ) );
			$out .= '<div><b>' . esc_html( $r[0] ) . '</b><span><i style="--v:' . $x . '">' . $x . '</i><i style="--v:' . $y . ';--k:' . esc_attr( isset( $all[ $k ] ) ? $all[ $k ][3] : '#9fe3d6' ) . '">' . $y . '</i></span></div>';
		}
	}
	return $out ? '<div class="mk">' . $out . '</div>' : '';
}

function vegam_classes_b_week( $a ) {
	$marks = vegam_classes_marks();
	$list  = '';
	foreach ( vegam_classes_lines( $a['points'] ) as $r ) {
		$list .= '<li>' . esc_html( implode( ' | ', $r ) ) . '</li>';
	}
	$u    = vegam_classes_page_url( 'timetable' );
	$note = vegam_classes_opt( 'note' );
	$text = __( 'Average marks out of 100 in one batch. The outline is the first test.', 'vegam-classes' );
	$how  = '<div><h2>' . esc_html( $a['title'] ) . '</h2><ul class="tk" style="margin-top:12px">' . $list . '</ul>' . ( $u ? '<p style="margin-top:20px"><a class="btn" href="' . esc_url( $u ) . '">' . esc_html__( 'Open the timetable', 'vegam-classes' ) . '</a></p>' : '' ) . '</div>';
	return '<section class="w sec">' . ( $marks ? '<div class="two"><div><h2>' . esc_html__( 'First test and latest test', 'vegam-classes' ) . '</h2><p style="margin:8px 0 20px;color:var(--mute)">' . esc_html( $text . ( get_option( 'vegam_classes_demo' ) && $note ? ' ' . __( 'Sample figures.', 'vegam-classes' ) : '' ) ) . '</p>' . $marks . '</div>' . $how . '</div>' : $how ) . '</section>';
}

function vegam_classes_b_notes( $a ) {
	$p = get_posts( array( 'numberposts' => 3 ) );
	return $p ? '<section class="soft"><div class="w sec">' . vegam_classes_hd( $a['title'], vegam_classes_notes_url(), __( 'All notes', 'vegam-classes' ) ) . vegam_classes_note_cards( $p ) . '</div></section>' : '';
}

function vegam_classes_b_go( $a ) {
	return '<section class="go"><div class="w"><div><h2>' . esc_html( $a['title'] ) . '</h2><p>' . esc_html( $a['text'] ) . '</p></div><a class="btn y" href="' . esc_url( vegam_classes_join_url() ) . '">' . esc_html( $a['button'] ) . '</a></div></section>';
}

/* ---------- Inner pages ---------- */

function vegam_classes_b_head() {
	$obj   = get_queried_object();
	$text  = '';
	$crumb = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'vegam-classes' ) . '</a>';
	$up    = array(
		'vc_course' => array( get_post_type_archive_link( 'vc_course' ), __( 'Courses', 'vegam-classes' ) ),
		'vc_test'   => array( get_post_type_archive_link( 'vc_test' ), __( 'Practice tests', 'vegam-classes' ) ),
		'post'      => array( vegam_classes_notes_url(), __( 'Study notes', 'vegam-classes' ) ),
	);
	if ( is_404() ) {
		$title = __( 'Absent today', 'vegam-classes' );
		$text  = __( 'This page did not come to class. These did.', 'vegam-classes' );
	} elseif ( is_search() ) {
		$s = get_search_query( false );
		/* translators: %s: search words */
		$title = $s ? sprintf( __( 'Results for “%s”', 'vegam-classes' ), $s ) : __( 'Search', 'vegam-classes' );
	} elseif ( is_post_type_archive() && $obj instanceof WP_Post_Type ) {
		$title = $obj->labels->name;
		$text  = $obj->description;
	} elseif ( $obj instanceof WP_Term ) {
		$title = $obj->name;
		$text  = $obj->description;
	} elseif ( is_archive() ) {
		$title = wp_strip_all_tags( get_the_archive_title() );
	} elseif ( $obj instanceof WP_Post ) {
		$title = get_the_title( $obj );
		$text  = has_excerpt( $obj ) ? get_the_excerpt( $obj ) : '';
		if ( isset( $up[ $obj->post_type ] ) ) {
			$crumb .= ' / <a href="' . esc_url( $up[ $obj->post_type ][0] ) . '">' . esc_html( $up[ $obj->post_type ][1] ) . '</a>';
		}
	} else {
		$title = __( 'Study notes', 'vegam-classes' );
	}
	return '<div class="ph"><div class="w"><p class="cr">' . $crumb . '</p><h1>' . esc_html( $title ) . '</h1>' . ( $text ? '<p>' . esc_html( $text ) . '</p>' : '' ) . '</div></div>';
}

function vegam_classes_b_list() {
	global $wp_query;
	$three = vegam_classes_posts( 'vc_course', 3 );
	if ( is_404() ) {
		return vegam_classes_cards( $three );
	}
	if ( is_search() ) {
		$s   = get_search_query( false );
		$out = '';
		foreach ( array(
			array( '', vegam_classes_find( $s, 'vc_course' ), 'vegam_classes_cards' ),
			array( __( 'Practice tests', 'vegam-classes' ), vegam_classes_find( $s, 'vc_test' ), 'vegam_classes_test_cards' ),
			array( __( 'Study notes', 'vegam-classes' ), $s ? get_posts( array( 's' => $s, 'numberposts' => 6 ) ) : array(), 'vegam_classes_note_cards' ),
		) as $g ) {
			if ( $g[1] ) {
				$out .= ( $g[0] ? '<h2 style="margin:' . ( $out ? 44 : 0 ) . 'px 0 16px">' . esc_html( $g[0] ) . '</h2>' : '' ) . call_user_func( $g[2], $g[1] );
			}
		}
		return $out ? $out : '<p class="gap">' . esc_html__( 'Nothing found. Try a class or a subject.', 'vegam-classes' ) . '</p>' . vegam_classes_cards( $three );
	}
	if ( ! $wp_query->posts ) {
		return '<p>' . esc_html__( 'Nothing here yet.', 'vegam-classes' ) . '</p>';
	}
	if ( is_post_type_archive( 'vc_course' ) ) {
		return vegam_classes_cards( $wp_query->posts );
	}
	if ( is_post_type_archive( 'vc_test' ) ) {
		return vegam_classes_test_cards( $wp_query->posts );
	}
	$l = paginate_links( array( 'mid_size' => 1, 'prev_next' => false ) );
	return vegam_classes_note_cards( $wp_query->posts ) . ( $l ? '<nav class="pg" aria-label="' . esc_attr__( 'Pages', 'vegam-classes' ) . '">' . $l . '</nav>' : '' );
}

/** The post this page is about, if it is of this type. */
function vegam_classes_current( $type ) {
	$p = get_queried_object();
	return $p instanceof WP_Post && $type === $p->post_type ? $p : null;
}

function vegam_classes_faq() {
	$out = '';
	foreach ( vegam_classes_lines( vegam_classes_opt( 'faq' ) ) as $n => $r ) {
		$out .= '<details' . ( $n ? '' : ' open' ) . '><summary>' . esc_html( $r[0] ) . '</summary><p>' . esc_html( isset( $r[1] ) ? $r[1] : '' ) . '</p></details>';
	}
	return $out ? '<h2 class="h27">' . esc_html__( 'Questions parents ask', 'vegam-classes' ) . '</h2>' . $out : '';
}

function vegam_classes_b_course() {
	$p = vegam_classes_current( 'vc_course' );
	if ( ! $p ) {
		return '';
	}
	$id    = $p->ID;
	$all   = vegam_classes_subjects();
	$chips = '';
	foreach ( vegam_classes_keys( $id ) as $k ) {
		$chips .= '<span style="--k:' . esc_attr( $all[ $k ][3] ) . '">' . esc_html( $all[ $k ][0] ) . '</span>';
	}
	$gets = '';
	foreach ( vegam_classes_lines( vegam_classes_get( $id, 'gets' ) ) as $r ) {
		$gets .= '<li>' . esc_html( implode( ' | ', $r ) ) . '</li>';
	}
	$n     = vegam_classes_periods( $id );
	$seats = (int) vegam_classes_get( $id, 'seats' );
	$start = vegam_classes_start( $id );
	$rows  = '';
	foreach ( array(
		__( 'Next batch', 'vegam-classes' )       => $start ? $start : __( 'Ask us', 'vegam-classes' ),
		__( 'Length', 'vegam-classes' )           => vegam_classes_months( $id ),
		/* translators: %d: hours */
		__( 'Each day', 'vegam-classes' )         => sprintf( _n( '%d hour', '%d hours', $n, 'vegam-classes' ), $n ),
		__( 'Seats in a batch', 'vegam-classes' ) => $seats ? (string) $seats : '',
	) as $label => $v ) {
		$rows .= $v ? '<span>' . esc_html( $label ) . '</span><b>' . esc_html( $v ) . '</b>' : '';
	}
	// The later batch here. The timetable page has both.
	$many  = vegam_classes_batches();
	$b     = (string) array_key_last( $many );
	/* translators: %s: morning or evening */
	$table = '<h2 class="h27">' . esc_html( sprintf( __( '%s timetable', 'vegam-classes' ), $many[ $b ][0] ) ) . '</h2>' . vegam_classes_table( $id, $b );
	/* translators: 1: course, 2: site name */
	$ask = sprintf( __( 'Hello, I want to know about %1$s at %2$s.', 'vegam-classes' ), vegam_classes_title( $id ), html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' ) );
	return '<div class="two"><div><div class="pic" style="aspect-ratio:16/7">' . vegam_classes_pic( $id, 130 ) . '</div><div class="big-t">' . apply_filters( 'the_content', $p->post_content ) . '</div>' // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
		. '<div class="sb">' . $chips . '</div>' . ( $gets ? '<h2 class="h25" style="margin:30px 0 6px">' . esc_html__( 'What you get', 'vegam-classes' ) . '</h2><ul class="tk">' . $gets . '</ul>' : '' ) . '</div>'
		. '<aside class="bx"><b class="big">' . esc_html( vegam_classes_rs( vegam_classes_get( $id, 'fee' ) ) ) . '</b><p style="color:var(--mute)">' . esc_html__( 'for the full course', 'vegam-classes' ) . '</p><div class="res">' . $rows . '</div><div class="act" style="margin-top:18px"><a class="btn" href="' . esc_url( vegam_classes_join_url( $p->post_name ) ) . '">' . esc_html__( 'Ask for a seat', 'vegam-classes' ) . '</a><a class="btn g" href="' . esc_url( vegam_classes_wa( $ask ) ) . '">' . esc_html__( 'WhatsApp', 'vegam-classes' ) . '</a></div></aside></div>' . $table . vegam_classes_faq();
}

function vegam_classes_b_timetable( $a ) {
	$all = vegam_classes_posts( 'vc_course' );
	if ( ! $all ) {
		return '';
	}
	list( $c, $b ) = vegam_classes_first( $all, $a['course'] );
	return '<div data-pick="' . vegam_classes_data( $all ) . '">' . str_replace( '<form><p class="lab">', '<form><p class="lab" style="margin-top:0">', vegam_classes_picker( $all, $c, $b, false ) ) . '<div data-table style="margin-top:26px">' . vegam_classes_table( $c->ID, $b ) . '</div><div class="act" style="margin-top:22px"><a class="btn" data-join href="' . esc_url( vegam_classes_join_url( $c->post_name, $b ) ) . '">' . esc_html__( 'Ask for a seat', 'vegam-classes' ) . '</a></div></div>';
}

function vegam_classes_b_test() {
	$p = vegam_classes_current( 'vc_test' );
	$q = $p ? vegam_classes_questions( $p->ID ) : array();
	if ( ! $q ) {
		return $p ? '<p>' . esc_html__( 'This test has no questions yet.', 'vegam-classes' ) . '</p>' : '';
	}
	/* translators: 1: number, 2: total */
	$count = sprintf( __( 'Question %1$s of %2$s', 'vegam-classes' ), 1, count( $q ) );
	return '<div data-quiz="' . esc_attr( wp_json_encode( $q ) ) . '" data-more="' . esc_url( get_post_type_archive_link( 'vc_test' ) ) . '"><div class="pb" aria-hidden="true"><i class="n"></i>' . str_repeat( '<i></i>', count( $q ) - 1 ) . '</div><div class="qz"><p class="q"><span style="font-size:16px;font-weight:400;display:block;color:var(--mute);margin-bottom:6px">' . esc_html( $count ) . '</span>' . esc_html( $q[0][0] ) . '</p><div>' . vegam_classes_answers( $q[0] ) . '</div></div></div>';
}

function vegam_classes_b_results() {
	$marks = vegam_classes_marks();
	$rows  = '';
	foreach ( vegam_classes_lines( vegam_classes_opt( 'top' ) ) as $r ) {
		$rows .= '<span>' . esc_html( $r[0] ) . '</span><b>' . esc_html( isset( $r[1] ) ? $r[1] : '' ) . '</b>';
	}
	if ( ! $marks && ! $rows ) {
		return '<p>' . esc_html__( 'Results will be here soon.', 'vegam-classes' ) . '</p>';
	}
	return '<div class="two">' . ( $marks ? '<div><h2 class="h26">' . esc_html__( 'First test and latest test', 'vegam-classes' ) . '</h2><p style="margin:6px 0 18px;color:var(--mute)">' . esc_html__( 'Average marks out of 100. The outline is the first test.', 'vegam-classes' ) . '</p>' . $marks . '</div>' : '' )
		. ( $rows ? '<div><h2 class="h26">' . esc_html__( 'Top marks in the last board exam', 'vegam-classes' ) . '</h2><div class="res" style="margin-top:12px">' . $rows . '</div></div>' : '' ) . '</div>';
}

function vegam_classes_b_teachers() {
	$all = vegam_classes_subjects();
	$out = '';
	foreach ( vegam_classes_lines( vegam_classes_opt( 'teachers' ) ) as $r ) {
		$k    = sanitize_title( $r[0] );
		$out .= '<div class="tch"><span style="--k:' . esc_attr( isset( $all[ $k ] ) ? $all[ $k ][3] : '#9fe3d6' ) . '">' . vegam_classes_icon( $k ) . '</span><p><b>' . esc_html( ! empty( $r[1] ) ? $r[1] : $r[0] ) . '</b>' . ( ! empty( $r[2] ) ? '<br>' . esc_html( $r[2] ) : '' ) . '</p></div>';
	}
	return $out ? '<div><h2 class="h25" style="margin-bottom:8px">' . esc_html__( 'Teachers', 'vegam-classes' ) . '</h2>' . $out . '</div>' : '';
}

function vegam_classes_b_fees() {
	$out = '';
	foreach ( vegam_classes_posts( 'vc_course' ) as $p ) {
		$out .= '<a class="lk" href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a><b style="padding-top:17px">' . esc_html( vegam_classes_rs( vegam_classes_get( $p->ID, 'fee' ) ) ) . '</b>';
	}
	return '<div class="res">' . $out . '</div>';
}

function vegam_classes_b_note() {
	$p = get_queried_object();
	if ( ! $p instanceof WP_Post ) {
		return '';
	}
	$more = '';
	foreach ( get_posts( array( 'numberposts' => 3, 'exclude' => array( $p->ID ) ) ) as $x ) {
		$more .= '<p><a class="lk" href="' . esc_url( get_permalink( $x ) ) . '">' . esc_html( get_the_title( $x ) ) . '</a></p>';
	}
	return '<div class="two"><div class="txt">' . apply_filters( 'the_content', $p->post_content ) // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
		. ( $more ? '<h2>' . esc_html__( 'Read next', 'vegam-classes' ) . '</h2>' . $more : '' ) . '</div><div class="pic" style="aspect-ratio:16/9">' . vegam_classes_pic( $p->ID ) . '</div></div>';
}

/** Fee box beside the admission form. */
function vegam_classes_side( $p, $b ) {
	$f = vegam_classes_facts( $p );
	$t = array_slice( vegam_classes_batches()[ $b ][1], 0, count( $f['week'][ $b ][0] ) );
	$e = end( $t );
	/* translators: 1: start, 2: end */
	$time = sprintf( __( '%1$s to %2$s', 'vegam-classes' ), $t[0][0], $e[1] ) . ( 'morning' === $b ? ' AM' : ' PM' );
	return '<b class="big" data-fee>' . esc_html( vegam_classes_rs( $f['fee'] ) ) . '</b><p style="color:var(--mute)" data-name>' . esc_html( $f['n'] . ', ' . $f['months'] ) . '</p><div class="res"><span>' . esc_html__( 'Next batch', 'vegam-classes' ) . '</span><b data-start>' . esc_html( $f['start'] ? $f['start'] : __( 'Ask us', 'vegam-classes' ) ) . '</b><span>' . esc_html__( 'Class time', 'vegam-classes' ) . '</span><b data-time>' . esc_html( $time ) . '</b><span>' . esc_html__( 'Seats in a batch', 'vegam-classes' ) . '</span><b data-seats>' . (int) $f['seats'] . '</b></div>';
}

function vegam_classes_b_join() {
	$all = vegam_classes_posts( 'vc_course' );
	if ( ! $all ) {
		return '';
	}
	list( $c, $b ) = vegam_classes_first( $all, 'class-10' );
	$opts          = '';
	foreach ( $all as $p ) {
		$opts .= '<option value="' . esc_attr( $p->post_name ) . '"' . selected( $p->ID, $c->ID, false ) . '>' . esc_html( get_the_title( $p ) ) . '</option>';
	}
	return '<div data-admit="' . vegam_classes_data( $all ) . '"><div class="two"><form class="f"><label class="x">' . esc_html__( 'Student’s name', 'vegam-classes' ) . '<input id="vc-name" type="text" required autocomplete="off"></label><label class="x">' . esc_html__( 'Parent’s phone', 'vegam-classes' ) . '<input id="vc-phone" type="tel" required autocomplete="tel" pattern="[0-9+ ]{10,16}" title="' . esc_attr__( 'At least 10 digits', 'vegam-classes' ) . '"></label>'
		. '<label class="x wd">' . esc_html__( 'Course', 'vegam-classes' ) . '<select name="c">' . $opts . '</select></label><div class="wd"><p style="font-weight:700;margin-bottom:6px">' . esc_html__( 'Batch', 'vegam-classes' ) . '</p>' . vegam_classes_radios( 'b', wp_list_pluck( vegam_classes_batches(), 0 ), $b ) . '</div>'
		. '<label class="x wd">' . esc_html__( 'School or college', 'vegam-classes' ) . '<input id="vc-school" type="text"></label><label class="x wd">' . esc_html__( 'What is difficult right now?', 'vegam-classes' ) . '<textarea id="vc-hard" placeholder="' . esc_attr__( 'For example, trigonometry', 'vegam-classes' ) . '"></textarea></label>'
		. '<div class="wd op"><label><input type="checkbox" id="vc-try" checked>' . esc_html__( 'Two free days first', 'vegam-classes' ) . '</label></div><div class="wd"><button class="btn">' . esc_html__( 'Make my message', 'vegam-classes' ) . '</button></div></form><aside><div class="bx">' . vegam_classes_side( $c, $b ) . '</div></aside></div>'
		. '<div data-msg role="status" hidden><pre></pre><div class="act"><a class="btn g" data-send href="#">' . esc_html__( 'Send on WhatsApp', 'vegam-classes' ) . '</a><button class="btn o" type="button" data-copy>' . esc_html__( 'Copy message', 'vegam-classes' ) . '</button></div></div></div>';
}

function vegam_classes_b_contact() {
	$tel  = preg_replace( '/[^0-9+]/', '', vegam_classes_opt( 'phone' ) );
	$rows = '';
	foreach ( array( 'phone' => __( 'Phone', 'vegam-classes' ), 'email' => __( 'Email', 'vegam-classes' ), 'address' => __( 'Address', 'vegam-classes' ) ) as $k => $label ) {
		$v     = vegam_classes_opt( $k );
		$rows .= $v ? '<span>' . esc_html( $label ) . '</span><b>' . esc_html( $v ) . '</b>' : '';
	}
	return '<div class="two">' . vegam_classes_contact_form() . '<div>' . ( $rows ? '<div class="res" style="margin:0">' . $rows . '</div>' : '' ) . '<div class="act" style="margin-top:18px">' . ( $tel ? '<a class="btn" href="' . esc_url( 'tel:' . $tel, array( 'tel' ) ) . '">' . esc_html__( 'Call us', 'vegam-classes' ) . '</a>' : '' ) . '<a class="btn g" href="' . esc_url( vegam_classes_wa() ) . '">' . esc_html__( 'WhatsApp', 'vegam-classes' ) . '</a></div></div></div>';
}

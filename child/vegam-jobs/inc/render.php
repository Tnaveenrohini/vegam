<?php
/**
 * What each part of the site looks like. Every function returns escaped HTML.
 *
 * @package VegamJobs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vegam_jobs_svg( $path, $more = '' ) {
	return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>' . $more;
}

function vegam_jobs_icon( $slug ) {
	$i = array(
		'banking'     => '<path d="M3 10 12 4l9 6M4 20h16M6 10v7M10 10v7M14 10v7M18 10v7"/>',
		'railway'     => '<rect x="6" y="3" width="12" height="14" rx="3"/><path d="M6 11h12M9 14h.01M15 14h.01M8 17l-2 4M16 17l2 4"/>',
		'police'      => '<path d="M12 3 5 6v6c0 4 3 7 7 9 4-2 7-5 7-9V6zM9 12l2 2 4-4"/>',
		'teaching'    => '<path d="M12 6C9 4 6 4 3 5v14c3-1 6-1 9 1 3-2 6-2 9-1V5c-3-1-6-1-9 1zM12 6v14"/>',
		'power'       => '<path d="M13 3 5 14h6l-1 7 9-12h-7z"/>',
		'health'      => '<path d="M9 3h6v6h6v6h-6v6H9v-6H3V9h6z"/>',
		'post-office' => '<rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 7 9 7 9-7"/>',
		'private'     => '<rect x="3" y="8" width="18" height="12" rx="1"/><path d="M9 8V4h6v4M3 13h18"/>',
	);
	return vegam_jobs_svg( isset( $i[ $slug ] ) ? $i[ $slug ] : $i['private'] );
}

function vegam_jobs_count_text( $n ) {
	/* translators: %s: number of jobs */
	return sprintf( _n( '%s job matches', '%s jobs match', $n, 'vegam-jobs' ), $n );
}

function vegam_jobs_save_btn( $id ) {
	/* translators: 1: job, 2: organisation */
	$label = sprintf( __( 'Save %1$s at %2$s', 'vegam-jobs' ), vegam_jobs_get( $id, 'role' ), vegam_jobs_get( $id, 'org' ) );
	return '<button class="sv" type="button" data-save="' . (int) $id . '" aria-pressed="false" aria-label="' . esc_attr( $label ) . '">' . vegam_jobs_svg( '<path d="M6 3h12v18l-6-5-6 5z"/>' ) . '</button>';
}

/** One line in a list. */
function vegam_jobs_row( $p ) {
	$id     = $p->ID;
	$kind   = vegam_jobs_kind( $id );
	$sector = vegam_jobs_first_term( $id, 'vj_sector' );
	$icon   = '<span class="tile">' . vegam_jobs_icon( $sector ? $sector->slug : 'teaching' ) . '</span>';
	$link   = esc_url( get_permalink( $id ) );
	$role   = vegam_jobs_get( $id, 'role' );
	if ( 'job' !== $kind || ! $role ) {
		$kinds = vegam_jobs_kinds();
		return '<article class="job">' . $icon . '<div><h3><a href="' . $link . '">' . esc_html( get_the_title( $id ) ) . '</a></h3><p class="org">' . esc_html( $kinds[ $kind ][2] . ', ' . get_the_date( 'j M Y', $id ) ) . '</p></div></article>';
	}
	$end   = vegam_jobs_get( $id, 'end' );
	$days  = vegam_jobs_days( $end );
	$total = (int) vegam_jobs_get( $id, 'total' );
	$place = vegam_jobs_names( $id, 'vj_place' );
	$study = vegam_jobs_names( $id, 'vj_study' );
	$facts = '';
	if ( $total ) {
		/* translators: %s: number of vacancies */
		$facts .= '<span>' . sprintf( esc_html__( '%s vacancies', 'vegam-jobs' ), '<b>' . vegam_jobs_num( $total ) . '</b>' ) . '</span>';
	}
	if ( $study ) {
		$facts .= '<span>' . esc_html( implode( __( ' or ', 'vegam-jobs' ), $study ) ) . '</span>';
	}
	if ( $end ) {
		/* translators: %s: date */
		$facts .= '<span>' . esc_html( sprintf( __( 'Apply by %s', 'vegam-jobs' ), vegam_jobs_date( $end ) ) ) . '</span><span class="' . ( $days >= 0 && $days < 8 ? 'mark' : '' ) . '">' . esc_html( vegam_jobs_left( $days ) ) . '</span>';
	}
	return '<article class="job">' . $icon . '<div><h3><a href="' . $link . '">' . esc_html( $role ) . '</a></h3><p class="org">' . esc_html( implode( ', ', array_filter( array( vegam_jobs_get( $id, 'org' ), implode( ', ', $place ) ) ) ) ) . '</p><p class="facts">' . $facts . '</p></div>' . vegam_jobs_save_btn( $id ) . '</article>';
}

function vegam_jobs_sh( $title, $url = '', $label = '' ) {
	return '<div class="sh"><h2>' . esc_html( $title ) . '</h2>' . ( $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>' : '' ) . '</div>';
}

function vegam_jobs_found( $jobs ) {
	return vegam_jobs_sh( $jobs ? __( 'Jobs that match your sheet', 'vegam-jobs' ) : __( 'No match yet', 'vegam-jobs' ), vegam_jobs_cat_url( 'job' ), __( 'All jobs', 'vegam-jobs' ) )
		. ( $jobs ? implode( '', array_map( 'vegam_jobs_row', $jobs ) ) : '<p class="empty">' . esc_html__( 'No open job fits these answers. Fill a different bubble for age or place.', 'vegam-jobs' ) . '</p>' );
}

/* ---------- Blocks ---------- */

function vegam_jobs_b_header() {
	$note = get_option( 'vegam_jobs_note', '' );
	$menu = '';
	if ( has_nav_menu( 'jobs-main' ) ) {
		$menu = wp_nav_menu( array( 'theme_location' => 'jobs-main', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>', 'depth' => 1, 'echo' => false ) );
	} else {
		$at    = get_queried_object();
		$items = array();
		foreach ( vegam_jobs_kinds() as $kind => $k ) {
			$c = get_category_by_slug( $k[0] );
			if ( $c ) {
				$items[] = array( 'job' === $kind ? __( 'Jobs', 'vegam-jobs' ) : $c->name, $c );
			}
		}
		$pvt = get_term_by( 'slug', 'private', 'vj_sector' );
		if ( $pvt ) {
			$items[] = array( $pvt->name, $pvt );
		}
		foreach ( $items as $i ) {
			$on    = $at instanceof WP_Term && $at->term_id === $i[1]->term_id;
			$menu .= '<li><a href="' . esc_url( get_term_link( $i[1] ) ) . '"' . ( $on ? ' class="on" aria-current="page"' : '' ) . '>' . esc_html( $i[0] ) . '</a></li>';
		}
		$menu = '<ul>' . $menu . '</ul>';
	}
	$saved = get_page_by_path( 'saved' );
	return ( $note ? '<p class="note">' . esc_html( $note ) . '</p>' : '' )
		. '<div class="vj-top"><div class="w"><a class="logo" href="' . esc_url( home_url( '/' ) ) . '">' . vegam_logo( '<svg width="34" height="34" viewBox="0 0 34 34" aria-hidden="true"><circle cx="17" cy="17" r="15.5" fill="#fff" stroke="#d9517c" stroke-width="3"/><path d="M7 9.500l6 0 4.500 10L22 9.500h5L20 25h-5.500z" fill="#2434a6"/></svg>', esc_html( get_bloginfo( 'name' ) ) ) . '</a>'
		. '<nav class="vj-nav" aria-label="' . esc_attr__( 'Main', 'vegam-jobs' ) . '">' . $menu . '</nav>'
		. '<button class="ib" type="button" data-vj="find" aria-label="' . esc_attr__( 'Search', 'vegam-jobs' ) . '" aria-expanded="false">' . vegam_jobs_svg( '<circle cx="10.500" cy="10.500" r="6.500"/><path d="M15.500 15.500 21 21"/>' ) . '</button>'
		. ( $saved ? '<a class="ib" href="' . esc_url( get_permalink( $saved ) ) . '" aria-label="' . esc_attr__( 'Saved jobs', 'vegam-jobs' ) . '">' . vegam_jobs_svg( '<path d="M6 3h12v18l-6-5-6 5z"/>' ) . '<b class="vj-cnt" hidden></b></a>' : '' )
		. '<button class="ib burger" type="button" data-vj="menu" aria-label="' . esc_attr__( 'Menu', 'vegam-jobs' ) . '" aria-expanded="false">' . vegam_jobs_svg( '<path d="M4 6h16M4 12h16M4 18h16"/>' ) . '</button></div>'
		. '<div class="vj-find"><form class="w" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><input name="s" type="search" value="' . esc_attr( get_search_query( false ) ) . '" placeholder="' . esc_attr__( 'Job, organisation or exam', 'vegam-jobs' ) . '" aria-label="' . esc_attr__( 'Search', 'vegam-jobs' ) . '"><button class="btn">' . esc_html__( 'Search', 'vegam-jobs' ) . '</button></form></div></div>';
}

function vegam_jobs_b_footer() {
	$li = function ( $title, $links ) {
		$out = '';
		foreach ( $links as $l ) {
			$out .= '<a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a>';
		}
		return '<div><h2>' . esc_html( $title ) . '</h2>' . $out . '</div>';
	};
	$browse = array();
	foreach ( vegam_jobs_kinds() as $kind => $k ) {
		if ( 'tip' !== $kind ) {
			$browse[] = array( $k[1], vegam_jobs_cat_url( $kind ) );
		}
	}
	$study = array();
	foreach ( vegam_jobs_terms( 'vj_study' ) as $t ) {
		if ( ! in_array( $t->slug, array( 'iti', 'diploma' ), true ) ) {
			$study[] = array( $t->name, get_term_link( $t ) );
		}
	}
	$pages = array();
	foreach ( array( 'about', 'contact', 'disclaimer', 'privacy' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$pages[] = array( $p->post_title, get_permalink( $p ) );
		}
	}
	return '<div class="w g"><div><a class="logo" href="' . esc_url( home_url( '/' ) ) . '">' . vegam_logo( '', esc_html( get_bloginfo( 'name' ) ) ) . '</a><p class="tl">' . esc_html( get_bloginfo( 'description' ) ) . '</p></div>'
		. $li( __( 'Browse', 'vegam-jobs' ), $browse ) . $li( __( 'By study', 'vegam-jobs' ), $study ) . $li( __( 'Site', 'vegam-jobs' ), $pages )
		. '</div><div class="end">© ' . esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '. ' . esc_html__( 'Built with the Vegam theme.', 'vegam-jobs' ) . '</div>';
}

function vegam_jobs_b_sheet( $a ) {
	$f    = vegam_jobs_answers( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only filter.
	$jobs = vegam_jobs_match( $f );
	$open = vegam_jobs_open();
	$sum  = 0;
	$week = 0;
	foreach ( $open as $p ) {
		$sum += (int) vegam_jobs_get( $p->ID, 'total' );
		$d    = vegam_jobs_days( vegam_jobs_get( $p->ID, 'end' ) );
		$week += null !== $d && $d < 8 ? 1 : 0;
	}
	$set = function ( $name, $title, $opts ) use ( $f ) {
		$out = '';
		$i   = 0;
		foreach ( $opts as $k => $label ) {
			$out .= '<label><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $k ) . '" data-l="' . chr( 65 + $i++ ) . '"' . checked( $f[ $name ], $k, false ) . '>' . esc_html( $label ) . '</label>';
		}
		return '<fieldset><legend>' . esc_html( $title ) . '</legend><div class="bs">' . $out . '</div></fieldset>';
	};
	$places = array( 'all' => __( 'Anywhere', 'vegam-jobs' ) );
	foreach ( vegam_jobs_terms( 'vj_place' ) as $t ) {
		if ( 'all-india' !== $t->slug ) {
			$places[ $t->slug ] = $t->name;
		}
	}
	$pen = '<svg class="pen" viewBox="0 0 96 236" aria-hidden="true"><g transform="rotate(24 48 118)"><rect x="36" y="14" width="24" height="150" rx="5" fill="#ffe04a"/><rect x="36" y="14" width="8" height="150" rx="4" fill="#fff2a6"/><rect x="34" y="6" width="28" height="70" rx="6" fill="#171a33"/><rect x="58" y="12" width="7" height="54" rx="3" fill="#6a72a8"/><path d="M36 164h24l-8 34h-8z" fill="#c9cde6"/><path d="m44 198 4 14 4-14z" fill="#171a33"/></g></svg>';
	return '<section class="hero"><div class="w"><div><h1>' . esc_html( $a['title'] ) . '</h1><p class="in">' . esc_html( $a['text'] ) . '</p><a class="btn y" href="' . esc_url( vegam_jobs_cat_url( 'job' ) ) . '">' . esc_html__( 'See all open jobs', 'vegam-jobs' ) . '</a><div class="now"><p><b>' . vegam_jobs_num( $sum ) . '</b>' . esc_html__( 'vacancies open', 'vegam-jobs' ) . '</p><p><b>' . (int) $week . '</b>' . esc_html__( 'close this week', 'vegam-jobs' ) . '</p></div></div>'
		. '<form class="omr" id="omr" method="get" action="' . esc_url( home_url( '/' ) ) . '#found">' . $pen . '<h2>' . esc_html__( 'Answer sheet', 'vegam-jobs' ) . '</h2>'
		. $set( 'study', __( '1. What have you studied?', 'vegam-jobs' ), wp_list_pluck( vegam_jobs_terms( 'vj_study' ), 'name', 'slug' ) )
		. $set( 'age', __( '2. How old are you?', 'vegam-jobs' ), wp_list_pluck( vegam_jobs_ages(), 0 ) )
		. $set( 'place', __( '3. Where do you want to work?', 'vegam-jobs' ), $places )
		. '<div class="res"><span id="mc" role="status">' . esc_html( vegam_jobs_count_text( count( $jobs ) ) ) . '</span><button class="btn">' . esc_html__( 'Show them', 'vegam-jobs' ) . '</button></div></form></div></section>'
		. '<div class="w band two"><section id="found">' . vegam_jobs_found( $jobs ) . '</section>' . vegam_jobs_b_side() . '</div>';
}

function vegam_jobs_b_side() {
	$out = '';
	foreach ( vegam_jobs_open( 4 ) as $p ) {
		$d = vegam_jobs_days( vegam_jobs_get( $p->ID, 'end' ) );
		if ( null !== $d ) {
			$out .= '<a href="' . esc_url( get_permalink( $p ) ) . '"><b>' . (int) $d . '<small>' . esc_html( _n( 'day left', 'days left', $d, 'vegam-jobs' ) ) . '</small></b><span>' . esc_html( vegam_jobs_get( $p->ID, 'role' ) ) . '<small class="org">' . esc_html( vegam_jobs_get( $p->ID, 'org' ) ) . '</small></span></a>';
		}
	}
	return '<aside class="vj-side">' . ( $out ? '<section class="soon"><h2>' . esc_html__( 'Closing soon', 'vegam-jobs' ) . '</h2>' . $out . '</section>' : '' ) . '<div class="ad">' . esc_html__( 'Advertisement', 'vegam-jobs' ) . '</div></aside>';
}

function vegam_jobs_b_boards() {
	$out = '';
	$all = array(
		'admit'    => __( 'All admit cards', 'vegam-jobs' ),
		'result'   => __( 'All results', 'vegam-jobs' ),
		'syllabus' => __( 'All syllabus', 'vegam-jobs' ),
	);
	$k   = vegam_jobs_kinds();
	foreach ( $all as $kind => $label ) {
		$li = '';
		foreach ( vegam_jobs_of( $kind, 4 ) as $p ) {
			$name = trim( vegam_jobs_get( $p->ID, 'org' ) . ' ' . vegam_jobs_get( $p->ID, 'role' ) );
			$exam = 'admit' === $kind ? vegam_jobs_get( $p->ID, 'exam' ) : '';
			/* translators: %s: date */
			$when = $exam ? sprintf( __( 'Exam on %s', 'vegam-jobs' ), vegam_jobs_date( $exam ) ) : sprintf( __( 'Posted %s', 'vegam-jobs' ), get_the_date( 'j M Y', $p ) );
			$li  .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $name ? $name : get_the_title( $p ) ) . '<small>' . esc_html( $when ) . '</small></a></li>';
		}
		$out .= '<section class="brd"><h2>' . esc_html( $k[ $kind ][1] ) . '</h2><ul>' . $li . '</ul><a href="' . esc_url( vegam_jobs_cat_url( $kind ) ) . '">' . esc_html( $label ) . '</a></section>';
	}
	return '<div class="pinkb"><div class="w band brds">' . $out . '</div></div>';
}

function vegam_jobs_b_sectors() {
	$sum = array();
	foreach ( vegam_jobs_open() as $p ) {
		foreach ( (array) get_the_terms( $p, 'vj_sector' ) as $t ) {
			if ( $t instanceof WP_Term ) {
				$sum[ $t->term_id ] = ( isset( $sum[ $t->term_id ] ) ? $sum[ $t->term_id ] : 0 ) + (int) vegam_jobs_get( $p->ID, 'total' );
			}
		}
	}
	$out = '';
	foreach ( vegam_jobs_terms( 'vj_sector' ) as $t ) {
		/* translators: %s: number of vacancies */
		$out .= '<a href="' . esc_url( get_term_link( $t ) ) . '">' . vegam_jobs_icon( $t->slug ) . '<span>' . esc_html( $t->name ) . '<small>' . esc_html( sprintf( __( '%s vacancies', 'vegam-jobs' ), vegam_jobs_num( isset( $sum[ $t->term_id ] ) ? $sum[ $t->term_id ] : 0 ) ) ) . '</small></span></a>';
	}
	return '<section class="w band">' . vegam_jobs_sh( __( 'Browse by sector', 'vegam-jobs' ) ) . '<div class="secs">' . $out . '</div></section>';
}

function vegam_jobs_tip( $p ) {
	return '<article class="tip"><a class="pic" href="' . esc_url( get_permalink( $p ) ) . '" aria-label="' . esc_attr( get_the_title( $p ) ) . '">' . get_the_post_thumbnail( $p, 'large', array( 'alt' => '' ) ) . '</a><h3><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3><p class="dt">' . esc_html( get_the_date( 'j M Y', $p ) ) . '</p></article>';
}

function vegam_jobs_b_tips() {
	$tips = vegam_jobs_of( 'tip', 4 );
	return $tips ? '<section class="w band last">' . vegam_jobs_sh( __( 'Prepare well', 'vegam-jobs' ), vegam_jobs_cat_url( 'tip' ), __( 'All tips', 'vegam-jobs' ) ) . '<div class="tips">' . implode( '', array_map( 'vegam_jobs_tip', $tips ) ) . '</div></section>' : '';
}

function vegam_jobs_b_join( $a ) {
	$wa = get_option( 'vegam_jobs_whatsapp' );
	$tg = get_option( 'vegam_jobs_telegram' );
	return '<section class="joinb"><div class="w"><div><h2>' . esc_html( $a['title'] ) . '</h2><p>' . esc_html( $a['text'] ) . '</p></div><div><a class="btn g" href="' . esc_url( $wa ? $wa : 'https://www.whatsapp.com/' ) . '">' . esc_html__( 'Join on WhatsApp', 'vegam-jobs' ) . '</a><a class="btn" href="' . esc_url( $tg ? $tg : 'https://telegram.org/' ) . '">' . esc_html__( 'Join on Telegram', 'vegam-jobs' ) . '</a></div></div></section>';
}

/** Pink page heading with the path. */
function vegam_jobs_b_head() {
	$crumb = array();
	$obj   = get_queried_object();
	$k     = vegam_jobs_kinds();
	if ( is_singular( 'post' ) ) {
		$id      = get_queried_object_id();
		$kind    = vegam_jobs_kind( $id );
		$sector  = vegam_jobs_first_term( $id, 'vj_sector' );
		$title   = get_the_title( $id );
		$crumb[] = array( 'job' === $kind ? __( 'Jobs', 'vegam-jobs' ) : $k[ $kind ][1], vegam_jobs_cat_url( $kind ) );
		if ( $sector ) {
			$crumb[] = array( $sector->name, get_term_link( $sector ) );
		}
	} elseif ( is_404() ) {
		$title = __( 'Page not found', 'vegam-jobs' );
	} elseif ( is_search() ) {
		$s = get_search_query( false );
		/* translators: %s: search words */
		$title = $s ? sprintf( __( 'Results for “%s”', 'vegam-jobs' ), $s ) : __( 'Search', 'vegam-jobs' );
	} elseif ( is_tax( 'vj_study' ) || is_tax( 'vj_place' ) ) {
		/* translators: %s: study or place */
		$title   = sprintf( __( '%s jobs', 'vegam-jobs' ), $obj->name );
		$crumb[] = array( __( 'Jobs', 'vegam-jobs' ), vegam_jobs_cat_url( 'job' ) );
	} elseif ( is_category( 'syllabus' ) ) {
		$title = __( 'Syllabus and exam pattern', 'vegam-jobs' );
	} elseif ( is_category( 'tips' ) ) {
		$title = __( 'Tips and preparation', 'vegam-jobs' );
	} elseif ( is_archive() ) {
		$title = $obj instanceof WP_Term ? $obj->name : wp_strip_all_tags( get_the_archive_title() );
	} elseif ( is_singular() ) {
		$title = get_the_title( get_queried_object_id() );
	} else {
		$title = __( 'Latest posts', 'vegam-jobs' );
	}
	$path = '';
	foreach ( $crumb as $c ) {
		$path .= ' / <a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a>';
	}
	return '<div class="pagehd"><div class="w"><p class="crumb"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'vegam-jobs' ) . '</a>' . $path . '</p><h1>' . esc_html( $title ) . '</h1></div></div>';
}

/** Archive and search lists. */
function vegam_jobs_b_list() {
	global $wp_query;
	$out = '';
	if ( is_category( 'jobs' ) || is_tax( 'vj_study' ) ) {
		$out .= '<nav class="chips" aria-label="' . esc_attr__( 'Filter by study', 'vegam-jobs' ) . '"><a href="' . esc_url( vegam_jobs_cat_url( 'job' ) ) . '"' . ( is_category() ? ' class="on"' : '' ) . '>' . esc_html__( 'All jobs', 'vegam-jobs' ) . '</a>';
		foreach ( vegam_jobs_terms( 'vj_study' ) as $t ) {
			$out .= '<a href="' . esc_url( get_term_link( $t ) ) . '"' . ( is_tax( 'vj_study', $t->term_id ) ? ' class="on"' : '' ) . '>' . esc_html( $t->name ) . '</a>';
		}
		$out .= '</nav>';
	}
	if ( is_404() ) {
		return '<p class="gap">' . esc_html__( 'This page is not on the list. These jobs are open now.', 'vegam-jobs' ) . '</p>' . implode( '', array_map( 'vegam_jobs_row', vegam_jobs_open( 4 ) ) );
	}
	if ( ! $wp_query->posts ) {
		return $out . '<p class="empty">' . esc_html( is_search() ? __( 'Nothing found. Try one word, such as bank, constable or nurse.', 'vegam-jobs' ) : __( 'Nothing here yet. Please look again soon.', 'vegam-jobs' ) ) . '</p>';
	}
	$out .= is_category( 'tips' ) ? '<div class="tips duo">' . implode( '', array_map( 'vegam_jobs_tip', $wp_query->posts ) ) . '</div>' : implode( '', array_map( 'vegam_jobs_row', $wp_query->posts ) );
	$nums = paginate_links( array( 'prev_next' => false ) );
	return $out . ( $nums ? '<nav class="pg" aria-label="' . esc_attr__( 'Pages', 'vegam-jobs' ) . '">' . $nums . '</nav>' : '' );
}

function vegam_jobs_b_saved() {
	return '<div data-saved><p class="empty">' . esc_html__( 'No saved jobs. Press the bookmark beside a job and it will wait here on this device.', 'vegam-jobs' ) . '</p></div><a class="btn" href="' . esc_url( vegam_jobs_cat_url( 'job' ) ) . '">' . esc_html__( 'See open jobs', 'vegam-jobs' ) . '</a>';
}

/* ---------- One post ---------- */

/** Button that opens a link, or says the link is missing. */
function vegam_jobs_go( $url, $label, $class = '' ) {
	$c = trim( 'btn ' . $class );
	return $url ? '<a class="' . esc_attr( $c ) . '" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>' : '<button type="button" class="' . esc_attr( $c ) . '" data-soon>' . esc_html( $label ) . '</button>';
}

function vegam_jobs_key( $cells ) {
	$out = '';
	foreach ( $cells as $c ) {
		$out .= '<div>' . esc_html( $c[0] ) . '<b>' . ( empty( $c[2] ) ? esc_html( $c[1] ) : '<span class="mark">' . esc_html( $c[1] ) . '</span>' ) . '</b></div>';
	}
	return '<div class="key">' . $out . '</div>';
}

function vegam_jobs_table( $head, $rows, $foot = array() ) {
	$tr = function ( $r, $tag ) {
		return '<tr>' . implode( '', array_map( function ( $c ) use ( $tag ) {
			return "<$tag>" . ( is_array( $c ) ? $c[0] : esc_html( $c ) ) . "</$tag>"; // Arrays hold ready, escaped HTML.
		}, $r ) ) . '</tr>';
	};
	$out = '<table><thead>' . $tr( $head, 'th' ) . '</thead><tbody>';
	foreach ( $rows as $r ) {
		$out .= $tr( $r, 'td' );
	}
	return $out . '</tbody>' . ( $foot ? '<tfoot>' . $tr( $foot, 'td' ) . '</tfoot>' : '' ) . '</table>';
}

function vegam_jobs_ol( $items ) {
	$out = '';
	foreach ( $items as $i ) {
		$out .= '<li>' . esc_html( is_array( $i ) ? implode( ' | ', $i ) : $i ) . '</li>';
	}
	return '<ol>' . $out . '</ol>';
}

function vegam_jobs_h2( $t ) {
	return '<h2>' . esc_html( $t ) . '</h2>';
}

function vegam_jobs_b_post() {
	$id = is_singular( 'post' ) ? get_queried_object_id() : 0;
	if ( ! $id ) {
		return '';
	}
	$kind = vegam_jobs_kind( $id );
	$body = '<div class="entry-content">' . apply_filters( 'the_content', get_post_field( 'post_content', $id ) ) . '</div>'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	return call_user_func( 'vegam_jobs_post_' . $kind, $id, $body ) . vegam_jobs_tail( $id, $kind );
}

function vegam_jobs_post_job( $id, $body ) {
	$g     = function ( $k ) use ( $id ) {
		return vegam_jobs_get( $id, $k );
	};
	$end   = $g( 'end' );
	$total = (int) $g( 'total' );
	$study = vegam_jobs_names( $id, 'vj_study' );
	$cells = array();
	if ( $total ) {
		$cells[] = array( __( 'Vacancies', 'vegam-jobs' ), vegam_jobs_num( $total ) );
	}
	if ( $study ) {
		$cells[] = array( __( 'Study', 'vegam-jobs' ), implode( __( ' or ', 'vegam-jobs' ), $study ) );
	}
	if ( $g( 'age_max' ) ) {
		/* translators: 1: lowest age, 2: highest age */
		$cells[] = array( __( 'Age', 'vegam-jobs' ), sprintf( __( '%1$s to %2$s', 'vegam-jobs' ), $g( 'age_min' ) ? $g( 'age_min' ) : 18, $g( 'age_max' ) ) );
	}
	if ( $end ) {
		$cells[] = array( __( 'Last date', 'vegam-jobs' ), vegam_jobs_date( $end ), true );
	}
	$out = ( $cells ? vegam_jobs_key( $cells ) : '' ) . '<div class="act">' . vegam_jobs_go( $g( 'apply_url' ), __( 'Apply online', 'vegam-jobs' ) ) . vegam_jobs_go( $g( 'notice_url' ), __( 'Read the notice (PDF)', 'vegam-jobs' ), 'o' ) . vegam_jobs_save_btn( $id ) . '</div>' . $body;

	$line = '';
	foreach ( array( 'notice' => __( 'Notice', 'vegam-jobs' ), 'start' => __( 'Apply from', 'vegam-jobs' ), 'end' => __( 'Last date', 'vegam-jobs' ), 'exam' => __( 'Exam (expected)', 'vegam-jobs' ) ) as $k => $label ) {
		if ( $g( $k ) ) {
			$line .= '<li class="' . ( vegam_jobs_days( $g( $k ) ) <= 0 ? 'd' : '' ) . '"><b>' . esc_html( vegam_jobs_date( $g( $k ) ) ) . '</b>' . esc_html( $label ) . '</li>';
		}
	}
	$out .= $line ? vegam_jobs_h2( __( 'Important dates', 'vegam-jobs' ) ) . '<ul class="line">' . $line . '</ul>' : '';

	$rows = array();
	foreach ( vegam_jobs_lines( $g( 'vacancies' ) ) as $r ) {
		$rows[] = array( $r[0], isset( $r[1] ) ? vegam_jobs_num( preg_replace( '/\D/', '', $r[1] ) ) : '' );
	}
	$out .= $rows ? vegam_jobs_h2( __( 'Vacancies', 'vegam-jobs' ) ) . vegam_jobs_table( array( __( 'Post', 'vegam-jobs' ), __( 'Vacancies', 'vegam-jobs' ) ), $rows, array( __( 'Total', 'vegam-jobs' ), vegam_jobs_num( $total ) ) ) : '';

	if ( $g( 'age_max' ) && $end ) {
		$opts = array( 0 => __( 'General', 'vegam-jobs' ), 3 => __( 'OBC (3 years extra)', 'vegam-jobs' ), 5 => __( 'SC or ST (5 years extra)', 'vegam-jobs' ), 10 => __( 'Person with disability (10 years extra)', 'vegam-jobs' ) );
		$o    = '';
		foreach ( $opts as $v => $l ) {
			$o .= '<option value="' . (int) $v . '">' . esc_html( $l ) . '</option>';
		}
		$out .= vegam_jobs_h2( __( 'Check your age', 'vegam-jobs' ) ) . '<div class="age" data-end="' . esc_attr( $end ) . '" data-on="' . esc_attr( vegam_jobs_date( $end ) ) . '" data-lo="' . (int) $g( 'age_min' ) . '" data-hi="' . (int) $g( 'age_max' ) . '"><form><label>' . esc_html__( 'Date of birth', 'vegam-jobs' ) . '<input type="date" value="2003-06-15"></label><label>' . esc_html__( 'Category', 'vegam-jobs' ) . '<select>' . $o . '</select></label></form><p role="status"></p></div>';
	}
	$out .= '<div class="ad">' . esc_html__( 'Advertisement', 'vegam-jobs' ) . '</div>' . vegam_jobs_h2( __( 'Fee', 'vegam-jobs' ) );
	if ( (int) $g( 'fee' ) ) {
		$r = array( array( __( 'General and OBC', 'vegam-jobs' ), '₹' . vegam_jobs_num( $g( 'fee' ) ) ) );
		if ( '' !== $g( 'fee_other' ) ) {
			$r[] = array( __( 'SC, ST and persons with disability', 'vegam-jobs' ), (int) $g( 'fee_other' ) ? '₹' . vegam_jobs_num( $g( 'fee_other' ) ) : __( 'No fee', 'vegam-jobs' ) );
		}
		$out .= vegam_jobs_table( array( __( 'Category', 'vegam-jobs' ), __( 'Fee', 'vegam-jobs' ) ), $r );
	} else {
		$out .= '<p>' . esc_html__( 'There is no application fee.', 'vegam-jobs' ) . '</p>';
	}
	$sel   = vegam_jobs_lines( $g( 'selection' ) );
	$out  .= $sel ? vegam_jobs_h2( __( 'How people are selected', 'vegam-jobs' ) ) . vegam_jobs_ol( $sel ) : '';
	$steps = vegam_jobs_lines( $g( 'steps' ) );
	if ( ! $steps ) {
		$steps = array_filter( array( __( 'Read the full notice and check your study and age.', 'vegam-jobs' ), __( 'Register with your own mobile number and email.', 'vegam-jobs' ), __( 'Fill in the form, then upload your photo and signature.', 'vegam-jobs' ), (int) $g( 'fee' ) ? __( 'Pay the fee online and save the receipt.', 'vegam-jobs' ) : '', __( 'Download the filled form and keep a copy.', 'vegam-jobs' ) ) );
	}
	$out .= vegam_jobs_h2( __( 'How to apply', 'vegam-jobs' ) ) . vegam_jobs_ol( $steps ) . vegam_jobs_h2( __( 'Important links', 'vegam-jobs' ) ) . '<ul class="links">';
	foreach ( array( 'apply_url' => __( 'Apply online', 'vegam-jobs' ), 'notice_url' => __( 'Official notice', 'vegam-jobs' ), 'site_url' => __( 'Official website', 'vegam-jobs' ) ) as $k => $l ) {
		$out .= '<li>' . esc_html( $l ) . vegam_jobs_go( $g( $k ), __( 'Open', 'vegam-jobs' ) ) . '</li>';
	}
	return $out . '</ul>' . vegam_jobs_h2( __( 'Common questions', 'vegam-jobs' ) )
		. '<details open><summary>' . esc_html__( 'Can final-year students apply?', 'vegam-jobs' ) . '</summary><p>' . esc_html__( 'Only if the notice says so. You normally need the certificate on or before the last date.', 'vegam-jobs' ) . '</p></details><details><summary>' . esc_html__( 'Can I edit the form after I submit it?', 'vegam-jobs' ) . '</summary><p>' . esc_html__( 'Some boards open a short edit window after the last date. Check the notice before you pay.', 'vegam-jobs' ) . '</p></details>';
}

function vegam_jobs_post_admit( $id, $body ) {
	$exam  = vegam_jobs_get( $id, 'exam' );
	$steps = vegam_jobs_lines( vegam_jobs_get( $id, 'steps' ) );
	$cells = array( array( __( 'Status', 'vegam-jobs' ), __( 'Out now', 'vegam-jobs' ) ), array( __( 'You need', 'vegam-jobs' ), __( 'Form number', 'vegam-jobs' ) ), array( __( 'Also keep', 'vegam-jobs' ), __( 'Photo ID', 'vegam-jobs' ) ) );
	if ( $exam ) {
		array_unshift( $cells, array( __( 'Exam date', 'vegam-jobs' ), vegam_jobs_date( $exam ), true ) );
	}
	return vegam_jobs_key( $cells ) . '<div class="act">' . vegam_jobs_go( vegam_jobs_get( $id, 'apply_url' ), __( 'Download admit card', 'vegam-jobs' ) ) . '</div>' . $body
		. vegam_jobs_h2( __( 'How to download', 'vegam-jobs' ) ) . vegam_jobs_ol( $steps ? $steps : array( __( 'Open the admit card page.', 'vegam-jobs' ), __( 'Enter your registration number and date of birth.', 'vegam-jobs' ), __( 'Check your name, photo and exam centre.', 'vegam-jobs' ), __( 'Print two copies on plain A4 paper.', 'vegam-jobs' ) ) )
		. vegam_jobs_h2( __( 'What to carry', 'vegam-jobs' ) ) . str_replace( array( '<ol>', '</ol>' ), array( '<ul class="ul">', '</ul>' ), vegam_jobs_ol( array( __( 'Printed admit card', 'vegam-jobs' ), __( 'Original photo ID and one copy', 'vegam-jobs' ), __( 'Two passport-size photos', 'vegam-jobs' ), __( 'A blue or black ballpoint pen', 'vegam-jobs' ) ) ) );
}

function vegam_jobs_post_result( $id, $body ) {
	$rows = array();
	foreach ( vegam_jobs_lines( vegam_jobs_get( $id, 'cutoff' ) ) as $r ) {
		$m      = isset( $r[1] ) ? (float) $r[1] : 0;
		$rows[] = array( $r[0], array( '<span class="cut"><b>' . esc_html( $m ) . '</b><span><i style="width:' . esc_attr( min( 100, max( 0, $m ) ) ) . '%"></i></span></span>' ) );
	}
	$steps = vegam_jobs_lines( vegam_jobs_get( $id, 'steps' ) );
	return '<div class="act">' . vegam_jobs_go( vegam_jobs_get( $id, 'apply_url' ), __( 'See the result', 'vegam-jobs' ) ) . vegam_jobs_go( vegam_jobs_get( $id, 'notice_url' ), __( 'Merit list (PDF)', 'vegam-jobs' ), 'o' ) . '</div>' . $body
		. ( $rows ? vegam_jobs_h2( __( 'Cut-off marks out of 100', 'vegam-jobs' ) ) . vegam_jobs_table( array( __( 'Category', 'vegam-jobs' ), __( 'Cut-off', 'vegam-jobs' ) ), $rows ) : '' )
		. vegam_jobs_h2( __( 'What happens next', 'vegam-jobs' ) ) . vegam_jobs_ol( $steps ? $steps : array( __( 'Download your score card.', 'vegam-jobs' ), __( 'Keep your certificates ready for checking.', 'vegam-jobs' ), __( 'Watch for the date and place in your email.', 'vegam-jobs' ) ) );
}

function vegam_jobs_post_syllabus( $id, $body ) {
	$q    = 0;
	$m    = 0;
	$rows = array();
	$top  = '';
	foreach ( vegam_jobs_lines( vegam_jobs_get( $id, 'subjects' ) ) as $r ) {
		$r     += array( '', 0, 0, '' );
		$q     += (int) $r[1];
		$m     += (int) $r[2];
		$rows[] = array( $r[0], $r[1], $r[2] );
		$top   .= $r[3] ? '<li><b>' . esc_html( $r[0] ) . ':</b> ' . esc_html( $r[3] ) . '</li>' : '';
	}
	$min   = (int) vegam_jobs_get( $id, 'minutes' );
	$cells = array( array( __( 'Questions', 'vegam-jobs' ), $q ), array( __( 'Marks', 'vegam-jobs' ), $m ) );
	if ( $min && $q ) {
		/* translators: %s: number */
		$cells[] = array( __( 'Time', 'vegam-jobs' ), sprintf( __( '%s minutes', 'vegam-jobs' ), $min ) );
		/* translators: %s: number */
		$cells[] = array( __( 'Per question', 'vegam-jobs' ), sprintf( __( '%s seconds', 'vegam-jobs' ), round( $min * 60 / $q ) ) );
	}
	return ( $q ? vegam_jobs_key( $cells ) : '' ) . '<div class="act">' . vegam_jobs_go( vegam_jobs_get( $id, 'apply_url' ), __( 'Download syllabus (PDF)', 'vegam-jobs' ) ) . '</div>' . $body
		. ( $rows ? vegam_jobs_h2( __( 'Exam pattern', 'vegam-jobs' ) ) . vegam_jobs_table( array( __( 'Subject', 'vegam-jobs' ), __( 'Questions', 'vegam-jobs' ), __( 'Marks', 'vegam-jobs' ) ), $rows, array( __( 'Total', 'vegam-jobs' ), $q, $m ) ) : '' )
		. ( $top ? vegam_jobs_h2( __( 'Topics to study', 'vegam-jobs' ) ) . '<ul class="ul">' . $top . '</ul>' : '' );
}

function vegam_jobs_post_tip( $id, $body ) {
	$img = get_the_post_thumbnail( $id, 'full', array( 'alt' => '' ) );
	return ( $img ? '<div class="pic wide">' . $img . '</div>' : '' ) . ( has_excerpt( $id ) ? '<p class="intro">' . esc_html( get_the_excerpt( $id ) ) . '</p>' : '' ) . $body;
}

/** Share buttons and other posts. */
function vegam_jobs_tail( $id, $kind ) {
	$t      = rawurlencode( html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) );
	$u      = rawurlencode( get_permalink( $id ) );
	$sector = vegam_jobs_first_term( $id, 'vj_sector' );
	$more   = array();
	if ( 'tip' === $kind ) {
		$more = vegam_jobs_of( 'tip', 3, array( 'exclude' => array( $id ) ) );
	} elseif ( $sector ) {
		$more = get_posts( array( 'numberposts' => 12, 'exclude' => array( $id ), 'tax_query' => array( array( 'taxonomy' => 'vj_sector', 'terms' => $sector->term_id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$rank = array_flip( array_keys( vegam_jobs_kinds() ) );
		usort(
			$more,
			function ( $a, $b ) use ( $rank ) {
				return $rank[ vegam_jobs_kind( $a->ID ) ] - $rank[ vegam_jobs_kind( $b->ID ) ];
			}
		);
	}
	if ( count( $more ) < 3 ) {
		$more = array_merge( $more, vegam_jobs_open( 3, array( 'exclude' => array_merge( array( $id ), wp_list_pluck( $more, 'ID' ) ) ) ) );
	}
	return vegam_jobs_h2( __( 'Share', 'vegam-jobs' ) ) . '<div class="act"><a class="btn g" target="_blank" rel="noopener" href="https://wa.me/?text=' . $t . '%20' . $u . '">WhatsApp</a><a class="btn" target="_blank" rel="noopener" href="https://t.me/share/url?url=' . $u . '&amp;text=' . $t . '">Telegram</a><button class="btn o" type="button" data-copy>' . esc_html__( 'Copy link', 'vegam-jobs' ) . '</button></div>'
		. vegam_jobs_h2( 'tip' === $kind ? __( 'More tips', 'vegam-jobs' ) : __( 'You may also like', 'vegam-jobs' ) ) . implode( '', array_map( 'vegam_jobs_row', array_slice( $more, 0, 3 ) ) );
}

add_filter(
	'comment_form_defaults',
	function ( $d ) {
		$d['title_reply']          = __( 'Ask a question', 'vegam-jobs' );
		$d['label_submit']         = __( 'Post question', 'vegam-jobs' );
		$d['comment_notes_before'] = '';
		$d['comment_field']        = str_replace( _x( 'Comment', 'noun' ), __( 'Question', 'vegam-jobs' ), $d['comment_field'] );
		unset( $d['fields']['url'], $d['fields']['cookies'] );
		return $d;
	}
);

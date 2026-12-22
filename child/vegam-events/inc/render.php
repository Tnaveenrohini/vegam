<?php
/**
 * What each part of the site looks like. Every function returns escaped HTML.
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** A bundled SVG file: our own, fixed markup. */
function vegam_events_file( $path ) {
	static $seen = array();
	if ( ! isset( $seen[ $path ] ) ) {
		$file          = get_stylesheet_directory() . '/assets/' . $path . '.svg';
		$seen[ $path ] = is_readable( $file ) ? trim( file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $seen[ $path ];
}

/** A drawing. Colours are CSS variables, so the page script can change them. */
function vegam_events_draw( $scene, $wall, $cloth, $flowers ) {
	$c = vegam_events_choices( 'cloth' );
	$f = vegam_events_choices( 'flowers' );
	$c = isset( $c[ $cloth ] ) ? $c[ $cloth ] : reset( $c );
	$f = isset( $f[ $flowers ] ) ? $f[ $flowers ] : reset( $f );
	return '<svg class="art no-board" viewBox="0 0 600 480" preserveAspectRatio="xMidYMid slice" aria-hidden="true" style="--wall:' . esc_attr( $wall ? $wall : '#ffdf8e' ) . ';--cloth:' . esc_attr( $c[1] ) . ';--fa:' . esc_attr( $f[1] ) . ';--fb:' . esc_attr( $f[2] ) . '">'
		. str_replace( '{board}', esc_html( vegam_events_opt( 'board' ) ), vegam_events_file( 'scenes/' . $scene ) ) . '</svg>';
}

/** Picture of a design or tip: its drawing, or else its photo. */
function vegam_events_pic( $id, $wall = '', $eager = false ) {
	$scene = vegam_events_get( $id, 'scene' );
	if ( ! $scene && has_post_thumbnail( $id ) ) {
		return get_the_post_thumbnail( $id, 'large', array( 'class' => 'art', 'alt' => '' ) + ( $eager ? array( 'loading' => 'eager' ) : array() ) );
	}
	$scenes = vegam_events_scenes();
	return vegam_events_draw( isset( $scenes[ $scene ] ) ? $scene : 'gate', $wall ? $wall : vegam_events_get( $id, 'wall' ), vegam_events_get( $id, 'cloth' ), vegam_events_get( $id, 'flowers' ) );
}

function vegam_events_card( $p ) {
	$u = esc_url( get_permalink( $p ) );
	$n = (int) vegam_events_get( $p->ID, 'price' );
	return '<article class="card"><a class="p" href="' . $u . '" tabindex="-1" aria-hidden="true">' . vegam_events_pic( $p->ID ) . '</a><h3><a href="' . $u . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>'
		. ( $n ? '<p class="rs"><small>' . esc_html__( 'from', 'vegam-events' ) . '</small> ' . esc_html( vegam_events_rs( $n ) ) . '</p>' : '' ) . '</article>';
}

function vegam_events_cards( $posts ) {
	return '<div class="cards">' . implode( '', array_map( 'vegam_events_card', $posts ) ) . '</div>';
}

function vegam_events_tip_card( $p ) {
	$u = esc_url( get_permalink( $p ) );
	return '<article class="tip"><a class="p" href="' . $u . '" tabindex="-1" aria-hidden="true">' . vegam_events_pic( $p->ID ) . '</a><div><h3><a href="' . $u . '">' . esc_html( get_the_title( $p ) ) . '</a></h3><p>' . esc_html( wp_trim_words( get_the_excerpt( $p ), 24 ) ) . '</p></div></article>';
}

function vegam_events_hd( $title, $url = '', $label = '' ) {
	return '<div class="hd"><h2>' . esc_html( $title ) . '</h2>' . ( $url && $label ? '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>' : '' ) . '</div>';
}

function vegam_events_center( $title, $text = '' ) {
	return '<div class="cen"><h2>' . esc_html( $title ) . '</h2>' . ( $text ? '<p>' . esc_html( $text ) . '</p>' : '' ) . vegam_events_file( 'ui/line' ) . '</div>';
}

/** Row of temple-arch pictures, one per function that has a design. */
function vegam_events_arches() {
	$out = '';
	foreach ( vegam_events_functions() as $t ) {
		$p = vegam_events_in( $t->slug, 1 );
		if ( $p ) {
			$out .= '<a href="' . esc_url( get_term_link( $t ) ) . '"><span>' . vegam_events_pic( $p[0]->ID ) . '</span>' . esc_html( $t->name ) . '<small>' . esc_html( get_term_meta( $t->term_id, 've_name2', true ) ) . '</small></a>';
		}
	}
	return '<div class="arc">' . $out . '</div>';
}

function vegam_events_section( $inner, $soft ) {
	return $soft ? '<section class="soft"><div class="w sec">' . $inner . '</div></section>' : '<section class="w sec">' . $inner . '</section>';
}

function vegam_events_svg( $path ) {
	return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>';
}

/* ---------- Header and footer ---------- */

function vegam_events_logo() {
	return '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '">' . vegam_logo( vegam_events_file( 'ui/logo' ), '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span>' ) . '</a>';
}

/** One menu link, or nothing if the page is missing. */
function vegam_events_item_link( $url, $label, $on ) {
	return $url ? '<li><a href="' . esc_url( $url ) . '"' . ( $on ? ' class="on" aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a></li>' : '';
}

function vegam_events_b_header() {
	$note = vegam_events_opt( 'note' );
	if ( has_nav_menu( 'events-main' ) ) {
		$menu = wp_nav_menu( array( 'theme_location' => 'events-main', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>', 'depth' => 1, 'echo' => false ) );
	} else {
		$menu = vegam_events_item_link( get_post_type_archive_link( 've_design' ), __( 'Designs', 'vegam-events' ), is_post_type_archive( 've_design' ) );
		foreach ( array( 'mandapam' => '', 'stage' => __( 'Reception', 'vegam-events' ), 'haldi' => '', 'seemantham' => '', 'home' => '' ) as $slug => $label ) {
			$t     = get_term_by( 'slug', $slug, 've_function' );
			$menu .= $t ? vegam_events_item_link( get_term_link( $t ), $label && 'Reception stage' === $t->name ? $label : $t->name, is_tax( 've_function', $slug ) ) : '';
		}
		$menu .= vegam_events_item_link( vegam_events_page_url( 'how' ), __( 'How it works', 'vegam-events' ), is_page( 'how' ) );
		$menu .= vegam_events_item_link( vegam_events_page_url( 'contact' ), __( 'Contact', 'vegam-events' ), is_page( 'contact' ) );
		$menu  = '<ul>' . $menu . '</ul>';
	}
	$list = vegam_events_page_url( 'my-list' );
	return vegam_events_file( 'ui/defs' ) . ( $note ? '<p class="note">' . esc_html( $note ) . '</p>' : '' )
		. '<div class="ve-top"><div class="w">' . vegam_events_logo() . '<nav class="ve-nav" aria-label="' . esc_attr__( 'Main', 'vegam-events' ) . '">' . $menu . '</nav>'
		. '<button class="ib" type="button" data-ve="find" aria-label="' . esc_attr__( 'Search', 'vegam-events' ) . '" aria-expanded="false">' . vegam_events_svg( '<circle cx="10.500" cy="10.500" r="6.500"/><path d="M15.500 15.500 21 21"/>' ) . '</button>'
		. ( $list ? '<a class="ib" href="' . esc_url( $list ) . '" aria-label="' . esc_attr__( 'My list', 'vegam-events' ) . '">' . vegam_events_svg( '<path d="M4 8h16l-1.500 12h-13zM8 8a4 4 0 0 1 8 0"/>' ) . '<b data-count hidden></b></a>' : '' )
		. '<button class="ib burger" type="button" data-ve="menu" aria-label="' . esc_attr__( 'Menu', 'vegam-events' ) . '" aria-expanded="false">' . vegam_events_svg( '<path d="M4 7h16M4 12h16M4 17h16"/>' ) . '</button></div>'
		. '<div class="ve-find"><form class="w" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><input name="s" type="search" value="' . esc_attr( get_search_query( false ) ) . '" placeholder="' . esc_attr__( 'Mandapam, haldi, car', 'vegam-events' ) . '" aria-label="' . esc_attr__( 'Search', 'vegam-events' ) . '"><button class="btn">' . esc_html__( 'Search', 'vegam-events' ) . '</button></form></div></div>'
		. '<svg class="tor ve-hang" aria-hidden="true"><rect width="100%" height="46" fill="url(#ve-torana)"/></svg>';
}

function vegam_events_b_footer() {
	$fn = '';
	foreach ( vegam_events_functions() as $t ) {
		$fn .= '<a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
	}
	$help = '';
	foreach ( array( 'how', 'tips', 'about', 'refund', 'terms', 'privacy' ) as $slug ) {
		$u     = vegam_events_page_url( $slug );
		$help .= $u ? '<a href="' . esc_url( $u ) . '">' . esc_html( get_the_title( get_page_by_path( $slug ) ) ) . '</a>' : '';
	}
	$talk = '';
	if ( vegam_events_opt( 'phone' ) ) {
		$talk .= '<p>' . esc_html__( 'Call or WhatsApp', 'vegam-events' ) . '<br>' . esc_html( vegam_events_opt( 'phone' ) ) . '</p>';
	}
	foreach ( array( 'email', 'address' ) as $k ) {
		$talk .= vegam_events_opt( $k ) ? '<p>' . esc_html( vegam_events_opt( $k ) ) . '</p>' : '';
	}
	return '<svg class="tor" aria-hidden="true" style="position:absolute"><rect width="100%" height="46" fill="url(#ve-torana)"/></svg><div class="w g"><div>' . vegam_events_logo() . '<p class="tl">' . esc_html( get_bloginfo( 'description' ) ) . '</p></div>'
		. '<div><h2>' . esc_html__( 'Functions', 'vegam-events' ) . '</h2>' . $fn . '</div>'
		. ( $help ? '<div><h2>' . esc_html__( 'Help', 'vegam-events' ) . '</h2>' . $help . '</div>' : '' )
		. ( $talk ? '<div><h2>' . esc_html__( 'Talk to us', 'vegam-events' ) . '</h2>' . $talk . '</div>' : '' )
		. '</div><div class="end">© ' . esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '. ' . esc_html__( 'Built with the Vegam theme.', 'vegam-events' ) . '</div>'
		. '<a class="wa" href="' . esc_url( vegam_events_wa() ) . '" aria-label="' . esc_attr__( 'WhatsApp us', 'vegam-events' ) . '">' . vegam_events_svg( '<path d="M4 20l1.300-4.200A8 8 0 1 1 8.300 18.800zM9 8.500c0 4 2.500 6.500 6.500 6.500l.8-1.800-2-1-.9.9c-1.200-.5-2-1.300-2.500-2.500l.9-.9-1-2z"/>' ) . '</a>';
}

/* ---------- Choosing colours ---------- */

function vegam_events_field( $legend, $inner ) {
	return '<fieldset><legend>' . esc_html( $legend ) . '</legend><div class="sw">' . $inner . '</div></fieldset>';
}

function vegam_events_radios( $name, $what, $on ) {
	$out = '';
	foreach ( vegam_events_choices( $what ) as $k => $r ) {
		$dot = '';
		if ( 'cloth' === $what ) {
			$dot = '<i style="background:' . esc_attr( $r[1] ) . '"></i>';
		} elseif ( 'flowers' === $what ) {
			$dot = '<i style="background:radial-gradient(circle,' . esc_attr( $r[2] ) . ' 0 38%,' . esc_attr( $r[1] ) . ' 40%)"></i>';
		}
		$out .= '<label' . ( $dot ? '' : ' class="t"' ) . '><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $k ) . '"' . checked( (string) $on, (string) $k, false ) . '>' . $dot . esc_html( $r[0] ) . '</label>';
	}
	return $out;
}

function vegam_events_check( $name, $key, $label, $on = false ) {
	return '<label class="t"><input type="checkbox" name="' . esc_attr( $name ) . '" value="' . esc_attr( $key ) . '"' . checked( $on, true, false ) . '>' . esc_html( $label ) . '</label>';
}

/** Data for the page script. */
function vegam_events_build( $id ) {
	return ' data-build="' . esc_attr( wp_json_encode( vegam_events_facts( $id ) ) ) . '"';
}

/* ---------- Home ---------- */

function vegam_events_b_hero( $a ) {
	$p = get_page_by_path( sanitize_title( $a['design'] ), OBJECT, 've_design' );
	if ( ! $p || 'publish' !== $p->post_status ) {
		$all = vegam_events_designs( 1 );
		$p   = $all ? $all[0] : null;
	}
	if ( ! $p ) {
		return '';
	}
	$f    = vegam_events_facts( $p->ID );
	$bits = '';
	if ( 'mandap' === vegam_events_get( $p->ID, 'scene' ) ) {
		foreach ( vegam_events_choices( 'parts' ) as $k => $r ) {
			$bits .= vegam_events_check( 'no', $k, $r[0], true );
		}
		foreach ( vegam_events_choices( 'extras' ) as $k => $r ) {
			$bits .= $r[2] ? vegam_events_check( 'ad', $k, $r[0] ) : '';
		}
	}
	return '<section class="hero"' . vegam_events_build( $p->ID ) . '><svg class="kol" viewBox="0 0 400 400" aria-hidden="true">' . vegam_events_file( 'scenes/kolam' ) . '</svg><div class="w"><div>'
		. ( $a['small'] ? '<p class="te">' . esc_html( $a['small'] ) . '</p>' : '' ) . '<h1>' . esc_html( $a['title'] ) . '</h1><p class="in">' . esc_html( $a['text'] ) . '</p><form class="ctl">'
		. vegam_events_field( __( 'Cloth', 'vegam-events' ), vegam_events_radios( 'cl', 'cloth', $f['cl'] ) ) . vegam_events_field( __( 'Flowers', 'vegam-events' ), vegam_events_radios( 'fl', 'flowers', $f['fl'] ) )
		. ( $bits ? vegam_events_field( __( 'Add or remove', 'vegam-events' ), $bits ) : '' )
		. '</form><div class="pr"><b data-price role="status">' . esc_html( vegam_events_rs( $f['p'] ) ) . '</b><button class="btn" type="button" data-add>' . esc_html__( 'Add to my list', 'vegam-events' ) . '</button></div></div><div class="stage" data-pic>' . vegam_events_pic( $p->ID, '#ffd45e', true ) . '</div></div></section>';
}

function vegam_events_b_functions( $a ) {
	return vegam_events_section( vegam_events_center( $a['title'], $a['text'] ) . vegam_events_arches(), false );
}

function vegam_events_b_row( $a ) {
	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', $a['designs'] ) ) );
	$posts = $slugs ? get_posts( array( 'post_type' => 've_design', 'post_name__in' => $slugs, 'orderby' => 'post_name__in', 'numberposts' => 8 ) ) : array();
	if ( ! $posts ) {
		$posts = $a['function'] ? vegam_events_in( $a['function'], 4 ) : vegam_events_designs( 4 );
	}
	if ( ! $posts ) {
		return '';
	}
	$t = $a['function'] ? get_term_by( 'slug', $a['function'], 've_function' ) : null;
	return vegam_events_section( vegam_events_hd( $a['title'], $t ? get_term_link( $t ) : get_post_type_archive_link( 've_design' ), $a['label'] ) . vegam_events_cards( $posts ), $a['soft'] );
}

function vegam_events_b_steps( $a ) {
	$out = '';
	foreach ( array( 1, 2, 3 ) as $n ) {
		$s = vegam_events_lines( $a[ 'step' . $n ] );
		if ( $s ) {
			$out .= '<li>' . vegam_events_file( 'ui/step-' . $n ) . '<div><h3>' . esc_html( $s[0][0] ) . '</h3><p>' . esc_html( isset( $s[0][1] ) ? $s[0][1] : '' ) . '</p></div></li>';
		}
	}
	return '<section class="green"><div class="w sec"><ol class="steps">' . $out . '</ol></div></section>';
}

function vegam_events_b_tips( $a ) {
	if ( is_home() && ! $a['title'] ) {
		$posts = $GLOBALS['wp_query']->posts;
	} else {
		$posts = get_posts( array( 'numberposts' => max( 1, (int) $a['number'] ) ) );
	}
	if ( ! $posts ) {
		return '';
	}
	return vegam_events_section( ( $a['title'] ? vegam_events_hd( $a['title'], vegam_events_tips_url(), __( 'All tips', 'vegam-events' ) ) : '' ) . '<div class="tips">' . implode( '', array_map( 'vegam_events_tip_card', $posts ) ) . '</div>' . ( $a['title'] ? '' : vegam_events_pages() ), true );
}

/* ---------- Inner pages ---------- */

function vegam_events_pages() {
	$l = paginate_links( array( 'mid_size' => 1, 'prev_next' => false ) );
	return $l ? '<nav class="pg" aria-label="' . esc_attr__( 'Pages', 'vegam-events' ) . '">' . $l . '</nav>' : '';
}

function vegam_events_b_head() {
	$obj   = get_queried_object();
	$text  = '';
	$crumb = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'vegam-events' ) . '</a>';
	if ( is_404() ) {
		$title = __( 'Page not found', 'vegam-events' );
		$text  = __( 'This door is locked. These ones are open.', 'vegam-events' );
	} elseif ( is_search() ) {
		$s = get_search_query( false );
		/* translators: %s: search words */
		$title = $s ? sprintf( __( 'Results for “%s”', 'vegam-events' ), $s ) : __( 'Search', 'vegam-events' );
	} elseif ( is_post_type_archive( 've_design' ) ) {
		$title = __( 'All designs', 'vegam-events' );
		$text  = $obj->description;
	} elseif ( $obj instanceof WP_Term ) {
		$title = $obj->name;
		$text  = $obj->description;
		if ( 've_function' === $obj->taxonomy ) {
			$crumb .= ' / <a href="' . esc_url( get_post_type_archive_link( 've_design' ) ) . '">' . esc_html__( 'Designs', 'vegam-events' ) . '</a>';
		}
	} elseif ( is_archive() ) {
		$title = wp_strip_all_tags( get_the_archive_title() );
	} elseif ( $obj instanceof WP_Post ) {
		$title = get_the_title( $obj );
		$text  = has_excerpt( $obj ) ? get_the_excerpt( $obj ) : '';
		if ( 'post' === $obj->post_type ) {
			$crumb .= ' / <a href="' . esc_url( vegam_events_tips_url() ) . '">' . esc_html__( 'Tips', 'vegam-events' ) . '</a>';
		}
	} else {
		$title = __( 'Tips', 'vegam-events' );
	}
	return '<div class="ph"><div class="w"><p class="cr">' . $crumb . '</p><h1>' . esc_html( $title ) . '</h1>' . ( $text ? '<p class="sub">' . esc_html( $text ) . '</p>' : '' ) . '</div></div>';
}

function vegam_events_count( $n ) {
	/* translators: %d: number of designs */
	return esc_html( sprintf( _n( '%d design', '%d designs', $n, 'vegam-events' ), $n ) );
}

function vegam_events_b_list() {
	global $wp_query;
	if ( is_404() ) {
		return vegam_events_arches();
	}
	if ( is_search() ) {
		$s     = get_search_query( false );
		$found = vegam_events_find( $s );
		$tips  = $s ? get_posts( array( 's' => $s, 'numberposts' => 6 ) ) : array();
		if ( ! $found && ! $tips ) {
			return '<p class="gap">' . esc_html__( 'Nothing found. Try a function or a flower, such as haldi or jasmine.', 'vegam-events' ) . '</p>' . vegam_events_arches();
		}
		return ( $found ? '<div class="bar"><span>' . vegam_events_count( count( $found ) ) . '</span></div>' . vegam_events_cards( $found ) : '' )
			. ( $tips ? '<div' . ( $found ? ' class="more"' : '' ) . '>' . vegam_events_hd( __( 'Tips', 'vegam-events' ) ) . '<div class="tips">' . implode( '', array_map( 'vegam_events_tip_card', $tips ) ) . '</div></div>' : '' );
	}
	if ( ! $wp_query->posts ) {
		return '<p class="gap">' . esc_html__( 'Nothing here yet.', 'vegam-events' ) . '</p>' . vegam_events_arches();
	}
	if ( 've_design' !== $wp_query->posts[0]->post_type ) {
		return '<div class="tips">' . implode( '', array_map( 'vegam_events_tip_card', $wp_query->posts ) ) . '</div>' . vegam_events_pages();
	}
	$sort = '';
	foreach ( array( '' => __( 'Our order', 'vegam-events' ), 'low' => __( 'Lowest price first', 'vegam-events' ), 'high' => __( 'Highest price first', 'vegam-events' ) ) as $k => $label ) {
		$sort .= '<option value="' . esc_attr( $k ) . '"' . selected( vegam_events_sort(), $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	return '<div class="bar"><span>' . vegam_events_count( (int) $wp_query->found_posts ) . '</span><form method="get" action="' . esc_url( is_tax() ? get_term_link( get_queried_object() ) : get_post_type_archive_link( 've_design' ) ) . '"><select name="sort" data-sort aria-label="' . esc_attr__( 'Sort', 'vegam-events' ) . '">' . $sort . '</select><noscript><button class="btn">' . esc_html__( 'Sort', 'vegam-events' ) . '</button></noscript></form></div>'
		. vegam_events_cards( $wp_query->posts ) . vegam_events_pages()
		. ( is_tax() ? '<div class="more">' . vegam_events_center( __( 'Other functions', 'vegam-events' ) ) . vegam_events_arches() . '</div>' : '' );
}

/** The design this page is about. */
function vegam_events_current() {
	$p = get_queried_object();
	return $p instanceof WP_Post && 've_design' === $p->post_type ? $p : null;
}

function vegam_events_b_item() {
	$p = vegam_events_current();
	if ( ! $p ) {
		return '';
	}
	$id    = $p->ID;
	$f     = vegam_events_facts( $id );
	$t     = vegam_events_function( $id );
	$body  = '' !== trim( $p->post_content ) ? apply_filters( 'the_content', $p->post_content ) : ''; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
	$lead  = has_excerpt( $p ) ? '<p>' . esc_html( get_the_excerpt( $p ) ) . '</p>' : $body;
	$extra = '';
	foreach ( vegam_events_choices( 'extras' ) as $k => $r ) {
		$extra .= vegam_events_check( 'ad', $k, $r[0] . ', ' . vegam_events_rs( $r[1] ) );
	}
	$hours = (int) vegam_events_get( $id, 'hours' );
	$size  = vegam_events_get( $id, 'size' );
	$facts = array();
	if ( $size ) {
		/* translators: %s: size */
		$facts[] = esc_html( sprintf( __( '%s as shown', 'vegam-events' ), $size ) );
	}
	if ( $hours ) {
		/* translators: %d: hours */
		$facts[] = esc_html( sprintf( _n( 'About %d hour to set up', 'About %d hours to set up', $hours, 'vegam-events' ), $hours ) );
	}
	$inc = '';
	foreach ( vegam_events_lines( vegam_events_get( $id, 'included' ) ) as $r ) {
		$inc .= '<li>' . esc_html( implode( ' | ', $r ) ) . '</li>';
	}
	$more = has_excerpt( $p ) && $body ? '<div class="txt">' . $body . '</div>' : '';
	return '<div class="w it"' . vegam_events_build( $id ) . '><div class="big" data-pic>' . vegam_events_pic( $id, '', true ) . '</div><div><p class="cr"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'vegam-events' ) . '</a>' . ( $t ? ' / <a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>' : '' ) . '</p><h1>' . esc_html( get_the_title( $id ) ) . '</h1><div class="ds">' . $lead . '</div><form class="ctl">'
		. vegam_events_field( __( 'Cloth', 'vegam-events' ), vegam_events_radios( 'cl', 'cloth', $f['cl'] ) )
		. vegam_events_field( 'balloon' === vegam_events_get( $id, 'scene' ) ? __( 'Balloon colours', 'vegam-events' ) : __( 'Flowers', 'vegam-events' ), vegam_events_radios( 'fl', 'flowers', $f['fl'] ) )
		. vegam_events_field( __( 'Size', 'vegam-events' ), vegam_events_radios( 'z', 'sizes', array_key_first( vegam_events_choices( 'sizes' ) ) ) )
		. ( $extra ? vegam_events_field( __( 'Extras', 'vegam-events' ), $extra ) : '' )
		. '</form><div class="sum"><div class="pr"><b data-price role="status">' . esc_html( vegam_events_rs( $f['p'] ) ) . '</b><small>' . implode( '<br>', $facts ) . '</small></div><div class="act"><button class="btn" type="button" data-add>' . esc_html__( 'Add to my list', 'vegam-events' ) . '</button><a class="btn g" data-wa href="' . esc_url( vegam_events_wa( $f['n'] ) ) . '">' . esc_html__( 'Ask on WhatsApp', 'vegam-events' ) . '</a></div></div></div></div>'
		. ( $inc || $more ? '<section class="w sec">' . ( $inc ? '<h2 style="margin-bottom:8px">' . esc_html__( 'What is included', 'vegam-events' ) . '</h2><ul class="inc">' . $inc . '</ul>' : '' ) . $more . '</section>' : '' );
}

function vegam_events_b_faq( $a ) {
	$out = '';
	foreach ( array_merge( vegam_events_lines( vegam_events_opt( 'faq' ) ), vegam_events_lines( $a['more'] ) ) as $n => $r ) {
		$out .= '<details' . ( $n ? '' : ' open' ) . '><summary>' . esc_html( $r[0] ) . '</summary><p>' . esc_html( isset( $r[1] ) ? $r[1] : '' ) . '</p></details>';
	}
	$out = $out ? '<h2>' . esc_html__( 'Questions people ask', 'vegam-events' ) . '</h2>' . $out : '';
	return $a['soft'] && $out ? vegam_events_section( $out, true ) : $out;
}

function vegam_events_b_related() {
	$p = vegam_events_current();
	if ( ! $p ) {
		return '';
	}
	$t    = vegam_events_function( $p->ID );
	$list = $t ? vegam_events_in( $t->slug, 4, array( 'exclude' => array( $p->ID ) ) ) : array();
	if ( count( $list ) < 4 ) {
		$list = array_merge( $list, vegam_events_designs( 4 - count( $list ), array( 'exclude' => array_merge( array( $p->ID ), wp_list_pluck( $list, 'ID' ) ) ) ) );
	}
	return $list ? vegam_events_section( vegam_events_hd( __( 'You may also like', 'vegam-events' ), $t ? get_term_link( $t ) : '', $t ? $t->name : '' ) . vegam_events_cards( $list ), false ) : '';
}

function vegam_events_b_tip() {
	$p = get_queried_object();
	if ( ! $p instanceof WP_Post ) {
		return '';
	}
	$more = '';
	foreach ( get_posts( array( 'numberposts' => 3, 'exclude' => array( $p->ID ) ) ) as $x ) {
		$more .= '<p><a href="' . esc_url( get_permalink( $x ) ) . '">' . esc_html( get_the_title( $x ) ) . '</a></p>';
	}
	return '<div class="two"><div class="txt">' . apply_filters( 'the_content', $p->post_content ) // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
		. ( $more ? '<h2>' . esc_html__( 'More tips', 'vegam-events' ) . '</h2>' . $more : '' ) . '</div><div class="tip-pic">' . vegam_events_pic( $p->ID, '', true ) . '</div></div>';
}

/** My list. The page script fills it from this browser. */
function vegam_events_b_mylist() {
	$in = function ( $id, $label, $attr, $class = '' ) {
		return '<label' . ( $class ? ' class="' . $class . '"' : '' ) . '>' . esc_html( $label ) . '<input id="ve-' . $id . '" ' . $attr . '></label>';
	};
	return '<div data-list><div data-empty hidden><p class="gap">' . esc_html__( 'Your list is empty. Start with the function.', 'vegam-events' ) . '</p>' . vegam_events_arches() . '</div><p data-fail role="status" hidden></p>'
		. '<div class="two" data-full hidden><section><div data-rows></div><div class="tot"><span>' . esc_html__( 'Estimate', 'vegam-events' ) . '</span><b class="a" data-total></b>'
		/* translators: %d: percent */
		. ( vegam_events_opt( 'advance' ) ? '<span>' . esc_html( sprintf( __( 'To block the date (%d%%)', 'vegam-events' ), (int) vegam_events_opt( 'advance' ) ) ) . '</span><b data-advance></b>' : '' ) . '</div></section>'
		. '<section><h2 style="font-size:28px;margin-bottom:12px">' . esc_html__( 'Your function', 'vegam-events' ) . '</h2><form class="f" data-book>'
		. $in( 'name', __( 'Your name', 'vegam-events' ), 'type="text" required autocomplete="name"' )
		. $in( 'phone', __( 'Phone', 'vegam-events' ), 'type="tel" required autocomplete="tel" pattern="[0-9+ ]{10,16}" title="' . esc_attr__( 'At least 10 digits', 'vegam-events' ) . '"' )
		. $in( 'date', __( 'Date', 'vegam-events' ), 'type="date" required' )
		. $in( 'time', __( 'Start time', 'vegam-events' ), 'type="time" value="09:00"' )
		. $in( 'place', __( 'Place', 'vegam-events' ), 'type="text" required placeholder="' . esc_attr__( 'Hall or street, and town', 'vegam-events' ) . '"', 'wd' )
		. '<label class="wd">' . esc_html__( 'Anything else', 'vegam-events' ) . '<textarea id="ve-note"></textarea></label><div class="wd"><button class="btn">' . esc_html__( 'Make my message', 'vegam-events' ) . '</button></div></form>'
		. '<div data-msg role="status" hidden><pre></pre><div class="act"><a class="btn g" data-send href="#">' . esc_html__( 'Send on WhatsApp', 'vegam-events' ) . '</a><button class="btn o" type="button" data-copy>' . esc_html__( 'Copy message', 'vegam-events' ) . '</button></div></div></section></div></div>';
}

function vegam_events_b_contact() {
	$ways  = '';
	$phone = vegam_events_opt( 'phone' );
	$rows  = array(
		__( 'WhatsApp or call', 'vegam-events' ) => $phone ? implode( ', ', array_filter( array( $phone, vegam_events_opt( 'hours' ) ) ) ) : '',
		__( 'Email', 'vegam-events' )            => vegam_events_opt( 'email' ),
		__( 'Visit', 'vegam-events' )            => vegam_events_opt( 'address' ),
	);
	foreach ( $rows as $label => $v ) {
		$ways .= $v ? '<li><b>' . esc_html( $label ) . '</b>' . esc_html( $v ) . '</li>' : '';
	}
	return '<div class="two">' . vegam_events_contact_form() . ( $ways ? '<ul class="ways">' . $ways . '</ul>' : '' ) . '</div>';
}

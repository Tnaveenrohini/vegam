<?php
/**
 * What each part of the site looks like. Every function returns escaped HTML.
 *
 * @package VegamTiffins
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** A bundled SVG file: our own, fixed markup. */
function vegam_tiffins_file( $name ) {
	static $seen = array();
	if ( ! isset( $seen[ $name ] ) ) {
		$file          = get_stylesheet_directory() . '/assets/food/' . $name . '.svg';
		$seen[ $name ] = is_readable( $file ) ? trim( file_get_contents( $file ) ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $seen[ $name ];
}

function vegam_tiffins_photo( $id, $eager ) {
	return get_the_post_thumbnail( $id, 'large', array( 'class' => 'art', 'alt' => '' ) + ( $eager ? array( 'loading' => 'eager' ) : array() ) );
}

/** Picture of a dish or post on its plate: the drawing, or else the photo. */
function vegam_tiffins_pic( $id, $eager = false ) {
	$d = vegam_tiffins_get( $id, 'picture' );
	if ( ! $d && has_post_thumbnail( $id ) ) {
		return vegam_tiffins_photo( $id, $eager );
	}
	$all = vegam_tiffins_drawings();
	$d   = isset( $all[ $d ] ) ? $d : 'idli';
	$c   = '';
	if ( 'vf_dish' === get_post_type( $id ) ) {
		$c = vegam_tiffins_kind_get( vegam_tiffins_kind( $id ), 'colour' );
	} elseif ( 'meals' === $d ) {
		$c = '#ffd9c4';
	} elseif ( in_array( $d, array( 'coffee', 'tea', 'majjiga' ), true ) ) {
		$c = '#d5e2e8';
	}
	return '<svg class="art" viewBox="-111 -100 222 200" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect x="-140" y="-130" width="280" height="260" fill="' . esc_attr( $c ? $c : '#dcebb8' ) . '"/>' . vegam_tiffins_file( $d ) . '</svg>';
}

/** The food alone, for the leaf. */
function vegam_tiffins_food( $id ) {
	$d = vegam_tiffins_get( $id, 'picture' );
	if ( ! $d && has_post_thumbnail( $id ) ) {
		return vegam_tiffins_photo( $id, true );
	}
	$all = vegam_tiffins_drawings();
	return '<svg class="art" viewBox="-96 -96 192 192" aria-hidden="true">' . vegam_tiffins_file( ( isset( $all[ $d ] ) ? $d : 'idli' ) . '-leaf' ) . '</svg>';
}

function vegam_tiffins_card( $p ) {
	$u = esc_url( get_permalink( $p ) );
	$f = vegam_tiffins_facts( $p->ID );
	return '<article class="card"><a class="p" href="' . $u . '" tabindex="-1" aria-hidden="true">' . vegam_tiffins_pic( $p->ID ) . '</a><h3><a href="' . $u . '">' . esc_html( $f['n'] ) . '</a></h3><p class="n2">' . esc_html( vegam_tiffins_get( $p->ID, 'name2' ) ) . '</p>'
		/* translators: %s: dish */
		. '<div class="ft"><b>' . esc_html( vegam_tiffins_rs( $f['p'] ) ) . '</b><span data-foot="' . (int) $f['id'] . '" data-name="' . esc_attr( $f['s'] ) . '"><button class="add" type="button" data-step="1" aria-label="' . esc_attr( sprintf( __( 'Add %s', 'vegam-tiffins' ), $f['s'] ) ) . '">' . esc_html__( 'Add', 'vegam-tiffins' ) . '</button></span></div></article>';
}

function vegam_tiffins_cards( $posts ) {
	return '<div class="cards">' . implode( '', array_map( 'vegam_tiffins_card', $posts ) ) . '</div>';
}

function vegam_tiffins_popular() {
	return vegam_tiffins_cards( vegam_tiffins_named( 'idli, masala-dosa, andhra-meals, filter-coffee' ) );
}

function vegam_tiffins_post_card( $p ) {
	$u = esc_url( get_permalink( $p ) );
	return '<article><a class="p" href="' . $u . '" tabindex="-1" aria-hidden="true">' . vegam_tiffins_pic( $p->ID ) . '</a><h3><a href="' . $u . '">' . esc_html( get_the_title( $p ) ) . '</a></h3><p>' . esc_html( wp_trim_words( get_the_excerpt( $p ), 24 ) ) . '</p></article>';
}

function vegam_tiffins_post_cards( $posts ) {
	return '<div class="po">' . implode( '', array_map( 'vegam_tiffins_post_card', $posts ) ) . '</div>';
}

function vegam_tiffins_hd( $title, $text = '', $url = '', $label = '' ) {
	return '<div class="hd"><div><h2>' . esc_html( $title ) . '</h2>' . ( $text ? '<p>' . esc_html( $text ) . '</p>' : '' ) . '</div>' . ( $url && $label ? '<a class="lk" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>' : '' ) . '</div>';
}

function vegam_tiffins_menu_url() {
	return get_post_type_archive_link( 'vf_dish' );
}

function vegam_tiffins_svg( $path ) {
	return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>';
}

/* ---------- Header and footer ---------- */

function vegam_tiffins_logo() {
	return '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '">' . vegam_logo( vegam_tiffins_file( '_logo' ), esc_html( get_bloginfo( 'name' ) ) ) . '</a>';
}

function vegam_tiffins_b_header() {
	$note = vegam_tiffins_opt( 'note' );
	if ( has_nav_menu( 'tiffins-main' ) ) {
		$menu = wp_nav_menu( array( 'theme_location' => 'tiffins-main', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>', 'depth' => 1, 'echo' => false ) );
	} else {
		$menu = '';
		foreach ( array(
			array( vegam_tiffins_menu_url(), __( 'Menu', 'vegam-tiffins' ), is_post_type_archive( 'vf_dish' ) || is_tax( 'vf_kind' ) || is_singular( 'vf_dish' ) ),
			array( vegam_tiffins_page_url( 'board' ), __( 'Price board', 'vegam-tiffins' ), is_page( 'board' ) ),
			array( vegam_tiffins_page_url( 'party' ), __( 'Function orders', 'vegam-tiffins' ), is_page( 'party' ) ),
			array( get_option( 'page_for_posts' ) ? vegam_tiffins_posts_url() : '', __( 'From the kitchen', 'vegam-tiffins' ), is_home() || is_singular( 'post' ) ),
			array( vegam_tiffins_page_url( 'about' ), __( 'About', 'vegam-tiffins' ), is_page( 'about' ) ),
			array( vegam_tiffins_page_url( 'visit' ), __( 'Visit', 'vegam-tiffins' ), is_page( 'visit' ) ),
		) as $i ) {
			$menu .= $i[0] ? '<li><a href="' . esc_url( $i[0] ) . '"' . ( $i[2] ? ' class="on"' : '' ) . '>' . esc_html( $i[1] ) . '</a></li>' : '';
		}
		$menu = '<ul>' . $menu . '</ul>';
	}
	$order = vegam_tiffins_page_url( 'order' );
	return vegam_tiffins_file( '_defs' ) . ( $note ? '<p class="note">' . esc_html( $note ) . '</p>' : '' )
		. '<div class="vf-top"><div class="w">' . vegam_tiffins_logo() . '<nav class="vf-nav" aria-label="' . esc_attr__( 'Main', 'vegam-tiffins' ) . '">' . $menu . '</nav>'
		. '<button class="ib" type="button" data-vf="find" aria-label="' . esc_attr__( 'Search', 'vegam-tiffins' ) . '" aria-expanded="false">' . vegam_tiffins_svg( '<circle cx="10.500" cy="10.500" r="6.500"/><path d="M15.500 15.500 21 21"/>' ) . '</button>'
		. '<button class="ib burger" type="button" data-vf="menu" aria-label="' . esc_attr__( 'Menu', 'vegam-tiffins' ) . '" aria-expanded="false">' . vegam_tiffins_svg( '<path d="M4 7h16M4 12h16M4 17h16"/>' ) . '</button>'
		. ( $order ? '<a class="ib vf-bag" href="' . esc_url( $order ) . '" aria-label="' . esc_attr__( 'My order', 'vegam-tiffins' ) . '">' . vegam_tiffins_svg( '<path d="M5 9h14v11H5zM7 9V6h10v3M9 3h6v3H9zM5 14h14"/>' ) . '<span data-count>0</span></a>' : '' ) . '</div>'
		. '<div class="vf-find"><form class="w" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><input name="s" type="search" value="' . esc_attr( get_search_query( false ) ) . '" placeholder="' . esc_attr__( 'Dosa, rice, coffee', 'vegam-tiffins' ) . '" aria-label="' . esc_attr__( 'Search', 'vegam-tiffins' ) . '"><button class="btn">' . esc_html__( 'Search', 'vegam-tiffins' ) . '</button></form></div></div>';
}

function vegam_tiffins_b_footer() {
	$box = function ( $title, $slugs, $first = '' ) {
		$out = $first;
		foreach ( $slugs as $slug ) {
			$u    = vegam_tiffins_page_url( $slug );
			$out .= $u ? '<a href="' . esc_url( $u ) . '">' . esc_html( get_the_title( get_page_by_path( $slug ) ) ) . '</a>' : '';
		}
		return $out ? '<div><h2>' . esc_html( $title ) . '</h2>' . $out . '</div>' : '';
	};
	$find = implode( '<br>', array_map( 'esc_html', array_filter( array( vegam_tiffins_opt( 'address' ), vegam_tiffins_opt( 'phone' ), vegam_tiffins_opt( 'email' ) ) ) ) );
	return '<div class="w g"><div>' . vegam_tiffins_logo() . '<p class="tl">' . esc_html( get_bloginfo( 'description' ) ) . '</p></div>'
		. $box( __( 'Eat', 'vegam-tiffins' ), array( 'board', 'party', 'order' ), '<a href="' . esc_url( vegam_tiffins_menu_url() ) . '">' . esc_html__( 'Menu', 'vegam-tiffins' ) . '</a>' )
		. $box( __( 'Read', 'vegam-tiffins' ), array( 'kitchen', 'about', 'terms', 'privacy' ) )
		. ( $find ? '<div><h2>' . esc_html__( 'Find us', 'vegam-tiffins' ) . '</h2><p>' . $find . '</p></div>' : '' )
		. '</div><div class="end">© ' . esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '. ' . esc_html__( 'Built with the Vegam theme.', 'vegam-tiffins' ) . '</div>';
}

/* ---------- Home ---------- */

function vegam_tiffins_b_leaf( $a ) {
	$pick  = vegam_tiffins_named( $a['dishes'], 8 );
	$start = array_slice( vegam_tiffins_named( $a['start'], 0 ), 0, 6 );
	if ( ! $pick ) {
		return '';
	}
	$facts = array();
	$btn   = '';
	$on    = '';
	$foods = '';
	$sum   = 0;
	foreach ( $pick as $p ) {
		$f       = vegam_tiffins_facts( $p->ID );
		$facts[] = $f;
		$btn    .= '<button type="button" data-on="' . (int) $p->ID . '">' . esc_html( $f['s'] ) . '<small>' . esc_html( vegam_tiffins_rs( $f['p'] ) ) . '</small></button>';
		$foods  .= '<template data-food="' . (int) $p->ID . '">' . vegam_tiffins_food( $p->ID ) . '</template>';
	}
	$ids = array();
	foreach ( $start as $p ) {
		if ( in_array( $p->ID, wp_list_pluck( $pick, 'ID' ), true ) ) {
			$ids[] = $p->ID;
			$sum  += vegam_tiffins_price( $p->ID );
			/* translators: %s: dish */
			$on .= '<button type="button" data-off="' . (int) $p->ID . '" aria-label="' . esc_attr( sprintf( __( 'Take one %s off the leaf', 'vegam-tiffins' ), get_the_title( $p ) ) ) . '">' . vegam_tiffins_food( $p->ID ) . '</button>';
		}
	}
	return '<section class="hero" data-leaf="' . esc_attr( wp_json_encode( array( 'all' => $facts, 'on' => $ids ) ) ) . '">' . vegam_tiffins_file( '_leaf' ) . '<div class="w"><div>' . ( $a['small'] ? '<p class="te">' . esc_html( $a['small'] ) . '</p>' : '' ) . '<h1>' . esc_html( $a['title'] ) . '</h1><p class="in">' . esc_html( $a['text'] ) . '</p><div class="pick">' . $btn . '</div>'
		. '<div class="tl"><b data-sum role="status">' . esc_html( vegam_tiffins_rs( $sum ) ) . '</b><button class="btn w1" type="button" data-take>' . esc_html__( 'Order this leaf', 'vegam-tiffins' ) . '</button></div></div><div class="r lf">' . $on . '</div></div>' . $foods . '</section>';
}

function vegam_tiffins_b_now( $a ) {
	$slots = vegam_tiffins_slots();
	$now   = vegam_tiffins_slot_now();
	$menu  = vegam_tiffins_menu_url();
	$out   = '';
	foreach ( $slots as $i => $s ) {
		/* translators: %s: times */
		$out .= '<div data-slot="' . (int) $i . '"' . ( $i === $now ? '' : ' hidden' ) . '>' . vegam_tiffins_hd( $s['title'], sprintf( __( 'Served now, %s', 'vegam-tiffins' ), $s['text'] ), $menu, __( 'Full menu', 'vegam-tiffins' ) ) . vegam_tiffins_cards( vegam_tiffins_named( $s['dishes'] ) ) . '</div>';
	}
	$out .= '<div data-slot="-1"' . ( -1 === $now ? '' : ' hidden' ) . '>' . vegam_tiffins_hd( $a['closed'], $slots ? __( 'The kitchen is closed right now. You can still make your order for later.', 'vegam-tiffins' ) : '', $menu, __( 'Full menu', 'vegam-tiffins' ) ) . vegam_tiffins_cards( vegam_tiffins_named( $slots ? $slots[0]['dishes'] : '' ) ) . '</div>';
	return '<section class="w sec">' . $out . '</section>';
}

function vegam_tiffins_day( $d ) {
	return $GLOBALS['wp_locale']->get_weekday( $d );
}

function vegam_tiffins_b_board( $a ) {
	$today = (int) current_time( 'w' );
	$spc   = '';
	for ( $d = 0; $d < 7; $d++ ) {
		$p = vegam_tiffins_special( $d );
		if ( $p ) {
			$two = vegam_tiffins_get( $p->ID, 'name2' );
			/* translators: %s: day */
			$spc .= '<div class="spc" data-day="' . $d . '"' . ( $d === $today ? '' : ' hidden' ) . '><span>' . esc_html( sprintf( __( '%s special', 'vegam-tiffins' ), vegam_tiffins_day( $d ) ) ) . '</span>' . ( $two ? '<span class="sign">' . esc_html( $two ) . '</span>' : '' ) . '<span>' . esc_html( vegam_tiffins_name( $p->ID ) . ', ' . vegam_tiffins_rs( vegam_tiffins_price( $p->ID ) ) ) . '</span></div>';
		}
	}
	$rows = '';
	foreach ( vegam_tiffins_kinds() as $k ) {
		$two   = vegam_tiffins_kind_get( $k, 'name2' );
		$rows .= '<section><h3>' . esc_html( $two ? $two : $k->name ) . '</h3>';
		foreach ( vegam_tiffins_in( $k->term_id ) as $p ) {
			$rows .= '<a href="' . esc_url( get_permalink( $p ) ) . '"><span>' . esc_html( get_the_title( $p ) ) . ' <small>' . esc_html( vegam_tiffins_get( $p->ID, 'name2' ) ) . '</small></span><i></i><b>' . (int) vegam_tiffins_price( $p->ID ) . '</b></a>';
		}
		$rows .= '</section>';
	}
	return '<section class="bd"><div class="w sec">' . ( $a['title'] ? vegam_tiffins_hd( $a['title'], __( 'Prices in rupees', 'vegam-tiffins' ), vegam_tiffins_page_url( 'board' ), __( 'Open the board', 'vegam-tiffins' ) ) : '' ) . '<div class="frame">' . $spc . '<div class="bl">' . $rows . '</div></div></div></section>';
}

function vegam_tiffins_b_days() {
	$today = (int) current_time( 'w' );
	$out   = '';
	for ( $d = 0; $d < 7; $d++ ) {
		$p = vegam_tiffins_special( $d );
		if ( $p ) {
			$out .= '<div data-mark="' . $d . '"' . ( $d === $today ? ' class="now"' : '' ) . '><span>' . esc_html( vegam_tiffins_day( $d ) ) . '<span data-now' . ( $d === $today ? '' : ' hidden' ) . '>' . esc_html__( ', today', 'vegam-tiffins' ) . '</span></span><a href="' . esc_url( get_permalink( $p ) ) . '" style="text-decoration:underline;text-underline-offset:3px">' . esc_html( get_the_title( $p ) ) . '</a></div>';
		}
	}
	return $out ? '<h2>' . esc_html__( 'Special for each day', 'vegam-tiffins' ) . '</h2><div class="tm" style="max-width:640px;margin-top:10px">' . $out . '</div>' : '';
}

function vegam_tiffins_hours() {
	$now = vegam_tiffins_slot_now();
	$out = '';
	foreach ( vegam_tiffins_slots() as $i => $s ) {
		$out .= '<div data-hour="' . (int) $i . '"' . ( $i === $now ? ' class="now"' : '' ) . '><span>' . esc_html( $s['name'] ) . '<span data-now' . ( $i === $now ? '' : ' hidden' ) . '>' . esc_html__( ', open now', 'vegam-tiffins' ) . '</span></span><span>' . esc_html( $s['text'] ) . '</span></div>';
	}
	return '<div class="tm">' . $out . '</div>';
}

/** Lines of the function calculator. The page script redraws them. */
function vegam_tiffins_party_sum( $on, $n ) {
	$off  = min( 100, (int) vegam_tiffins_opt( 'off' ) );
	$cut  = $off && $n >= (int) vegam_tiffins_opt( 'from' );
	$one  = 0;
	$rows = '';
	foreach ( $on as $p ) {
		$one += vegam_tiffins_price( $p->ID );
		/* translators: %s: number */
		$rows .= '<span>' . esc_html( vegam_tiffins_name( $p->ID ) ) . '</span><b>' . esc_html( sprintf( __( '%s plates', 'vegam-tiffins' ), $n ) ) . '</b>';
	}
	$one = $cut ? $one * ( 100 - $off ) / 100 : $one;
	/* translators: %s: percent */
	$label = $cut ? sprintf( __( 'One plate, with %s%% off', 'vegam-tiffins' ), $off ) : __( 'One plate', 'vegam-tiffins' );
	/* translators: %s: number */
	return '<div class="res">' . $rows . '<span>' . esc_html( $label ) . '</span><b>' . esc_html( vegam_tiffins_rs( $one ) ) . '</b></div><p style="margin-top:14px"><b style="font-size:38px;line-height:1.1">' . esc_html( vegam_tiffins_rs( $one * $n ) ) . '</b> ' . esc_html( sprintf( __( 'for %s people', 'vegam-tiffins' ), $n ) ) . '</p>';
}

function vegam_tiffins_b_party( $a ) {
	$n    = 100;
	$on   = vegam_tiffins_named( $a['dishes'] );
	$full = (bool) $a['full'];
	$skip = array_filter( array_map( 'sanitize_title', explode( ',', $a['skip'] ) ) );
	$all  = $on;
	if ( $full ) {
		$all = array_filter(
			vegam_tiffins_dishes(),
			function ( $p ) use ( $skip ) {
				return ! in_array( $p->post_name, $skip, true );
			}
		);
	}
	if ( ! $all ) {
		return '';
	}
	$data  = array();
	$box   = '';
	$ids   = wp_list_pluck( $on, 'ID' );
	foreach ( $all as $p ) {
		$data[] = vegam_tiffins_facts( $p->ID );
		$box   .= '<label><input type="checkbox" value="' . (int) $p->ID . '"' . checked( in_array( $p->ID, $ids, true ), true, false ) . '>' . esc_html( get_the_title( $p ) ) . '</label>';
	}
	$attr  = ' data-party="' . esc_attr( wp_json_encode( array( 'all' => $data, 'on' => $ids ) ) ) . '"';
	$range = '<input type="range" min="20" max="500" step="10" value="' . $n . '" aria-label="' . esc_attr__( 'Number of guests', 'vegam-tiffins' ) . '">';
	$sum   = '<div data-sum>' . vegam_tiffins_party_sum( $on, $n ) . '</div>';
	if ( ! $full ) {
		$u = vegam_tiffins_page_url( 'party' );
		return '<section class="w sec"' . $attr . '><div class="pt"><div><h2>' . esc_html( $a['title'] ) . '</h2><p style="margin:8px 0 14px;max-width:44ch">' . esc_html( $a['text'] ) . '</p><p class="big" data-n>' . $n . '</p>' . $range . '</div><div>' . $sum . ( $u ? '<p style="margin-top:14px"><a class="btn" href="' . esc_url( $u ) . '">' . esc_html__( 'Choose the dishes', 'vegam-tiffins' ) . '</a></p>' : '' ) . '</div></div></section>';
	}
	$off  = min( 100, (int) vegam_tiffins_opt( 'off' ) );
	/* translators: 1: guests, 2: percent */
	$tell = $off ? sprintf( __( 'From %1$d guests the plate costs %2$d%% less.', 'vegam-tiffins' ), (int) vegam_tiffins_opt( 'from' ), $off ) . ' ' : '';
	return '<div class="two"' . $attr . '><section><h2 class="h26">' . esc_html__( 'Guests', 'vegam-tiffins' ) . '</h2><p class="big" data-n style="font-size:64px;font-weight:700;line-height:1.1">' . $n . '</p>' . $range . '<fieldset style="border:0;padding:0;margin:20px 0 0"><legend style="font-weight:700;padding:0;margin-bottom:8px">' . esc_html__( 'Dishes on each plate', 'vegam-tiffins' ) . '</legend><div class="op">' . $box . '</div></fieldset></section>'
		. '<section><h2 class="h26" style="margin-bottom:6px">' . esc_html__( 'Your plate', 'vegam-tiffins' ) . '</h2>' . $sum . '<div class="act" style="margin-top:16px"><a class="btn g" data-wa href="' . esc_url( 'https://wa.me/' . vegam_tiffins_opt( 'whatsapp' ) ) . '">' . esc_html__( 'Ask on WhatsApp', 'vegam-tiffins' ) . '</a></div><p style="margin-top:14px;color:var(--mute)">' . esc_html( $tell . __( 'Vessels, leaves and serving staff are agreed separately. Please ask at least two days before.', 'vegam-tiffins' ) ) . '</p></section></div>';
}

function vegam_tiffins_b_posts( $a ) {
	$posts = get_posts( array( 'numberposts' => 3 ) );
	return $posts ? '<section class="soft"><div class="w sec">' . vegam_tiffins_hd( $a['title'], '', vegam_tiffins_posts_url(), __( 'All posts', 'vegam-tiffins' ) ) . vegam_tiffins_post_cards( $posts ) . '</div></section>' : '';
}

function vegam_tiffins_b_come( $a ) {
	$u  = vegam_tiffins_page_url( 'visit' );
	$at = vegam_tiffins_opt( 'address' );
	return '<section class="w sec"><div class="pt"><div><h2>' . esc_html( $a['title'] ) . '</h2><p style="margin:8px 0 16px">' . esc_html( ( $at ? rtrim( $at, '.' ) . '. ' : '' ) . $a['text'] ) . '</p>' . ( $u ? '<a class="btn" href="' . esc_url( $u ) . '">' . esc_html__( 'How to find us', 'vegam-tiffins' ) . '</a>' : '' ) . '</div>' . vegam_tiffins_hours() . '</div></section>';
}

/* ---------- Inner pages ---------- */

function vegam_tiffins_b_head() {
	$obj   = get_queried_object();
	$text  = '';
	$crumb = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'vegam-tiffins' ) . '</a>';
	if ( is_404() ) {
		$title = __( 'This plate is empty', 'vegam-tiffins' );
		$text  = __( 'The page you wanted is not here. The food is.', 'vegam-tiffins' );
	} elseif ( is_search() ) {
		$s = get_search_query( false );
		/* translators: %s: search words */
		$title = $s ? sprintf( __( 'Results for “%s”', 'vegam-tiffins' ), $s ) : __( 'Search', 'vegam-tiffins' );
	} elseif ( is_post_type_archive( 'vf_dish' ) || is_tax( 'vf_kind' ) ) {
		$title = is_tax() ? $obj->name : __( 'Menu', 'vegam-tiffins' );
		$text  = is_tax() && $obj->description ? $obj->description : get_post_type_object( 'vf_dish' )->description;
	} elseif ( $obj instanceof WP_Term ) {
		$title = $obj->name;
		$text  = $obj->description;
	} elseif ( is_archive() ) {
		$title = wp_strip_all_tags( get_the_archive_title() );
	} elseif ( $obj instanceof WP_Post ) {
		$title = get_the_title( $obj );
		$text  = has_excerpt( $obj ) ? get_the_excerpt( $obj ) : '';
		if ( 'post' === $obj->post_type ) {
			$crumb .= ' / <a href="' . esc_url( vegam_tiffins_posts_url() ) . '">' . esc_html__( 'From the kitchen', 'vegam-tiffins' ) . '</a>';
		}
	} else {
		$title = __( 'From the kitchen', 'vegam-tiffins' );
	}
	return '<div class="ph"><div class="w"><p class="cr">' . $crumb . '</p><h1>' . esc_html( $title ) . '</h1>' . ( $text ? '<p class="sub">' . esc_html( $text ) . '</p>' : '' ) . '</div></div>';
}

/** Whole menu. On the page of one kind the others wait, hidden, so the buttons work at once. */
function vegam_tiffins_b_menu() {
	$at    = is_tax( 'vf_kind' ) ? get_queried_object_id() : 0;
	$chips = '<a href="' . esc_url( vegam_tiffins_menu_url() ) . '" data-kind="0"' . ( $at ? '' : ' aria-current="true"' ) . '>' . esc_html__( 'Everything', 'vegam-tiffins' ) . '</a>';
	$out   = '';
	foreach ( vegam_tiffins_kinds() as $k ) {
		$id     = (int) $k->term_id;
		$chips .= '<a href="' . esc_url( get_term_link( $k ) ) . '" data-kind="' . $id . '"' . ( $id === $at ? ' aria-current="true"' : '' ) . '>' . esc_html( $k->name ) . '</a>';
		$out   .= '<section class="grp" data-group="' . $id . '"' . ( $at && $id !== $at ? ' hidden' : '' ) . '>' . vegam_tiffins_hd( $k->name, implode( ' · ', array_filter( array( vegam_tiffins_kind_get( $k, 'name2' ), vegam_tiffins_kind_get( $k, 'when' ) ) ) ) ) . vegam_tiffins_cards( vegam_tiffins_in( $id ) ) . '</section>';
	}
	return $out ? '<div class="chips"><div class="w">' . $chips . '</div></div><div class="w">' . $out . '<div style="height:44px"></div></div>' : '<div class="w sec"><p>' . esc_html__( 'No dishes yet.', 'vegam-tiffins' ) . '</p></div>';
}

function vegam_tiffins_b_list() {
	global $wp_query;
	if ( is_404() ) {
		return vegam_tiffins_popular();
	}
	if ( is_search() ) {
		$s     = get_search_query( false );
		$found = vegam_tiffins_find( $s );
		$posts = $s ? get_posts( array( 's' => $s, 'numberposts' => 6 ) ) : array();
		if ( ! $found && ! $posts ) {
			return '<p class="gap">' . esc_html__( 'Nothing by that name in our kitchen. People often order these.', 'vegam-tiffins' ) . '</p>' . vegam_tiffins_popular();
		}
		return ( $found ? vegam_tiffins_cards( $found ) : '' ) . ( $posts ? '<div' . ( $found ? ' style="margin-top:44px"' : '' ) . '>' . vegam_tiffins_hd( __( 'From the kitchen', 'vegam-tiffins' ) ) . vegam_tiffins_post_cards( $posts ) . '</div>' : '' );
	}
	if ( ! $wp_query->posts ) {
		return '<p>' . esc_html__( 'Nothing here yet.', 'vegam-tiffins' ) . '</p>';
	}
	$l = paginate_links( array( 'mid_size' => 1, 'prev_next' => false ) );
	return vegam_tiffins_post_cards( $wp_query->posts ) . ( $l ? '<nav class="pg" aria-label="' . esc_attr__( 'Pages', 'vegam-tiffins' ) . '">' . $l . '</nav>' : '' );
}

/** The dish this page is about. */
function vegam_tiffins_current() {
	$p = get_queried_object();
	return $p instanceof WP_Post && 'vf_dish' === $p->post_type ? $p : null;
}

function vegam_tiffins_stepper( $q ) {
	return '<span class="qt"><button type="button" data-q="-1" aria-label="' . esc_attr__( 'One less', 'vegam-tiffins' ) . '">−</button><span>' . (int) $q . '</span><button type="button" data-q="1" aria-label="' . esc_attr__( 'One more', 'vegam-tiffins' ) . '">+</button></span>';
}

function vegam_tiffins_b_dish() {
	$p = vegam_tiffins_current();
	if ( ! $p ) {
		return '';
	}
	$id    = $p->ID;
	$f     = vegam_tiffins_facts( $id );
	$k     = vegam_tiffins_kind( $id );
	$body  = '' !== trim( $p->post_content ) ? apply_filters( 'the_content', $p->post_content ) : ''; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
	$lead  = has_excerpt( $p ) ? '<p>' . esc_html( get_the_excerpt( $p ) ) . '</p>' : $body;
	$heat  = vegam_tiffins_heats();
	$facts = '';
	foreach ( array(
		__( 'Comes with', 'vegam-tiffins' ) => vegam_tiffins_get( $id, 'comes' ),
		__( 'Heat', 'vegam-tiffins' )       => $heat[ min( 3, (int) vegam_tiffins_get( $id, 'heat' ) ) ],
		__( 'Served', 'vegam-tiffins' )     => vegam_tiffins_kind_get( $k, 'when' ),
	) as $label => $v ) {
		$facts .= $v ? '<span>' . esc_html( $label ) . '</span><b>' . esc_html( $v ) . '</b>' : '';
	}
	$extra = '';
	if ( vegam_tiffins_kind_get( $k, 'extras' ) ) {
		foreach ( vegam_tiffins_extras() as $key => $r ) {
			$extra .= '<label><input type="checkbox" value="' . esc_attr( $key ) . '">' . esc_html( $r[0] . ', ' . vegam_tiffins_rs( $r[1] ) ) . '</label>';
		}
	}
	$two = vegam_tiffins_get( $id, 'name2' );
	return '<div class="w it" data-dish="' . esc_attr( wp_json_encode( $f ) ) . '"><div class="p">' . vegam_tiffins_pic( $id, true ) . '</div><div><p class="cr"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'vegam-tiffins' ) . '</a> / <a href="' . esc_url( vegam_tiffins_menu_url() ) . '">' . esc_html__( 'Menu', 'vegam-tiffins' ) . '</a></p><h1>' . esc_html( $f['n'] ) . '</h1>' . ( $two ? '<p class="te">' . esc_html( $two ) . '</p>' : '' ) . '<div class="ds">' . $lead . '</div><div class="res" style="margin-top:16px">' . $facts . '</div>'
		. ( $extra ? '<fieldset data-extras><legend>' . esc_html__( 'Add', 'vegam-tiffins' ) . '</legend><div class="op">' . $extra . '</div></fieldset>' : '' )
		. '<div class="buy"><b data-price role="status">' . esc_html( vegam_tiffins_rs( $f['p'] ) ) . '</b>' . vegam_tiffins_stepper( 1 ) . '<button class="btn" type="button" data-put>' . esc_html__( 'Add to order', 'vegam-tiffins' ) . '</button></div></div></div>'
		. ( has_excerpt( $p ) && $body ? '<div class="w" style="padding-bottom:44px"><div class="txt">' . $body . '</div></div>' : '' );
}

function vegam_tiffins_b_goes() {
	$p = vegam_tiffins_current();
	if ( ! $p ) {
		return '';
	}
	$list = array_filter(
		vegam_tiffins_named( vegam_tiffins_kind_get( vegam_tiffins_kind( $p->ID ), 'pairs' ), 5 ),
		function ( $x ) use ( $p ) {
			return $x->ID !== $p->ID;
		}
	);
	return $list ? '<div class="soft"><div class="w sec">' . vegam_tiffins_hd( __( 'Goes well with it', 'vegam-tiffins' ), '', vegam_tiffins_menu_url(), __( 'Full menu', 'vegam-tiffins' ) ) . vegam_tiffins_cards( array_slice( $list, 0, 4 ) ) . '</div></div>' : '';
}

function vegam_tiffins_b_post() {
	$p = get_queried_object();
	if ( ! $p instanceof WP_Post ) {
		return '';
	}
	$more = '';
	foreach ( get_posts( array( 'numberposts' => 3, 'exclude' => array( $p->ID ) ) ) as $x ) {
		$more .= '<p><a class="lk" href="' . esc_url( get_permalink( $x ) ) . '">' . esc_html( get_the_title( $x ) ) . '</a></p>';
	}
	return '<div class="two"><div class="txt">' . apply_filters( 'the_content', $p->post_content ) // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
		. ( $more ? '<h2>' . esc_html__( 'Read next', 'vegam-tiffins' ) . '</h2>' . $more : '' ) . '</div><div class="pic2">' . vegam_tiffins_pic( $p->ID, true ) . '</div></div>';
}

/** My order. The page script fills it from this browser. */
function vegam_tiffins_b_order() {
	$ways  = '';
	$first = array_key_first( vegam_tiffins_ways() );
	foreach ( vegam_tiffins_ways() as $k => $label ) {
		$ways .= '<label><input type="radio" name="how" value="' . esc_attr( $k ) . '"' . checked( $k, $first, false ) . '>' . esc_html( $label ) . '</label>';
	}
	$in = function ( $id, $label, $attr, $for = '', $wide = true ) {
		return '<label' . ( $wide ? ' class="wd"' : '' ) . ( $for ? ' data-for="' . $for . '"' : '' ) . '>' . esc_html( $label ) . '<input id="vf-' . $id . '" ' . $attr . '></label>';
	};
	return '<div data-order><div data-empty hidden><p class="gap">' . esc_html__( 'The carrier is empty. Start with one of these.', 'vegam-tiffins' ) . '</p>' . vegam_tiffins_popular() . '</div><p data-fail role="status" hidden></p>'
		. '<div class="two" data-full hidden><section><div data-rows></div><div class="res" style="margin-top:8px"><span>' . esc_html__( 'Food', 'vegam-tiffins' ) . '</span><b data-food-sum></b><span data-fee hidden>' . esc_html__( 'Delivery', 'vegam-tiffins' ) . '</span><b data-fee hidden>' . esc_html( vegam_tiffins_rs( vegam_tiffins_opt( 'fee' ) ) ) . '</b><span style="font-size:20px">' . esc_html__( 'Total', 'vegam-tiffins' ) . '</span><b data-total style="font-size:28px"></b></div></section>'
		. '<section><h2 class="h26" style="margin-bottom:12px">' . esc_html__( 'How do you want it?', 'vegam-tiffins' ) . '</h2><form class="f" data-send><div class="wd op">' . $ways . '</div>'
		. $in( 'name', __( 'Name', 'vegam-tiffins' ), 'type="text" required autocomplete="name"', '', false )
		. $in( 'phone', __( 'Phone', 'vegam-tiffins' ), 'type="tel" required autocomplete="tel" pattern="[0-9+ ]{10,16}" title="' . esc_attr__( 'At least 10 digits', 'vegam-tiffins' ) . '"', '', false )
		. $in( 'time', __( 'Time', 'vegam-tiffins' ), 'type="time"', 'parcel delivery' )
		. '<label class="wd" data-for="delivery" data-must>' . esc_html__( 'Address', 'vegam-tiffins' ) . '<textarea id="vf-address" autocomplete="street-address"></textarea></label>'
		. str_replace( 'data-for="table"', 'data-for="table" data-must', $in( 'table', __( 'Table number', 'vegam-tiffins' ), 'type="text" inputmode="numeric"', 'table' ) )
		. $in( 'note', __( 'Note for the kitchen', 'vegam-tiffins' ), 'type="text" placeholder="' . esc_attr__( 'Less spicy, sambar separate', 'vegam-tiffins' ) . '"' )
		. '<div class="wd"><button class="btn">' . esc_html__( 'Make my message', 'vegam-tiffins' ) . '</button></div></form>'
		. '<div data-msg role="status" hidden><pre></pre><div class="act"><a class="btn g" data-wa href="#">' . esc_html__( 'Send on WhatsApp', 'vegam-tiffins' ) . '</a><button class="btn o" type="button" data-copy>' . esc_html__( 'Copy message', 'vegam-tiffins' ) . '</button></div></div></section></div></div>';
}

function vegam_tiffins_b_visit( $a ) {
	$tel = preg_replace( '/[^0-9+]/', '', vegam_tiffins_opt( 'phone' ) );
	return '<div class="two"><section><h2 class="h26" style="margin-bottom:6px">' . esc_html__( 'When we are open', 'vegam-tiffins' ) . '</h2>' . vegam_tiffins_hours() . '<p style="margin-top:14px">' . esc_html( $a['text'] ) . '</p><div class="act" style="margin-top:18px">' . ( $tel ? '<a class="btn" href="' . esc_url( 'tel:' . $tel, array( 'tel' ) ) . '">' . esc_html__( 'Call us', 'vegam-tiffins' ) . '</a>' : '' ) . '<a class="btn g" href="' . esc_url( 'https://wa.me/' . vegam_tiffins_opt( 'whatsapp' ) . '?text=' . rawurlencode( __( 'Hi', 'vegam-tiffins' ) ) ) . '">' . esc_html__( 'WhatsApp', 'vegam-tiffins' ) . '</a></div></section>' . vegam_tiffins_contact_form() . '</div>';
}

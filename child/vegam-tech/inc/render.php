<?php
/**
 * What each part of the site looks like. Every function returns escaped HTML.
 *
 * @package VegamTech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vegam_tech_style( $id ) {
	$c = vegam_tech_get( $id, 'colour' );
	return ' style="--c:' . esc_attr( $c ? $c : '#dfe4e8' ) . '"';
}

function vegam_tech_img( $id, $eager = false ) {
	$a = array(
		'class' => 'cut' === vegam_tech_get( $id, 'fit' ) ? 'cut' : 'photo',
		'alt'   => '',
	);
	if ( $eager ) {
		$a['loading'] = 'eager';
	}
	return get_the_post_thumbnail( $id, 'large', $a );
}

function vegam_tech_tile( $id, $more = '' ) {
	return '<a class="tile"' . vegam_tech_style( $id ) . ' href="' . esc_url( get_permalink( $id ) ) . '" tabindex="-1" aria-hidden="true">' . vegam_tech_img( $id ) . $more . '</a>';
}

function vegam_tech_link( $id, $text = '' ) {
	return '<a href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html( $text ? $text : get_the_title( $id ) ) . '</a>';
}

function vegam_tech_row( $p ) {
	$id    = $p->ID;
	$k     = vegam_tech_kinds();
	$kind  = vegam_tech_kind( $id );
	$total = vegam_tech_total( $id );
	$label = $k[ $kind ][2];
	if ( 'review' === $kind && $total ) {
		/* translators: %s: score */
		$label = sprintf( __( 'Review, %s out of 10', 'vegam-tech' ), $total );
	}
	return '<article class="row">' . vegam_tech_tile( $id ) . '<div><h3>' . vegam_tech_link( $id ) . '</h3><p class="meta">' . esc_html( $label . ' · ' . get_the_date( 'j M Y', $id ) ) . '</p></div></article>';
}

function vegam_tech_card( $p ) {
	$id    = $p->ID;
	$total = vegam_tech_total( $id );
	$type  = vegam_tech_type( $id );
	$price = vegam_tech_get( $id, 'price' );
	$meta  = array_filter( array( $type ? $type->name : '', $price ? '₹' . vegam_tech_num( $price ) : '' ) );
	return '<article class="card">' . vegam_tech_tile( $id, $total ? '<b class="sc">' . esc_html( $total ) . '</b>' : '' ) . '<h3>' . vegam_tech_link( $id, vegam_tech_name( $id ) ) . '</h3><p class="meta">' . esc_html( implode( ', ', $meta ) ) . '</p></article>';
}

function vegam_tech_rows( $posts ) {
	return implode( '', array_map( 'vegam_tech_row', $posts ) );
}

function vegam_tech_sh( $title, $url = '', $label = '' ) {
	return '<div class="sh"><h2>' . esc_html( $title ) . '</h2>' . ( $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>' : '' ) . '</div>';
}

function vegam_tech_bars( $id ) {
	$out = '';
	foreach ( vegam_tech_scores( $id ) as $label => $n ) {
		$out .= '<div><span>' . esc_html( $label ) . '</span><i><b style="width:' . esc_attr( $n * 10 ) . '%"></b></i><span>' . esc_html( $n ) . '</span></div>';
	}
	return '<div class="bars">' . $out . '</div>';
}

function vegam_tech_big( $id ) {
	$t = vegam_tech_total( $id );
	/* translators: %s: score */
	return $t ? '<b class="big" aria-label="' . esc_attr( sprintf( __( 'Score %s out of 10', 'vegam-tech' ), $t ) ) . '">' . esc_html( $t ) . '</b>' : '';
}

function vegam_tech_ad() {
	return '<div class="ad">' . esc_html__( 'Advertisement', 'vegam-tech' ) . '</div>';
}

function vegam_tech_svg( $path ) {
	return '<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>';
}

/* ---------- Header and footer ---------- */

function vegam_tech_logo() {
	return '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '">' . vegam_logo( '<svg width="34" height="34" viewBox="0 0 34 34" aria-hidden="true"><rect width="34" height="34" rx="9" fill="#ff5a36"/><path d="M7 9h6l4.500 11L22 9h5.500L20 26h-5.500z" fill="#111416"/></svg>', esc_html( get_bloginfo( 'name' ) ) ) . '</a>';
}

function vegam_tech_b_header() {
	$note = get_option( 'vegam_tech_note', '' );
	if ( has_nav_menu( 'tech-main' ) ) {
		$menu = wp_nav_menu( array( 'theme_location' => 'tech-main', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>', 'depth' => 1, 'echo' => false ) );
	} else {
		$at    = get_queried_object();
		$items = array();
		foreach ( array( array( 'news', 'category' ), array( 'reviews', 'category' ), array( 'phones', 'vt_type' ), array( 'laptops', 'vt_type' ), array( 'compare', 'page', __( 'Compare', 'vegam-tech' ) ), array( 'best-phones', 'page', __( 'Best phones', 'vegam-tech' ) ), array( 'how-to', 'category' ) ) as $i ) {
			$o = 'page' === $i[1] ? get_page_by_path( $i[0] ) : get_term_by( 'slug', $i[0], $i[1] );
			if ( ! $o ) {
				continue;
			}
			$term    = $o instanceof WP_Term;
			$on      = $term ? $at instanceof WP_Term && $at->term_id === $o->term_id : $at instanceof WP_Post && $at->ID === $o->ID;
			$items[] = '<li><a href="' . esc_url( $term ? get_term_link( $o ) : get_permalink( $o ) ) . '"' . ( $on ? ' class="on" aria-current="page"' : '' ) . '>' . esc_html( $term ? $o->name : $i[2] ) . '</a></li>';
		}
		$menu = '<ul>' . implode( '', $items ) . '</ul>';
	}
	return ( $note ? '<p class="note">' . esc_html( $note ) . '</p>' : '' )
		. '<div class="vt-top"><div class="w">' . vegam_tech_logo() . '<nav class="vt-nav" aria-label="' . esc_attr__( 'Main', 'vegam-tech' ) . '">' . $menu . '</nav>'
		. '<button class="ib" type="button" data-vt="find" aria-label="' . esc_attr__( 'Search', 'vegam-tech' ) . '" aria-expanded="false">' . vegam_tech_svg( '<circle cx="10.500" cy="10.500" r="6.500"/><path d="M15.500 15.500 21 21"/>' ) . '</button>'
		. '<button class="ib burger" type="button" data-vt="menu" aria-label="' . esc_attr__( 'Menu', 'vegam-tech' ) . '" aria-expanded="false">' . vegam_tech_svg( '<path d="M4 7h16M4 12h16M4 17h16"/>' ) . '</button></div>'
		. '<div class="vt-find"><form class="w" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><input name="s" type="search" value="' . esc_attr( get_search_query( false ) ) . '" placeholder="' . esc_attr__( 'Phone, brand or topic', 'vegam-tech' ) . '" aria-label="' . esc_attr__( 'Search', 'vegam-tech' ) . '"><button class="btn">' . esc_html__( 'Search', 'vegam-tech' ) . '</button></form></div></div>';
}

function vegam_tech_b_footer() {
	$box = function ( $title, $links ) {
		$out = '';
		foreach ( $links as $l ) {
			$out .= $l[1] ? '<a href="' . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . '</a>' : '';
		}
		return '<div><h2>' . esc_html( $title ) . '</h2>' . $out . '</div>';
	};
	$read = array();
	foreach ( array( 'news', 'review', 'howto' ) as $kind ) {
		$read[] = array( vegam_tech_kinds()[ $kind ][1], vegam_tech_cat_url( $kind ) );
	}
	$new = get_posts( array( 'numberposts' => 1 ) );
	if ( $new ) {
		$read[] = array( __( 'Our writer', 'vegam-tech' ), get_author_posts_url( (int) $new[0]->post_author ) );
	}
	$pages = array();
	foreach ( array( 'about', 'contact', 'disclaimer', 'privacy' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$pages[] = array( $p->post_title, get_permalink( $p ) );
		}
	}
	return '<div class="w g"><div>' . vegam_tech_logo() . '<p class="tl">' . esc_html( get_bloginfo( 'description' ) ) . '</p></div>' . $box( __( 'Read', 'vegam-tech' ), $read )
		. $box( __( 'Tools', 'vegam-tech' ), array( array( __( 'Compare phones', 'vegam-tech' ), vegam_tech_page_url( 'compare' ) ), array( __( 'Best by budget', 'vegam-tech' ), vegam_tech_page_url( 'best-phones' ) ), array( __( 'Search', 'vegam-tech' ), home_url( '/?s=' ) ) ) )
		. $box( __( 'Site', 'vegam-tech' ), $pages ) . '</div><div class="end">© ' . esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '. ' . esc_html__( 'Built with the Vegam theme.', 'vegam-tech' ) . '</div>';
}

/* ---------- Home ---------- */

/** Reviews at the top: the ticked ones, or else the newest. */
function vegam_tech_top() {
	$t = vegam_tech_of( 'review', 4, array( 'meta_key' => 'vt_top', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return $t ? $t : vegam_tech_of( 'review', 4 );
}

/** "Zenthra One review: the first phone" -> "Zenthra One: the first phone". */
function vegam_tech_short( $id ) {
	return str_ireplace( ' review:', ':', get_the_title( $id ) );
}

function vegam_tech_b_hero() {
	$top = vegam_tech_top();
	$out = '';
	foreach ( $top as $n => $p ) {
		$id   = $p->ID;
		$type = vegam_tech_type( $id );
		$pick = '';
		foreach ( $top as $i => $x ) {
			/* translators: %s: score */
			$small = vegam_tech_total( $x->ID ) ? sprintf( __( '%s out of 10', 'vegam-tech' ), vegam_tech_total( $x->ID ) ) : '';
			$pick .= '<button type="button" data-hero="' . (int) $i . '" aria-pressed="' . ( $i === $n ? 'true' : 'false' ) . '"><span style="background:' . esc_attr( vegam_tech_get( $x->ID, 'colour' ) ) . '">' . vegam_tech_img( $x->ID, true ) . '</span><span>' . esc_html( vegam_tech_name( $x->ID ) ) . '<small>' . esc_html( $small ) . '</small></span></button>';
		}
		$one = $type ? preg_replace( '/s$/', '', $type->name ) : '';
		/* translators: %s: product type */
		$tag  = $one ? sprintf( __( '%s review', 'vegam-tech' ), $one ) : __( 'Review', 'vegam-tech' );
		$h    = 0 === $n ? 'h1' : 'h2';
		$out .= '<section class="hero"' . vegam_tech_style( $id ) . ( $n ? ' hidden' : '' ) . '><div class="w"><div><p>' . esc_html( $tag ) . '</p><' . $h . ' class="ht">' . esc_html( vegam_tech_short( $id ) ) . '</' . $h . '><p class="tx">' . esc_html( get_the_excerpt( $id ) ) . '</p><div class="read">' . vegam_tech_big( $id ) . vegam_tech_bars( $id ) . '</div><p class="go"><a class="btn k" href="' . esc_url( get_permalink( $id ) ) . '">' . esc_html__( 'Read the review', 'vegam-tech' ) . '</a></p></div><div class="pic">' . vegam_tech_img( $id, true ) . '</div>' . ( count( $top ) > 1 ? '<div class="pk">' . $pick . '</div>' : '' ) . '</div></section>';
	}
	return '<div data-heroes>' . $out . '</div>';
}

/** News: a sticky news post leads, or else the newest. */
function vegam_tech_b_news() {
	$sticky = array_map( 'intval', (array) get_option( 'sticky_posts', array() ) );
	$lead   = $sticky ? vegam_tech_of( 'news', 1, array( 'post__in' => $sticky ) ) : array();
	$lead   = $lead ? $lead : vegam_tech_of( 'news', 1 );
	if ( ! $lead ) {
		return '';
	}
	$id = $lead[0]->ID;
	return '<section class="w sec">' . vegam_tech_sh( __( 'Latest news', 'vegam-tech' ), vegam_tech_cat_url( 'news' ), __( 'All news', 'vegam-tech' ) ) . '<div class="nw"><article class="lead">' . vegam_tech_tile( $id ) . '<h3>' . vegam_tech_link( $id ) . '</h3><p>' . esc_html( get_the_excerpt( $id ) ) . '</p><p class="meta">' . esc_html( get_the_date( 'j M Y', $id ) ) . '</p></article><div>' . vegam_tech_rows( vegam_tech_of( 'news', 4, array( 'exclude' => array( $id ) ) ) ) . '</div></div></section>';
}

function vegam_tech_b_reviews() {
	$p = vegam_tech_of( 'review', 4, array( 'exclude' => wp_list_pluck( vegam_tech_top(), 'ID' ) ) );
	$p = $p ? $p : vegam_tech_of( 'review', 4 );
	return $p ? '<section class="steel"><div class="w sec">' . vegam_tech_sh( __( 'Reviews', 'vegam-tech' ), vegam_tech_cat_url( 'review' ), __( 'All reviews', 'vegam-tech' ) ) . '<div class="cards">' . implode( '', array_map( 'vegam_tech_card', $p ) ) . '</div></div></section>' : '';
}

/** The compare table. $dir: 1 = more is better, -1 = less is better, 0 = no winner. */
function vegam_tech_table( $pair, $full ) {
	$lines = array(
		array( __( 'Price', 'vegam-tech' ), 'price', '₹%s', -1 ),
		array( __( 'Our score', 'vegam-tech' ), 'total', '%s', 1 ),
		array( __( 'Battery test', 'vegam-tech' ), 'hrs', __( '%s hours', 'vegam-tech' ), 1 ),
		array( __( 'Battery size', 'vegam-tech' ), 'mah', '%s mAh', 1 ),
		array( __( 'Charging', 'vegam-tech' ), 'watt', '%s W', 1 ),
		array( __( 'Screen', 'vegam-tech' ), 'display', __( '%s inch', 'vegam-tech' ), 0 ),
		array( __( 'Refresh rate', 'vegam-tech' ), 'hz', '%s Hz', 1 ),
		array( __( 'Main camera', 'vegam-tech' ), 'cam', '%s MP', 0 ),
		array( __( 'Memory', 'vegam-tech' ), 'ram', '%s GB', 1 ),
		array( __( 'Storage', 'vegam-tech' ), 'gb', '%s GB', 1 ),
		array( __( 'Weight', 'vegam-tech' ), 'g', '%s g', -1 ),
	);
	$out = '';
	foreach ( $pair as $i => $id ) {
		$opt = '';
		foreach ( vegam_tech_phones() as $p ) {
			$opt .= '<option value="' . (int) $p->ID . '"' . selected( $p->ID, $id, false ) . '>' . esc_html( vegam_tech_name( $p->ID ) ) . '</option>';
		}
		/* translators: %s: 1 or 2 */
		$out .= '<div class="p"' . vegam_tech_style( $id ) . '><div class="pc">' . vegam_tech_img( $id ) . '</div><label>' . esc_html( sprintf( __( 'Phone %s', 'vegam-tech' ), $i + 1 ) ) . '<select name="' . ( $i ? 'b' : 'a' ) . '">' . $opt . '</select></label></div>';
	}
	foreach ( $full ? $lines : array_slice( $lines, 0, 5 ) as $l ) {
		$cells = '';
		$v     = array();
		foreach ( $pair as $id ) {
			$raw = 'total' === $l[1] ? vegam_tech_total( $id ) : vegam_tech_get( $id, $l[1] );
			$v[] = '' === $raw ? null : (float) $raw;
		}
		if ( null === $v[0] && null === $v[1] ) {
			continue;
		}
		foreach ( $v as $i => $x ) {
			$o      = $v[ 1 - $i ];
			$win    = $l[3] && null !== $x && null !== $o && ( $x - $o ) * $l[3] > 0;
			$text   = null === $x ? '–' : sprintf( $l[2], 'total' === $l[1] ? number_format( $x, 1 ) : ( floor( $x ) === $x ? vegam_tech_num( $x ) : $x ) );
			$cells .= '<b' . ( $win ? ' class="win"' : '' ) . '>' . esc_html( $text ) . '</b>';
		}
		$out .= '<div class="vs"><span>' . esc_html( $l[0] ) . '</span>' . $cells . '</div>';
	}
	return $out;
}

function vegam_tech_b_compare( $a ) {
	$in   = wp_unslash( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only choice of two post IDs.
	$pair = vegam_tech_pair( isset( $in['a'] ) ? absint( $in['a'] ) : 0, isset( $in['b'] ) ? absint( $in['b'] ) : 0 );
	if ( ! $pair ) {
		return '';
	}
	$full = ! empty( $a['full'] );
	return '<section class="cmpb"><div class="w sec">' . ( $full ? '' : vegam_tech_sh( __( 'Compare two phones', 'vegam-tech' ), vegam_tech_page_url( 'compare' ), __( 'See every detail', 'vegam-tech' ) ) ) . '<form class="cmp" data-cmp="' . ( $full ? 'full' : 'short' ) . '">' . vegam_tech_table( $pair, $full ) . '</form></div></section>';
}

function vegam_tech_b_budget( $a ) {
	$list = array_filter( array_map( 'absint', explode( ',', preg_replace( '/[^\d,]/', '', $a['budgets'] ) ) ) );
	$list = $list ? $list : array( 25000 );
	sort( $list );
	$now  = $list[ (int) floor( ( count( $list ) - 1 ) / 2 ) ];
	$btn  = '';
	foreach ( $list as $n ) {
		/* translators: %s: price */
		$btn .= '<button type="button" data-bud="' . (int) $n . '" aria-pressed="' . ( $n === $now ? 'true' : 'false' ) . '">' . esc_html( sprintf( __( 'Under ₹%s', 'vegam-tech' ), vegam_tech_num( $n ) ) ) . '</button>';
	}
	$btn .= '<button type="button" data-bud="0" aria-pressed="false">' . esc_html__( 'Any price', 'vegam-tech' ) . '</button>';
	$out  = '';
	$any  = false;
	foreach ( vegam_tech_phones() as $p ) {
		$price = (int) vegam_tech_get( $p->ID, 'price' );
		$good  = vegam_tech_lines( vegam_tech_get( $p->ID, 'good' ) );
		$hide  = $price > $now;
		$any   = $any || ! $hide;
		$out  .= '<article class="rk" data-price="' . $price . '"' . ( $hide ? ' hidden' : '' ) . '>' . vegam_tech_tile( $p->ID ) . '<div><h3>' . vegam_tech_link( $p->ID, vegam_tech_name( $p->ID ) ) . '</h3><p class="meta">' . esc_html( '₹' . vegam_tech_num( $price ) . ( $good ? ' · ' . $good[0][0] : '' ) ) . '</p></div><b>' . esc_html( vegam_tech_total( $p->ID ) ) . '</b></article>';
	}
	return '<div data-budget><div class="bud" role="group" aria-label="' . esc_attr__( 'Budget', 'vegam-tech' ) . '">' . $btn . '</div>' . $out . '<p data-none' . ( $any ? ' hidden' : '' ) . '>' . esc_html__( 'No phone we tested costs this little yet.', 'vegam-tech' ) . '</p></div>';
}

function vegam_tech_b_picks( $a ) {
	return '<div class="w sec nw"><section>' . vegam_tech_sh( __( 'Best phones for your budget', 'vegam-tech' ) ) . vegam_tech_b_budget( $a ) . '</section><section>' . vegam_tech_sh( __( 'How-to', 'vegam-tech' ), vegam_tech_cat_url( 'howto' ), __( 'All guides', 'vegam-tech' ) ) . vegam_tech_rows( vegam_tech_of( 'howto', 4 ) ) . '</section></div>';
}

function vegam_tech_b_join( $a ) {
	$wa = get_option( 'vegam_tech_whatsapp' );
	$tg = get_option( 'vegam_tech_telegram' );
	return '<section class="steel"><div class="w sec join"><div><h2>' . esc_html( $a['title'] ) . '</h2><p>' . esc_html( $a['text'] ) . '</p></div><div><a class="btn" href="' . esc_url( $wa ? $wa : 'https://www.whatsapp.com/' ) . '">' . esc_html__( 'Join on WhatsApp', 'vegam-tech' ) . '</a><a class="btn o" href="' . esc_url( $tg ? $tg : 'https://telegram.org/' ) . '">' . esc_html__( 'Join on Telegram', 'vegam-tech' ) . '</a></div></div></section>';
}

/* ---------- Inner pages ---------- */

function vegam_tech_b_side() {
	$not = array( 'exclude' => is_singular() ? array( get_queried_object_id() ) : array() );
	$top = vegam_tech_of( 'review', 3, $not + array( 'meta_key' => 'vt_total', 'orderby' => 'meta_value_num', 'order' => 'DESC' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return '<aside class="vt-side"><section><h2>' . esc_html__( 'Latest news', 'vegam-tech' ) . '</h2>' . vegam_tech_rows( vegam_tech_of( 'news', 4, $not ) ) . '</section>' . vegam_tech_ad() . '<section><h2>' . esc_html__( 'Top scores', 'vegam-tech' ) . '</h2>' . vegam_tech_rows( $top ) . '</section></aside>';
}

function vegam_tech_b_head() {
	$obj  = get_queried_object();
	$text = '';
	if ( is_singular( 'post' ) ) {
		$id    = get_queried_object_id();
		$kind  = vegam_tech_kind( $id );
		$type  = vegam_tech_type( $id );
		$k     = vegam_tech_kinds();
		$crumb = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'vegam-tech' ) . '</a> / <a href="' . esc_url( vegam_tech_cat_url( $kind ) ) . '">' . esc_html( $k[ $kind ][1] ) . '</a>';
		if ( 'review' === $kind && $type ) {
			$crumb .= ' / <a href="' . esc_url( get_term_link( $type ) ) . '">' . esc_html( $type->name ) . '</a>';
		}
		$img = vegam_tech_img( $id, true );
		return '<div class="phd"' . vegam_tech_style( $id ) . '><div class="w"><div class="l"><p class="cr">' . $crumb . '</p><h1>' . esc_html( get_the_title( $id ) ) . '</h1>' . ( has_excerpt( $id ) ? '<p>' . esc_html( get_the_excerpt( $id ) ) . '</p>' : '' ) . '</div>' . ( $img ? '<div class="pc">' . $img . '</div>' : '' ) . '</div></div>';
	}
	if ( is_404() ) {
		$title = __( 'Page not found', 'vegam-tech' );
		$text  = __( 'That page has been switched off. Try one of these.', 'vegam-tech' );
	} elseif ( is_search() ) {
		$s = get_search_query( false );
		/* translators: %s: search words */
		$title = $s ? sprintf( __( 'Results for “%s”', 'vegam-tech' ), $s ) : __( 'Search', 'vegam-tech' );
	} elseif ( is_author() ) {
		$title = $obj->display_name;
		$text  = get_the_author_meta( 'description', $obj->ID );
	} elseif ( $obj instanceof WP_Term ) {
		$title = $obj->name;
		$text  = $obj->description;
	} elseif ( is_archive() ) {
		$title = wp_strip_all_tags( get_the_archive_title() );
	} elseif ( is_singular() ) {
		$title = get_the_title( get_queried_object_id() );
		$text  = has_excerpt( get_queried_object_id() ) ? get_the_excerpt( get_queried_object_id() ) : '';
	} else {
		$title = __( 'Latest posts', 'vegam-tech' );
	}
	return '<div class="hd"><div class="w"><h1>' . esc_html( $title ) . '</h1>' . ( $text ? '<p>' . esc_html( $text ) . '</p>' : '' ) . '</div></div>';
}

function vegam_tech_b_list() {
	global $wp_query;
	$out = '';
	if ( is_404() ) {
		return '<div class="cards">' . implode( '', array_map( 'vegam_tech_card', vegam_tech_of( 'review', 4 ) ) ) . '</div>';
	}
	$cards = is_category( 'reviews' ) || is_tax( 'vt_type' );
	if ( $cards ) {
		$out .= '<nav class="chips" aria-label="' . esc_attr__( 'Kinds', 'vegam-tech' ) . '"><a href="' . esc_url( vegam_tech_cat_url( 'review' ) ) . '"' . ( is_category() ? ' class="on"' : '' ) . '>' . esc_html__( 'All reviews', 'vegam-tech' ) . '</a>';
		foreach ( vegam_tech_types() as $t ) {
			$out .= '<a href="' . esc_url( get_term_link( $t ) ) . '"' . ( is_tax( 'vt_type', $t->term_id ) ? ' class="on"' : '' ) . '>' . esc_html( $t->name ) . '</a>';
		}
		$out .= '</nav>';
	}
	if ( is_search() && '' === trim( get_search_query( false ) ) ) {
		return '<p>' . esc_html__( 'Use the search button at the top. Try a product or a topic, such as battery, laptop or 5G.', 'vegam-tech' ) . '</p>';
	}
	if ( ! $wp_query->posts ) {
		$out .= '<p>' . esc_html( is_search() ? __( 'Nothing found. Try a product or a topic, such as battery, laptop or 5G.', 'vegam-tech' ) : __( 'Nothing here yet.', 'vegam-tech' ) ) . '</p>';
	} else {
		$out .= $cards ? '<div class="cards three">' . implode( '', array_map( 'vegam_tech_card', $wp_query->posts ) ) . '</div>' : vegam_tech_rows( $wp_query->posts );
	}
	$nums = paginate_links( array( 'prev_next' => false ) );
	$out .= $nums ? '<nav class="pg" aria-label="' . esc_attr__( 'Pages', 'vegam-tech' ) . '">' . $nums . '</nav>' : '';
	if ( is_tax( 'vt_type' ) && ! is_paged() ) {
		$t    = get_queried_object();
		$news = vegam_tech_of( 'news', 4, array( 'tax_query' => array( array( 'taxonomy' => 'vt_type', 'terms' => $t->term_id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		/* translators: %s: product type */
		$out .= $news ? '<div class="more">' . vegam_tech_sh( sprintf( __( '%s news', 'vegam-tech' ), $t->name ) ) . vegam_tech_rows( $news ) . '</div>' : '';
	}
	return $out;
}

/* ---------- One post ---------- */

function vegam_tech_h2( $t ) {
	return '<h2>' . esc_html( $t ) . '</h2>';
}

function vegam_tech_b_post() {
	$id = is_singular( 'post' ) ? get_queried_object_id() : 0;
	if ( ! $id ) {
		return '';
	}
	$raw    = get_post_field( 'post_content', $id );
	$body   = '<div class="entry-content">' . apply_filters( 'the_content', $raw ) . '</div>'; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	$author = (int) get_post_field( 'post_author', $id );
	$name   = get_the_author_meta( 'display_name', $author );
	$words  = count( preg_split( '/\s+/u', trim( wp_strip_all_tags( $raw ) ) ) );
	/* translators: 1: date, 2: minutes */
	$when = sprintf( __( '%1$s · %2$s minute read', 'vegam-tech' ), get_the_date( 'j M Y', $id ), max( 2, (int) round( ( $words + 120 ) / 110 ) ) );
	$by   = '<div class="by"><span class="av" aria-hidden="true">' . esc_html( mb_substr( $name, 0, 1 ) ) . '</span><div><b><a href="' . esc_url( get_author_posts_url( $author ) ) . '">' . esc_html( $name ) . '</a></b><p class="meta">' . esc_html( $when ) . '</p></div></div>';
	$kind = vegam_tech_kind( $id );
	return $by . ( 'review' === $kind ? vegam_tech_review( $id, $body ) : $body ) . vegam_tech_tail( $id, $kind );
}

function vegam_tech_review( $id, $body ) {
	$g     = function ( $k ) use ( $id ) {
		return vegam_tech_get( $id, $k );
	};
	$type  = vegam_tech_type( $id );
	$phone = $type && 'phones' === $type->slug;
	$out   = '<div class="phs"' . vegam_tech_style( $id ) . '>';
	$out  .= $g( 'total' ) ? '<div class="score">' . vegam_tech_big( $id ) . vegam_tech_bars( $id ) . '</div>' : '';
	if ( $g( 'price' ) ) {
		$buy  = $g( 'buy_url' ) ? '<a class="btn" href="' . esc_url( $g( 'buy_url' ) ) . '" target="_blank" rel="sponsored nofollow noopener">' . esc_html__( 'Check price', 'vegam-tech' ) . '</a>' : '<button class="btn" type="button" data-soon>' . esc_html__( 'Check price', 'vegam-tech' ) . '</button>';
		$cmp  = $phone ? vegam_tech_page_url( 'compare' ) : '';
		$out .= '<div class="buy"><b>₹' . vegam_tech_num( $g( 'price' ) ) . '<small>' . esc_html__( 'Price when we tested it', 'vegam-tech' ) . '</small></b>' . $buy . ( $cmp ? '<a class="btn o" href="' . esc_url( add_query_arg( 'a', $id, $cmp ) ) . '">' . esc_html__( 'Compare', 'vegam-tech' ) . '</a>' : '' ) . '</div>';
	}
	$ul = function ( $key ) use ( $g ) {
		$o = '';
		foreach ( vegam_tech_lines( $g( $key ) ) as $l ) {
			$o .= '<li>' . esc_html( implode( ' | ', $l ) ) . '</li>';
		}
		return '<ul>' . $o . '</ul>';
	};
	if ( $g( 'good' ) || $g( 'bad' ) ) {
		$out .= '<div class="pc2"><div>' . vegam_tech_h2( __( 'What we like', 'vegam-tech' ) ) . $ul( 'good' ) . '</div><div class="no">' . vegam_tech_h2( __( 'What we don’t', 'vegam-tech' ) ) . $ul( 'bad' ) . '</div></div>';
	}
	$out .= vegam_tech_h2( __( 'Using it', 'vegam-tech' ) ) . $body;
	$out .= $phone && $g( 'hrs' ) ? vegam_tech_battery( $id ) : '';

	$rows = array();
	if ( $phone ) {
		$pair = function ( $a, $fa, $b, $fb ) use ( $g ) {
			return implode( ', ', array_filter( array( $g( $a ) ? sprintf( $fa, $g( $a ) ) : '', $g( $b ) ? sprintf( $fb, $g( $b ) ) : '' ) ) );
		};
		$rows = array(
			array( __( 'Screen', 'vegam-tech' ), $pair( 'display', __( '%s inch', 'vegam-tech' ), 'hz', '%s Hz' ) ),
			array( __( 'Main camera', 'vegam-tech' ), $g( 'cam' ) ? $g( 'cam' ) . ' MP' : '' ),
			array( __( 'Memory and storage', 'vegam-tech' ), $pair( 'ram', '%s GB', 'gb', '%s GB' ) ),
			array( __( 'Battery', 'vegam-tech' ), $g( 'mah' ) ? vegam_tech_num( $g( 'mah' ) ) . ' mAh' : '' ),
			array( __( 'Charging', 'vegam-tech' ), $g( 'watt' ) ? $g( 'watt' ) . ' W' : '' ),
			array( __( 'Weight', 'vegam-tech' ), $g( 'g' ) ? $g( 'g' ) . ' g' : '' ),
		);
	}
	$tr = '';
	foreach ( array_merge( $rows, vegam_tech_lines( $g( 'specs' ) ) ) as $r ) {
		$tr .= ! empty( $r[1] ) ? '<tr><th scope="row">' . esc_html( $r[0] ) . '</th><td>' . esc_html( $r[1] ) . '</td></tr>' : '';
	}
	$out .= $tr ? vegam_tech_h2( __( 'Details', 'vegam-tech' ) ) . '<table><tbody>' . $tr . '</tbody></table>' : '';

	$t    = (float) $g( 'total' );
	$text = $g( 'verdict' );
	if ( ! $text && $t ) {
		if ( $t >= 8.5 ) {
			/* translators: %s: price */
			$text = ( $g( 'price' ) ? sprintf( __( 'Yes, if ₹%s fits your budget.', 'vegam-tech' ), vegam_tech_num( $g( 'price' ) ) ) : __( 'Yes, if the price fits your budget.', 'vegam-tech' ) ) . ' ' . __( 'It does the important things well, and its weak points are easy to live with.', 'vegam-tech' );
		} else {
			$text = $t >= 8 ? __( 'Yes, as long as the weak points above do not bother you.', 'vegam-tech' ) : __( 'Only if you want what it does best. Most people should look at the other options first.', 'vegam-tech' );
		}
	}
	if ( $text ) {
		$alt = $type ? vegam_tech_of( 'review', 2, array( 'exclude' => array( $id ), 'tax_query' => array( array( 'taxonomy' => 'vt_type', 'terms' => $type->term_id ) ) ) ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
		$ln  = array();
		foreach ( $alt as $p ) {
			$ln[] = vegam_tech_link( $p->ID, vegam_tech_name( $p->ID ) );
		}
		/* translators: %s: links to one or two products */
		$out .= vegam_tech_h2( __( 'Should you buy it?', 'vegam-tech' ) ) . '<p class="also">' . esc_html( $text ) . ( $ln ? ' ' . sprintf( esc_html__( 'Also look at the %s.', 'vegam-tech' ), implode( esc_html__( ' and the ', 'vegam-tech' ), $ln ) ) : '' ) . '</p>';
	}
	return $out . '</div>';
}

/** Battery bars: this phone and the four longest. */
function vegam_tech_battery( $id ) {
	$h = array();
	foreach ( vegam_tech_phones() as $p ) {
		$v = (float) vegam_tech_get( $p->ID, 'hrs' );
		if ( $v ) {
			$h[ $p->ID ] = $v;
		}
	}
	$h[ $id ] = (float) vegam_tech_get( $id, 'hrs' );
	arsort( $h );
	$max  = max( $h );
	$show = array_slice( $h, 0, 5, true ) + array( $id => $h[ $id ] );
	$out  = '';
	foreach ( $show as $i => $v ) {
		$out .= '<div' . ( $i === $id ? ' class="me"' : '' ) . '><span>' . esc_html( vegam_tech_name( $i ) ) . '</span><i style="width:' . esc_attr( round( $v / $max * 100, 2 ) ) . '%">' . esc_html( $v ) . '</i></div>';
	}
	return vegam_tech_h2( __( 'Battery test', 'vegam-tech' ) ) . '<p>' . esc_html__( 'Hours of video at the same brightness, with Wi-Fi on.', 'vegam-tech' ) . '</p><div class="hrs">' . $out . '</div>';
}

function vegam_tech_tail( $id, $kind ) {
	$t    = rawurlencode( html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) );
	$u    = rawurlencode( get_permalink( $id ) );
	$type = vegam_tech_type( $id );
	$more = $type ? vegam_tech_of( $kind, 3, array( 'exclude' => array( $id ), 'tax_query' => array( array( 'taxonomy' => 'vt_type', 'terms' => $type->term_id ) ) ) ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( count( $more ) < 3 ) {
		$more = array_merge( $more, vegam_tech_of( $kind, 3 - count( $more ), array( 'exclude' => array_merge( array( $id ), wp_list_pluck( $more, 'ID' ) ) ) ) );
	}
	return vegam_tech_h2( __( 'Share', 'vegam-tech' ) ) . '<div class="act"><a class="btn" target="_blank" rel="noopener" href="https://wa.me/?text=' . $t . '%20' . $u . '">WhatsApp</a><a class="btn o" target="_blank" rel="noopener" href="https://t.me/share/url?url=' . $u . '&amp;text=' . $t . '">Telegram</a><button class="btn o" type="button" data-copy>' . esc_html__( 'Copy link', 'vegam-tech' ) . '</button></div>' . ( $more ? vegam_tech_h2( __( 'Read next', 'vegam-tech' ) ) . vegam_tech_rows( $more ) : '' );
}

add_filter(
	'comment_form_defaults',
	function ( $d ) {
		$d['title_reply']          = __( 'Comments', 'vegam-tech' );
		$d['label_submit']         = __( 'Post comment', 'vegam-tech' );
		$d['comment_notes_before'] = '';
		unset( $d['fields']['url'], $d['fields']['cookies'] );
		return $d;
	}
);

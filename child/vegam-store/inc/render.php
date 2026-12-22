<?php
/**
 * What each part of the site looks like. Every function returns escaped HTML.
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Colours of a template, for a style attribute. */
function vegam_store_colours( $id ) {
	$f = vegam_store_get( $id, 'field' );
	$t = vegam_store_get( $id, 'ink' );
	return '--f:' . esc_attr( $f ? $f : '#17171c' ) . ';--t:' . esc_attr( $t ? $t : '#ffffff' );
}

/** Picture for a screen: address, width, height, name spot. m = phone, d = computer. */
function vegam_store_shot( $id, $v ) {
	$all = vegam_store_shots();
	$k   = vegam_store_get( $id, 'shot' );
	if ( isset( $all[ $k ][ $v ] ) ) {
		$s = $all[ $k ][ $v ];
		return array( get_stylesheet_directory_uri() . '/assets/shots/' . $k . '-' . $v . '-top.webp', $s['W'], $s['T'], $s );
	}
	$gallery = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $id, '_product_image_gallery', true ) ) ) );
	$pic     = 'm' === $v ? get_post_thumbnail_id( $id ) : reset( $gallery );
	$src     = $pic ? wp_get_attachment_image_src( $pic, 'full' ) : false;
	return $src ? array( $src[0], $src[1], $src[2], null ) : null;
}

/** A real picture inside a phone or computer frame, with the shop name drawn over the logo text. */
function vegam_store_frame( $id, $v, $live = false, $lazy = true ) {
	$s = vegam_store_shot( $id, $v );
	if ( ! $s ) {
		return '';
	}
	$w    = 'm' === $v ? 390 : 1280;
	$name = get_the_title( $id );
	$over = '';
	if ( $s[3] ) {
		$i    = $s[3];
		$over = '<span class="nm" data-nm data-w="' . $w . '" data-max="' . (float) $i['max'] . '" data-own="' . esc_attr( $i['text'] ) . '" style="left:' . round( $i['x'] / $w * 100, 3 ) . '%;top:calc(' . round( $i['y'] + $i['h'] / 2, 1 ) . '*var(--u));font-family:' . esc_attr( $i['font'] ) . ';font-weight:' . esc_attr( $i['weight'] ) . ';color:' . esc_attr( $i['color'] ) . ';letter-spacing:' . esc_attr( $i['ls'] ) . ';font-size:calc(' . (float) $i['size'] . '*var(--u))">' . esc_html( $i['text'] ) . '</span>';
	}
	/* translators: 1: template, 2: phone or computer */
	$label = sprintf( __( '%1$s on a %2$s, scroll to see more', 'vegam-store' ), $name, 'm' === $v ? __( 'phone', 'vegam-store' ) : __( 'computer', 'vegam-store' ) );
	/* translators: %s: template */
	$alt = $live ? sprintf( __( '%s home page', 'vegam-store' ), $name ) : '';
	$first = ' width="' . (int) $s[1] . '" height="' . (int) $s[2] . '"';
	$src   = $s[0];
	$rest  = '';
	if ( $s[3] && $live ) {
		// The part under the first screen is its own file, so it does not slow down the first look.
		$rest = '<img src="' . esc_url( str_replace( '-top.webp', '-rest.webp', $src ) ) . '" width="' . (int) $s[1] . '" height="' . (int) ( $s[3]['H'] - $s[3]['T'] ) . '" alt="" loading="lazy">';
	} elseif ( $s[3] ) {
		$src   = str_replace( '-top.webp', '-small.webp', $src );
		$first = ' width="' . (int) $s[3]['w'] . '" height="' . (int) $s[3]['h2'] . '"';
	}
	return '<div class="fr ' . $v . '" style="--u:calc(100cqw/' . ( 'm' === $v ? 413.4 : 1295.4 ) . ')"><div class="scr"' . ( $live ? ' tabindex="0" role="region" aria-label="' . esc_attr( $label ) . '"' : '' ) . '><div class="in"><img src="' . esc_url( $src ) . '"' . $first . ' alt="' . esc_attr( $alt ) . '"' . ( $lazy ? ' loading="lazy"' : ( 'm' === $v ? ' fetchpriority="high"' : '' ) ) . '>' . $rest . $over . '</div></div></div>';
}

function vegam_store_tile( $p, $wide = false ) {
	$id = $p->get_id();
	$u  = esc_url( get_permalink( $id ) );
	return '<article class="ti' . ( $wide ? ' wide' : '' ) . '" style="' . vegam_store_colours( $id ) . '"><a class="p" href="' . $u . '" tabindex="-1" aria-hidden="true">' . vegam_store_frame( $id, 'd' ) . vegam_store_frame( $id, 'm' ) . '</a><div class="r"><h3><a href="' . $u . '">' . esc_html( $p->get_name() ) . '</a></h3><b>' . esc_html( vegam_store_price( $p ) ) . '</b></div><p>' . esc_html( wp_strip_all_tags( $p->get_short_description() ) ) . '</p></article>';
}

/** Tiles two in a row. With $big, the first is wide, and the last too when one would be left alone. */
function vegam_store_tiles( $posts, $big = false ) {
	$out = '';
	$n   = count( $posts );
	foreach ( array_values( $posts ) as $i => $p ) {
		$out .= vegam_store_tile( $p, $big && $n > 2 && ( 0 === $i || ( 0 === $n % 2 && $i === $n - 1 ) ) );
	}
	return '<div class="tl">' . $out . '</div>';
}

function vegam_store_hd( $title, $text = '', $url = '', $label = '' ) {
	return '<div class="hd"><div><h2>' . esc_html( $title ) . '</h2>' . ( $text ? '<p>' . esc_html( $text ) . '</p>' : '' ) . '</div>' . ( $url && $label ? '<a class="lk" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>' : '' ) . '</div>';
}

function vegam_store_faq( $key, $n = 50, $open = true ) {
	$out = '';
	foreach ( array_slice( vegam_store_lines( vegam_store_opt( $key ) ), 0, $n ) as $i => $r ) {
		$out .= '<details' . ( $open && ! $i ? ' open' : '' ) . '><summary>' . esc_html( $r[0] ) . '</summary><p>' . esc_html( isset( $r[1] ) ? $r[1] : '' ) . '</p></details>';
	}
	return $out;
}

function vegam_store_steps( $key ) {
	$out = '';
	foreach ( vegam_store_lines( vegam_store_opt( $key ) ) as $r ) {
		$out .= '<li><div><b>' . esc_html( $r[0] ) . '</b>' . esc_html( isset( $r[1] ) ? $r[1] : '' ) . '</div></li>';
	}
	return $out ? '<ol class="st">' . $out . '</ol>' : '';
}

function vegam_store_list( $id, $key ) {
	$out = '';
	foreach ( vegam_store_lines( vegam_store_get( $id, $key ) ) as $r ) {
		$out .= '<li>' . esc_html( implode( ' | ', $r ) ) . '</li>';
	}
	return $out;
}

function vegam_store_name_box( $label, $example = 'Sri Lakshmi' ) {
	return '<label class="nmf">' . esc_html( $label ) . '<input type="text" data-name maxlength="32" placeholder="' . esc_attr( $example ) . '" autocomplete="organization" enterkeyhint="done"></label>';
}

/** Said in place of the shop when WooCommerce is off or there is nothing to sell. */
function vegam_store_nothing() {
	return '<div class="w sec"><p>' . esc_html__( 'The templates will be here soon.', 'vegam-store' ) . '</p></div>';
}

/* ---------- Header and footer ---------- */

function vegam_store_logo() {
	$svg = file_get_contents( get_stylesheet_directory() . '/assets/logo.svg' ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- our own file.
	return '<a class="logo" href="' . esc_url( home_url( '/' ) ) . '">' . vegam_logo( trim( $svg ), esc_html( get_bloginfo( 'name' ) ) ) . '</a>';
}

function vegam_store_b_header() {
	$note = vegam_store_opt( 'note' );
	if ( has_nav_menu( 'store-main' ) ) {
		$menu = wp_nav_menu( array( 'theme_location' => 'store-main', 'container' => false, 'items_wrap' => '<ul>%3$s</ul>', 'depth' => 1, 'echo' => false ) );
	} else {
		$woo  = vegam_store_has_woo();
		$menu = '';
		foreach ( array(
			array( vegam_store_shop_url(), __( 'Templates', 'vegam-store' ), $woo && ( is_shop() || is_product() || is_product_taxonomy() ) ),
			array( vegam_store_page_url( 'prices' ), __( 'Prices', 'vegam-store' ), is_page( 'prices' ) ),
			array( vegam_store_page_url( 'setup' ), __( 'Setup', 'vegam-store' ), is_page( 'setup' ) ),
			array( vegam_store_page_url( 'help' ), __( 'Help', 'vegam-store' ), is_page( 'help' ) ),
		) as $i ) {
			$menu .= $i[0] ? '<li><a href="' . esc_url( $i[0] ) . '"' . ( $i[2] ? ' class="on"' : '' ) . '>' . esc_html( $i[1] ) . '</a></li>' : '';
		}
		$menu = '<ul>' . $menu . ( vegam_store_page_url( 'order' ) ? '<li class="go2"><a class="btn" href="' . esc_url( vegam_store_order_url() ) . '">' . esc_html__( 'Buy', 'vegam-store' ) . '</a></li>' : '' ) . '</ul>';
	}
	return ( $note ? '<p class="note">' . esc_html( $note ) . '</p>' : '' ) . '<div class="vo-top"><div class="w">' . vegam_store_logo() . '<nav class="vo-nav" aria-label="' . esc_attr__( 'Main', 'vegam-store' ) . '">' . $menu . '</nav><button class="burger" type="button" aria-label="' . esc_attr__( 'Menu', 'vegam-store' ) . '" aria-expanded="false"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button></div></div>';
}

function vegam_store_b_footer() {
	$tpl = '';
	foreach ( vegam_store_templates() as $p ) {
		$tpl .= '<a href="' . esc_url( get_permalink( $p->get_id() ) ) . '">' . esc_html( preg_replace( '/^Vegam /', '', $p->get_name() ) ) . '</a>';
	}
	$store = '';
	foreach ( array( 'prices', 'setup', 'help', 'licence', 'refund', 'privacy' ) as $slug ) {
		$u      = vegam_store_page_url( $slug );
		$store .= $u ? '<a href="' . esc_url( $u ) . '">' . esc_html( get_the_title( get_page_by_path( $slug ) ) ) . '</a>' : '';
	}
	$phone = vegam_store_opt( 'phone' );
	$email = vegam_store_opt( 'email' );
	/* translators: %s: phone number */
	$talk  = ( $phone ? '<a href="' . esc_url( vegam_store_wa( __( 'Hi, I have a question about the templates.', 'vegam-store' ) ) ) . '">' . esc_html( sprintf( __( 'WhatsApp %s', 'vegam-store' ), $phone ) ) . '</a>' : '' ) . ( $email ? '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a>' : '' );
	return '<div class="w g"><div>' . vegam_store_logo() . '<p class="tl2">' . esc_html( get_bloginfo( 'description' ) ) . '</p></div>'
		. ( $tpl ? '<div><h2>' . esc_html__( 'Templates', 'vegam-store' ) . '</h2>' . $tpl . '</div>' : '' )
		. ( $store ? '<div><h2>' . esc_html__( 'Store', 'vegam-store' ) . '</h2>' . $store . '</div>' : '' )
		. ( $talk ? '<div><h2>' . esc_html__( 'Talk to us', 'vegam-store' ) . '</h2>' . $talk . '</div>' : '' )
		. '</div><div class="end">© ' . esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ) . '</div>';
}

/* ---------- Home ---------- */

function vegam_store_b_hero( $a ) {
	$all = vegam_store_templates();
	if ( ! $all ) {
		return vegam_store_nothing();
	}
	$first = $all[0]->get_id();
	$data  = array();
	$btn   = '';
	$duo   = '';
	foreach ( $all as $p ) {
		$id    = $p->get_id();
		$kind  = vegam_store_get( $id, 'business' );
		$btn  .= '<button type="button" data-k="' . $id . '" aria-pressed="' . ( $id === $first ? 'true' : 'false' ) . '">' . esc_html( $kind ? $kind : $p->get_name() ) . '</button>';
		$duo  .= '<template data-duo="' . $id . '">' . vegam_store_frame( $id, 'd' ) . vegam_store_frame( $id, 'm', true, false ) . '</template>';
		/* translators: %s: price */
		$data[ $id ] = array( 'css' => vegam_store_colours( $id ), 'url' => get_permalink( $id ), 'demo' => vegam_store_get( $id, 'demo' ), 'get' => sprintf( __( 'Get this one, %s', 'vegam-store' ), vegam_store_price( $p ) ) );
	}
	$d = $data[ $first ];
	return '<section class="hero" data-hero="' . esc_attr( wp_json_encode( $data ) ) . '" style="' . $d['css'] . '"><div class="w"><div class="l"><h1>' . nl2br( esc_html( $a['title'] ) ) . '</h1>' . ( $a['small'] ? '<p class="te">' . esc_html( $a['small'] ) . '</p>' : '' ) . vegam_store_name_box( __( 'Your shop name', 'vegam-store' ), $a['example'] )
		. '<div class="biz" role="group" aria-label="' . esc_attr__( 'Your business', 'vegam-store' ) . '">' . $btn . '</div><div class="go"><a class="btn" data-get href="' . esc_url( $d['url'] ) . '">' . esc_html( $d['get'] ) . '</a><a class="btn o" data-demo href="' . esc_url( $d['demo'] ) . '"' . ( $d['demo'] ? '' : ' hidden' ) . '>' . esc_html__( 'Try the live demo', 'vegam-store' ) . '</a></div></div><div class="duo">' . vegam_store_frame( $first, 'd' ) . vegam_store_frame( $first, 'm', true, false ) . '</div></div>' . $duo . '</section>';
}

function vegam_store_b_templates( $a ) {
	$all = vegam_store_templates();
	return $all ? '<section class="w sec">' . vegam_store_hd( $a['title'], '', vegam_store_shop_url(), __( 'All templates', 'vegam-store' ) ) . vegam_store_tiles( $all, true ) . '</section>' : '';
}

function vegam_store_b_tools( $a ) {
	$out = '';
	foreach ( vegam_store_templates() as $p ) {
		$id   = $p->get_id();
		$text = vegam_store_get( $id, 'tool' );
		$kind = vegam_store_get( $id, 'business' );
		$out .= $text ? '<a href="' . esc_url( get_permalink( $id ) ) . '" style="' . vegam_store_colours( $id ) . '"><i></i><b>' . esc_html( $kind ? $kind : $p->get_name() ) . '</b><span>' . esc_html( $text ) . '</span><span>' . esc_html__( 'See it', 'vegam-store' ) . '</span></a>' : '';
	}
	return $out ? '<section class="soft"><div class="w sec">' . vegam_store_hd( $a['title'], $a['text'] ) . '<div class="do">' . $out . '</div></div></section>' : '';
}

function vegam_store_b_setup( $a ) {
	$u = vegam_store_page_url( 'setup' );
	return '<section class="w sec"><div class="su"><div><h2>' . esc_html( $a['title'] ) . '</h2><p style="margin:12px 0 20px;color:var(--mute);font-size:19px">' . esc_html( $a['text'] ) . '</p>' . ( $u ? '<a class="lk" href="' . esc_url( $u ) . '">' . esc_html__( 'Read the full guide', 'vegam-store' ) . '</a>' : '' ) . '</div>' . vegam_store_steps( 'steps' ) . '</div></section>';
}

function vegam_store_plan_cards() {
	$out = '';
	foreach ( vegam_store_plans() as $p ) {
		$li = '';
		foreach ( vegam_store_lines( $p['points'] ) as $r ) {
			$li .= '<li>' . esc_html( implode( ' | ', $r ) ) . '</li>';
		}
		$out .= '<article class="pc' . ( $p['best'] ? ' top' : '' ) . '"><h3>' . esc_html( $p['name'] ) . '</h3><p>' . esc_html( $p['text'] ) . '</p><p class="a">' . esc_html( $p['price'] ) . '</p><p>' . esc_html__( 'one time', 'vegam-store' ) . '</p><ul>' . $li . '</ul><a class="btn' . ( $p['best'] ? '' : ' o' ) . '" href="' . esc_url( vegam_store_order_url( $p['key'] ) ) . '">' . esc_html__( 'Choose this', 'vegam-store' ) . '</a></article>';
	}
	return $out ? '<div class="pl">' . $out . '</div>' : '';
}

function vegam_store_b_plans( $a ) {
	$c = vegam_store_plan_cards();
	return $c ? '<section class="soft"><div class="w sec">' . vegam_store_hd( $a['title'], $a['text'], vegam_store_page_url( 'prices' ), __( 'What is included', 'vegam-store' ) ) . $c . '</div></section>' : '';
}

function vegam_store_b_before( $a ) {
	$u = vegam_store_page_url( 'help' );
	return '<section class="w sec"><div class="su"><div><h2>' . esc_html( $a['title'] ) . '</h2>' . ( $u ? '<p style="margin-top:12px"><a class="lk" href="' . esc_url( $u ) . '">' . esc_html__( 'All questions', 'vegam-store' ) . '</a></p>' : '' ) . '</div><div>' . vegam_store_faq( 'faq', 4 ) . '</div></div></section>';
}

/* ---------- Inner pages ---------- */

function vegam_store_b_head() {
	$obj  = get_queried_object();
	$text = '';
	$woo  = vegam_store_has_woo();
	if ( is_404() ) {
		$title = __( 'Page not found', 'vegam-store' );
		$text  = __( 'That address is empty. The templates are here.', 'vegam-store' );
	} elseif ( is_search() ) {
		$s = get_search_query( false );
		/* translators: %s: search words */
		$title = $s ? sprintf( __( 'Results for “%s”', 'vegam-store' ), $s ) : __( 'Search', 'vegam-store' );
	} elseif ( $woo && is_shop() ) {
		$p     = get_post( wc_get_page_id( 'shop' ) );
		$title = $p ? get_the_title( $p ) : __( 'Templates', 'vegam-store' );
		$text  = $p && $p->post_excerpt ? $p->post_excerpt : '';
	} elseif ( $woo && is_order_received_page() ) {
		$title = __( 'Thank you', 'vegam-store' );
	} elseif ( $woo && is_checkout() ) {
		$title = __( 'Pay and download', 'vegam-store' );
		$text  = __( 'The download links come to this email as soon as you pay.', 'vegam-store' );
	} elseif ( $obj instanceof WP_Term ) {
		$title = $obj->name;
		$text  = $obj->description;
	} elseif ( $obj instanceof WP_Post ) {
		$title = get_the_title( $obj );
		$text  = has_excerpt( $obj ) ? get_the_excerpt( $obj ) : '';
	} elseif ( is_archive() ) {
		$title = wp_strip_all_tags( get_the_archive_title() );
	} else {
		$title = __( 'News', 'vegam-store' );
	}
	return '<div class="ph"><div class="w"><h1>' . esc_html( $title ) . '</h1>' . ( $text ? '<p>' . esc_html( $text ) . '</p>' : '' ) . '</div></div>';
}

/** Every word must be in the name, text or lists of a template. */
function vegam_store_find( $s ) {
	$low   = function ( $t ) {
		return function_exists( 'mb_strtolower' ) ? mb_strtolower( $t ) : strtolower( $t );
	};
	$words = preg_split( '/\s+/u', $low( trim( $s ) ), -1, PREG_SPLIT_NO_EMPTY );
	return $words ? array_filter(
		vegam_store_templates(),
		function ( $p ) use ( $words, $low ) {
			$t = array( $p->get_name(), $p->get_short_description(), $p->get_description() );
			foreach ( array( 'business', 'tool', 'inside', 'change' ) as $k ) {
				$t[] = vegam_store_get( $p->get_id(), $k );
			}
			$t = $low( implode( ' ', $t ) );
			foreach ( $words as $w ) {
				if ( false === strpos( $t, $w ) ) {
					return false;
				}
			}
			return true;
		}
	) : array();
}

function vegam_store_b_list() {
	$all = vegam_store_templates();
	if ( is_search() ) {
		$found = vegam_store_find( get_search_query( false ) );
		return $found ? vegam_store_tiles( $found ) : '<p style="margin-bottom:26px">' . esc_html__( 'Nothing found. These are all the templates.', 'vegam-store' ) . '</p>' . vegam_store_tiles( $all );
	}
	if ( is_404() ) {
		return vegam_store_tiles( array_slice( $all, 0, 2 ) );
	}
	if ( ! is_home() && ! is_category() && ! is_tag() && ! is_date() && ! is_author() ) {
		return $all ? vegam_store_tiles( $all ) : '<p>' . esc_html__( 'The templates will be here soon.', 'vegam-store' ) . '</p>';
	}
	$out = '';
	foreach ( $GLOBALS['wp_query']->posts as $p ) {
		$out .= '<article style="padding:18px 0;border-bottom:1px solid var(--line)"><h3><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3><p style="margin-top:6px;color:var(--mute)">' . esc_html( wp_trim_words( get_the_excerpt( $p ), 28 ) ) . '</p></article>';
	}
	return $out . '<p style="margin-top:20px">' . paginate_links() . '</p>';
}

function vegam_store_b_item() {
	$p = vegam_store_has_woo() ? wc_get_product( get_queried_object_id() ) : null;
	if ( ! $p ) {
		return vegam_store_nothing();
	}
	$id   = $p->get_id();
	$is   = (bool) vegam_store_template( $id );
	$demo = vegam_store_get( $id, 'demo' );
	$m    = vegam_store_frame( $id, 'm', true, false );
	$d    = vegam_store_frame( $id, 'd', true, false );
	$tabs = '';
	foreach ( array( 'm' => __( 'Phone', 'vegam-store' ), 'd' => __( 'Computer', 'vegam-store' ) ) as $k => $label ) {
		$tabs .= '<button type="button" data-v="' . $k . '" aria-pressed="' . ( 'm' === $k ? 'true' : 'false' ) . '">' . esc_html( $label ) . '</button>';
	}
	$buy = $p->is_purchasable() ? '<a class="btn" rel="nofollow" href="' . esc_url( $is ? vegam_store_buy_url( 'one', $id ) : vegam_store_order_url( $id ) ) . '">' . esc_html( $is ? __( 'Buy this template', 'vegam-store' ) : __( 'Buy this plan', 'vegam-store' ) ) . '</a>' : '';
	$own = vegam_store_get( $id, 'shot' );
	$pic = '';
	if ( $m || $d ) {
		$pic = '<div class="pv">' . ( $m && $d ? '<div class="sg" role="group" aria-label="' . esc_attr__( 'Screen', 'vegam-store' ) . '">' . $tabs . '</div>' : '' ) . '<div data-pv>' . ( $m ? $m : $d ) . '</div></div><template data-m>' . $m . '</template><template data-d>' . $d . '</template>';
	}
	$out = '<section class="det" data-item style="' . vegam_store_colours( $id ) . '"><div class="w"><div><h1>' . esc_html( $p->get_name() ) . '</h1><p class="x">' . esc_html( trim( wp_strip_all_tags( $p->get_short_description() ) . ' ' . vegam_store_get( $id, 'tool' ) ) ) . '</p><p class="a">' . esc_html( vegam_store_price( $p ) ) . '</p><div class="go" style="margin-top:14px">' . $buy . ( $demo ? '<a class="btn o" href="' . esc_url( $demo ) . '">' . esc_html__( 'Live demo', 'vegam-store' ) . '</a>' : '' ) . '</div>'
		. ( $demo && strpos( $demo, 'playground.wordpress.net' ) ? '<p style="margin-top:14px;font-size:16px;max-width:42ch">' . esc_html__( 'The demo is a full WordPress site that runs in your browser. It opens in about half a minute.', 'vegam-store' ) . '</p>' : '' ) . ( $own ? vegam_store_name_box( __( 'See it with your shop name', 'vegam-store' ) ) : '' ) . '</div>' . $pic . '</div></section>';
	$in  = vegam_store_list( $id, 'inside' ) . vegam_store_list( $id, 'points' );
	$ch  = vegam_store_list( $id, 'change' );
	$txt = $p->get_description() ? '<div class="txt" style="margin-top:36px">' . apply_filters( 'the_content', $p->get_description() ) . '</div>' : ''; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core filter.
	$out .= '<div class="w sec"><div class="two">' . ( $in ? '<section><h2 style="font-size:28px">' . esc_html__( 'Inside', 'vegam-store' ) . '</h2><ul class="li">' . $in . '</ul></section>' : '' ) . ( $ch ? '<section><h2 style="font-size:28px">' . esc_html__( 'You can change', 'vegam-store' ) . '</h2><ul class="li">' . $ch . '</ul><p style="margin-top:18px;color:var(--mute)">' . esc_html__( 'Needs WordPress 6.5 and PHP 7.4 or newer. One button fills your site with these samples. Another takes them away when yours are ready.', 'vegam-store' ) . '</p></section>' : '' ) . '</div>' . $txt . '</div>';
	$more = array_filter(
		vegam_store_templates(),
		function ( $x ) use ( $id ) {
			return $x->get_id() !== $id;
		}
	);
	return $out . ( $more ? '<section class="soft"><div class="w sec">' . vegam_store_hd( __( 'Other templates', 'vegam-store' ), '', vegam_store_shop_url(), __( 'All templates', 'vegam-store' ) ) . vegam_store_tiles( array_slice( $more, 0, 2 ) ) . '</div></section>' : '' );
}

function vegam_store_b_prices() {
	$q = vegam_store_faq( 'payfaq', 50, false );
	return vegam_store_plan_cards() . ( $q ? '<div style="margin-top:48px"><h2>' . esc_html__( 'Questions about paying', 'vegam-store' ) . '</h2>' . $q . '</div>' : '' );
}

function vegam_store_b_guide() {
	$all = vegam_store_templates();
	$two = vegam_store_steps( 'steps2' );
	$pic = '';
	foreach ( $all as $p ) {
		$pic = $pic ? $pic : vegam_store_frame( $p->get_id(), 'm', true, false );
	}
	return '<div class="su"><div class="stk">' . $pic . '</div><div>' . vegam_store_steps( 'steps' ) . ( $two ? '<h2 class="te2">తెలుగులో</h2>' . $two : '' ) . '<p style="margin-top:20px">' . esc_html__( 'Stuck on a step? Send a screenshot on WhatsApp and we will reply with what to press.', 'vegam-store' ) . '</p><p style="margin-top:18px"><a class="btn" href="' . esc_url( vegam_store_wa( __( 'Hi, I need help with setup.', 'vegam-store' ) ) ) . '">' . esc_html__( 'Ask on WhatsApp', 'vegam-store' ) . '</a></p></div></div>';
}

function vegam_store_b_help() {
	return '<div class="su"><div><h2 style="margin-bottom:16px">' . esc_html__( 'Write to us', 'vegam-store' ) . '</h2>' . vegam_store_contact_form() . '</div><div>' . vegam_store_faq( 'faq' ) . '</div></div>';
}

/** Choose a plan and a template. The next page takes the payment. */
function vegam_store_b_order() {
	$plans = vegam_store_plans();
	$all   = vegam_store_templates();
	if ( ! $plans ) {
		return '<p>' . esc_html__( 'The templates will be here soon.', 'vegam-store' ) . '</p>';
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- only picks what is shown first.
	$plan = isset( $_GET['plan'] ) && is_scalar( $_GET['plan'] ) ? sanitize_key( $_GET['plan'] ) : '';
	$pick = isset( $_GET['template'] ) && is_scalar( $_GET['template'] ) ? vegam_store_template( absint( $_GET['template'] ) ) : null;
	// phpcs:enable
	$plan = in_array( $plan, wp_list_pluck( $plans, 'key' ), true ) ? $plan : $plans[0]['key'];
	$pick = $pick ? $pick : ( $all ? $all[0] : null );
	$rad  = '';
	$data = array();
	foreach ( $plans as $p ) {
		$rad                .= '<label><input type="radio" name="buy" value="' . esc_attr( $p['key'] ) . '"' . checked( $p['key'], $plan, false ) . '><b>' . esc_html( $p['name'] ) . '</b><b>' . esc_html( $p['price'] ) . '</b><small>' . esc_html( $p['text'] ) . '</small></label>';
		$data[ $p['key'] ] = array( 'name' => $p['name'], 'price' => $p['price'], 'ask' => $p['ask'] );
	}
	$opt   = '';
	$tiles = '';
	$bars  = '';
	$price = array();
	foreach ( $all as $p ) {
		$id           = $p->get_id();
		$kind         = vegam_store_get( $id, 'business' );
		$opt         .= '<option value="' . $id . '"' . selected( $pick->get_id(), $id, false ) . '>' . esc_html( $p->get_name() . ( $kind ? ', ' . strtolower( $kind ) : '' ) ) . '</option>';
		$tiles       .= '<div class="ti" data-tile="' . $id . '" hidden style="' . vegam_store_colours( $id ) . ';margin-bottom:16px"><div class="p">' . vegam_store_frame( $id, 'd' ) . vegam_store_frame( $id, 'm' ) . '</div></div>';
		$bars        .= '<i style="' . vegam_store_colours( $id ) . ';background:var(--f)"></i>';
		$price[ $id ] = array( 'name' => $p->get_name(), 'price' => vegam_store_price( $p ) );
	}
	return '<div class="two" data-order="' . esc_attr( wp_json_encode( array( 'plans' => $data, 'templates' => $price ) ) ) . '"><form class="f" method="get" action="' . esc_url( home_url( '/' ) ) . '"><div class="wd op">' . $rad . '</div>' . ( $opt ? '<label class="wd" data-ask>' . esc_html__( 'Template', 'vegam-store' ) . '<select name="template">' . $opt . '</select></label>' : '' )
		/* translators: %s: price */
		. '<div class="wd"><button class="btn" data-pay="' . esc_attr__( 'Continue, %s', 'vegam-store' ) . '">' . esc_html__( 'Continue', 'vegam-store' ) . '</button></div></form>'
		. '<aside>' . $tiles . '<div class="bars" data-bars hidden>' . $bars . '</div><div class="sm"><div class="row"><span data-plan></span><b data-price></b></div><div class="row" data-ask><span>' . esc_html__( 'Template', 'vegam-store' ) . '</span><b data-template></b></div><div class="row tot"><span>' . esc_html__( 'Total', 'vegam-store' ) . '</span><span data-price></span></div></div></aside></div>';
}

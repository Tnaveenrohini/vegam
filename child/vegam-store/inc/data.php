<?php
/**
 * Queries and small helpers.
 *
 * Templates are products in the category "templates". Plans are products in the category "plans".
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 1234567 -> ₹12,34,567. Another currency is shown the WooCommerce way. */
function vegam_store_money( $n ) {
	if ( vegam_store_has_woo() && 'INR' !== get_woocommerce_currency() ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $n ) ), ENT_QUOTES, 'UTF-8' );
	}
	$whole = (string) floor( (float) $n );
	$paise = round( ( (float) $n - floor( (float) $n ) ) * 100 );
	$last  = substr( $whole, -3 );
	$rest  = substr( $whole, 0, -3 );
	return '₹' . ( $rest ? preg_replace( '/\B(?=(\d{2})+(?!\d))/', ',', $rest ) . ',' : '' ) . $last . ( $paise ? sprintf( '.%02d', $paise ) : '' );
}

/** Products of one category, in menu order. */
function vegam_store_products( $cat ) {
	static $seen = array();
	if ( ! vegam_store_has_woo() ) {
		return array();
	}
	if ( ! isset( $seen[ $cat ] ) ) {
		$seen[ $cat ] = wc_get_products( array( 'status' => 'publish', 'limit' => 60, 'category' => array( $cat ), 'orderby' => 'menu_order', 'order' => 'ASC' ) );
	}
	return $seen[ $cat ];
}

function vegam_store_templates() {
	return vegam_store_products( 'templates' );
}

/** The template with this ID, or null. */
function vegam_store_template( $id ) {
	foreach ( vegam_store_templates() as $p ) {
		if ( $p->get_id() === (int) $id ) {
			return $p;
		}
	}
	return null;
}

function vegam_store_price( $p ) {
	return vegam_store_money( wc_get_price_to_display( $p ) );
}

/** "from ₹500" when templates have different prices, else "₹500". */
function vegam_store_from() {
	$all = array_map( 'wc_get_price_to_display', vegam_store_templates() );
	if ( ! $all ) {
		return '';
	}
	/* translators: %s: price */
	return min( $all ) === max( $all ) ? vegam_store_money( min( $all ) ) : sprintf( __( 'from %s', 'vegam-store' ), vegam_store_money( min( $all ) ) );
}

/** Plans as rows: key, name, price, line, points, highlighted, asks for a template. The first is "one template". */
function vegam_store_plans() {
	$out = array();
	if ( vegam_store_templates() ) {
		$out[] = array(
			'key'    => 'one',
			'name'   => vegam_store_opt( 'one_name' ),
			'price'  => vegam_store_from(),
			'text'   => vegam_store_opt( 'one_text' ),
			'points' => vegam_store_opt( 'one_points' ),
			'best'   => false,
			'ask'    => true,
		);
	}
	foreach ( vegam_store_products( 'plans' ) as $p ) {
		$out[] = array(
			'key'    => (string) $p->get_id(),
			'name'   => $p->get_name(),
			'price'  => vegam_store_price( $p ),
			'text'   => wp_strip_all_tags( $p->get_short_description() ),
			'points' => vegam_store_get( $p->get_id(), 'points' ),
			'best'   => $p->is_featured(),
			'ask'    => (bool) vegam_store_get( $p->get_id(), 'ask' ),
		);
	}
	return $out;
}

function vegam_store_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p && 'publish' === $p->post_status ? get_permalink( $p ) : '';
}

function vegam_store_shop_url() {
	return vegam_store_has_woo() ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}

/** The order page with a plan and a template already chosen. */
function vegam_store_order_url( $plan = '', $template = '' ) {
	$u = vegam_store_page_url( 'order' );
	return add_query_arg( array_filter( array( 'plan' => $plan, 'template' => $template ) ), $u ? $u : vegam_store_shop_url() );
}

/** Straight to the pay page. */
function vegam_store_buy_url( $plan, $template = '' ) {
	return add_query_arg( array_filter( array( 'buy' => $plan, 'template' => $template ) ), home_url( '/' ) );
}

function vegam_store_wa( $text = '' ) {
	return 'https://wa.me/' . vegam_store_opt( 'whatsapp' ) . ( $text ? '?text=' . rawurlencode( $text ) : '' );
}

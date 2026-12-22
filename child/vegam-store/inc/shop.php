<?php
/**
 * Buying: one plan at a time, straight to a short pay form.
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** /?buy=one&template=12 or /?buy=34&template=12: put that in an empty cart and open the pay page. */
add_action(
	'template_redirect',
	function () {
		if ( ! vegam_store_has_woo() ) {
			return;
		}
		if ( is_cart() ) {
			wp_safe_redirect( vegam_store_order_url() );
			exit;
		}
		// WooCommerce's first, empty shop page, after another page became the shop.
		if ( is_page( 'shop' ) && ! is_shop() && '' === trim( get_queried_object()->post_content ) ) {
			wp_safe_redirect( vegam_store_shop_url(), 301 );
			exit;
		}
		if ( ! isset( $_GET['buy'] ) || ! is_scalar( $_GET['buy'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- like WooCommerce's own add-to-cart links.
			return;
		}
		nocache_headers();
		$plan = sanitize_key( $_GET['buy'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$pick = isset( $_GET['template'] ) && is_scalar( $_GET['template'] ) ? vegam_store_template( absint( $_GET['template'] ) ) : null; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$p    = null;
		$data = array();
		if ( 'one' === $plan ) {
			$p = $pick;
		} else {
			foreach ( vegam_store_products( 'plans' ) as $x ) {
				$p = $x->get_id() === (int) $plan ? $x : $p;
			}
			if ( $p && vegam_store_get( $p->get_id(), 'ask' ) ) {
				if ( $pick ) {
					$data['vegam_template'] = $pick->get_name();
				} else {
					$p = null;
				}
			}
		}
		if ( ! $p || ! $p->is_purchasable() ) {
			wp_safe_redirect( vegam_store_order_url( $plan ) );
			exit;
		}
		WC()->cart->empty_cart();
		WC()->cart->add_to_cart( $p->get_id(), 1, 0, array(), $data );
		wp_safe_redirect( wc_get_checkout_url() );
		exit;
	},
	1
);

/* The chosen template is shown on the pay page, in the order and in the emails. */
add_filter(
	'woocommerce_get_item_data',
	function ( $rows, $item ) {
		if ( ! empty( $item['vegam_template'] ) ) {
			$rows[] = array(
				'key'   => __( 'Template', 'vegam-store' ),
				'value' => $item['vegam_template'],
			);
		}
		return $rows;
	},
	10,
	2
);
add_action(
	'woocommerce_checkout_create_order_line_item',
	function ( $line, $key, $item ) {
		if ( ! empty( $item['vegam_template'] ) ) {
			$line->add_meta_data( __( 'Template', 'vegam-store' ), $item['vegam_template'], true );
		}
	},
	10,
	3
);

/**
 * Name, WhatsApp number and email are enough for a download.
 * Need the full address for your bills? add_filter( 'vegam_store_short_form', '__return_false' );
 */
function vegam_store_short_form() {
	return apply_filters( 'vegam_store_short_form', ! WC()->cart || ! WC()->cart->needs_shipping() );
}
add_filter(
	'woocommerce_checkout_fields',
	function ( $f ) {
		if ( ! vegam_store_short_form() ) {
			return $f;
		}
		$b = $f['billing'];

		$b['billing_first_name']['label'] = __( 'Name', 'vegam-store' );
		$b['billing_first_name']['class'] = array( 'form-row-wide' );
		$b['billing_phone']               = array_merge(
			isset( $b['billing_phone'] ) ? $b['billing_phone'] : array( 'type' => 'tel', 'validate' => array( 'phone' ), 'autocomplete' => 'tel' ),
			array(
				'label'    => __( 'WhatsApp number', 'vegam-store' ),
				'required' => true,
				'class'    => array( 'form-row-wide' ),
				'priority' => 20,
			)
		);
		$b['billing_email']['label']      = __( 'Email, for the download links', 'vegam-store' );
		$b['billing_email']['priority']   = 30;

		$f['billing'] = array_intersect_key( $b, array_flip( array( 'billing_first_name', 'billing_phone', 'billing_email' ) ) );
		$f['order']   = array();
		return $f;
	},
	20
);
add_filter( 'woocommerce_enable_order_notes_field', '__return_false' );

/** WooCommerce's own styles are only needed where WooCommerce draws the page. */
add_filter(
	'woocommerce_enqueue_styles',
	function ( $styles ) {
		return is_checkout() || is_account_page() ? $styles : array();
	}
);

/** "Pay ₹500" on the button. */
add_filter(
	'woocommerce_order_button_text',
	function ( $text ) {
		/* translators: %s: price */
		return WC()->cart && WC()->cart->get_total( 'edit' ) > 0 ? sprintf( __( 'Pay %s', 'vegam-store' ), vegam_store_money( WC()->cart->get_total( 'edit' ) ) ) : $text;
	}
);

/** There is no address in the short form, so do not call it one. */
add_filter(
	'gettext_woocommerce',
	function ( $out, $text ) {
		return in_array( $text, array( 'Billing details', 'Billing address' ), true ) && ! is_admin() && vegam_store_short_form() ? __( 'Your details', 'vegam-store' ) : $out;
	},
	10,
	2
);
add_filter(
	'gettext_with_context_woocommerce',
	function ( $out, $text ) {
		return 'Billing %s' === $text ? '%s' : $out; // "Name is a required field", not "Billing Name is…".
	},
	10,
	2
);

/** Links do not run out, so leave those two columns off the thank you page. */
add_filter(
	'woocommerce_account_downloads_columns',
	function ( $c ) {
		unset( $c['download-remaining'], $c['download-expires'] );
		return $c;
	}
);

/** WooCommerce's scripts and jQuery are only needed on its own pages. Buying here is a plain link. */
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! vegam_store_has_woo() || is_checkout() || is_account_page() ) {
			return;
		}
		foreach ( array( 'woocommerce', 'wc-add-to-cart', 'wc-single-product', 'wc-cart-fragments', 'wc-jquery-blockui', 'jquery-blockui' ) as $h ) {
			wp_dequeue_script( $h );
		}
		wp_dequeue_style( 'wc-blocks-style' );
	},
	99
);

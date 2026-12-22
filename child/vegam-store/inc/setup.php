<?php
/**
 * WooCommerce support, the menu, and warnings the owner needs.
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'woocommerce' );
		add_post_type_support( 'page', 'excerpt' );
		register_nav_menus( array( 'store-main' => __( 'Store: main menu', 'vegam-store' ) ) );
	}
);

function vegam_store_has_woo() {
	return function_exists( 'WC' ) && function_exists( 'wc_get_products' );
}

add_action(
	'admin_notices',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! vegam_store_has_woo() ) {
			echo '<div class="notice notice-warning"><p>' . esc_html__( 'Vegam Store needs the free WooCommerce plugin to show prices and take payments.', 'vegam-store' ) . ' <a href="' . esc_url( admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ) . '">' . esc_html__( 'Install WooCommerce', 'vegam-store' ) . '</a></p></div>';
			return;
		}
		// A buyer would pay and get nothing, so say it on every admin page.
		$empty = array();
		foreach ( wc_get_products( array( 'limit' => 100, 'status' => 'publish', 'downloadable' => true ) ) as $p ) {
			if ( ! $p->get_downloads() ) {
				$empty[] = '<a href="' . esc_url( (string) get_edit_post_link( $p->get_id() ) ) . '">' . esc_html( $p->get_name() ) . '</a>';
			}
		}
		if ( $empty ) {
			echo '<div class="notice notice-error"><p><b>' . esc_html__( 'These products have no zip file, so a buyer would get nothing:', 'vegam-store' ) . '</b> ' . implode( ', ', $empty ) . '</p><p>' . esc_html__( 'Open each one. Under Product data, General, add the files in “Downloadable files”.', 'vegam-store' ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		}
	}
);

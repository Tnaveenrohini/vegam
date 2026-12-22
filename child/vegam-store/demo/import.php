<?php
/**
 * Vegam Store demo content. Runs from Appearance > Demo content (inc/demo.php), or from blueprint-store.json.
 * Needs WooCommerce. Prices, phone number and policies are samples.
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) || get_option( 'vegam_store_demo' ) || ! vegam_store_has_woo() ) {
	return;
}

if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_set_current_user( 1 );
}

$vo_all = json_decode( file_get_contents( __DIR__ . '/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
$vo_old = wc_get_products( array( 'limit' => 1, 'return' => 'ids', 'status' => 'any' ) );

update_option( 'blogname', 'Vegam' );
update_option( 'blogdescription', 'WordPress templates for small businesses in Telugu states. Made to be run from a phone.' );
update_option(
	'vegam_store',
	array(
		'note'  => 'Demo store. Prices, contact details and policies are samples.',
		'phone' => '+91 00000 00000',
		'email' => 'hello@example.com',
	)
);

/* A shop that has nothing yet gets rupees, and buyers need no account. */
if ( ! $vo_old ) {
	update_option( 'woocommerce_currency', 'INR' );
	update_option( 'woocommerce_price_num_decimals', '0' );
	update_option( 'woocommerce_default_country', 'IN:AP' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_downloads_require_login', 'no' );
}

$vo_cat = array();
foreach ( array( 'templates' => 'Templates', 'plans' => 'Plans' ) as $vo_slug => $vo_name ) {
	$vo_t = get_term_by( 'slug', $vo_slug, 'product_cat' );
	if ( ! $vo_t ) {
		$vo_t = get_term( wp_insert_term( $vo_name, 'product_cat', array( 'slug' => $vo_slug ) )['term_id'] );
	}
	$vo_cat[ $vo_slug ] = $vo_t->term_id;
}

/* Playground only: a small text file stands in for the real zip. */
$vo_file = '';
if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	$vo_dir = wp_upload_dir()['basedir'] . '/woocommerce_uploads';
	wp_mkdir_p( $vo_dir );
	file_put_contents( $vo_dir . '/sample-download.txt', "This is a sample file. The real store gives the template zip here.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$vo_file = wp_upload_dir()['baseurl'] . '/woocommerce_uploads/sample-download.txt';
}

foreach ( array( 'templates', 'plans' ) as $vo_kind ) {
	foreach ( $vo_all[ $vo_kind ] as $vo_n => $vo_i ) {
		$vo_p = new WC_Product_Simple();
		$vo_p->set_name( $vo_i['title'] );
		$vo_p->set_slug( $vo_i['slug'] );
		$vo_p->set_status( 'publish' );
		$vo_p->set_short_description( $vo_i['excerpt'] );
		$vo_p->set_regular_price( (string) $vo_i['price'] );
		$vo_p->set_virtual( true );
		$vo_p->set_sold_individually( true );
		$vo_p->set_reviews_allowed( false );
		$vo_p->set_category_ids( array( $vo_cat[ $vo_kind ] ) );
		$vo_p->set_menu_order( $vo_n + 1 );
		$vo_p->set_featured( ! empty( $vo_i['best'] ) );
		$vo_p->set_catalog_visibility( 'plans' === $vo_kind ? 'hidden' : 'visible' );
		if ( empty( $vo_i['meta']['ask'] ) ) {
			$vo_p->set_downloadable( true );
			if ( $vo_file ) {
				$vo_d = new WC_Product_Download();
				$vo_d->set_id( wp_generate_uuid4() );
				$vo_d->set_name( 'Sample file' );
				$vo_d->set_file( $vo_file );
				$vo_p->set_downloads( array( $vo_d ) );
			}
		}
		vegam_store_save( $vo_p->save(), $vo_i['meta'] );
	}
}

$vo_ids = array();
foreach ( $vo_all['pages'] as $vo_slug => $vo_pg ) {
	$vo_ids[ $vo_slug ] = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_title' => $vo_pg[0], 'post_name' => $vo_slug, 'post_content' => $vo_pg[1], 'post_excerpt' => $vo_pg[2], 'post_status' => 'publish', 'post_author' => 1, 'comment_status' => 'closed' ) ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $vo_ids['home'] );
if ( $vo_ids['privacy'] && 'publish' !== get_post_status( (int) get_option( 'wp_page_for_privacy_policy' ) ) ) {
	update_option( 'wp_page_for_privacy_policy', $vo_ids['privacy'] ); // The pay page links to it. WordPress's own is an unpublished draft.
}
if ( $vo_ids['templates'] && ! $vo_old ) {
	update_option( 'woocommerce_shop_page_id', $vo_ids['templates'] );
}

/* The short pay form is WooCommerce's shortcode. A page the owner has changed stays as it is. */
$vo_pay = get_post( wc_get_page_id( 'checkout' ) );
if ( ! $vo_pay ) {
	update_option( 'woocommerce_checkout_page_id', wp_insert_post( array( 'post_type' => 'page', 'post_title' => 'Checkout', 'post_name' => 'checkout', 'post_content' => "<!-- wp:shortcode -->\n[woocommerce_checkout]\n<!-- /wp:shortcode -->", 'post_status' => 'publish', 'post_author' => 1 ) ) );
} elseif ( ! $vo_old && false !== strpos( $vo_pay->post_content, 'wp:woocommerce/checkout' ) ) {
	wp_update_post( array( 'ID' => $vo_pay->ID, 'post_content' => "<!-- wp:shortcode -->\n[woocommerce_checkout]\n<!-- /wp:shortcode -->" ) );
}

/* Playground only: open the store and let visitors finish an order without money. */
if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_cod_settings', array( 'enabled' => 'yes', 'title' => 'Test order, no money', 'description' => 'This is a demo. On the real store, UPI and cards show here.', 'instructions' => '', 'enable_for_methods' => array(), 'enable_for_virtual' => 'yes' ) );
}

flush_rewrite_rules();
update_option( 'woocommerce_queue_flush_rewrite_rules', 'yes' ); // The new shop address works from the next page load.
update_option( 'vegam_store_demo', 1 );

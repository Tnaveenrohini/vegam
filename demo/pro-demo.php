<?php
/**
 * Vegam Pro demo settings and a "Pro features" page, for WordPress Playground only.
 * Uses placeholder numbers and a placeholder UPI ID.
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'vegam_pro_default_hours' ) || get_option( 'vegam_pro_demo_done' ) ) {
	return;
}

$vegam_hours = vegam_pro_default_hours();
foreach ( $vegam_hours as $vegam_d => $vegam_h ) {
	$vegam_hours[ $vegam_d ] = array(
		'open'   => '06:00',
		'close'  => '22:00',
		'closed' => 0,
	);
}
update_option(
	'vegam_pro_settings',
	array(
		'phone'      => '+910000000000',
		'whatsapp'   => '',
		'message'    => 'Hi, I saw the Vegam demo.',
		'address'    => 'Main Road, Your Town',
		'float_on'   => 1,
		'float_side' => 'right',
		'bar_on'     => 1,
		'upi_id'     => 'yourname@yourbank',
		'upi_name'   => 'Vegam Demo Shop',
		'hours'      => $vegam_hours,
		'offer_on'   => 1,
		'offer_text' => 'Sample offer: 10% off on all orders this week',
		'offer_link' => '',
		'offer_end'  => wp_date( 'Y-m-d', time() + 6 * DAY_IN_SECONDS ),
	)
);

$vegam_content = '<!-- wp:heading -->
<h2 class="wp-block-heading">Open now badge</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Shows Open or Closed from your opening hours, with the next time.</p>
<!-- /wp:paragraph -->

<!-- wp:vegam-pro/open-status /-->

<!-- wp:heading -->
<h2 class="wp-block-heading">UPI Pay block</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Customers scan the QR code or tap Pay on their phone. This demo uses a placeholder UPI ID, so do not pay.</p>
<!-- /wp:paragraph -->

<!-- wp:vegam-pro/upi-pay {"amount":"199","note":"Demo order"} /-->

<!-- wp:heading -->
<h2 class="wp-block-heading">Also in Vegam Pro</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Offer bar with countdown, at the top of this page.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>WhatsApp button on desktop, and a Call, WhatsApp and Directions bar on phones.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Site Library: in the dashboard, open Vegam Pro, then Site Library, and import any design in one click.</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->';

$vegam_pro_page = wp_insert_post(
	array(
		'post_title'   => 'Pro features',
		'post_content' => $vegam_content,
		'post_status'  => 'publish',
		'post_type'    => 'page',
	)
);

/* Add the page to the main menu, before About. */
$vegam_nav = get_posts(
	array(
		'post_type'   => 'wp_navigation',
		'numberposts' => 1,
		'title'       => 'Main menu',
	)
);
if ( $vegam_nav && $vegam_pro_page ) {
	$vegam_link = '<!-- wp:navigation-link {"label":"Pro","url":"' . esc_url( get_permalink( $vegam_pro_page ) ) . '"} /-->';
	$vegam_body = $vegam_nav[0]->post_content;
	$vegam_at   = strpos( $vegam_body, '<!-- wp:navigation-link {"label":"About"' );
	$vegam_body = false === $vegam_at ? $vegam_body . $vegam_link : substr_replace( $vegam_body, $vegam_link, $vegam_at, 0 );
	wp_update_post(
		array(
			'ID'           => $vegam_nav[0]->ID,
			'post_content' => $vegam_body,
		)
	);
}

update_option( 'vegam_pro_demo_done', 1 );

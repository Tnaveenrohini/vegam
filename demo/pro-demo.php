<?php
/**
 * Vegam Pro demo settings, for WordPress Playground only. No sample pages.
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
		'float_on'   => 0, // Off so the Sports demo stays clean. Turn on under Vegam Pro.
		'float_side' => 'right',
		'bar_on'     => 0,
		'upi_id'     => 'yourname@yourbank',
		'upi_name'   => 'Vegam Demo Shop',
		'hours'      => $vegam_hours,
		'offer_on'   => 0,
		'offer_text' => 'Sample offer: 10% off on all orders this week',
		'offer_link' => '',
		'offer_end'  => wp_date( 'Y-m-d', time() + 6 * DAY_IN_SECONDS ),
	)
);

update_option( 'vegam_pro_demo_done', 1 );

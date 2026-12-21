<?php
/**
 * Title: Contact page
 * Slug: vegam/page-contact
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_cta( __( 'Talk to us', 'vegam' ), __( 'Call, WhatsApp, or visit us at the address below.', 'vegam' ) )
	. vegam_block_timings( __( 'When we are open', 'vegam' ), array(
		array( __( 'Monday to Saturday', 'vegam' ), __( '9:00 AM to 9:00 PM', 'vegam' ) ),
		array( __( 'Sunday', 'vegam' ), __( 'Closed', 'vegam' ) ),
	) )
	. vegam_block_faq( __( 'Find us', 'vegam' ), array(
		array( __( 'Address', 'vegam' ), __( 'Main Road, near the bus stand, Your Town.', 'vegam' ) ),
		array( __( 'Parking', 'vegam' ), __( 'Two-wheeler parking in front of the shop.', 'vegam' ) ),
	) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

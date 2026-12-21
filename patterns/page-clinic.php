<?php
/**
 * Title: Clinic home page
 * Slug: vegam/page-clinic
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Family clinic', 'vegam' ),
		'title'     => __( 'Caring doctors, close to home', 'vegam' ),
		'text'      => __( 'General consultation, child care and lab tests under one roof.', 'vegam' ),
		'primary'   => __( 'Book an appointment', 'vegam' ),
		'secondary' => __( 'WhatsApp the clinic', 'vegam' ),
		'emoji'     => '🩺',
		'from'      => '#b5f0ef',
		'to'        => '#138a8a',
	) )
	. vegam_block_cards( __( 'Services', 'vegam' ), __( 'Sample list. Add your own services.', 'vegam' ), array(
		array( __( 'General consultation', 'vegam' ), __( 'Fever, BP, sugar check-ups', 'vegam' ), '' ),
		array( __( 'Child care', 'vegam' ), __( 'Vaccination and growth check-ups', 'vegam' ), '' ),
		array( __( 'Lab tests', 'vegam' ), __( 'Blood tests with reports on WhatsApp', 'vegam' ), '' ),
	) )
	. vegam_block_timings( __( 'Clinic timings', 'vegam' ), array(
		array( __( 'Monday to Saturday', 'vegam' ), __( '9:00 AM to 1:00 PM, 5:00 PM to 9:00 PM', 'vegam' ) ),
		array( __( 'Sunday', 'vegam' ), __( '10:00 AM to 12:00 PM', 'vegam' ) ),
	) )
	. vegam_block_faq( __( 'Before your visit', 'vegam' ), array(
		array( __( 'Do I need an appointment?', 'vegam' ), __( 'Walk-ins are welcome. Booking saves waiting time.', 'vegam' ) ),
		array( __( 'What should I bring?', 'vegam' ), __( 'Old prescriptions and reports, if you have them.', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Book your visit', 'vegam' ), __( 'Call or WhatsApp to pick a time.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

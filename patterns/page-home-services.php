<?php
/**
 * Title: Home repair services home page
 * Slug: vegam/page-home-services
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Plumber · Electrician · AC repair', 'vegam' ),
		'title'     => __( 'Home repairs at your door within 2 hours', 'vegam' ),
		'text'      => __( 'Trained, verified workers. Fixed prices before we start. 30-day service warranty.', 'vegam' ),
		'primary'   => __( 'Call a technician', 'vegam' ),
		'secondary' => __( 'Book on WhatsApp', 'vegam' ),
		'emoji'     => '🔧',
		'from'      => '#bfdbfe',
		'to'        => '#1d4ed8',
	) )
	. vegam_block_cards( __( 'Services and prices', 'vegam' ), __( 'Visiting charge is free if you book the repair.', 'vegam' ), array(
		array( __( 'Tap and leak repair', 'vegam' ), __( 'Kitchen and bathroom taps, pipe leaks', 'vegam' ), __( 'From ₹199', 'vegam' ) ),
		array( __( 'Fan and switch repair', 'vegam' ), __( 'Fans, switches, MCB and wiring', 'vegam' ), __( 'From ₹149', 'vegam' ) ),
		array( __( 'AC service', 'vegam' ), __( 'Jet wash, gas check, cooling test', 'vegam' ), '₹599' ),
	) )
	. vegam_block_features( __( 'How it works', 'vegam' ), array(
		array( '📞', __( 'Call or WhatsApp', 'vegam' ), __( 'Tell us the problem and your area.', 'vegam' ) ),
		array( '🧰', __( 'Technician visits', 'vegam' ), __( 'We tell you the price before any work.', 'vegam' ) ),
		array( '✅', __( 'Pay after work', 'vegam' ), __( 'UPI or cash, with a bill and warranty.', 'vegam' ) ),
	) )
	. vegam_block_timings( __( 'Working hours', 'vegam' ), array(
		array( __( 'Monday to Saturday', 'vegam' ), __( '8:00 AM to 9:00 PM', 'vegam' ) ),
		array( __( 'Sunday', 'vegam' ), __( '9:00 AM to 2:00 PM', 'vegam' ) ),
		array( __( 'Emergency', 'vegam' ), __( '24 hours, extra charge', 'vegam' ) ),
	) )
	. vegam_block_faq( __( 'Questions people ask', 'vegam' ), array(
		array( __( 'Do you bring spare parts?', 'vegam' ), __( 'Yes, common parts. We show you the part price first.', 'vegam' ) ),
		array( __( 'What if the problem comes back?', 'vegam' ), __( 'We fix it free within 30 days.', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Something broken at home?', 'vegam' ), __( 'Call now, a technician can come today.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

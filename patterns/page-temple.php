<?php
/**
 * Title: Temple and events home page
 * Slug: vegam/page-temple
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'శ్రీ దేవాలయం · Temple', 'vegam' ),
		'title'     => __( 'Daily pooja, festivals and seva timings', 'vegam' ),
		'text'      => __( 'Join us for darshan, annadanam and festival celebrations.', 'vegam' ),
		'primary'   => __( 'Call the temple office', 'vegam' ),
		'secondary' => __( 'Get updates on WhatsApp', 'vegam' ),
		'emoji'     => '🪔',
		'from'      => '#ffe082',
		'to'        => '#e65100',
	) )
	. vegam_block_timings( __( 'Darshan timings', 'vegam' ), array(
		array( __( 'Morning', 'vegam' ), __( '6:00 AM to 12:00 PM', 'vegam' ) ),
		array( __( 'Evening', 'vegam' ), __( '4:00 PM to 8:30 PM', 'vegam' ) ),
	) )
	. vegam_block_cards( __( 'Sevas', 'vegam' ), __( 'Sample list. Add your temple\'s sevas.', 'vegam' ), array(
		array( __( 'Archana', 'vegam' ), __( 'Daily, at any time during darshan', 'vegam' ), '' ),
		array( __( 'Abhishekam', 'vegam' ), __( 'Every Monday morning', 'vegam' ), '' ),
		array( __( 'Annadanam', 'vegam' ), __( 'Every Sunday after the noon pooja', 'vegam' ), '' ),
	) )
	. vegam_block_faq( __( 'Upcoming festivals', 'vegam' ), array(
		array( __( 'Festival name and date', 'vegam' ), __( 'Write the date, timings and special pooja details here.', 'vegam' ) ),
		array( __( 'Next festival', 'vegam' ), __( 'Add as many festivals as you need.', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Stay connected', 'vegam' ), __( 'Get festival updates on WhatsApp.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

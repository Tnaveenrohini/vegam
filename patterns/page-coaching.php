<?php
/**
 * Title: Coaching centre home page
 * Slug: vegam/page-coaching
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Admissions open', 'vegam' ),
		'title'     => __( 'Coaching for Intermediate, EAMCET and NEET', 'vegam' ),
		'text'      => __( 'Small batches, weekly tests, and teachers who answer every doubt.', 'vegam' ),
		'primary'   => __( 'Book a free demo class', 'vegam' ),
		'secondary' => __( 'Ask on WhatsApp', 'vegam' ),
		'emoji'     => '📚',
		'from'      => '#a7c4ff',
		'to'        => '#3a5bd9',
	) )
	. vegam_block_cards( __( 'Courses', 'vegam' ), __( 'Fees per year. Sample prices.', 'vegam' ), array(
		array( __( 'Intermediate MPC', 'vegam' ), __( 'Maths, Physics, Chemistry with board prep', 'vegam' ), '₹24,000' ),
		array( __( 'EAMCET crash course', 'vegam' ), __( '60 days, daily tests, rank analysis', 'vegam' ), '₹9,500' ),
		array( __( 'NEET long term', 'vegam' ), __( 'Biology focus with full mock tests', 'vegam' ), '₹45,000' ),
	) )
	. vegam_block_features( __( 'How we teach', 'vegam' ), array(
		array( '👩‍🏫', __( 'Small batches', 'vegam' ), __( 'Up to 30 students, so every student is seen.', 'vegam' ) ),
		array( '📝', __( 'Weekly tests', 'vegam' ), __( 'Marks shared with parents every Sunday.', 'vegam' ) ),
		array( '💬', __( 'Doubt sessions', 'vegam' ), __( 'Daily one-hour doubt clearing after class.', 'vegam' ) ),
	) )
	. vegam_block_testimonials( __( 'Students and parents', 'vegam' ), array(
		array( __( 'Sample review: replace with a real student\'s words.', 'vegam' ), __( 'Student name, batch', 'vegam' ) ),
		array( __( 'Sample review: replace with a real parent\'s words.', 'vegam' ), __( 'Parent name', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Join a free demo class', 'vegam' ), __( 'Call us to book a seat for this Saturday.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

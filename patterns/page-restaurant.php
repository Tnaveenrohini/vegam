<?php
/**
 * Title: Restaurant home page
 * Slug: vegam/page-restaurant
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Family restaurant · Andhra meals', 'vegam' ),
		'title'     => __( 'Spicy biryani and full meals, made fresh', 'vegam' ),
		'text'      => __( 'Dine in with family or order to your home. Party orders taken.', 'vegam' ),
		'primary'   => __( 'Reserve a table', 'vegam' ),
		'secondary' => __( 'Order on WhatsApp', 'vegam' ),
		'emoji'     => '🍛',
		'from'      => '#ffcf8a',
		'to'        => '#c0392b',
	) )
	. vegam_block_cards( __( 'Chef\'s specials', 'vegam' ), __( 'Sample prices. Change them anytime.', 'vegam' ), array(
		array( __( 'Chicken dum biryani', 'vegam' ), __( 'Slow cooked, served with raita and salan', 'vegam' ), '₹220' ),
		array( __( 'Andhra full meals', 'vegam' ), __( 'Rice, pappu, two curries, rasam, curd, pickle', 'vegam' ), '₹160' ),
		array( __( 'Gongura mutton', 'vegam' ), __( 'Tender mutton in tangy gongura masala', 'vegam' ), '₹320' ),
	) )
	. vegam_block_features( __( 'Why families come back', 'vegam' ), array(
		array( '👨‍👩‍👧', __( 'Family seating', 'vegam' ), __( 'AC hall with space for big groups.', 'vegam' ) ),
		array( '🎉', __( 'Party orders', 'vegam' ), __( 'Birthdays and functions, 20 to 500 people.', 'vegam' ) ),
		array( '🛵', __( 'Home delivery', 'vegam' ), __( 'Hot food at your door within 5 km.', 'vegam' ) ),
	) )
	. vegam_block_timings( __( 'Timings', 'vegam' ), array(
		array( __( 'Lunch', 'vegam' ), __( '12:00 PM to 3:30 PM', 'vegam' ) ),
		array( __( 'Dinner', 'vegam' ), __( '7:00 PM to 11:00 PM', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Book a table for tonight', 'vegam' ), __( 'Call or WhatsApp us to reserve.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

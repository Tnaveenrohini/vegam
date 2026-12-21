<?php
/**
 * Title: Beauty salon home page
 * Slug: vegam/page-salon
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Unisex salon', 'vegam' ),
		'title'     => __( 'Look your best for every function', 'vegam' ),
		'text'      => __( 'Haircuts, facials and bridal makeup by trained stylists.', 'vegam' ),
		'primary'   => __( 'Book a slot', 'vegam' ),
		'secondary' => __( 'See prices on WhatsApp', 'vegam' ),
		'emoji'     => '💇',
		'from'      => '#ffc2dc',
		'to'        => '#c2185b',
	) )
	. vegam_block_cards( __( 'Popular services', 'vegam' ), __( 'Sample prices.', 'vegam' ), array(
		array( __( 'Haircut and styling', 'vegam' ), __( 'Wash, cut and blow dry', 'vegam' ), '₹250' ),
		array( __( 'Fruit facial', 'vegam' ), __( '45 minutes, glowing skin', 'vegam' ), '₹600' ),
		array( __( 'Bridal makeup', 'vegam' ), __( 'Trial session included', 'vegam' ), '₹8,000' ),
	) )
	. vegam_block_testimonials( __( 'Happy customers', 'vegam' ), array(
		array( __( 'Sample review: replace with a real customer\'s words.', 'vegam' ), __( 'Customer name', 'vegam' ) ),
		array( __( 'Sample review: one or two lines is enough.', 'vegam' ), __( 'Customer name', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Book your slot today', 'vegam' ), __( 'Weekends fill up fast. WhatsApp us to book.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

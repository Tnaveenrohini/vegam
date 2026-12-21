<?php
/**
 * Title: Portfolio home page
 * Slug: vegam/page-portfolio
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Photographer · Designer · Freelancer', 'vegam' ),
		'title'     => __( 'Hi, I make photos and designs people remember', 'vegam' ),
		'text'      => __( 'Wedding shoots, product photos and logo design. Based in Hyderabad, working everywhere.', 'vegam' ),
		'primary'   => __( 'Hire me', 'vegam' ),
		'secondary' => __( 'WhatsApp me', 'vegam' ),
		'emoji'     => '📸',
		'from'      => '#fed7aa',
		'to'        => '#9a3412',
	) )
	. vegam_block_tiles( __( 'Recent work', 'vegam' ), __( 'Replace each tile with your own photo.', 'vegam' ), array(
		array( '💍', __( 'Wedding · Ravi and Sita', 'vegam' ), '#fecdd3', '#f43f5e' ),
		array( '🍲', __( 'Food menu shoot', 'vegam' ), '#fed7aa', '#f97316' ),
		array( '🏷️', __( 'Logo for a bakery', 'vegam' ), '#fef08a', '#ca8a04' ),
		array( '👟', __( 'Product photos', 'vegam' ), '#bae6fd', '#0284c7' ),
		array( '🌄', __( 'Travel series', 'vegam' ), '#bbf7d0', '#16a34a' ),
		array( '🎂', __( 'Birthday shoot', 'vegam' ), '#e9d5ff', '#9333ea' ),
	) )
	. vegam_block_cards( __( 'Services', 'vegam' ), __( 'Sample prices.', 'vegam' ), array(
		array( __( 'Wedding photography', 'vegam' ), __( 'Full day, 300 edited photos, album', 'vegam' ), __( 'From ₹35,000', 'vegam' ) ),
		array( __( 'Product photos', 'vegam' ), __( '20 photos on white background', 'vegam' ), '₹4,000' ),
		array( __( 'Logo design', 'vegam' ), __( '3 ideas, 2 rounds of changes', 'vegam' ), '₹3,500' ),
	) )
	. vegam_block_testimonials( __( 'Kind words', 'vegam' ), array(
		array( __( 'Every photo from our wedding feels like a memory.', 'vegam' ), __( 'Sita and Ravi', 'vegam' ) ),
		array( __( 'Our menu photos made people order more.', 'vegam' ), __( 'Cafe owner', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Got a project?', 'vegam' ), __( 'Send me the date and what you need.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

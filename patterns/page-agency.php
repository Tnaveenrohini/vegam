<?php
/**
 * Title: Digital agency home page
 * Slug: vegam/page-agency
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Websites · Social media · Ads', 'vegam' ),
		'title'     => __( 'We bring customers to small businesses online', 'vegam' ),
		'text'      => __( 'A fast website, a Google listing and Instagram posts that sell. One team, one monthly fee.', 'vegam' ),
		'primary'   => __( 'Get a free plan', 'vegam' ),
		'secondary' => __( 'Chat on WhatsApp', 'vegam' ),
		'emoji'     => '🚀',
		'from'      => '#a5f3fc',
		'to'        => '#0e7490',
	) )
	. vegam_block_stats( array(
		array( '120+', __( 'Websites made', 'vegam' ) ),
		array( '4.9★', __( 'Google rating', 'vegam' ) ),
		array( '6 yrs', __( 'In business', 'vegam' ) ),
	) )
	. vegam_block_features( __( 'What we do', 'vegam' ), array(
		array( '🌐', __( 'Websites', 'vegam' ), __( 'Fast WordPress sites that work on every phone.', 'vegam' ) ),
		array( '📣', __( 'Social media', 'vegam' ), __( 'Posts, reels and ads for Instagram and Facebook.', 'vegam' ) ),
		array( '📍', __( 'Google listing', 'vegam' ), __( 'Show up on Maps when people search near you.', 'vegam' ) ),
	) )
	. vegam_block_cards( __( 'Plans', 'vegam' ), __( 'Sample prices.', 'vegam' ), array(
		array( __( 'Starter', 'vegam' ), __( '5-page website, domain and hosting for a year', 'vegam' ), '₹9,999' ),
		array( __( 'Growth', 'vegam' ), __( 'Website, Google listing and 12 posts a month', 'vegam' ), __( '₹6,000 / month', 'vegam' ) ),
		array( __( 'Shop', 'vegam' ), __( 'Online store with UPI payments and 50 products', 'vegam' ), '₹24,999' ),
	) )
	. vegam_block_features( __( 'How we work', 'vegam' ), array(
		array( '1️⃣', __( 'Free call', 'vegam' ), __( 'Tell us about your business and goals.', 'vegam' ) ),
		array( '2️⃣', __( 'Plan and design', 'vegam' ), __( 'You see the design before we build it.', 'vegam' ) ),
		array( '3️⃣', __( 'Launch and grow', 'vegam' ), __( 'We go live and send a report every month.', 'vegam' ) ),
	) )
	. vegam_block_testimonials( __( 'Clients say', 'vegam' ), array(
		array( __( 'Calls from Google doubled in two months.', 'vegam' ), __( 'Owner, dental clinic', 'vegam' ) ),
		array( __( 'They post for us every week, we just run the shop.', 'vegam' ), __( 'Owner, sweet shop', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Let us plan your website', 'vegam' ), __( 'Free 15-minute call. No pressure.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

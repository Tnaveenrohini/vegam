<?php
/**
 * Title: Tech news home page
 * Slug: vegam/page-tech-news
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_ticker( __( 'Trending', 'vegam' ), array(
		__( 'New 5G phones under ₹15,000 this month', 'vegam' ),
		__( 'UPI Lite limit raised for small payments', 'vegam' ),
		__( 'Free AI tools every student should try', 'vegam' ),
	) )
	. vegam_block_news_lead( __( 'Top tech stories', 'vegam' ), 'tech-news', 21 )
	. vegam_block_tiles( __( 'Browse by topic', 'vegam' ), '', array(
		array( '📱', __( 'Mobiles', 'vegam' ), '#c7d2fe', '#818cf8' ),
		array( '💻', __( 'Laptops', 'vegam' ), '#bae6fd', '#38bdf8' ),
		array( '🤖', __( 'AI tools', 'vegam' ), '#ddd6fe', '#a78bfa' ),
		array( '🎮', __( 'Gaming', 'vegam' ), '#fecdd3', '#fb7185' ),
		array( '🛰️', __( 'Science', 'vegam' ), '#bbf7d0', '#4ade80' ),
		array( '💸', __( 'Apps and UPI', 'vegam' ), '#fde68a', '#f59e0b' ),
	), true )
	. vegam_block_post_grid( __( 'Latest news', 'vegam' ), 4, 6, 3, 31, '' )
	. vegam_block_products( __( 'Gadget reviews', 'vegam' ), __( 'Our honest score out of 10. Sample reviews.', 'vegam' ), array(
		array( '📱', __( 'Budget 5G phone', 'vegam' ), __( 'Great battery, average camera.', 'vegam' ), '8.4 / 10' ),
		array( '🎧', __( 'Wireless earbuds', 'vegam' ), __( 'Clear calls, 30 hours with the case.', 'vegam' ), '7.9 / 10' ),
		array( '⌚', __( 'Smart watch', 'vegam' ), __( 'Bright screen, basic fitness tracking.', 'vegam' ), '7.2 / 10' ),
		array( '💻', __( 'Student laptop', 'vegam' ), __( 'Light, fast enough for coding.', 'vegam' ), '8.8 / 10' ),
	), __( 'Read review', 'vegam' ), '#e0e7ff', '#a5b4fc' )
	. vegam_block_cta( __( 'Get tech news on WhatsApp', 'vegam' ), __( 'One short message every morning. Leave any time.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

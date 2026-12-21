<?php
/**
 * Title: News portal home page
 * Slug: vegam/page-news
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_ticker( __( 'Breaking', 'vegam' ), array(
		__( 'Heavy rain alert for coastal districts tomorrow', 'vegam' ),
		__( 'Inter results to be announced this week', 'vegam' ),
		__( 'New bus routes start from Monday', 'vegam' ),
	) )
	. vegam_block_news_lead( __( 'Top stories', 'vegam' ), 'news', 41 )
	. vegam_block_post_grid( __( 'More news', 'vegam' ), 0, 6, 3, 43, '', true )
	. vegam_block_tiles( __( 'Sections', 'vegam' ), '', array(
		array( '🏛️', __( 'Politics', 'vegam' ), '#fecaca', '#f87171' ),
		array( '🏏', __( 'Sports', 'vegam' ), '#bbf7d0', '#22c55e' ),
		array( '🎬', __( 'Cinema', 'vegam' ), '#fbcfe8', '#ec4899' ),
		array( '💼', __( 'Business', 'vegam' ), '#bfdbfe', '#3b82f6' ),
		array( '🌾', __( 'Farmers', 'vegam' ), '#fef08a', '#eab308' ),
		array( '🎓', __( 'Jobs and education', 'vegam' ), '#ddd6fe', '#8b5cf6' ),
	) )
	. vegam_block_testimonials( __( 'Opinion', 'vegam' ), array(
		array( __( 'Our town needs more bus stops near schools, not more flyovers.', 'vegam' ), __( 'Guest column', 'vegam' ) ),
		array( __( 'Local shops are going online faster than we expected.', 'vegam' ), __( 'Editor', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Send us a news tip', 'vegam' ), __( 'Saw something in your area? Call or WhatsApp our news desk.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

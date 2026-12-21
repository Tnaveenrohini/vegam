<?php
/**
 * Title: Tiffin centre home page
 * Slug: vegam/page-tiffin
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow' => __( 'అమ్మ చేతి వంట · Home-style tiffin', 'vegam' ),
		'title'   => __( 'Hot idli, dosa and pesarattu from 6 AM', 'vegam' ),
		'text'    => __( 'Fresh batter every morning, coconut chutney ground daily, delivery within 3 km.', 'vegam' ),
		'emoji'   => '🥞',
	) )
	. vegam_block_cards( __( 'Today\'s menu', 'vegam' ), __( 'Prices include chutney and sambar.', 'vegam' ), array(
		array( __( 'Idli (4)', 'vegam' ), __( 'Soft idli with two chutneys', 'vegam' ), '₹40' ),
		array( __( 'Pesarattu upma', 'vegam' ), __( 'Green gram dosa with upma inside', 'vegam' ), '₹70' ),
		array( __( 'Ghee karam dosa', 'vegam' ), __( 'Crispy dosa, ghee and spicy karam podi', 'vegam' ), '₹80' ),
	) )
	. vegam_block_features( __( 'Why our tiffin', 'vegam' ), array(
		array( '🌾', __( 'Fresh batter', 'vegam' ), __( 'Ground every morning, never stored overnight.', 'vegam' ) ),
		array( '🛵', __( 'Fast delivery', 'vegam' ), __( 'Hot at your door in 20 minutes.', 'vegam' ) ),
		array( '📱', __( 'UPI accepted', 'vegam' ), __( 'Pay by any UPI app or cash.', 'vegam' ) ),
	) )
	. vegam_block_timings( __( 'Timings', 'vegam' ), array(
		array( __( 'Morning tiffin', 'vegam' ), __( '6:00 AM to 11:00 AM', 'vegam' ) ),
		array( __( 'Evening snacks', 'vegam' ), __( '4:30 PM to 9:00 PM', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Order breakfast now', 'vegam' ), __( 'Send your order on WhatsApp before 10 AM.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

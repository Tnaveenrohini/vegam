<?php
/**
 * Title: Kirana store home page
 * Slug: vegam/page-kirana
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow' => __( 'Your neighbourhood store', 'vegam' ),
		'title'   => __( 'Monthly groceries at your door', 'vegam' ),
		'text'    => __( 'Send your list on WhatsApp. We pack it and deliver the same day.', 'vegam' ),
		'emoji'   => '🛒',
		'from'    => '#9be3b8',
		'to'      => '#1f7a5a',
	) )
	. vegam_block_cards( __( 'This week\'s offers', 'vegam' ), __( 'Sample offers. Change them anytime.', 'vegam' ), array(
		array( __( 'Sona masoori rice, 25 kg', 'vegam' ), __( 'New crop, cleaned and sorted', 'vegam' ), '₹1,350' ),
		array( __( 'Sunflower oil, 5 L', 'vegam' ), __( 'Trusted brands in stock', 'vegam' ), '₹720' ),
		array( __( 'Toor dal, 1 kg', 'vegam' ), __( 'Unpolished, good quality', 'vegam' ), '₹160' ),
	) )
	. vegam_block_features( __( 'Shopping made easy', 'vegam' ), array(
		array( '📝', __( 'Send your list', 'vegam' ), __( 'Type it or send a photo of your list.', 'vegam' ) ),
		array( '📦', __( 'We pack it', 'vegam' ), __( 'Checked and packed by our team.', 'vegam' ) ),
		array( '🚚', __( 'Same-day delivery', 'vegam' ), __( 'Free delivery on orders above ₹500.', 'vegam' ) ),
	) )
	. vegam_block_faq( __( 'Common questions', 'vegam' ), array(
		array( __( 'Is there a minimum order?', 'vegam' ), __( 'No. Delivery is free above ₹500.', 'vegam' ) ),
		array( __( 'Can I pay later?', 'vegam' ), __( 'Regular customers can pay monthly. Ask at the counter.', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Send your grocery list', 'vegam' ), __( 'WhatsApp us your list and get it today.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

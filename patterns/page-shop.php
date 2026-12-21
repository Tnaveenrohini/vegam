<?php
/**
 * Title: Online shop home page
 * Slug: vegam/page-shop
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_ticker( __( 'Offer', 'vegam' ), array(
		__( 'Free delivery above ₹499', 'vegam' ),
		__( 'Cash on delivery available', 'vegam' ),
		__( '7-day easy returns', 'vegam' ),
	) )
	. vegam_block_hero( array(
		'eyebrow'   => __( 'Festival sale · Up to 40% off', 'vegam' ),
		'title'     => __( 'Sarees, kurtas and gifts, delivered to your door', 'vegam' ),
		'text'      => __( 'Order on WhatsApp in two minutes. Pay by UPI or cash on delivery.', 'vegam' ),
		'primary'   => __( 'Shop now', 'vegam' ),
		'secondary' => __( 'Order on WhatsApp', 'vegam' ),
		'emoji'     => '🛍️',
		'from'      => '#fecdd3',
		'to'        => '#e11d48',
	) )
	. vegam_block_tiles( __( 'Shop by category', 'vegam' ), '', array(
		array( '🥻', __( 'Sarees', 'vegam' ), '#fecdd3', '#fb7185' ),
		array( '👗', __( 'Kurtas', 'vegam' ), '#fde68a', '#f59e0b' ),
		array( '👟', __( 'Footwear', 'vegam' ), '#bfdbfe', '#60a5fa' ),
		array( '💍', __( 'Jewellery', 'vegam' ), '#fef3c7', '#d97706' ),
		array( '🎁', __( 'Gifts', 'vegam' ), '#ddd6fe', '#a78bfa' ),
		array( '🧸', __( 'Kids', 'vegam' ), '#bbf7d0', '#34d399' ),
	), true )
	. vegam_block_products( __( 'Best sellers', 'vegam' ), __( 'Sample products and prices.', 'vegam' ), array(
		array( '🥻', __( 'Cotton saree', 'vegam' ), __( 'Soft handloom, 6.3 m with blouse.', 'vegam' ), '₹899', '₹1,299' ),
		array( '👗', __( 'Printed kurta set', 'vegam' ), __( 'Sizes S to XXL.', 'vegam' ), '₹749', '₹999' ),
		array( '👜', __( 'Handbag', 'vegam' ), __( 'Vegan leather, three pockets.', 'vegam' ), '₹599', '₹899' ),
		array( '💍', __( 'Jhumka earrings', 'vegam' ), __( 'Gold-plated, light weight.', 'vegam' ), '₹349', '₹499' ),
	), __( 'Buy on WhatsApp', 'vegam' ) )
	. vegam_block_features( __( 'Why shop with us', 'vegam' ), array(
		array( '🚚', __( 'Fast delivery', 'vegam' ), __( '2 to 5 days anywhere in India.', 'vegam' ) ),
		array( '💵', __( 'Cash on delivery', 'vegam' ), __( 'Or pay by UPI when you order.', 'vegam' ) ),
		array( '↩️', __( 'Easy returns', 'vegam' ), __( 'Return within 7 days if it does not fit.', 'vegam' ) ),
	) )
	. vegam_block_testimonials( __( 'Happy customers', 'vegam' ), array(
		array( __( 'Saree quality was better than the photo. Came in 3 days.', 'vegam' ), __( 'Lakshmi, Guntur', 'vegam' ) ),
		array( __( 'Ordered on WhatsApp, paid by UPI. Very easy.', 'vegam' ), __( 'Rahul, Hyderabad', 'vegam' ) ),
	) )
	. vegam_block_faq( __( 'Questions people ask', 'vegam' ), array(
		array( __( 'Can I use WooCommerce with this design?', 'vegam' ), __( 'Yes. Install WooCommerce and swap these cards for its product blocks.', 'vegam' ) ),
		array( __( 'Do you ship outside India?', 'vegam' ), __( 'Message us on WhatsApp for a shipping quote.', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Need help choosing?', 'vegam' ), __( 'Send a photo of what you like and we will find it.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

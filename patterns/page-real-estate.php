<?php
/**
 * Title: Real estate home page
 * Slug: vegam/page-real-estate
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Plots, flats and houses', 'vegam' ),
		'title'     => __( 'Find your home in the right location', 'vegam' ),
		'text'      => __( 'Approved layouts, clear documents and free site visits.', 'vegam' ),
		'primary'   => __( 'Book a site visit', 'vegam' ),
		'secondary' => __( 'Get details on WhatsApp', 'vegam' ),
		'emoji'     => '🏡',
		'from'      => '#c8e6c9',
		'to'        => '#2e7d32',
	) )
	. vegam_block_cards( __( 'Available now', 'vegam' ), __( 'Sample listings. Add your own.', 'vegam' ), array(
		array( __( '200 sq yd plot', 'vegam' ), __( 'East facing, gated layout, 40 ft road', 'vegam' ), '₹18 lakh' ),
		array( __( '2 BHK flat', 'vegam' ), __( '1,100 sq ft, lift, car parking', 'vegam' ), '₹42 lakh' ),
		array( __( 'Independent house', 'vegam' ), __( 'G+1, 3 BHK, near school', 'vegam' ), '₹75 lakh' ),
	) )
	. vegam_block_features( __( 'Why buy with us', 'vegam' ), array(
		array( '📄', __( 'Clear documents', 'vegam' ), __( 'Approvals and title papers shown up front.', 'vegam' ) ),
		array( '🚗', __( 'Free site visit', 'vegam' ), __( 'We pick you up and show every option.', 'vegam' ) ),
		array( '🏦', __( 'Loan help', 'vegam' ), __( 'We help you talk to banks for a home loan.', 'vegam' ) ),
	) )
	. vegam_block_testimonials( __( 'Happy buyers', 'vegam' ), array(
		array( __( 'Sample review: replace with a real buyer\'s words.', 'vegam' ), __( 'Buyer name', 'vegam' ) ),
		array( __( 'Sample review: keep it short and true.', 'vegam' ), __( 'Buyer name', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Plan your site visit', 'vegam' ), __( 'Tell us your budget and area on WhatsApp.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

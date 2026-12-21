<?php
/**
 * Title: Gym and fitness home page
 * Slug: vegam/page-gym
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Gym and fitness studio', 'vegam' ),
		'title'     => __( 'Get fit with trainers who know you by name', 'vegam' ),
		'text'      => __( 'Weights, cardio, yoga and Zumba. First week free trial.', 'vegam' ),
		'primary'   => __( 'Book a free trial', 'vegam' ),
		'secondary' => __( 'Ask on WhatsApp', 'vegam' ),
		'emoji'     => '🏋️',
		'from'      => '#9fa8b8',
		'to'        => '#1d2330',
	) )
	. vegam_block_cards( __( 'Membership plans', 'vegam' ), __( 'Sample prices.', 'vegam' ), array(
		array( __( 'Monthly', 'vegam' ), __( 'Full gym access, one fitness check', 'vegam' ), '₹1,200' ),
		array( __( 'Quarterly', 'vegam' ), __( 'Gym, yoga and a diet chart', 'vegam' ), '₹3,200' ),
		array( __( 'Yearly', 'vegam' ), __( 'Everything, plus 4 personal training sessions', 'vegam' ), '₹10,000' ),
	) )
	. vegam_block_features( __( 'What you get', 'vegam' ), array(
		array( '💪', __( 'Certified trainers', 'vegam' ), __( 'A plan made for your body and your goal.', 'vegam' ) ),
		array( '🧘', __( 'Yoga and Zumba', 'vegam' ), __( 'Group classes every morning and evening.', 'vegam' ) ),
		array( '🚿', __( 'Clean changing rooms', 'vegam' ), __( 'Lockers and showers for men and women.', 'vegam' ) ),
	) )
	. vegam_block_faq( __( 'Questions people ask', 'vegam' ), array(
		array( __( 'Is there a ladies batch?', 'vegam' ), __( 'Yes, with a lady trainer from 10 AM to 12 PM.', 'vegam' ) ),
		array( __( 'Can I pause my membership?', 'vegam' ), __( 'Yearly members can pause for up to 30 days.', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Start your free week', 'vegam' ), __( 'Walk in or WhatsApp us your name.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

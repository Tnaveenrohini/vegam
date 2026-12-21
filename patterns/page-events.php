<?php
/**
 * Title: Wedding and event planner home page
 * Slug: vegam/page-events
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Weddings · Birthdays · Functions', 'vegam' ),
		'title'     => __( 'Your function, decorated and managed by us', 'vegam' ),
		'text'      => __( 'Flower decoration, catering, photos and music. You enjoy the day, we handle the rest.', 'vegam' ),
		'primary'   => __( 'Get a quote', 'vegam' ),
		'secondary' => __( 'Ask on WhatsApp', 'vegam' ),
		'emoji'     => '💐',
		'from'      => '#fbcfe8',
		'to'        => '#be185d',
	) )
	. vegam_block_tiles( __( 'Events we plan', 'vegam' ), '', array(
		array( '💍', __( 'Weddings', 'vegam' ), '#fbcfe8', '#ec4899' ),
		array( '🎂', __( 'Birthdays', 'vegam' ), '#fde68a', '#f59e0b' ),
		array( '🪔', __( 'Gruhapravesam', 'vegam' ), '#fed7aa', '#ea580c' ),
		array( '👶', __( 'Naming ceremony', 'vegam' ), '#bae6fd', '#0ea5e9' ),
		array( '🏢', __( 'Office events', 'vegam' ), '#ddd6fe', '#8b5cf6' ),
		array( '🎓', __( 'College fests', 'vegam' ), '#bbf7d0', '#22c55e' ),
	), true )
	. vegam_block_cards( __( 'Packages', 'vegam' ), __( 'Sample prices.', 'vegam' ), array(
		array( __( 'Birthday', 'vegam' ), __( 'Balloon decoration, cake table, photos', 'vegam' ), '₹8,000' ),
		array( __( 'Haldi and mehendi', 'vegam' ), __( 'Flower decoration, seating, music', 'vegam' ), '₹35,000' ),
		array( __( 'Full wedding', 'vegam' ), __( 'Stage, catering for 500, photos and video', 'vegam' ), __( 'From ₹3,50,000', 'vegam' ) ),
	) )
	. vegam_block_stats( array(
		array( '500+', __( 'Events done', 'vegam' ) ),
		array( '40', __( 'Team members', 'vegam' ) ),
		array( '12', __( 'Cities', 'vegam' ) ),
	) )
	. vegam_block_testimonials( __( 'Families say', 'vegam' ), array(
		array( __( 'The stage decoration was exactly what we imagined.', 'vegam' ), __( 'Bride\'s family, Kakinada', 'vegam' ) ),
		array( __( 'Food for 600 guests, and not one complaint.', 'vegam' ), __( 'Groom\'s father, Ongole', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Tell us your date', 'vegam' ), __( 'We will send a quote the same day.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

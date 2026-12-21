<?php
/**
 * Title: Music artist and band home page
 * Slug: vegam/page-music
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Singer · Band · Music studio', 'vegam' ),
		'title'     => __( 'Live music for weddings, events and your playlist', 'vegam' ),
		'text'      => __( 'Telugu folk, film songs and our own albums. Book us or listen to the new single.', 'vegam' ),
		'primary'   => __( 'Book a show', 'vegam' ),
		'secondary' => __( 'Ask on WhatsApp', 'vegam' ),
		'emoji'     => '🎤',
		'from'      => '#c4b5fd',
		'to'        => '#6d28d9',
	) )
	. vegam_block_products( __( 'New releases', 'vegam' ), __( 'Listen on your favourite app.', 'vegam' ), array(
		array( '💿', __( 'Palle Paata (album)', 'vegam' ), __( '8 folk songs, recorded live.', 'vegam' ), __( '8 songs', 'vegam' ) ),
		array( '🎵', __( 'Vaana Chinukulu (single)', 'vegam' ), __( 'A monsoon love song.', 'vegam' ), '3:42' ),
		array( '🎶', __( 'Sankranti Special', 'vegam' ), __( 'Festival songs for the whole family.', 'vegam' ), __( '5 songs', 'vegam' ) ),
		array( '🎧', __( 'Unplugged sessions', 'vegam' ), __( 'Acoustic covers every Friday.', 'vegam' ), __( 'Weekly', 'vegam' ) ),
	), __( 'Listen now', 'vegam' ), '#ede9fe', '#c4b5fd' )
	. vegam_block_timings( __( 'Upcoming shows', 'vegam' ), array(
		array( __( 'Sat, 4 Jan · Hyderabad', 'vegam' ), __( 'College fest, 6 PM', 'vegam' ) ),
		array( __( 'Sun, 12 Jan · Vijayawada', 'vegam' ), __( 'Sankranti night, 7 PM', 'vegam' ) ),
		array( __( 'Fri, 24 Jan · Vizag', 'vegam' ), __( 'Beach concert, 6:30 PM', 'vegam' ) ),
	) )
	. vegam_block_features( __( 'Book us for', 'vegam' ), array(
		array( '💍', __( 'Weddings and sangeet', 'vegam' ), __( 'Band, singers and a DJ in one booking.', 'vegam' ) ),
		array( '🏫', __( 'College and corporate events', 'vegam' ), __( 'Stage, sound and a two-hour show.', 'vegam' ) ),
		array( '🎙️', __( 'Studio recording', 'vegam' ), __( 'Record your song or voice-over with us.', 'vegam' ) ),
	) )
	. vegam_block_post_grid( __( 'From the blog', 'vegam' ), 0, 3, 3, 51, 'music' )
	. vegam_block_cta( __( 'Check our dates', 'vegam' ), __( 'Tell us your event date and city.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

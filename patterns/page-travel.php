<?php
/**
 * Title: Travel and tours home page
 * Slug: vegam/page-travel
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Travels and tour packages', 'vegam' ),
		'title'     => __( 'Family trips planned for you, end to end', 'vegam' ),
		'text'      => __( 'Tirupati, Araku, Goa, Kerala and more. Bus, train, hotel and darshan in one booking.', 'vegam' ),
		'primary'   => __( 'Plan my trip', 'vegam' ),
		'secondary' => __( 'Ask on WhatsApp', 'vegam' ),
		'emoji'     => '🧳',
		'from'      => '#99f6e4',
		'to'        => '#0f766e',
	) )
	. vegam_block_products( __( 'Popular packages', 'vegam' ), __( 'Per person, sample prices.', 'vegam' ), array(
		array( '🛕', __( 'Tirupati 2 days', 'vegam' ), __( 'Bus, hotel and special darshan.', 'vegam' ), '₹3,499' ),
		array( '⛰️', __( 'Araku Valley 3 days', 'vegam' ), __( 'Train, coffee estate and caves.', 'vegam' ), '₹5,999' ),
		array( '🏖️', __( 'Goa 4 days', 'vegam' ), __( 'Flight, beach resort, sightseeing.', 'vegam' ), '₹14,999' ),
		array( '🌴', __( 'Kerala 5 days', 'vegam' ), __( 'Munnar, Alleppey houseboat.', 'vegam' ), '₹18,999' ),
	), __( 'Book this trip', 'vegam' ), '#ccfbf1', '#5eead4' )
	. vegam_block_features( __( 'Why travel with us', 'vegam' ), array(
		array( '🧑‍🤝‍🧑', __( 'Family friendly', 'vegam' ), __( 'Safe hotels and good food on every trip.', 'vegam' ) ),
		array( '📞', __( '24-hour help', 'vegam' ), __( 'Call us any time during the trip.', 'vegam' ) ),
		array( '💳', __( 'Pay in parts', 'vegam' ), __( 'Book with 25% and pay the rest later.', 'vegam' ) ),
	) )
	. vegam_block_testimonials( __( 'Travellers say', 'vegam' ), array(
		array( __( 'Our Tirupati trip with parents was so smooth.', 'vegam' ), __( 'Srinivas, Warangal', 'vegam' ) ),
		array( __( 'Houseboat was the best night of our trip.', 'vegam' ), __( 'Priya, Nellore', 'vegam' ) ),
	) )
	. vegam_block_cta( __( 'Where do you want to go?', 'vegam' ), __( 'Tell us dates and number of people.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

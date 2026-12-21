<?php
/**
 * Title: About us page
 * Slug: vegam/page-about
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'About us', 'vegam' ),
		'title'     => __( 'A small business with a big heart', 'vegam' ),
		'text'      => __( 'Tell your story here: who you are, when you started, and what you care about.', 'vegam' ),
		'primary'   => __( 'Contact us', 'vegam' ),
		'secondary' => __( 'WhatsApp', 'vegam' ),
		'emoji'     => '🤝',
	) )
	. vegam_block_features( __( 'What we stand for', 'vegam' ), array(
		array( '❤️', __( 'Care', 'vegam' ), __( 'We treat every customer like family.', 'vegam' ) ),
		array( '✅', __( 'Honesty', 'vegam' ), __( 'Fair prices and clear words.', 'vegam' ) ),
		array( '🏡', __( 'Local', 'vegam' ), __( 'Part of this neighbourhood for years.', 'vegam' ) ),
	) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

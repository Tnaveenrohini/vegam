<?php
/**
 * Title: Personal blog home page
 * Slug: vegam/page-blog
 * Categories: vegam-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
		'eyebrow'   => __( 'Personal blog', 'vegam' ),
		'title'     => __( 'Stories, recipes and small life lessons', 'vegam' ),
		'text'      => __( 'I write about food, travel and growing up in a small town. New post every Sunday.', 'vegam' ),
		'primary'   => __( 'Read the latest', 'vegam' ),
		'secondary' => __( 'Follow on WhatsApp', 'vegam' ),
		'emoji'     => '✍️',
		'from'      => '#fde68a',
		'to'        => '#b45309',
	) )
	. vegam_block_news_lead( __( 'Latest post', 'vegam' ), '', 61 )
	. vegam_block_post_grid( __( 'More to read', 'vegam' ), 5, 6, 3, 63, '', true )
	. vegam_block_tiles( __( 'Topics', 'vegam' ), '', array(
		array( '🍛', __( 'Food', 'vegam' ), '#fed7aa', '#fb923c' ),
		array( '🧳', __( 'Travel', 'vegam' ), '#bae6fd', '#38bdf8' ),
		array( '📚', __( 'Books', 'vegam' ), '#ddd6fe', '#a78bfa' ),
		array( '🌱', __( 'Life', 'vegam' ), '#bbf7d0', '#4ade80' ),
	) )
	. vegam_block_cta( __( 'Get new posts on WhatsApp', 'vegam' ), __( 'One message on Sunday. That is all.', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

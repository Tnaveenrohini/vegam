<?php
/**
 * Title: Local business hero
 * Slug: vegam/local-hero
 * Categories: vegam-local, banner
 * Keywords: shop, kirana, tiffin, hero
 *
 * @package Vegam
 */

echo vegam_block_hero( array(
	'eyebrow' => __( 'Since 2010 · Home-style food', 'vegam' ),
	'title'   => __( 'Fresh idli, dosa and meals every morning', 'vegam' ),
	'text'    => __( 'Open 6 AM to 11 AM. Home delivery within 3 km.', 'vegam' ),
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

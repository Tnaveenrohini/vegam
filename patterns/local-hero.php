<?php
/**
 * Title: Local business hero
 * Slug: vegam/local-hero
 * Categories: vegam-local, banner
 * Keywords: shop, kirana, tiffin, coaching, hero
 * Description: Big heading, one line about the business, and Call and WhatsApp buttons.
 *
 * @package Vegam
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php esc_html_e( 'Fresh idli, dosa and meals every morning', 'vegam' ); ?></h1>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"textColor":"muted"} -->
	<p class="has-muted-color has-text-color"><?php esc_html_e( 'Open 6 AM to 11 AM. Home delivery within 3 km.', 'vegam' ); ?></p>
	<!-- /wp:paragraph -->
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#call"><?php esc_html_e( 'Call now', 'vegam' ); ?></a></div>
		<!-- /wp:button -->
		<!-- wp:button {"backgroundColor":"secondary"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#whatsapp"><?php esc_html_e( 'Order on WhatsApp', 'vegam' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

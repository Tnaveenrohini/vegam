<?php
/**
 * Title: Footer
 * Slug: vegam-sports/footer
 * Inserter: no
 *
 * @package VegamSports
 */

?>
<!-- wp:group {"className":"w g"} -->
<div class="wp-block-group w g"><!-- wp:group -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"className":"logo"} /-->

<!-- wp:site-tagline /--></div>
<!-- /wp:group -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Categories', 'vegam-sports' ); ?></h2>
<!-- /wp:heading -->

<?php echo vegam_sports_links( 'cats' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?></div>
<!-- /wp:group -->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Quick links', 'vegam-sports' ); ?></h2>
<!-- /wp:heading -->

<?php echo vegam_sports_links( 'pages' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fo"} -->
<div class="wp-block-group fo"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Follow us', 'vegam-sports' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Get match updates on your phone', 'vegam-sports' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wa"} -->
<div class="wp-block-button wa"><a class="wp-block-button__link wp-element-button" href="https://www.whatsapp.com/"><?php esc_html_e( 'Join on WhatsApp', 'vegam-sports' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tg"} -->
<div class="wp-block-button tg"><a class="wp-block-button__link wp-element-button" href="https://telegram.org/"><?php esc_html_e( 'Join on Telegram', 'vegam-sports' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"end"} -->
<p class="end">© <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'Built with the Vegam theme.', 'vegam-sports' ); ?></p>
<!-- /wp:paragraph -->

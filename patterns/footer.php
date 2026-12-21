<?php
/**
 * Title: Footer
 * Slug: vegam/footer
 * Inserter: no
 *
 * @package Vegam
 */

?>
<!-- wp:group {"tagName":"footer","anchor":"contact","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|60"}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained","contentSize":"1200px"}} -->
<footer id="contact" class="wp-block-group has-base-color has-contrast-background-color has-text-color has-background" style="margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:site-title {"level":0} /-->

<!-- wp:site-tagline {"fontSize":"small"} /-->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size">📍 <?php esc_html_e( 'Main Road, Your Town', 'vegam' ); ?><br>📞 <?php esc_html_e( 'Call or WhatsApp: add your number', 'vegam' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Explore', 'vegam' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:page-list /--></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php esc_html_e( 'Categories', 'vegam' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:categories /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}},"backgroundColor":"muted","className":"is-style-wide"} -->
<hr class="wp-block-separator has-text-color has-muted-color has-alpha-channel-opacity has-muted-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--30)"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo wp_kses_post( sprintf( /* translators: %s: theme name with link */ __( 'Built with %s', 'vegam' ), '<a href="https://github.com/Tnaveenrohini/vegam">Vegam</a>' ) ); ?></p>
<!-- /wp:paragraph --></footer>
<!-- /wp:group -->

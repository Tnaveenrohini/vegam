<?php
/**
 * Title: Single post
 * Slug: vegam-sports/single
 * Inserter: no
 *
 * @package VegamSports
 */

?>
<!-- wp:paragraph {"className":"ad"} -->
<p class="ad"><?php esc_html_e( 'Advertisement', 'vegam-sports' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-terms {"term":"category","className":"tag"} /-->

<!-- wp:post-title {"level":1,"className":"ptitle"} /-->

<!-- wp:post-excerpt {"excerptLength":100,"className":"dek"} /-->

<!-- wp:group {"className":"by"} -->
<div class="wp-block-group by"><!-- wp:avatar {"size":48} /-->

<!-- wp:group {"className":"who"} -->
<div class="wp-block-group who"><!-- wp:post-author-name {"isLink":true} /-->

<!-- wp:group {"className":"meta"} -->
<div class="wp-block-group meta"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Published', 'vegam-sports' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wa"} -->
<div class="wp-block-button wa"><a class="wp-block-button__link wp-element-button" href="https://www.whatsapp.com/"><?php esc_html_e( 'Join us', 'vegam-sports' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"className":"vs-cap"} /-->

<!-- wp:post-content {"className":"body"} /-->

<!-- wp:heading {"level":2,"className":"share-t"} -->
<h2 class="wp-block-heading share-t"><?php esc_html_e( 'Share this article', 'vegam-sports' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:html -->
<div class="sh2" data-share><a class="btn wa" data-to="wa" href="https://wa.me/">WhatsApp</a><a class="btn tg" data-to="tg" href="https://t.me/">Telegram</a><a class="btn xx" data-to="x" href="https://twitter.com/">X</a><button class="btn" type="button" data-to="copy"><?php esc_html_e( 'Copy link', 'vegam-sports' ); ?></button></div>
<!-- /wp:html -->

<!-- wp:group {"className":"au"} -->
<div class="wp-block-group au"><!-- wp:avatar {"size":84} /-->

<!-- wp:group -->
<div class="wp-block-group"><!-- wp:post-author-name {"isLink":true,"className":"aname"} /-->

<!-- wp:post-author-biography /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"join"} -->
<div class="wp-block-group join"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Join WhatsApp', 'vegam-sports' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wa"} -->
<div class="wp-block-button wa"><a class="wp-block-button__link wp-element-button" href="https://www.whatsapp.com/"><?php esc_html_e( 'Join now', 'vegam-sports' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"join"} -->
<div class="wp-block-group join"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Join Telegram', 'vegam-sports' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"tg"} -->
<div class="wp-block-button tg"><a class="wp-block-button__link wp-element-button" href="https://telegram.org/"><?php esc_html_e( 'Join now', 'vegam-sports' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"sec"} -->
<section class="wp-block-group sec"><?php echo vegam_sports_head( __( 'Related posts', 'vegam-sports' ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?>

<?php echo vegam_sports_query( array( 'perPage' => 4, 'vegamSports' => 'related' ), 'rows rev rel', 'rev' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?></section>
<!-- /wp:group -->

<!-- wp:comments {"className":"sec cms"} -->
<div class="wp-block-comments sec cms"><!-- wp:comment-template -->
<!-- wp:group {"className":"cm"} -->
<div class="wp-block-group cm"><!-- wp:comment-author-name /-->

<!-- wp:comment-content /-->

<!-- wp:comment-reply-link /--></div>
<!-- /wp:group -->
<!-- /wp:comment-template -->

<!-- wp:comments-pagination -->
<!-- wp:comments-pagination-previous /-->

<!-- wp:comments-pagination-next /-->
<!-- /wp:comments-pagination -->

<!-- wp:post-comments-form /--></div>
<!-- /wp:comments -->

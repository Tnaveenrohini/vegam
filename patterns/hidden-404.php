<?php
/**
 * Title: 404 content
 * Slug: vegam/hidden-404
 * Inserter: no
 *
 * @package Vegam
 */

?>
<!-- wp:paragraph {"textColor":"primary","style":{"typography":{"fontWeight":"800"}},"fontSize":"xx-large"} -->
<p class="has-primary-color has-text-color has-xx-large-font-size" style="font-weight:800">404</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Page not found', 'vegam' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'This page doesn\'t exist or was moved. Try a search, or go back to the home page.', 'vegam' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'vegam' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'vegam' ); ?>"} /-->

<!-- wp:heading {"level":2,"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Latest posts', 'vegam' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":4} /-->

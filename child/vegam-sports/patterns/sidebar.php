<?php
/**
 * Title: Sidebar
 * Slug: vegam-sports/sidebar
 * Inserter: no
 *
 * @package VegamSports
 */

?>
<!-- wp:paragraph {"className":"ad tall"} -->
<p class="ad tall"><?php esc_html_e( 'Advertisement', 'vegam-sports' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"box"} -->
<div class="wp-block-group box"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Latest news', 'vegam-sports' ); ?></h2>
<!-- /wp:heading -->

<?php echo vegam_sports_query( array( 'perPage' => 1, 'vegamSports' => 'other' ), 'cards', 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?>

<?php echo vegam_sports_query( array( 'perPage' => 4, 'offset' => 1, 'vegamSports' => 'other' ), 'rows', 'row' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?></div>
<!-- /wp:group -->

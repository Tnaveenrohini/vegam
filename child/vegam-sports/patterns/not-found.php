<?php
/**
 * Title: Page not found
 * Slug: vegam-sports/not-found
 * Inserter: no
 *
 * @package VegamSports
 */

?>
<?php echo vegam_sports_head( __( 'Page not found', 'vegam-sports' ), '', 1 ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?>

<!-- wp:paragraph {"className":"lead"} -->
<p class="lead"><?php esc_html_e( 'That link leads out of the ground. Here are the latest posts instead.', 'vegam-sports' ); ?></p>
<!-- /wp:paragraph -->

<?php echo vegam_sports_query( array( 'perPage' => 4 ), 'cards g4', 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?>

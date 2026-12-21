<?php
/**
 * Title: Header
 * Slug: vegam-sports/header
 * Inserter: no
 *
 * @package VegamSports
 */

?>
<!-- wp:group {"className":"w vs-bar"} -->
<div class="wp-block-group w vs-bar"><!-- wp:site-title {"level":0,"className":"logo"} /-->

<?php echo vegam_sports_menu(); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?>

<!-- wp:html -->
<button class="ic" type="button" data-vs="find" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'vegam-sports' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5 21 21"/></svg></button><button class="ic burger" type="button" data-vs="menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'vegam-sports' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 12h13M3 18h18"/></svg></button>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"vs-find"} -->
<div class="wp-block-group vs-find"><!-- wp:search {"label":"<?php echo esc_attr__( 'Search posts', 'vegam-sports' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search posts', 'vegam-sports' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'vegam-sports' ); ?>","className":"w"} /--></div>
<!-- /wp:group -->

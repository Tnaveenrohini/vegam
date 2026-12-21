<?php
/**
 * Title: Web stories grid
 * Slug: vegam-sports/stories
 * Inserter: no
 *
 * @package VegamSports
 */

?>
<?php echo vegam_sports_query( array( 'perPage' => 24 ), 'sg stories', 'story' ); // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped in the function. ?>

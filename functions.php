<?php
/**
 * Vegam functions and definitions.
 *
 * Keep this file small. Features like forms, SEO, analytics or a
 * WhatsApp chat widget belong in the Vegam Pro plugin, not here
 * (WordPress.org "plugin territory" rule).
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_VERSION', '0.18.0' );

require_once get_template_directory() . '/inc/pattern-helpers.php';
require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/outline.php';
require_once get_template_directory() . '/inc/look.php';
if ( is_admin() ) {
	require_once get_template_directory() . '/inc/settings.php';
	require_once get_template_directory() . '/inc/speed.php';
}

/**
 * Theme setup.
 */
function vegam_setup() {
	load_theme_textdomain( 'vegam', get_template_directory() . '/languages' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'vegam_setup' );

/**
 * Load the one small stylesheet. No jQuery, no web fonts.
 */
function vegam_enqueue_styles() {
	wp_enqueue_style(
		'vegam-style',
		get_stylesheet_uri(),
		array(),
		VEGAM_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'vegam_enqueue_styles' );


/**
 * Register the pattern category used by files in /patterns.
 */
function vegam_pattern_categories() {
	register_block_pattern_category(
		'vegam-local',
		array(
			'label'       => __( 'Vegam: Local business', 'vegam' ),
			'description' => __( 'Sections for shops, tiffin centres, coaching centres and clinics.', 'vegam' ),
		)
	);
	register_block_pattern_category(
		'vegam-pages',
		array(
			'label'       => __( 'Vegam: Full pages', 'vegam' ),
			'description' => __( 'Ready home pages for different kinds of business.', 'vegam' ),
		)
	);
}
add_action( 'init', 'vegam_pattern_categories' );

/**
 * Hook points, GeneratePress style.
 *
 * Vegam Pro (a separate plugin) can hang content on these, e.g.
 * add_action( 'vegam_after_footer', 'vegam_pro_whatsapp_bar' );
 * Block themes render templates as HTML, so we fire the hooks
 * from wp_body_open and wp_footer, which every block theme has.
 */
function vegam_fire_top_hook() {
	do_action( 'vegam_before_header' );
}
add_action( 'wp_body_open', 'vegam_fire_top_hook', 5 );

function vegam_fire_bottom_hook() {
	do_action( 'vegam_after_footer' );
}
add_action( 'wp_footer', 'vegam_fire_bottom_hook', 5 );

/**
 * "More to read" on a post (query id 2) leaves out the post you're reading.
 *
 * @param array    $query Query vars.
 * @param WP_Block $block Block instance.
 */
function vegam_more_posts_exclude_current( $query, $block ) {
	if ( is_singular( 'post' ) && isset( $block->context['queryId'] ) && 2 === (int) $block->context['queryId'] ) {
		$query['post__not_in'] = array( get_the_ID() );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'vegam_more_posts_exclude_current', 10, 2 );

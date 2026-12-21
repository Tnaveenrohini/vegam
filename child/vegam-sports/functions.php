<?php
/**
 * Vegam Sports: a sports news child theme for Vegam.
 *
 * Every page is built from core blocks, so all of it can be changed in the Site Editor.
 *
 * @package VegamSports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_SPORTS_VERSION', '1.1.0' );

require_once get_stylesheet_directory() . '/inc/blocks.php';
require_once get_stylesheet_directory() . '/inc/contact.php';
require_once get_stylesheet_directory() . '/inc/demo.php';

add_action(
	'wp_enqueue_scripts',
	function () {
		// The parent already loads this theme's style.css as "vegam-style".
		wp_enqueue_script( 'vegam-sports', get_stylesheet_directory_uri() . '/assets/sports.js', array(), VEGAM_SPORTS_VERSION, array( 'strategy' => 'defer' ) );
		wp_localize_script(
			'vegam-sports',
			'vegamSports',
			array(
				'copied' => __( 'Link copied', 'vegam-sports' ),
				'copy'   => __( 'Copy the link from the address bar', 'vegam-sports' ),
				'read'   => __( 'Read the full post', 'vegam-sports' ),
				'close'  => __( 'Close story', 'vegam-sports' ),
				'next'   => __( 'Next', 'vegam-sports' ),
				'prev'   => __( 'Previous', 'vegam-sports' ),
			)
		);
	}
);

/** Queries marked "vegamSports": other = not this post, related = same category first, fill = not these categories. */
add_filter(
	'query_loop_block_query_vars',
	function ( $query, $block ) {
		$q    = isset( $block->context['query'] ) ? $block->context['query'] : array();
		$mode = isset( $q['vegamSports'] ) ? $q['vegamSports'] : '';
		$id   = is_singular( 'post' ) ? get_queried_object_id() : 0;
		if ( 'other' === $mode && $id ) {
			$query['post__not_in'] = array( $id );
		} elseif ( 'fill' === $mode && ! empty( $q['vegamSkip'] ) ) {
			$query['category__not_in'] = array_map( 'intval', (array) $q['vegamSkip'] );
		} elseif ( 'related' === $mode && $id ) {
			$args = array(
				'numberposts' => 4,
				'fields'      => 'ids',
				'exclude'     => array( $id ),
			);
			$same = get_posts( $args + array( 'category__in' => wp_get_post_categories( $id ) ) );
			$ids  = array_slice( array_unique( array_merge( $same, get_posts( $args + array( 'post__not_in' => array( $id ) ) ), get_posts( array( 'numberposts' => 8, 'fields' => 'ids', 'exclude' => array( $id ) ) ) ) ), 0, 4 );
			$query['post__in'] = $ids ? $ids : array( 0 );
			$query['orderby']  = 'post__in';
		}
		return $query;
	},
	20,
	2
);

/** Show the author's first letter in place of a Gravatar. Return false on this filter to use Gravatar photos. */
add_filter(
	'render_block_core/avatar',
	function ( $html, $parsed, $block ) {
		if ( ! empty( $block->context['commentId'] ) || ! apply_filters( 'vegam_sports_letter_avatar', true ) ) {
			return $html;
		}
		$author = ! empty( $block->context['postId'] ) && ! is_author() ? (int) get_post_field( 'post_author', $block->context['postId'] ) : (int) get_query_var( 'author' );
		$name   = $author ? get_the_author_meta( 'display_name', $author ) : '';
		if ( ! $name ) {
			return $html;
		}
		$big = isset( $parsed['attrs']['size'] ) && $parsed['attrs']['size'] > 60 ? ' l' : '';
		return '<span class="av' . $big . '" aria-hidden="true">' . esc_html( mb_substr( $name, 0, 1 ) ) . '</span>';
	},
	10,
	3
);

/** Add the picture's caption under the featured image on a post. */
add_filter(
	'render_block_core/post-featured-image',
	function ( $html, $parsed ) {
		if ( $html && isset( $parsed['attrs']['className'] ) && 'vs-cap' === $parsed['attrs']['className'] ) {
			$caption = get_the_post_thumbnail_caption();
			if ( $caption ) {
				$html .= '<p class="cap">' . esc_html( $caption ) . '</p>';
			}
		}
		return $html;
	},
	10,
	2
);

/** Fill in "17 posts" on the author and search pages. */
add_filter(
	'render_block_core/paragraph',
	function ( $html, $parsed ) {
		if ( empty( $parsed['attrs']['className'] ) || false === strpos( $parsed['attrs']['className'], 'vs-count' ) ) {
			return $html;
		}
		$n = (int) $GLOBALS['wp_query']->found_posts;
		/* translators: %s: number of posts */
		$text = $n ? sprintf( _n( '%s post', '%s posts', $n, 'vegam-sports' ), number_format_i18n( $n ) ) : __( 'No posts match. Try a sport or a team name.', 'vegam-sports' );
		return '<p class="' . esc_attr( $parsed['attrs']['className'] ) . '">' . esc_html( $text ) . '</p>';
	},
	10,
	2
);

/** Shorter search heading. */
add_filter(
	'render_block_core/query-title',
	function ( $html, $parsed ) {
		if ( ! is_search() || ! isset( $parsed['attrs']['type'] ) || 'search' !== $parsed['attrs']['type'] ) {
			return $html;
		}
		$q = get_search_query( false );
		/* translators: %s: search words */
		return '<h1 class="wp-block-query-title">' . esc_html( '' === $q ? __( 'Search', 'vegam-sports' ) : sprintf( __( 'Results for “%s”', 'vegam-sports' ), $q ) ) . '</h1>';
	},
	10,
	2
);

add_filter(
	'comment_form_defaults',
	function ( $d ) {
		$d['title_reply']          = __( 'Leave a comment', 'vegam-sports' );
		$d['label_submit']         = __( 'Post comment', 'vegam-sports' );
		$d['comment_notes_before'] = '';
		unset( $d['fields']['url'], $d['fields']['cookies'] );
		return $d;
	}
);

/** Highlights list of a post, used as story slides. */
function vegam_sports_highlights( $blocks ) {
	foreach ( $blocks as $b ) {
		$class = isset( $b['attrs']['className'] ) ? ' ' . $b['attrs']['className'] . ' ' : '';
		if ( false !== strpos( $class, ' hl ' ) && preg_match_all( '#<li[^>]*>(.*?)</li>#s', serialize_block( $b ), $m ) ) {
			return array_map( 'wp_strip_all_tags', $m[1] );
		}
		$in = $b['innerBlocks'] ? vegam_sports_highlights( $b['innerBlocks'] ) : array();
		if ( $in ) {
			return $in;
		}
	}
	return array();
}

/** Remember which posts a story strip shows, then hand their slides to the script. */
add_filter(
	'render_block_core/post-template',
	function ( $html, $parsed ) {
		if ( isset( $parsed['attrs']['className'] ) && preg_match( '/\bstories\b/', $parsed['attrs']['className'] ) && preg_match_all( '/<li class="[^"]*\bpost-(\d+)\b/', $html, $m ) ) {
			$GLOBALS['vegam_sports_stories'] = array_map( 'intval', $m[1] );
		}
		return $html;
	},
	10,
	2
);
add_action(
	'wp_footer',
	function () {
		if ( empty( $GLOBALS['vegam_sports_stories'] ) ) {
			return;
		}
		$out = array();
		foreach ( $GLOBALS['vegam_sports_stories'] as $id ) {
			$out[] = array(
				'id'     => $id,
				'img'    => (string) get_the_post_thumbnail_url( $id, 'full' ),
				'url'    => get_permalink( $id ),
				'slides' => array_merge( array( html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ) ), vegam_sports_highlights( parse_blocks( get_post_field( 'post_content', $id ) ) ) ),
			);
		}
		echo '<script type="application/json" id="vs-stories">' . wp_json_encode( $out, JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>';
	}
);

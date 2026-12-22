<?php
/**
 * Logo, main colour, light or dark, social links and photo size: the same settings in every Vegam template.
 * The form is in inc/settings.php.
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Settings with defaults. */
function vegam_look( $key ) {
	$o = wp_parse_args(
		get_option( 'vegam_look', array() ),
		array(
			'name'   => 1,
			'colour' => '',
			'mode'   => 'auto',
			'social' => array(),
			'photos' => 1,
		)
	);
	return $o[ $key ];
}

/** Main colours. White text is easy to read on all of them. */
function vegam_colours() {
	return array(
		'red'    => array( __( 'Red', 'vegam' ), '#c5221b' ),
		'maroon' => array( __( 'Maroon', 'vegam' ), '#8f1d2c' ),
		'orange' => array( __( 'Orange', 'vegam' ), '#ae4300' ),
		'rani'   => array( __( 'Rani pink', 'vegam' ), '#b51257' ),
		'purple' => array( __( 'Purple', 'vegam' ), '#5b2a9d' ),
		'blue'   => array( __( 'Blue', 'vegam' ), '#2145ad' ),
		'teal'   => array( __( 'Teal', 'vegam' ), '#0b5c63' ),
		'green'  => array( __( 'Green', 'vegam' ), '#1f6b2e' ),
	);
}

/**
 * Which palette colours follow the main colour in each template: always, and only in light mode.
 * "c" is the colour, a number mixes it with black (minus) or white (plus).
 */
function vegam_colour_map() {
	$map = array(
		'vegam'         => array( array( 'primary' => 100 ), array() ),
		'vegam-sports'  => array( array( 'primary' => 100 ), array() ),
		'vegam-jobs'    => array( array( 'primary' => 100 ), array() ),
		'vegam-events'  => array( array( 'primary' => 100, 'deep' => -62 ), array() ),
		'vegam-tiffins' => array( array( 'leaf' => 100, 'deep' => -52, 'tender' => 30 ), array( 'surface' => 11 ) ),
		'vegam-classes' => array( array( 'slate' => 100, 'deep' => -68 ), array( 'primary' => 100, 'surface' => 11 ) ),
	);
	$t   = get_stylesheet();
	return apply_filters( 'vegam_colour_map', isset( $map[ $t ] ) ? $map[ $t ] : null );
}

function vegam_colour_css() {
	$all = vegam_colours();
	$k   = vegam_look( 'colour' );
	$map = vegam_colour_map();
	if ( ! isset( $all[ $k ] ) || ! $map ) {
		return '';
	}
	$c   = $all[ $k ][1];
	$mix = function ( $n ) use ( $c ) {
		return 100 === $n ? $c : 'color-mix(in srgb,' . $c . ' ' . abs( $n ) . '%,' . ( $n < 0 ? '#000' : '#fff' ) . ')';
	};
	$out = array( '', '' );
	foreach ( $map as $i => $rows ) {
		foreach ( $rows as $slug => $n ) {
			$out[ $i ] .= '--wp--preset--color--' . $slug . ':' . $mix( $n ) . ';';
		}
	}
	return 'html:root:root{' . $out[0] . '--link:' . $c . '}@media (prefers-color-scheme: light){html:root:root{' . $out[1] . '}}@media (prefers-color-scheme: dark){html:root:root{--link:' . $mix( 42 ) . '}}';
}

/** Turns "follow the phone" CSS into always light or always dark. */
function vegam_mode_css( $css ) {
	$mode = vegam_look( 'mode' );
	if ( 'light' !== $mode && 'dark' !== $mode ) {
		return $css;
	}
	foreach ( array( 'light', 'dark' ) as $m ) {
		$css = preg_replace( '/@media\s*\(\s*prefers-color-scheme\s*:\s*' . $m . '\s*\)/', $m === $mode ? '@media all' : '@media not all', $css );
	}
	return preg_replace( '/color-scheme\s*:\s*light dark/', 'color-scheme:' . $mode, $css );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = vegam_colour_css()
			. '.logo img{display:block;width:auto;height:auto;max-height:44px;max-width:150px;flex:none}.logo:has(img) a::before{display:none!important}'
			. '.vg-social{padding:14px 20px 22px}.vg-social .wp-block-social-links{justify-content:center;gap:12px;margin:0;padding:0}';
		if ( 'auto' !== vegam_look( 'mode' ) ) {
			// The media queries are inside the file, so print a changed copy of it in the page.
			$file = file_get_contents( get_stylesheet_directory() . '/style.css' ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- our own file.
			$file = preg_replace( '/url\((["\']?)(?=assets\/)/', 'url($1' . get_stylesheet_directory_uri() . '/', $file );
			$css  = vegam_mode_css( $file . $css );

			wp_styles()->registered['vegam-style']->src = false;
		}
		wp_add_inline_style( 'vegam-style', $css );
	},
	15
);

/** Logo for a template's header: the owner's picture, or the template's own mark. */
function vegam_logo( $mark, $name ) {
	$id  = (int) get_theme_mod( 'custom_logo' );
	$img = $id ? wp_get_attachment_image( $id, 'medium', false, array( 'alt' => vegam_look( 'name' ) ? '' : get_bloginfo( 'name' ), 'loading' => 'eager', 'decoding' => 'async', 'sizes' => '150px' ) ) : '';
	return $img ? $img . ( vegam_look( 'name' ) ? $name : '' ) : $mark . $name;
}

/** Vegam Sports uses the core Site Title block for its logo. */
add_filter(
	'render_block_core/site-title',
	function ( $html, $block ) {
		if ( empty( $block['attrs']['className'] ) || false === strpos( $block['attrs']['className'], 'logo' ) || ! get_theme_mod( 'custom_logo' ) ) {
			return $html;
		}
		return preg_replace_callback(
			'/(<a\b[^>]*>)(.*?)(<\/a>)/s',
			function ( $m ) {
				return $m[1] . vegam_logo( '', $m[2] ) . $m[3];
			},
			$html,
			1
		);
	},
	10,
	2
);

/** Places for social links: key => name. The keys are the names WordPress uses. */
function vegam_social_places() {
	return array(
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'facebook'  => 'Facebook',
		'whatsapp'  => 'WhatsApp channel',
		'telegram'  => 'Telegram',
		'x'         => 'X',
	);
}

/** Social icons at the end of the footer. */
add_filter(
	'render_block_core/template-part',
	function ( $html, $block ) {
		if ( empty( $block['attrs']['slug'] ) || 'footer' !== $block['attrs']['slug'] ) {
			return $html;
		}
		$in   = '';
		$urls = (array) vegam_look( 'social' );
		foreach ( vegam_social_places() as $k => $name ) {
			if ( ! empty( $urls[ $k ] ) ) {
				$in .= '<!-- wp:social-link ' . wp_json_encode( array( 'url' => $urls[ $k ], 'service' => $k, 'label' => $name ) ) . ' /-->';
			}
		}
		$at = strrpos( $html, '</footer>' );
		if ( ! $in || false === $at ) {
			return $html;
		}
		return substr( $html, 0, $at ) . '<div class="vg-social">' . do_blocks( '<!-- wp:social-links {"openInNewTab":true} --><ul class="wp-block-social-links">' . $in . '</ul><!-- /wp:social-links -->' ) . '</div>' . substr( $html, $at );
	},
	10,
	2
);

/** Phone photos are 4 to 8 MB. Keep new ones at most 1600 px wide and save the sizes as WebP. */
add_filter(
	'big_image_size_threshold',
	function ( $px ) {
		return vegam_look( 'photos' ) ? 1600 : $px;
	}
);
add_filter(
	'image_editor_output_format',
	function ( $f ) {
		if ( vegam_look( 'photos' ) && wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
			$f['image/jpeg'] = 'image/webp';
		}
		return $f;
	}
);

/** The emoji script is for very old phones. Phones in use today draw emoji themselves. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_action(
	'init',
	function () {
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	}
);

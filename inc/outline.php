<?php
/**
 * Outline style for "See all" links and outline buttons, the same choice in every Vegam template.
 * Chosen in Appearance > Vegam settings (inc/settings.php).
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Styles: key => name, CSS for the outline. "Plain" keeps the template's own look. */
function vegam_outline_styles() {
	return array(
		'box'    => array( __( 'Box', 'vegam' ), 'border:2px solid;border-radius:8px' ),
		'pill'   => array( __( 'Pill', 'vegam' ), 'border:2px solid;border-radius:99px' ),
		'dashed' => array( __( 'Dashed', 'vegam' ), 'border:2px dashed;border-radius:8px' ),
		'double' => array( __( 'Double line', 'vegam' ), 'border:5px double;border-radius:6px' ),
		'raised' => array( __( 'Raised', 'vegam' ), 'border:2px solid;border-radius:8px;box-shadow:4px 4px 0' ),
		'plain'  => array( __( 'No outline, underlined text', 'vegam' ), '' ),
	);
}

/** The chosen style. Box until the owner picks another. */
function vegam_outline() {
	$k = (string) get_option( 'vegam_outline', 'box' );
	return array_key_exists( $k, vegam_outline_styles() ) ? $k : 'box';
}

function vegam_outline_css() {
	$css = vegam_outline_styles()[ vegam_outline() ][1];
	if ( ! $css ) {
		return '';
	}
	$link = '.lk,.hd>a,.sh>a,.sh .wp-element-button';
	return 'body :is(' . $link . ',.btn.o,.add){box-shadow:none;clip-path:none;background:none;text-decoration:none;' . $css . '}'
		. 'body :is(' . $link . '){display:inline-flex;align-items:center;justify-content:center;min-height:44px;margin-block:4px;padding:var(--outline-pad,6px 18px);line-height:1.3;white-space:nowrap}'
		. 'body :is(.sh .wp-element-button){color:var(--link)}'
		. 'body :is(' . $link . ',.btn.o,.add):hover{background:color-mix(in srgb,currentColor 14%,transparent);filter:none}';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_add_inline_style( 'vegam-style', vegam_outline_css() );
	},
	20
);

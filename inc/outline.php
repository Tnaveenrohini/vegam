<?php
/**
 * Outline style for "See all" links and outline buttons, the same choice in every Vegam template.
 * Appearance > Outline style.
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

add_action(
	'admin_init',
	function () {
		register_setting(
			'vegam_outline',
			'vegam_outline',
			array(
				'type'              => 'string',
				'default'           => 'box',
				'sanitize_callback' => function ( $v ) {
					return array_key_exists( (string) $v, vegam_outline_styles() ) ? (string) $v : 'box';
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Outline style', 'vegam' ), __( 'Outline style', 'vegam' ), 'edit_theme_options', 'vegam-outline', 'vegam_outline_page' );
	}
);
add_filter(
	'option_page_capability_vegam_outline',
	function () {
		return 'edit_theme_options';
	}
);

function vegam_outline_page() {
	echo '<div class="wrap"><h1>' . esc_html__( 'Outline style', 'vegam' ) . '</h1><p style="font-size:15px">' . esc_html__( 'Choose how links such as “Full menu” and outline buttons such as “Add” look on your site.', 'vegam' ) . '</p>';
	settings_errors( 'general' );
	echo '<style>#vo-l{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:12px;max-width:760px;margin:20px 0}#vo-l label{display:grid;gap:16px;justify-items:start;background:#fff;border:2px solid #c3c4c7;border-radius:10px;padding:16px;font-size:15px}#vo-l label:has(:checked){border-color:#2271b1;box-shadow:0 0 0 1px #2271b1}#vo-l span span{display:inline-flex;align-items:center;min-height:44px;box-sizing:border-box;padding:6px 18px;font-size:16px;font-weight:600;color:#7a3512}</style><form method="post" action="options.php">';
	settings_fields( 'vegam_outline' );
	echo '<div id="vo-l">';
	foreach ( vegam_outline_styles() as $k => $s ) {
		echo '<label><b><input type="radio" name="vegam_outline" value="' . esc_attr( $k ) . '"' . checked( vegam_outline(), $k, false ) . '> ' . esc_html( $s[0] ) . '</b><span aria-hidden="true"><span style="' . esc_attr( $s[1] ? $s[1] : 'text-decoration:underline;padding-inline:0' ) . '">' . esc_html__( 'Full menu', 'vegam' ) . '</span></span></label>';
	}
	echo '</div>';
	submit_button();
	echo '</form><p><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'See your site', 'vegam' ) . '</a></p></div>';
}

<?php
/**
 * Appearance > Vegam settings. The settings do their work in inc/look.php and inc/outline.php.
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		global $pagenow;
		if ( 'themes.php' === $pagenow && isset( $_GET['page'] ) && 'vegam-outline' === $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- the old address of this page.
			wp_safe_redirect( admin_url( 'themes.php?page=vegam-settings#outline' ) );
			exit;
		}
		add_theme_page( __( 'Vegam settings', 'vegam' ), __( 'Vegam settings', 'vegam' ), 'edit_theme_options', 'vegam-settings', 'vegam_settings_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting( 'vegam_settings', 'vegam_look', array( 'type' => 'object', 'sanitize_callback' => 'vegam_look_clean' ) );
		register_setting(
			'vegam_settings',
			'vegam_outline',
			array(
				'type'              => 'string',
				'sanitize_callback' => function ( $v ) {
					return array_key_exists( (string) $v, vegam_outline_styles() ) ? (string) $v : 'box';
				},
			)
		);
	}
);
add_filter(
	'allowed_options',
	function ( $o ) {
		$o['vegam_settings'][] = 'site_logo'; // WordPress's own setting, which it also cleans.
		return $o;
	}
);
add_filter(
	'option_page_capability_vegam_settings',
	function () {
		return 'edit_theme_options';
	}
);

function vegam_look_clean( $in ) {
	$in  = (array) $in;
	$out = array(
		'name'   => empty( $in['name'] ) ? 0 : 1,
		'photos' => empty( $in['photos'] ) ? 0 : 1,
		'colour' => isset( $in['colour'] ) && array_key_exists( (string) $in['colour'], vegam_colours() ) ? (string) $in['colour'] : '',
		'mode'   => isset( $in['mode'] ) && in_array( $in['mode'], array( 'light', 'dark' ), true ) ? $in['mode'] : 'auto',
		'social' => array(),
	);
	foreach ( vegam_social_places() as $k => $name ) {
		$u = isset( $in['social'][ $k ] ) ? trim( (string) $in['social'][ $k ] ) : '';
		if ( '' !== $u ) {
			$out['social'][ $k ] = esc_url_raw( preg_match( '#^https?://#i', $u ) ? $u : 'https://' . $u );
		}
	}
	return $out;
}

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'appearance_page_vegam-settings' === $hook ) {
			wp_enqueue_media();
			wp_add_inline_script(
				'media-editor',
				'addEventListener("DOMContentLoaded",()=>{const q=s=>document.querySelector(s),id=q("#vg-logo"),im=q("#vg-logo-img"),rm=q("#vg-logo-x");let f;q("#vg-logo-b").onclick=()=>{f=f||wp.media({library:{type:"image"},multiple:false});f.off("select").on("select",()=>{const a=f.state().get("selection").first().toJSON();id.value=a.id;im.src=(a.sizes&&a.sizes.medium||a).url;im.hidden=rm.hidden=false});f.open()};rm.onclick=()=>{id.value="";im.hidden=rm.hidden=true}});'
			);
		}
	}
);

/** English heading with one Telugu line under it. */
function vegam_settings_head( $id, $en, $te ) {
	echo '<h2 id="' . esc_attr( $id ) . '">' . esc_html( $en ) . '</h2><p lang="te">' . esc_html( $te ) . '</p>';
}

function vegam_settings_radio( $name, $value, $now, $label, $sample = '' ) {
	echo '<label><b><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"' . checked( $now, $value, false ) . '> ' . esc_html( $label ) . '</b>' . $sample . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $sample is built and escaped by the caller.
}

function vegam_settings_page() {
	$id  = (int) get_option( 'site_logo' );
	$src = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	echo '<div class="wrap" id="vg-s"><h1>' . esc_html__( 'Vegam settings', 'vegam' ) . '</h1>';
	settings_errors( 'general' );
	echo '<style>#vg-s{max-width:780px;font-size:15px}#vg-s h2{margin:34px 0 4px;font-size:19px}#vg-s p{font-size:15px;margin:0 0 12px}.vg-g{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px}.vg-g label{display:grid;gap:12px;align-content:space-between;justify-items:start;background:#fff;border:2px solid #c3c4c7;border-radius:10px;padding:13px;font-size:15px}.vg-g label:has(:checked){border-color:#2271b1;box-shadow:0 0 0 1px #2271b1}.vg-c{display:block;width:100%;height:34px;border-radius:6px}.vg-o{display:inline-flex;align-items:center;min-height:40px;box-sizing:border-box;padding:5px 15px;font-size:15px;font-weight:600;color:#7a3512}.vg-u label{display:grid;gap:4px;font-weight:600;margin-bottom:12px}.vg-u input{width:100%}#vg-logo-img{display:block;max-height:90px;max-width:240px;margin:0 0 12px;padding:8px;background:#fff;border:1px solid #c3c4c7;border-radius:8px}#vg-logo-img[hidden]{display:none}</style><form method="post" action="options.php">';
	settings_fields( 'vegam_settings' );

	vegam_settings_head( 'logo', __( 'Logo', 'vegam' ), 'మీ షాపు లోగో పెట్టండి. లేకపోతే టెంప్లేట్ లోగో ఉంటుంది.' );
	echo '<img id="vg-logo-img" alt="" src="' . esc_url( $src ) . '"' . ( $src ? '' : ' hidden' ) . '><input type="hidden" id="vg-logo" name="site_logo" value="' . esc_attr( $id ? $id : '' ) . '"><p><button type="button" class="button" id="vg-logo-b">' . esc_html__( 'Choose a picture', 'vegam' ) . '</button> <button type="button" class="button" id="vg-logo-x"' . ( $src ? '' : ' hidden' ) . '>' . esc_html__( 'Remove', 'vegam' ) . '</button></p>'
		. '<p><label><input type="checkbox" name="vegam_look[name]" value="1"' . checked( vegam_look( 'name' ), 1, false ) . '> ' . esc_html__( 'Show the site name next to my logo', 'vegam' ) . '</label></p>'
		/* translators: %s: link to the General settings */
		. '<p>' . sprintf( esc_html__( 'Change the name itself in %s.', 'vegam' ), '<a href="' . esc_url( admin_url( 'options-general.php' ) ) . '">' . esc_html__( 'Settings, General', 'vegam' ) . '</a>' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- parts are escaped.

	if ( vegam_colour_map() ) {
		vegam_settings_head( 'colour', __( 'Main colour', 'vegam' ), 'సైట్ ముఖ్యమైన రంగు. చదవడానికి ఇబ్బంది లేని రంగులే ఇక్కడ ఉన్నాయి.' );
		echo '<div class="vg-g">';
		vegam_settings_radio( 'vegam_look[colour]', '', vegam_look( 'colour' ), __( 'Template’s own', 'vegam' ) );
		foreach ( vegam_colours() as $k => $c ) {
			vegam_settings_radio( 'vegam_look[colour]', $k, vegam_look( 'colour' ), $c[0], '<span class="vg-c" style="background:' . esc_attr( $c[1] ) . '"></span>' );
		}
		echo '</div>';
	}

	if ( is_child_theme() ) { // The main theme has light colours only.
		vegam_settings_head( 'mode', __( 'Light or dark', 'vegam' ), 'ఫోన్ డార్క్ మోడ్‌లో ఉంటే సైట్ కూడా డార్క్ అవ్వాలా?' );
		echo '<div class="vg-g">';
		foreach ( array( 'auto' => __( 'Same as the visitor’s phone', 'vegam' ), 'light' => __( 'Always light', 'vegam' ), 'dark' => __( 'Always dark', 'vegam' ) ) as $k => $l ) {
			vegam_settings_radio( 'vegam_look[mode]', $k, vegam_look( 'mode' ), $l );
		}
		echo '</div>';
	}

	vegam_settings_head( 'outline', __( 'Outline style', 'vegam' ), '“Full menu”, “Add” లాంటి బటన్లు ఎలా కనిపించాలి?' );
	echo '<div class="vg-g">';
	foreach ( vegam_outline_styles() as $k => $s ) {
		vegam_settings_radio( 'vegam_outline', $k, vegam_outline(), $s[0], '<span aria-hidden="true"><span class="vg-o" style="' . esc_attr( $s[1] ? $s[1] : 'text-decoration:underline;padding-inline:0' ) . '">' . esc_html__( 'Full menu', 'vegam' ) . '</span></span>' );
	}
	echo '</div>';

	vegam_settings_head( 'social', __( 'Social links', 'vegam' ), 'మీ పేజీ లింక్ పెట్టండి. సైట్ చివర ఐకాన్ కనిపిస్తుంది. ఖాళీగా ఉంటే కనిపించదు.' );
	echo '<div class="vg-u">';
	$urls = (array) vegam_look( 'social' );
	foreach ( vegam_social_places() as $k => $name ) {
		echo '<label>' . esc_html( $name ) . '<input type="text" inputmode="url" name="vegam_look[social][' . esc_attr( $k ) . ']" value="' . esc_attr( isset( $urls[ $k ] ) ? $urls[ $k ] : '' ) . '" placeholder="https://"></label>';
	}
	echo '</div>';

	vegam_settings_head( 'photos', __( 'Photos', 'vegam' ), 'ఫోన్ ఫోటోలు చాలా పెద్దవి. ఇది ఆన్‌లో ఉంటే సైట్ త్వరగా తెరుచుకుంటుంది.' );
	echo '<p><label><input type="checkbox" name="vegam_look[photos]" value="1"' . checked( vegam_look( 'photos' ), 1, false ) . '> ' . esc_html__( 'Make new photos smaller when I upload them', 'vegam' ) . '</label></p>';
	submit_button();
	echo '</form><p><a class="button" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'See your site', 'vegam' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'themes.php?page=vegam-speed' ) ) . '">' . esc_html__( 'Check the speed', 'vegam' ) . '</a></p></div>';
}

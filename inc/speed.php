<?php
/**
 * Appearance > Speed check. Opens a page of the site in the owner's own browser and measures it.
 * Nothing is sent to another site.
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Speed check', 'vegam' ), __( 'Speed check', 'vegam' ), 'edit_theme_options', 'vegam-speed', 'vegam_speed_page' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'appearance_page_vegam-speed' === $hook ) {
			wp_enqueue_script( 'vegam-speed', get_template_directory_uri() . '/assets/speed.js', array(), VEGAM_VERSION, true );
		}
	}
);

function vegam_speed_page() {
	$pages = array( home_url( '/' ) => __( 'Home page', 'vegam' ) );
	foreach ( get_posts( array( 'post_type' => array_diff( get_post_types( array( 'public' => true ) ), array( 'attachment' ) ), 'numberposts' => 30 ) ) as $p ) {
		$pages[ get_permalink( $p ) ] = get_the_title( $p );
	}
	echo '<div class="wrap" id="vg-sp"><h1>' . esc_html__( 'Speed check', 'vegam' ) . '</h1><style>#vg-sp{max-width:720px;font-size:15px}#vg-sp p{font-size:15px}#vg-r>div{background:#fff;border:1px solid #c3c4c7;border-left:6px solid #c3c4c7;border-radius:8px;padding:12px 16px;margin:0 0 10px}#vg-r .good{border-left-color:#1a7f37}#vg-r .ok{border-left-color:#bf8700}#vg-r .bad{border-left-color:#c62828}#vg-r h3{margin:0 0 4px;font-size:16px}#vg-r p{margin:4px 0 0}#vg-r li{overflow-wrap:anywhere}#vg-r ul{margin:6px 0 0;padding-left:18px;list-style:disc}#vg-r .big{font-size:30px;font-weight:700;line-height:1.2}#vg-sp select{max-width:100%}</style>'
		. '<p lang="te">మీ సైట్ ఎంత వేగంగా తెరుచుకుంటుందో చూడండి. ఏది తగ్గించాలో కూడా చెబుతుంది.</p><p><label for="vg-p"><b>' . esc_html__( 'Page', 'vegam' ) . '</b></label><br><select id="vg-p">';
	foreach ( $pages as $u => $t ) {
		echo '<option value="' . esc_url( $u ) . '">' . esc_html( $t ) . '</option>';
	}
	echo '</select></p><p><button class="button button-primary button-hero" id="vg-go" type="button">' . esc_html__( 'Check now', 'vegam' ) . '</button></p><div id="vg-r" aria-live="polite"></div>'
		. '<p>' . esc_html__( 'Google has its own test, with a score out of 100. It works only when your site is open to everyone.', 'vegam' ) . '</p><p><a class="button" id="vg-psi" target="_blank" rel="noopener" href="https://pagespeed.web.dev/">' . esc_html__( 'Open Google’s test', 'vegam' ) . '</a></p></div>';
}

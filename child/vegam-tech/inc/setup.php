<?php
/**
 * Product types, menu and settings.
 *
 * @package VegamTech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Kinds of post: kind => category slug, category name, label. */
function vegam_tech_kinds() {
	return array(
		'review' => array( 'reviews', __( 'Reviews', 'vegam-tech' ), __( 'Review', 'vegam-tech' ) ),
		'news'   => array( 'news', __( 'News', 'vegam-tech' ), __( 'News', 'vegam-tech' ) ),
		'howto'  => array( 'how-to', __( 'How-to', 'vegam-tech' ), __( 'How-to', 'vegam-tech' ) ),
	);
}

function vegam_tech_taxonomies() {
	register_taxonomy(
		'vt_type',
		'post',
		array(
			'labels'            => array(
				'name'          => __( 'Product types', 'vegam-tech' ),
				'singular_name' => __( 'Product type', 'vegam-tech' ),
			),
			'hierarchical'      => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'rewrite'           => array( 'slug' => 'type' ),
		)
	);
	add_post_type_support( 'page', 'excerpt' );
	register_nav_menus( array( 'tech-main' => __( 'Tech: main menu', 'vegam-tech' ) ) );
}
add_action( 'init', 'vegam_tech_taxonomies' );

/** First run: make the usual categories and product types so the site is ready to use. */
function vegam_tech_first_terms() {
	vegam_tech_taxonomies();
	foreach ( vegam_tech_kinds() as $k ) {
		if ( ! term_exists( $k[0], 'category' ) ) {
			wp_insert_term( $k[1], 'category', array( 'slug' => $k[0] ) );
		}
	}
	foreach ( array( 'phones' => 'Phones', 'laptops' => 'Laptops', 'audio' => 'Audio', 'wearables' => 'Wearables' ) as $slug => $name ) {
		if ( ! term_exists( $slug, 'vt_type' ) ) {
			wp_insert_term( $name, 'vt_type', array( 'slug' => $slug ) );
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'vegam_tech_first_terms' );

/** Settings > General: notice bar and channel links. */
add_action(
	'admin_init',
	function () {
		$fields = array(
			'vegam_tech_note'     => array( __( 'Notice at the top', 'vegam-tech' ), 'sanitize_text_field' ),
			'vegam_tech_whatsapp' => array( __( 'WhatsApp channel link', 'vegam-tech' ), 'esc_url_raw' ),
			'vegam_tech_telegram' => array( __( 'Telegram channel link', 'vegam-tech' ), 'esc_url_raw' ),
		);
		add_settings_section( 'vegam_tech', __( 'Vegam Tech', 'vegam-tech' ), '__return_false', 'general' );
		foreach ( $fields as $id => $f ) {
			register_setting( 'general', $id, array( 'sanitize_callback' => $f[1] ) );
			add_settings_field(
				$id,
				$f[0],
				function () use ( $id ) {
					printf( '<input type="text" class="regular-text" id="%1$s" name="%1$s" value="%2$s">', esc_attr( $id ), esc_attr( get_option( $id, '' ) ) );
				},
				'general',
				'vegam_tech',
				array( 'label_for' => $id )
			);
		}
	}
);

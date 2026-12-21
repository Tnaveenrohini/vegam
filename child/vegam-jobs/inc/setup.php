<?php
/**
 * Sectors, studies, places, menus and settings.
 *
 * @package VegamJobs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Kinds of post: kind => category slug, category name, label. */
function vegam_jobs_kinds() {
	return array(
		'job'      => array( 'jobs', __( 'Latest jobs', 'vegam-jobs' ), __( 'Job', 'vegam-jobs' ) ),
		'admit'    => array( 'admit-cards', __( 'Admit cards', 'vegam-jobs' ), __( 'Admit card', 'vegam-jobs' ) ),
		'result'   => array( 'results', __( 'Results', 'vegam-jobs' ), __( 'Result', 'vegam-jobs' ) ),
		'syllabus' => array( 'syllabus', __( 'Syllabus', 'vegam-jobs' ), __( 'Syllabus', 'vegam-jobs' ) ),
		'tip'      => array( 'tips', __( 'Tips', 'vegam-jobs' ), __( 'Tips', 'vegam-jobs' ) ),
	);
}

function vegam_jobs_taxonomies() {
	$all = array(
		'vj_sector' => array( __( 'Sectors', 'vegam-jobs' ), __( 'Sector', 'vegam-jobs' ), 'sector' ),
		'vj_study'  => array( __( 'Studies', 'vegam-jobs' ), __( 'Study', 'vegam-jobs' ), 'study' ),
		'vj_place'  => array( __( 'Places', 'vegam-jobs' ), __( 'Place', 'vegam-jobs' ), 'place' ),
	);
	foreach ( $all as $tax => $a ) {
		register_taxonomy(
			$tax,
			'post',
			array(
				'labels'            => array(
					'name'          => $a[0],
					'singular_name' => $a[1],
				),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => 'vj_study' !== $tax,
				'rewrite'           => array( 'slug' => $a[2] ),
			)
		);
	}
	register_nav_menus( array( 'jobs-main' => __( 'Jobs: main menu', 'vegam-jobs' ) ) );
}
add_action( 'init', 'vegam_jobs_taxonomies' );

/** First run: make the usual categories, sectors, studies and places so the site is ready to use. */
function vegam_jobs_first_terms() {
	vegam_jobs_taxonomies();
	foreach ( vegam_jobs_kinds() as $k ) {
		if ( ! term_exists( $k[0], 'category' ) ) {
			wp_insert_term( $k[1], 'category', array( 'slug' => $k[0] ) );
		}
	}
	$terms = array(
		'vj_sector' => array( 'banking' => 'Banking', 'railway' => 'Railway', 'police' => 'Police', 'teaching' => 'Teaching', 'power' => 'Power and works', 'health' => 'Health', 'post-office' => 'Post and office', 'private' => 'Private jobs' ),
		'vj_study'  => array( '10th' => '10th pass', 'intermediate' => 'Intermediate', 'iti' => 'ITI', 'diploma' => 'Diploma', 'degree' => 'Any degree', 'btech' => 'B.Tech' ),
		'vj_place'  => array( 'all-india' => 'All India', 'telangana' => 'Telangana', 'andhra-pradesh' => 'Andhra Pradesh' ),
	);
	foreach ( $terms as $tax => $list ) {
		foreach ( $list as $slug => $name ) {
			if ( ! term_exists( $slug, $tax ) ) {
				wp_insert_term( $name, $tax, array( 'slug' => $slug ) );
			}
		}
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'vegam_jobs_first_terms' );

/** Settings > General: notice bar and channel links. */
add_action(
	'admin_init',
	function () {
		$fields = array(
			'vegam_jobs_note'     => array( __( 'Yellow notice at the top', 'vegam-jobs' ), 'sanitize_text_field' ),
			'vegam_jobs_whatsapp' => array( __( 'WhatsApp channel link', 'vegam-jobs' ), 'esc_url_raw' ),
			'vegam_jobs_telegram' => array( __( 'Telegram channel link', 'vegam-jobs' ), 'esc_url_raw' ),
		);
		add_settings_section( 'vegam_jobs', __( 'Vegam Jobs', 'vegam-jobs' ), '__return_false', 'general' );
		foreach ( $fields as $id => $f ) {
			register_setting( 'general', $id, array( 'sanitize_callback' => $f[1] ) );
			add_settings_field(
				$id,
				$f[0],
				function () use ( $id ) {
					printf( '<input type="text" class="regular-text" id="%1$s" name="%1$s" value="%2$s">', esc_attr( $id ), esc_attr( get_option( $id, '' ) ) );
				},
				'general',
				'vegam_jobs',
				array( 'label_for' => $id )
			);
		}
	}
);

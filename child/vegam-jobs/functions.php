<?php
/**
 * Vegam Jobs: a job notification child theme for Vegam.
 *
 * inc/setup.php   sectors, studies, places, settings
 * inc/fields.php  the "Job details" form under each post
 * inc/data.php    queries and small helpers
 * inc/render.php  what each page part looks like
 * inc/blocks.php  makes those parts blocks for the Site Editor
 * inc/demo.php    the one-click demo
 * inc/contact.php contact form
 *
 * @package VegamJobs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_JOBS_VERSION', '1.1.0' );

foreach ( array( 'setup', 'fields', 'data', 'render', 'blocks', 'contact', 'demo' ) as $vegam_jobs_file ) {
	require_once get_stylesheet_directory() . '/inc/' . $vegam_jobs_file . '.php';
}

add_action(
	'wp_enqueue_scripts',
	function () {
		// The parent already loads this theme's style.css as "vegam-style".
		wp_enqueue_script( 'vegam-jobs', get_stylesheet_directory_uri() . '/assets/jobs.js', array(), VEGAM_JOBS_VERSION, array( 'strategy' => 'defer' ) );
		wp_localize_script(
			'vegam-jobs',
			'vegamJobs',
			array(
				'api'     => esc_url_raw( rest_url( 'vegam-jobs/v1/' ) ),
				'saved'   => __( 'Saved on this device', 'vegam-jobs' ),
				'removed' => __( 'Removed from saved jobs', 'vegam-jobs' ),
				'copied'  => __( 'Link copied', 'vegam-jobs' ),
				'copy'    => __( 'Copy the link from the address bar', 'vegam-jobs' ),
				'soon'    => __( 'This link has not been added yet.', 'vegam-jobs' ),
				'dob'     => __( 'Enter your date of birth.', 'vegam-jobs' ),
				'check'   => __( 'Check the date you entered.', 'vegam-jobs' ),
				/* translators: 1: date, 2: years, 3: months. Text inside [ ] is bold. */
				'age'     => __( 'On %1$s you will be [%2$s years %3$s months].', 'vegam-jobs' ),
				/* translators: %s: age */
				'min'     => __( 'You need to be at least %s.', 'vegam-jobs' ),
				/* translators: %s: age */
				'max'     => __( 'The limit for you is %s, so you cannot apply.', 'vegam-jobs' ),
				'fits'    => __( 'Your age fits', 'vegam-jobs' ),
				/* translators: %s: age */
				'limit'   => __( 'The limit for you is %s.', 'vegam-jobs' ),
			)
		);
	}
);

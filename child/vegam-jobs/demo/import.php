<?php
/**
 * Vegam Jobs demo content. Runs from Appearance > Demo content (inc/demo.php), or from blueprint-jobs.json.
 * Every organisation, job and result is invented. Dates are counted from today, so the demo stays fresh.
 *
 * @package VegamJobs
 */

if ( ! defined( 'ABSPATH' ) || get_option( 'vegam_jobs_demo' ) ) {
	return;
}

if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_set_current_user( 1 );
}
vegam_jobs_first_terms();

update_option( 'blogname', 'Vegam Jobs' );
update_option( 'blogdescription', 'Job notifications, admit cards and results on fast, simple pages. We are a news site, not a recruitment board, and we never ask for money.' );
update_option( 'posts_per_page', 8 );
update_option( 'vegam_jobs_note', 'Demo site. Every organisation, job and result here is invented, so please do not apply.' );

$vj_day = function ( $n ) {
	return current_datetime()->modify( ( $n >= 0 ? '+' : '' ) . $n . ' days' )->format( 'Y-m-d' );
};
$vj_p   = function ( $t, $class = '' ) {
	return '<!-- wp:paragraph ' . ( $class ? '{"className":"' . $class . '"} ' : '' ) . "-->\n<p" . ( $class ? ' class="' . $class . '"' : '' ) . '>' . esc_html( $t ) . "</p>\n<!-- /wp:paragraph -->\n\n";
};
$vj_h   = function ( $t ) {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $t ) . "</h2>\n<!-- /wp:heading -->\n\n";
};
$vj_k   = vegam_jobs_kinds();

foreach ( json_decode( file_get_contents( __DIR__ . '/content.json' ), true ) as $vj_i ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
	$vj_m = isset( $vj_i['meta'] ) ? $vj_i['meta'] : array();
	foreach ( isset( $vj_i['days'] ) ? $vj_i['days'] : array() as $vj_key => $vj_n ) {
		if ( null !== $vj_n ) {
			$vj_m[ $vj_key ] = $vj_day( $vj_n );
		}
	}
	switch ( $vj_i['kind'] ) {
		case 'job':
			$vj_rows = vegam_jobs_lines( $vj_m['vacancies'] );
			$vj_sum  = array_sum( array_column( $vj_rows, 1 ) );
			usort(
				$vj_rows,
				function ( $a, $b ) {
					return $b[1] - $a[1];
				}
			);
			$vj_text = $vj_p( sprintf( '%s has announced %s %s vacancies. You can apply online until %s. %sPay is %s.', $vj_m['org'], vegam_jobs_num( $vj_sum ), $vj_m['role'], vegam_jobs_date( $vj_m['end'] ), count( $vj_rows ) > 1 ? 'The largest group is ' . $vj_rows[0][0] . '. ' : '', $vj_m['pay'] ) );
			break;
		case 'admit':
			$vj_text = $vj_p( $vj_m['org'] . ' has released the admit card for the ' . $vj_m['role'] . '. Download it early, because the site is slow in the last two days.' );
			break;
		case 'result':
			$vj_text = $vj_p( 'The ' . $vj_m['role'] . ' result from ' . $vj_m['org'] . ' is out. Check your number in the merit list, then compare your marks with the cut-off below.' );
			break;
		case 'tip':
			$vj_text = implode( '', array_map( $vj_p, $vj_i['body'] ) );
			break;
		default:
			$vj_text = '';
	}
	$vj_id = wp_insert_post(
		wp_slash(
			array(
				'post_title'     => $vj_i['title'],
				'post_name'      => $vj_i['slug'],
				'post_content'   => $vj_text,
				'post_excerpt'   => isset( $vj_i['excerpt'] ) ? $vj_i['excerpt'] : '',
				'post_status'    => 'publish',
				'post_date'      => $vj_day( $vj_i['on'] ) . ' 06:00:00',
				'post_author'    => 1,
				'post_category'  => array( get_category_by_slug( $vj_k[ $vj_i['kind'] ][0] )->term_id ),
				'comment_status' => 'open',
			)
		)
	);
	wp_set_object_terms( $vj_id, isset( $vj_i['sector'] ) ? $vj_i['sector'] : array(), 'vj_sector' );
	wp_set_object_terms( $vj_id, isset( $vj_i['study'] ) ? $vj_i['study'] : array(), 'vj_study' );
	wp_set_object_terms( $vj_id, isset( $vj_i['place'] ) ? $vj_i['place'] : array(), 'vj_place' );
	vegam_jobs_save( $vj_id, $vj_m );

	$vj_file = __DIR__ . '/images/' . $vj_i['slug'] . '.webp';
	if ( 'tip' === $vj_i['kind'] && file_exists( $vj_file ) ) {
		$vj_up = wp_upload_bits( $vj_i['slug'] . '.webp', null, file_get_contents( $vj_file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( empty( $vj_up['error'] ) ) {
			$vj_att = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $vj_i['title'], 'post_status' => 'inherit' ), $vj_up['file'], $vj_id );
			wp_update_attachment_metadata( $vj_att, array( 'width' => 1200, 'height' => 750, 'file' => _wp_relative_upload_path( $vj_up['file'] ), 'sizes' => array() ) );
			set_post_thumbnail( $vj_id, $vj_att );
		}
	}
}

$vj_pages = array(
	'home'       => array( 'Home', '' ),
	'saved'      => array( 'Saved jobs', '' ),
	'about'      => array( 'About us', $vj_p( 'Vegam Jobs collects job notifications in one place and explains them in plain words. Each post shows who can apply, how much it costs and the last date.' ) . $vj_h( 'What we check' ) . $vj_p( 'We read the full notice before we post. If a date changes, we update the post and say so at the top.' ) . $vj_h( 'What we never do' ) . $vj_p( 'We do not take applications, we do not charge money and we do not promise selection.' ) ),
	'contact'    => array( 'Contact us', $vj_p( 'Found a mistake or a new notice? Write to us. You can also email hello@example.com.', 'lead' ) . "<!-- wp:shortcode -->\n[vegam_jobs_contact]\n<!-- /wp:shortcode -->" ),
	'disclaimer' => array( 'Disclaimer', $vj_p( 'This is sample text for the theme demo. Replace it before you publish your own site.' ) . $vj_h( 'Not a government site' ) . $vj_p( 'This site is not linked to any government, bank or recruitment board. Always confirm dates, fees and rules on the official website.' ) . $vj_h( 'No charges' ) . $vj_p( 'We never ask for money, an OTP or a password. If someone does so in our name, do not pay.' ) ),
	'privacy'    => array( 'Privacy policy', $vj_p( 'This is sample text for the theme demo. Replace it with a policy that fits your site and local law.' ) . $vj_h( 'Saved jobs' ) . $vj_p( 'Your saved jobs and answer sheet stay in your own browser.' ) . $vj_h( 'Comments and cookies' ) . $vj_p( 'List here what your comment form, analytics and advertising services store.' ) ),
);
$vj_home  = 0;
foreach ( $vj_pages as $vj_slug => $vj_pg ) {
	$vj_id   = wp_insert_post( wp_slash( array( 'post_title' => $vj_pg[0], 'post_name' => $vj_slug, 'post_content' => $vj_pg[1], 'post_status' => 'publish', 'post_type' => 'page', 'post_author' => 1, 'comment_status' => 'closed' ) ) );
	$vj_home = 'home' === $vj_slug ? $vj_id : $vj_home;
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $vj_home );

flush_rewrite_rules();
update_option( 'vegam_jobs_demo', 1 );

<?php
/**
 * Vegam Classes demo content. Runs from Appearance > Demo content (inc/demo.php), or from blueprint-classes.json.
 * The centre, fees, marks, dates and policies are invented. Drawings are our own.
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) || get_option( 'vegam_classes_demo' ) ) {
	return;
}

if ( ! defined( 'VEGAM_DEMO_BUTTON' ) ) {
	wp_set_current_user( 1 );
}
vegam_classes_types();

update_option( 'blogname', 'Vegam Classes' );
update_option( 'blogdescription', 'Small batches for school, Inter and entrance exams. Morning and evening, six days a week.' );
update_option( 'posts_per_page', 9 );
update_option(
	'vegam_classes',
	array(
		'note'     => 'Demo site. The centre, fees, results and dates are samples.',
		'phone'    => '+91 00000 00000',
		'email'    => 'hello@example.com',
		'address'  => '2nd floor, Main Road, Your Town',
		'marks'    => "Maths | 48 | 79\nPhysics | 44 | 73\nChemistry | 52 | 81\nBiology | 61 | 86\nEnglish | 57 | 78",
		'top'      => "Student A, Class 10 | 582 / 600\nStudent B, Class 10 | 574 / 600\nStudent C, Inter MPC | 961 / 1000\nStudent D, Inter BiPC | 948 / 1000\nStudent E, Class 10 | 561 / 600",
		'teachers' => "Maths | Your maths teacher | Qualification and years of teaching\nPhysics | Your physics teacher | Qualification and years of teaching\nChemistry | Your chemistry teacher | Qualification and years of teaching\nBiology | Your biology teacher | Qualification and years of teaching\nEnglish | Your English teacher | Qualification and years of teaching",
	)
);

$vc_all = json_decode( file_get_contents( __DIR__ . '/content.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
$vc_p   = function ( $t ) {
	return "<!-- wp:paragraph -->\n<p>" . esc_html( $t ) . "</p>\n<!-- /wp:paragraph -->\n\n";
};
$vc_add = function ( $type, $i, $content, $more = array() ) {
	return wp_insert_post( wp_slash( array_merge( array( 'post_type' => $type, 'post_title' => $i['title'], 'post_name' => $i['slug'], 'post_excerpt' => $i['excerpt'], 'post_content' => trim( $content ), 'post_status' => 'publish', 'post_author' => 1 ), $more ) ) );
};

foreach ( $vc_all['courses'] as $vc_n => $vc_i ) {
	$vc_id = $vc_add( 'vc_course', $vc_i, $vc_p( $vc_i['text'] ), array( 'menu_order' => $vc_n + 1 ) );
	vegam_classes_save( $vc_id, $vc_i['meta'] + array( 'start' => current_datetime()->modify( 'monday this week' )->modify( '+' . ( $vc_i['weeks'] + ( '1' === current_datetime()->format( 'N' ) ? 0 : 1 ) ) . ' weeks' )->format( 'Y-m-d' ) ) );
}
foreach ( $vc_all['tests'] as $vc_n => $vc_i ) {
	vegam_classes_save( $vc_add( 'vc_test', $vc_i, '', array( 'menu_order' => $vc_n + 1 ) ), $vc_i );
}
foreach ( $vc_all['notes'] as $vc_n => $vc_i ) {
	vegam_classes_save( $vc_add( 'post', $vc_i, implode( '', array_map( $vc_p, $vc_i['body'] ) ), array( 'post_date' => current_datetime()->modify( '-' . ( $vc_n + 1 ) . ' days' )->format( 'Y-m-d H:i:s' ) ) ), array( 'subjects' => $vc_i['subjects'] ) );
}
$vc_ids = array();
foreach ( $vc_all['pages'] as $vc_slug => $vc_pg ) {
	$vc_ids[ $vc_slug ] = $vc_add( 'page', array( 'title' => $vc_pg[0], 'slug' => $vc_slug, 'excerpt' => $vc_pg[2] ), $vc_pg[1], array( 'comment_status' => 'closed' ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $vc_ids['home'] );
update_option( 'page_for_posts', $vc_ids['notes'] );

flush_rewrite_rules();
update_option( 'vegam_classes_demo', 1 );

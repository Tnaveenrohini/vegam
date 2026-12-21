<?php
/**
 * Forms under the editor of courses, practice tests and study notes.
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Fields: key => label, input type, post types that use it, help. */
function vegam_classes_fields() {
	return array(
		'subjects'  => array( __( 'Subjects', 'vegam-classes' ), 'subjects', 'vc_course vc_test post', __( 'They make the picture, unless you set a featured image. For a course, they also fill the timetable.', 'vegam-classes' ) ),
		'short'     => array( __( 'Short name for the buttons', 'vegam-classes' ), 'text', 'vc_course', '' ),
		'name2'     => array( __( 'Name in a second language', 'vegam-classes' ), 'text', 'vc_course', __( 'Helps people who search in that language.', 'vegam-classes' ) ),
		'fee'       => array( __( 'Fee for the full course (₹)', 'vegam-classes' ), 'number', 'vc_course', '' ),
		'parts'     => array( __( 'Fee can be paid in this many parts', 'vegam-classes' ), 'number', 'vc_course', '' ),
		'months'    => array( __( 'Length in months', 'vegam-classes' ), 'number', 'vc_course', '' ),
		'periods'   => array( __( 'Classes each day', 'vegam-classes' ), 'number', 'vc_course', __( '1 to 6. There must be as many class times in the settings.', 'vegam-classes' ) ),
		'seats'     => array( __( 'Seats in a batch', 'vegam-classes' ), 'number', 'vc_course', '' ),
		'start'     => array( __( 'Next batch starts on', 'vegam-classes' ), 'date', 'vc_course', __( 'After this date the site shows “Ask us”.', 'vegam-classes' ) ),
		'gets'      => array( __( 'What a student gets', 'vegam-classes' ), 'textarea', 'vc_course', __( 'One per line.', 'vegam-classes' ) ),
		'week'      => array( __( 'Your own timetable', 'vegam-classes' ), 'textarea', 'vc_course', __( 'Leave empty and the site makes one. Or write six lines, Monday to Saturday, with subjects and commas: Maths, Physics, Test', 'vegam-classes' ) ),
		'questions' => array( __( 'Questions', 'vegam-classes' ), 'textarea', 'vc_test', __( 'Write the question, then each answer on its own line. Put * before the right answer. Start the reason with =. Leave an empty line between questions.', 'vegam-classes' ) ),
	);
}

function vegam_classes_get( $id, $key ) {
	return (string) get_post_meta( $id, 'vc_' . $key, true );
}

/** Save details. Also used by the demo import. */
function vegam_classes_save( $id, $data ) {
	foreach ( vegam_classes_fields() as $key => $f ) {
		if ( ! isset( $data[ $key ] ) ) {
			continue;
		}
		$v = trim( (string) $data[ $key ] );
		switch ( $f[1] ) {
			case 'textarea':
				$v = sanitize_textarea_field( $v );
				break;
			case 'number':
				$v = '' === $v ? '' : (string) absint( $v );
				break;
			case 'date':
				$v = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? $v : '';
				break;
			case 'subjects':
				$v = implode( ', ', array_intersect( array_map( 'sanitize_title', explode( ',', $v ) ), array_keys( vegam_classes_subjects() ) ) );
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		if ( '' === $v ) {
			delete_post_meta( $id, 'vc_' . $key );
		} else {
			update_post_meta( $id, 'vc_' . $key, wp_slash( $v ) );
		}
	}
}

/** Subject keys of a post. */
function vegam_classes_keys( $id ) {
	$all = vegam_classes_subjects();
	return array_values(
		array_filter(
			array_map( 'trim', explode( ',', vegam_classes_get( $id, 'subjects' ) ) ),
			function ( $k ) use ( $all ) {
				return isset( $all[ $k ] );
			}
		)
	);
}

add_action(
	'add_meta_boxes',
	function ( $type ) {
		$title = array(
			'vc_course' => __( 'Course details', 'vegam-classes' ),
			'vc_test'   => __( 'Test details', 'vegam-classes' ),
			'post'      => __( 'Picture for this note', 'vegam-classes' ),
		);
		if ( isset( $title[ $type ] ) ) {
			add_meta_box( 'vegam-classes', $title[ $type ], 'vegam_classes_box', $type, 'normal', 'high' );
		}
	}
);

function vegam_classes_box( $post ) {
	wp_nonce_field( 'vegam_classes_save', 'vegam_classes_nonce' );
	echo '<style>#vc-f{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}#vc-f label,#vc-f legend{font-weight:600}#vc-f :is(input:not([type=checkbox]),textarea){width:100%;margin-top:4px;font-weight:400}#vc-f .t{grid-column:1/-1}#vc-f fieldset label{font-weight:400;margin-right:14px;display:inline-block;padding:5px 0}#vc-f small{display:block;font-weight:400;color:#646970}</style><div id="vc-f">';
	foreach ( vegam_classes_fields() as $key => $f ) {
		if ( ! in_array( $post->post_type, explode( ' ', $f[2] ), true ) ) {
			continue;
		}
		$v    = vegam_classes_get( $post->ID, $key );
		$n    = 'vc[' . $key . ']';
		$help = $f[3] ? '<small>' . esc_html( $f[3] ) . '</small>' : '';
		if ( 'subjects' === $f[1] ) {
			$on = vegam_classes_keys( $post->ID );
			echo '<fieldset class="t"><legend>' . esc_html( $f[0] ) . '</legend><input type="hidden" name="' . esc_attr( $n ) . '[]" value="">';
			foreach ( vegam_classes_subjects() as $k => $s ) {
				if ( 'test' !== $k || 'vc_course' !== $post->post_type ) {
					echo '<label><input type="checkbox" name="' . esc_attr( $n ) . '[]" value="' . esc_attr( $k ) . '"' . checked( in_array( (string) $k, $on, true ), true, false ) . '> ' . esc_html( $s[0] ) . '</label>';
				}
			}
			echo $help . '</fieldset>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
			continue;
		}
		echo '<label' . ( 'textarea' === $f[1] ? ' class="t"' : '' ) . '>' . esc_html( $f[0] );
		if ( 'textarea' === $f[1] ) {
			echo '<textarea rows="' . ( 'questions' === $key ? 18 : 6 ) . '" name="' . esc_attr( $n ) . '"' . ( 'questions' === $key ? ' placeholder="' . esc_attr( "What is 2 + 3?\n4\n*5\n6\n= Count three more from 2." ) . '"' : '' ) . '>' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input type="' . esc_attr( $f[1] ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '">';
		}
		echo $help . '</label>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '</div>';
}

function vegam_classes_on_save( $id ) {
	if ( ! isset( $_POST['vegam_classes_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vegam_classes_nonce'] ), 'vegam_classes_save' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
		return;
	}
	$in = isset( $_POST['vc'] ) ? (array) wp_unslash( $_POST['vc'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is cleaned by its type in vegam_classes_save().
	foreach ( $in as $k => $v ) {
		$in[ $k ] = is_array( $v ) ? implode( ',', array_filter( array_map( 'strval', $v ) ) ) : (string) $v;
	}
	vegam_classes_save( $id, $in );
}
foreach ( array( 'vc_course', 'vc_test', 'post' ) as $vegam_classes_type ) {
	add_action( 'save_post_' . $vegam_classes_type, 'vegam_classes_on_save' );
}

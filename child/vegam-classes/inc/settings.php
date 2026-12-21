<?php
/**
 * Settings > Vegam Classes.
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Settings: key => label, type, default, help. */
function vegam_classes_settings() {
	$l = __( 'One per line.', 'vegam-classes' ) . ' ';
	return array(
		'whatsapp' => array( __( 'WhatsApp number', 'vegam-classes' ), 'phone', '', __( 'With country code, for example 919876543210. If empty, WhatsApp asks the visitor to pick a chat.', 'vegam-classes' ) ),
		'phone'    => array( __( 'Phone number to show', 'vegam-classes' ), 'text', '', '' ),
		'email'    => array( __( 'Email to show', 'vegam-classes' ), 'text', '', '' ),
		'address'  => array( __( 'Address', 'vegam-classes' ), 'text', '', '' ),
		'note'     => array( __( 'Notice at the top', 'vegam-classes' ), 'text', '', '' ),
		'morning'  => array( __( 'Morning class times', 'vegam-classes' ), 'lines', "6:00 | 7:00\n7:10 | 8:10\n8:20 | 9:20", $l . __( 'Start | end. Leave empty if you have no morning batch.', 'vegam-classes' ) ),
		'evening'  => array( __( 'Evening class times', 'vegam-classes' ), 'lines', "5:00 | 6:00\n6:10 | 7:10\n7:20 | 8:20", $l . __( 'Start | end. Leave empty if you have no evening batch.', 'vegam-classes' ) ),
		'subjects' => array( __( 'Subjects', 'vegam-classes' ), 'lines', "Maths | Maths | గణితం | #ff9b85 | maths\nPhysics | Physics | భౌతిక శాస్త్రం | #86ccff | physics\nChemistry | Chem | రసాయన శాస్త్రం | #ffd84d | chemistry\nBiology | Biology | జీవ శాస్త్రం | #93dc8b | biology\nEnglish | English | ఇంగ్లీష్ | #d3bdff | english\nTelugu | Telugu | తెలుగు | #ffc48c | telugu\nSocial | Social | సాంఘిక శాస్త్రం | #9fe3d6 | social", $l . __( 'Name | short name | second language | light colour | drawing (maths, physics, chemistry, biology, english, telugu, social or test)', 'vegam-classes' ) ),
		'marks'    => array( __( 'First test and latest test', 'vegam-classes' ), 'lines', '', $l . __( 'Subject | first average | latest average. Example: Maths | 48 | 79. Use real figures only. Hidden while empty.', 'vegam-classes' ) ),
		'top'      => array( __( 'Top marks', 'vegam-classes' ), 'lines', '', $l . __( 'Student | marks. Ask a parent before you show a name.', 'vegam-classes' ) ),
		'teachers' => array( __( 'Teachers', 'vegam-classes' ), 'lines', '', $l . __( 'Subject | teacher’s name | qualification and experience', 'vegam-classes' ) ),
		'faq'      => array( __( 'Questions parents ask', 'vegam-classes' ), 'lines', "Can my child try a class before we pay? | Yes. Two days in any batch are free. Bring a notebook.\nWhat happens when a class is missed? | The notes are shared the same evening, and the Saturday doubt hour covers what was missed.\nCan we change the batch? | Yes, at the start of a month, if the other batch has a seat.", $l . __( 'Question | answer', 'vegam-classes' ) ),
	);
}

function vegam_classes_opt( $key ) {
	$o = get_option( 'vegam_classes', array() );
	if ( isset( $o[ $key ] ) ) {
		return (string) $o[ $key ];
	}
	$s = vegam_classes_settings();
	return $s[ $key ][2];
}

/** "a | b" lines to rows. */
function vegam_classes_lines( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$out[] = array_map( 'trim', explode( '|', $line ) );
		}
	}
	return $out;
}

/** Subjects: key => name, short name, second language, colour, drawing. */
function vegam_classes_subjects() {
	$out   = array();
	$draws = array( 'maths', 'physics', 'chemistry', 'biology', 'english', 'telugu', 'social', 'test' );
	foreach ( vegam_classes_lines( vegam_classes_opt( 'subjects' ) ) as $r ) {
		$d = isset( $r[4] ) ? sanitize_key( $r[4] ) : '';

		$out[ sanitize_title( $r[0] ) ] = array(
			$r[0],
			! empty( $r[1] ) ? $r[1] : $r[0],
			isset( $r[2] ) ? $r[2] : '',
			isset( $r[3] ) && sanitize_hex_color( $r[3] ) ? $r[3] : '#9fe3d6',
			in_array( $d, $draws, true ) ? $d : 'english',
		);
	}
	$out['test'] = array( __( 'Weekly test', 'vegam-classes' ), __( 'Test', 'vegam-classes' ), 'పరీక్ష', '#9fe3d6', 'test' );
	return $out;
}

/** Batches that have class times: key => label, times. */
function vegam_classes_batches() {
	$out = array();
	foreach ( array( 'morning' => __( 'Morning', 'vegam-classes' ), 'evening' => __( 'Evening', 'vegam-classes' ) ) as $k => $label ) {
		$t = array();
		foreach ( vegam_classes_lines( vegam_classes_opt( $k ) ) as $r ) {
			$t[] = array( $r[0], isset( $r[1] ) ? $r[1] : '' );
		}
		if ( $t ) {
			$out[ $k ] = array( $label, $t );
		}
	}
	return $out ? $out : array( 'evening' => array( __( 'Evening', 'vegam-classes' ), array( array( '5:00', '6:00' ), array( '6:10', '7:10' ), array( '7:20', '8:20' ) ) ) );
}

function vegam_classes_clean( $in ) {
	$out = array();
	$in  = (array) $in;
	foreach ( vegam_classes_settings() as $key => $f ) {
		if ( ! isset( $in[ $key ] ) ) {
			continue;
		}
		$v = (string) $in[ $key ];
		if ( 'lines' === $f[1] ) {
			$v = sanitize_textarea_field( $v );
		} elseif ( 'number' === $f[1] ) {
			$v = (string) absint( $v );
		} elseif ( 'phone' === $f[1] ) {
			$v = preg_replace( '/\D/', '', $v );
		} else {
			$v = sanitize_text_field( $v );
		}
		$out[ $key ] = $v;
	}
	return $out;
}

add_action(
	'admin_init',
	function () {
		register_setting( 'vegam_classes', 'vegam_classes', array( 'type' => 'object', 'sanitize_callback' => 'vegam_classes_clean' ) );
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( __( 'Vegam Classes', 'vegam-classes' ), __( 'Vegam Classes', 'vegam-classes' ), 'manage_options', 'vegam-classes', 'vegam_classes_settings_page' );
	}
);

function vegam_classes_settings_page() {
	echo '<div class="wrap"><h1>' . esc_html__( 'Vegam Classes', 'vegam-classes' ) . '</h1><form method="post" action="options.php">';
	settings_fields( 'vegam_classes' );
	echo '<table class="form-table" role="presentation">';
	foreach ( vegam_classes_settings() as $key => $f ) {
		$v = vegam_classes_opt( $key );
		echo '<tr><th scope="row"><label for="vc-' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'lines' === $f[1] ) {
			echo '<textarea class="large-text" rows="5" id="vc-' . esc_attr( $key ) . '" name="vegam_classes[' . esc_attr( $key ) . ']">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input class="' . ( 'number' === $f[1] ? 'small-text' : 'regular-text' ) . '" type="' . ( 'number' === $f[1] ? 'number' : 'text' ) . '" id="vc-' . esc_attr( $key ) . '" name="vegam_classes[' . esc_attr( $key ) . ']" value="' . esc_attr( $v ) . '">';
		}
		echo ( $f[3] ? '<p class="description">' . esc_html( $f[3] ) . '</p>' : '' ) . '</td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}

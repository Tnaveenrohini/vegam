<?php
/**
 * Settings > Vegam Tiffins.
 *
 * @package VegamTiffins
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Settings: key => label, type, default, help. */
function vegam_tiffins_settings() {
	$l = __( 'One per line.', 'vegam-tiffins' ) . ' ';
	return array(
		'whatsapp' => array( __( 'WhatsApp number', 'vegam-tiffins' ), 'phone', '', __( 'With country code, for example 919876543210. If empty, WhatsApp asks the visitor to pick a chat.', 'vegam-tiffins' ) ),
		'phone'    => array( __( 'Phone number to show', 'vegam-tiffins' ), 'text', '', '' ),
		'email'    => array( __( 'Email to show', 'vegam-tiffins' ), 'text', '', '' ),
		'address'  => array( __( 'Address', 'vegam-tiffins' ), 'text', '', '' ),
		'note'     => array( __( 'Notice at the top', 'vegam-tiffins' ), 'text', '', '' ),
		'slots'    => array( __( 'Opening times', 'vegam-tiffins' ), 'lines', "Morning tiffin | 06:00 | 11:30 | Hot this morning | idli, pesarattu-upma, poori-curry, filter-coffee\nLunch | 12:00 | 15:30 | Lunch is ready | andhra-meals, pulihora, curd-rice, bobbatlu\nEvening tiffin and snacks | 16:30 | 21:30 | Hot this evening | punugulu, mirchi-bajji, masala-dosa, ginger-tea", $l . __( 'Name | opens | closes | home page heading | dishes to show then (the last part of each dish address, with commas)', 'vegam-tiffins' ) ),
		'special'  => array( __( 'Special for each day', 'vegam-tiffins' ), 'lines', "Sunday | poori-curry\nMonday | ghee-pongal\nTuesday | pesarattu-upma\nWednesday | pulihora\nThursday | ghee-karam-idli\nFriday | bobbatlu\nSaturday | onion-uttapam", __( 'Seven lines, Sunday first. Day | dish address', 'vegam-tiffins' ) ),
		'extras'   => array( __( 'Extras a visitor can add', 'vegam-tiffins' ), 'lines', "Ghee | 10\nKaram podi | 5\nExtra chutney | 10", $l . __( 'Name | rupees. Choose which dishes show them under Dishes > Kinds.', 'vegam-tiffins' ) ),
		'ways'     => array( __( 'Ways to order', 'vegam-tiffins' ), 'text', 'parcel, delivery, table', __( 'Remove the ones you do not offer.', 'vegam-tiffins' ) ),
		'fee'      => array( __( 'Delivery charge (₹)', 'vegam-tiffins' ), 'number', '30', '' ),
		'from'     => array( __( 'Function discount starts at this many guests', 'vegam-tiffins' ), 'number', '100', '' ),
		'off'      => array( __( 'Function discount (%)', 'vegam-tiffins' ), 'number', '10', __( 'Type 0 for no discount.', 'vegam-tiffins' ) ),
	);
}

function vegam_tiffins_opt( $key ) {
	$o = get_option( 'vegam_tiffins', array() );
	if ( isset( $o[ $key ] ) ) {
		return (string) $o[ $key ];
	}
	$s = vegam_tiffins_settings();
	return $s[ $key ][2];
}

/** "a | b" lines to rows. */
function vegam_tiffins_lines( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$out[] = array_map( 'trim', explode( '|', $line ) );
		}
	}
	return $out;
}

/** Extras as key => name, price. */
function vegam_tiffins_extras() {
	$out = array();
	foreach ( vegam_tiffins_lines( vegam_tiffins_opt( 'extras' ) ) as $r ) {
		$out[ sanitize_title( $r[0] ) ] = array( $r[0], isset( $r[1] ) && is_numeric( $r[1] ) ? (float) $r[1] : 0.0 );
	}
	return $out;
}

/** "06:30" to minutes after midnight. */
function vegam_tiffins_minutes( $t ) {
	return preg_match( '/^(\d{1,2})[:.](\d{2})$/', trim( $t ), $m ) ? min( 1440, (int) $m[1] * 60 + (int) $m[2] ) : 0;
}

/** 360, 690 -> "6 to 11:30 AM" */
function vegam_tiffins_span( $a, $b ) {
	$f = function ( $m, $half ) {
		$h = intdiv( $m, 60 ) % 12;
		return ( $h ? $h : 12 ) . ( $m % 60 ? sprintf( ':%02d', $m % 60 ) : '' ) . ( $half ? ( $m % 1440 < 720 ? ' AM' : ' PM' ) : '' );
	};
	/* translators: 1: opening time, 2: closing time */
	return sprintf( __( '%1$s to %2$s', 'vegam-tiffins' ), $f( $a, ( $a < 720 ) !== ( $b < 720 || $b >= 1440 ) ), $f( $b, true ) );
}

/** Opening times: name, from, to, heading, dish addresses, text. */
function vegam_tiffins_slots() {
	$out = array();
	foreach ( vegam_tiffins_lines( vegam_tiffins_opt( 'slots' ) ) as $r ) {
		if ( count( $r ) >= 3 ) {
			$a     = vegam_tiffins_minutes( $r[1] );
			$b     = vegam_tiffins_minutes( $r[2] );
			$out[] = array(
				'name'   => $r[0],
				'from'   => $a,
				'to'     => $b,
				'title'  => ! empty( $r[3] ) ? $r[3] : $r[0],
				'dishes' => isset( $r[4] ) ? $r[4] : '',
				'text'   => vegam_tiffins_span( $a, $b ),
			);
		}
	}
	return $out;
}

/** Which slot is open now, or -1. The page script checks again, in case the page was cached. */
function vegam_tiffins_slot_now() {
	$now = (int) current_time( 'G' ) * 60 + (int) current_time( 'i' );
	foreach ( vegam_tiffins_slots() as $i => $s ) {
		if ( $now >= $s['from'] && $now < $s['to'] ) {
			return $i;
		}
	}
	return -1;
}

function vegam_tiffins_clean( $in ) {
	$out = array();
	$in  = (array) $in;
	foreach ( vegam_tiffins_settings() as $key => $f ) {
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
		register_setting( 'vegam_tiffins', 'vegam_tiffins', array( 'type' => 'object', 'sanitize_callback' => 'vegam_tiffins_clean' ) );
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( __( 'Vegam Tiffins', 'vegam-tiffins' ), __( 'Vegam Tiffins', 'vegam-tiffins' ), 'manage_options', 'vegam-tiffins', 'vegam_tiffins_settings_page' );
	}
);

function vegam_tiffins_settings_page() {
	echo '<div class="wrap"><h1>' . esc_html__( 'Vegam Tiffins', 'vegam-tiffins' ) . '</h1><form method="post" action="options.php">';
	settings_fields( 'vegam_tiffins' );
	echo '<table class="form-table" role="presentation">';
	foreach ( vegam_tiffins_settings() as $key => $f ) {
		$v = vegam_tiffins_opt( $key );
		echo '<tr><th scope="row"><label for="vf-' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'lines' === $f[1] ) {
			echo '<textarea class="large-text" rows="5" id="vf-' . esc_attr( $key ) . '" name="vegam_tiffins[' . esc_attr( $key ) . ']">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input class="' . ( 'number' === $f[1] ? 'small-text' : 'regular-text' ) . '" type="' . ( 'number' === $f[1] ? 'number' : 'text' ) . '" id="vf-' . esc_attr( $key ) . '" name="vegam_tiffins[' . esc_attr( $key ) . ']" value="' . esc_attr( $v ) . '">';
		}
		echo ( $f[3] ? '<p class="description">' . esc_html( $f[3] ) . '</p>' : '' ) . '</td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}

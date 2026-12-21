<?php
/**
 * Settings > Vegam Events.
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Settings: key => label, type, default, help. */
function vegam_events_settings() {
	$l = __( 'One per line.', 'vegam-events' ) . ' ';
	return array(
		'whatsapp' => array( __( 'WhatsApp number', 'vegam-events' ), 'phone', '', __( 'With country code, for example 919876543210. If empty, WhatsApp asks the visitor to pick a chat.', 'vegam-events' ) ),
		'phone'    => array( __( 'Phone number to show', 'vegam-events' ), 'text', '', '' ),
		'hours'    => array( __( 'When you answer', 'vegam-events' ), 'text', '', __( 'Example: 9 AM to 8 PM', 'vegam-events' ) ),
		'email'    => array( __( 'Email to show', 'vegam-events' ), 'text', '', '' ),
		'address'  => array( __( 'Address', 'vegam-events' ), 'text', '', '' ),
		'note'     => array( __( 'Notice at the top', 'vegam-events' ), 'text', '', '' ),
		'advance'  => array( __( 'Advance to block a date (%)', 'vegam-events' ), 'number', '25', '' ),
		'days'     => array( __( 'Earliest date, in days from today', 'vegam-events' ), 'number', '3', '' ),
		'cloth'    => array( __( 'Cloth colours', 'vegam-events' ), 'lines', "Turmeric | #f7a81b\nRani pink | #c0145c\nLeaf green | #17804a\nCream white | #fff3dc\nPeacock blue | #12659c", $l . __( 'Name | colour', 'vegam-events' ) ),
		'flowers'  => array( __( 'Flowers', 'vegam-events' ), 'lines', "Marigold | #ff8a00 | #ffc021 | 0\nJasmine | #fffdf2 | #d9ecc4 | 4000\nRose | #d31745 | #ff7d98 | 6000\nMixed | #ff8a00 | #e0246a | 3000", $l . __( 'Name | colour | centre colour | extra rupees on a ₹45,000 design. Smaller designs add a smaller share.', 'vegam-events' ) ),
		'sizes'    => array( __( 'Sizes', 'vegam-events' ), 'lines', "As shown | 1\nBigger hall | 1.35\nLarge ground | 1.7", $l . __( 'Name | price multiplied by', 'vegam-events' ) ),
		'extras'   => array( __( 'Extras', 'vegam-events' ), 'lines', "Extra pair of tall lamps | 2500\nExtra banana trees | 1200\nName board in Telugu | 1800 | board\nSeries lights outside | 3500", $l . __( 'Name | rupees. Add “| board” to the one that shows the name board in the drawing.', 'vegam-events' ) ),
		'parts'    => array( __( 'Parts a visitor can remove on the home page', 'vegam-events' ), 'lines', "Banana trees | 1200 | banana\nTall lamps | 2500 | lamps", $l . __( 'Name | rupees taken off | banana or lamps', 'vegam-events' ) ),
		'board'    => array( __( 'Words on the name board', 'vegam-events' ), 'text', 'శుభ వివాహం', '' ),
		'faq'      => array( __( 'Questions people ask', 'vegam-events' ), 'lines', "How early should I book? | Two weeks is comfortable. In wedding season, send your date as soon as the hall is fixed.\nAre the flowers fresh? | Yes, unless you ask for cloth flowers. Fresh flowers are bought on the same morning.\nDo you travel to other towns? | Yes. Travel is added after we know the place, and we tell you before you pay.", $l . __( 'Question | answer', 'vegam-events' ) ),
	);
}

function vegam_events_opt( $key ) {
	$o = get_option( 'vegam_events', array() );
	if ( isset( $o[ $key ] ) ) {
		return (string) $o[ $key ];
	}
	$s = vegam_events_settings();
	return $s[ $key ][2];
}

/** "a | b" lines to rows. */
function vegam_events_lines( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$out[] = array_map( 'trim', explode( '|', $line ) );
		}
	}
	return $out;
}

/** Choices as key => row, for cloth, flowers, sizes, extras and parts. */
function vegam_events_choices( $what ) {
	$out = array();
	foreach ( vegam_events_lines( vegam_events_opt( $what ) ) as $r ) {
		if ( in_array( $what, array( 'cloth', 'flowers' ), true ) ) {
			$r[1] = sanitize_hex_color( isset( $r[1] ) ? $r[1] : '' ) ? $r[1] : '#c0145c';
		} else {
			$r[1] = isset( $r[1] ) && is_numeric( $r[1] ) ? (float) $r[1] : ( 'sizes' === $what ? 1.0 : 0.0 );
		}
		if ( 'flowers' === $what ) {
			$r[2] = sanitize_hex_color( isset( $r[2] ) ? $r[2] : '' ) ? $r[2] : $r[1];
			$r[3] = isset( $r[3] ) && is_numeric( $r[3] ) ? (float) $r[3] : 0.0;
		} elseif ( in_array( $what, array( 'extras', 'parts' ), true ) ) {
			$r[2] = isset( $r[2] ) ? sanitize_key( $r[2] ) : '';
		}
		$out[ sanitize_title( $r[0] ) ] = $r;
	}
	if ( ! $out && in_array( $what, array( 'cloth', 'flowers', 'sizes' ), true ) ) {
		$first = array(
			'cloth'   => array( __( 'Rani pink', 'vegam-events' ), '#c0145c' ),
			'flowers' => array( __( 'Marigold', 'vegam-events' ), '#ff8a00', '#ffc021', 0.0 ),
			'sizes'   => array( __( 'As shown', 'vegam-events' ), 1.0 ),
		);
		$out   = array( 'first' => $first[ $what ] );
	}
	return $out;
}

function vegam_events_clean( $in ) {
	$out = array();
	$in  = (array) $in;
	foreach ( vegam_events_settings() as $key => $f ) {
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
		register_setting( 'vegam_events', 'vegam_events', array( 'type' => 'object', 'sanitize_callback' => 'vegam_events_clean' ) );
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( __( 'Vegam Events', 'vegam-events' ), __( 'Vegam Events', 'vegam-events' ), 'manage_options', 'vegam-events', 'vegam_events_settings_page' );
	}
);

function vegam_events_settings_page() {
	echo '<div class="wrap"><h1>' . esc_html__( 'Vegam Events', 'vegam-events' ) . '</h1><form method="post" action="options.php">';
	settings_fields( 'vegam_events' );
	echo '<table class="form-table" role="presentation">';
	foreach ( vegam_events_settings() as $key => $f ) {
		$v = vegam_events_opt( $key );
		echo '<tr><th scope="row"><label for="ve-' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'lines' === $f[1] ) {
			echo '<textarea class="large-text" rows="5" id="ve-' . esc_attr( $key ) . '" name="vegam_events[' . esc_attr( $key ) . ']">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input class="' . ( 'number' === $f[1] ? 'small-text' : 'regular-text' ) . '" type="' . ( 'number' === $f[1] ? 'number' : 'text' ) . '" id="ve-' . esc_attr( $key ) . '" name="vegam_events[' . esc_attr( $key ) . ']" value="' . esc_attr( $v ) . '">';
		}
		echo ( $f[3] ? '<p class="description">' . esc_html( $f[3] ) . '</p>' : '' ) . '</td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}

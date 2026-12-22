<?php
/**
 * Settings > Vegam Store.
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Settings: key => label, type, default, help. */
function vegam_store_settings() {
	$l = __( 'One per line.', 'vegam-store' ) . ' ';
	return array(
		'whatsapp'   => array( __( 'WhatsApp number', 'vegam-store' ), 'phone', '', __( 'With country code, for example 919876543210. If empty, WhatsApp asks the visitor to pick a chat.', 'vegam-store' ) ),
		'phone'      => array( __( 'Phone number to show', 'vegam-store' ), 'text', '', '' ),
		'email'      => array( __( 'Email to show', 'vegam-store' ), 'text', '', '' ),
		'note'       => array( __( 'Notice at the top', 'vegam-store' ), 'text', '', '' ),
		'one_name'   => array( __( 'Name of the single plan', 'vegam-store' ), 'text', __( 'One template', 'vegam-store' ), __( 'Its price is the price of the template. Other plans are products in the category “Plans”.', 'vegam-store' ) ),
		'one_text'   => array( __( 'Line under it', 'vegam-store' ), 'text', __( 'For one business.', 'vegam-store' ), '' ),
		'one_points' => array( __( 'What the single plan includes', 'vegam-store' ), 'lines', "Main Vegam theme and one template\nUpdates for one year\nSetup guide in Telugu and English\nWhatsApp help for 30 days", $l ),
		'steps'      => array( __( 'Setup steps', 'vegam-store' ), 'lines', "Upload the main theme | In WordPress, open Appearance, then Themes, then Add New. Choose the Vegam zip file.\nUpload your template | Do the same with the second zip and press Activate.\nPress “Add demo content” | Your site now looks like the demo. Your own posts and pages are not touched.\nAdd your number | Open Settings and the name of your template. Type your WhatsApp number, address and timings.\nPut in your own things | Change the samples one by one, or add new ones. Each is a short form with a photo. Then press “Remove sample items”.\nShare the link | Send it to one customer first and ask them to place an order.", $l . __( 'Name | text', 'vegam-store' ) ),
		'steps2'     => array( __( 'Setup steps in Telugu', 'vegam-store' ), 'lines', "మెయిన్ థీమ్ అప్‌లోడ్ చేయండి | WordPress లో Appearance, Themes, Add New తెరవండి. Vegam zip ఫైల్ ఎంచుకోండి.\nమీ టెంప్లేట్ అప్‌లోడ్ చేయండి | రెండో zip తో కూడా అదే చేసి, Activate నొక్కండి.\n“Add demo content” నొక్కండి | మీ సైట్ డెమో లాగా మారుతుంది. మీ పాత పోస్టులు, పేజీలు అలాగే ఉంటాయి.\nమీ నంబర్ పెట్టండి | Settings లో మీ టెంప్లేట్ పేరు తెరవండి. WhatsApp నంబర్, అడ్రస్, టైమింగ్స్ రాయండి.\nమీ సొంత వివరాలు పెట్టండి | శాంపిల్స్ ఒక్కొక్కటి మార్చండి, లేదా కొత్తవి చేర్చండి. అన్నీ అయ్యాక “Remove sample items” నొక్కండి.\nలింక్ పంపండి | ముందు ఒక కస్టమర్‌కు పంపి, ఆర్డర్ పెట్టి చూడమనండి.", $l . __( 'Name | text. Leave empty to hide.', 'vegam-store' ) ),
		'faq'        => array( __( 'Questions and answers', 'vegam-store' ), 'lines', "Do I need a computer? | No. Everything can be done in the browser on your phone: installing, changing prices, adding photos and replying to customers.\nWhat do I need before I buy? | A WordPress site on any hosting, version 6.5 or newer. A domain name helps, but you can add it later.\nCan I pay once and keep it? | Yes. The template keeps working after a year. Only updates and help stop, and you can renew them.\nWill my site take online payments? | Orders and bookings come to you as WhatsApp messages. The templates do not collect money.\nCan I use Telugu everywhere? | Yes. Telugu and English fonts are inside every template, so both look right on any phone.\nCan I change the colours? | Yes, in Appearance, then Editor, then Styles. No code.", $l . __( 'Question | answer', 'vegam-store' ) ),
		'payfaq'     => array( __( 'Questions about paying', 'vegam-store' ), 'lines', "What happens after one year? | Your site keeps working as it is. To get new updates and help again, you can renew at half the price.\nCan I move from one template to all six? | Yes. Pay only the difference within 60 days.\nDo I get a bill? | Yes. The order email shows what you paid, with the download links.", $l . __( 'Question | answer', 'vegam-store' ) ),
	);
}

function vegam_store_opt( $key ) {
	$o = get_option( 'vegam_store', array() );
	if ( isset( $o[ $key ] ) ) {
		return (string) $o[ $key ];
	}
	$s = vegam_store_settings();
	return $s[ $key ][2];
}

/** "a | b" lines to rows. */
function vegam_store_lines( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$out[] = array_map( 'trim', explode( '|', $line ) );
		}
	}
	return $out;
}

function vegam_store_clean( $in ) {
	$out = array();
	$in  = (array) $in;
	foreach ( vegam_store_settings() as $key => $f ) {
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
		register_setting( 'vegam_store', 'vegam_store', array( 'type' => 'object', 'sanitize_callback' => 'vegam_store_clean' ) );
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page( __( 'Vegam Store', 'vegam-store' ), __( 'Vegam Store', 'vegam-store' ), 'manage_options', 'vegam-store', 'vegam_store_settings_page' );
	}
);

function vegam_store_settings_page() {
	echo '<div class="wrap"><h1>' . esc_html__( 'Vegam Store', 'vegam-store' ) . '</h1><form method="post" action="options.php">';
	settings_fields( 'vegam_store' );
	echo '<table class="form-table" role="presentation">';
	foreach ( vegam_store_settings() as $key => $f ) {
		$v = vegam_store_opt( $key );
		echo '<tr><th scope="row"><label for="vo-' . esc_attr( $key ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		if ( 'lines' === $f[1] ) {
			echo '<textarea class="large-text" rows="5" id="vo-' . esc_attr( $key ) . '" name="vegam_store[' . esc_attr( $key ) . ']">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input class="' . ( 'number' === $f[1] ? 'small-text' : 'regular-text' ) . '" type="' . ( 'number' === $f[1] ? 'number' : 'text' ) . '" id="vo-' . esc_attr( $key ) . '" name="vegam_store[' . esc_attr( $key ) . ']" value="' . esc_attr( $v ) . '">';
		}
		echo ( $f[3] ? '<p class="description">' . esc_html( $f[3] ) . '</p>' : '' ) . '</td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}

<?php
/**
 * Contact form. Emails the site owner.
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vegam_events_contact_form() {
	$state = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks a message.
	$notes = array(
		'yes'   => __( 'Thank you. Your message has been sent.', 'vegam-events' ),
		'no'    => __( 'Your message could not be sent because email is not working on this site. Please call or use WhatsApp.', 'vegam-events' ),
		'check' => __( 'Please fill in your name, phone and a message.', 'vegam-events' ),
	);
	return '<form class="f" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">'
		. ( isset( $notes[ $state ] ) ? '<p class="msg wd" role="status">' . esc_html( $notes[ $state ] ) . '</p>' : '' )
		. '<input type="hidden" name="action" value="vegam_events_contact">' . wp_nonce_field( 'vegam_events_contact', 've_nonce', true, false )
		. '<p class="trap" aria-hidden="true"><label>Website<input name="ve_url" type="text" tabindex="-1" autocomplete="off"></label></p>'
		. '<label>' . esc_html__( 'Name', 'vegam-events' ) . '<input name="ve_name" type="text" required autocomplete="name"></label>'
		. '<label>' . esc_html__( 'Phone', 'vegam-events' ) . '<input name="ve_phone" type="tel" required autocomplete="tel"></label>'
		. '<label class="wd">' . esc_html__( 'Message', 'vegam-events' ) . '<textarea name="ve_msg" required></textarea></label>'
		. '<div class="wd"><button class="btn" type="submit">' . esc_html__( 'Send message', 'vegam-events' ) . '</button></div></form>';
}

function vegam_events_contact_send() {
	$back  = wp_get_referer() ? remove_query_arg( 'sent', wp_get_referer() ) : home_url( '/' );
	$ok    = isset( $_POST['ve_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['ve_nonce'] ), 'vegam_events_contact' );
	$name  = isset( $_POST['ve_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ve_name'] ) ) : '';
	$phone = isset( $_POST['ve_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['ve_phone'] ) ) : '';
	$msg   = isset( $_POST['ve_msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ve_msg'] ) ) : '';
	if ( ! $ok || ! empty( $_POST['ve_url'] ) || ! $name || ! $phone || ! $msg ) {
		$state = 'check';
	} else {
		/* translators: 1: site name, 2: sender name */
		$subject = sprintf( __( '[%1$s] Message from %2$s', 'vegam-events' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name );
		$state   = wp_mail( get_option( 'admin_email' ), $subject, $msg . "\n\n" . $name . "\n" . $phone ) ? 'yes' : 'no';
	}
	wp_safe_redirect( add_query_arg( 'sent', $state, $back ) );
	exit;
}
add_action( 'admin_post_vegam_events_contact', 'vegam_events_contact_send' );
add_action( 'admin_post_nopriv_vegam_events_contact', 'vegam_events_contact_send' );

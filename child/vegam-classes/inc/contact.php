<?php
/**
 * Contact form. Emails the site owner.
 *
 * @package VegamClasses
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vegam_classes_contact_form() {
	$state = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks a message.
	$notes = array(
		'yes'   => __( 'Thank you. Your message has been sent.', 'vegam-classes' ),
		'no'    => __( 'Your message could not be sent because email is not working on this site. Please call or use WhatsApp.', 'vegam-classes' ),
		'check' => __( 'Please fill in your name, phone and a message.', 'vegam-classes' ),
	);
	return '<form class="f" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">'
		. ( isset( $notes[ $state ] ) ? '<p class="msg wd" role="status">' . esc_html( $notes[ $state ] ) . '</p>' : '' )
		. '<input type="hidden" name="action" value="vegam_classes_contact">' . wp_nonce_field( 'vegam_classes_contact', 'vc_nonce', true, false )
		. '<p class="trap" aria-hidden="true"><label>Website<input name="vc_url" type="text" tabindex="-1" autocomplete="off"></label></p>'
		. '<label class="x">' . esc_html__( 'Name', 'vegam-classes' ) . '<input name="vc_name" type="text" required autocomplete="name"></label>'
		. '<label class="x">' . esc_html__( 'Phone', 'vegam-classes' ) . '<input name="vc_phone" type="tel" required autocomplete="tel"></label>'
		. '<label class="x wd">' . esc_html__( 'Message', 'vegam-classes' ) . '<textarea name="vc_msg" required></textarea></label>'
		. '<div class="wd"><button class="btn" type="submit">' . esc_html__( 'Send message', 'vegam-classes' ) . '</button></div></form>';
}

function vegam_classes_contact_send() {
	$back  = wp_get_referer() ? remove_query_arg( 'sent', wp_get_referer() ) : home_url( '/' );
	$ok    = isset( $_POST['vc_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['vc_nonce'] ), 'vegam_classes_contact' );
	$name  = isset( $_POST['vc_name'] ) ? sanitize_text_field( wp_unslash( $_POST['vc_name'] ) ) : '';
	$phone = isset( $_POST['vc_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['vc_phone'] ) ) : '';
	$msg   = isset( $_POST['vc_msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vc_msg'] ) ) : '';
	if ( ! $ok || ! empty( $_POST['vc_url'] ) || ! $name || ! $phone || ! $msg ) {
		$state = 'check';
	} else {
		/* translators: 1: site name, 2: sender name */
		$subject = sprintf( __( '[%1$s] Message from %2$s', 'vegam-classes' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name );
		$state   = wp_mail( get_option( 'admin_email' ), $subject, $msg . "\n\n" . $name . "\n" . $phone ) ? 'yes' : 'no';
	}
	wp_safe_redirect( add_query_arg( 'sent', $state, $back ) );
	exit;
}
add_action( 'admin_post_vegam_classes_contact', 'vegam_classes_contact_send' );
add_action( 'admin_post_nopriv_vegam_classes_contact', 'vegam_classes_contact_send' );

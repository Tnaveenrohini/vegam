<?php
/**
 * [vegam_sports_contact]: a small contact form that emails the site owner.
 *
 * @package VegamSports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode(
	'vegam_sports_contact',
	function () {
		$state = isset( $_GET['sent'] ) ? sanitize_key( $_GET['sent'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks a message.
		$notes = array(
			'yes'   => __( 'Thank you. Your message has been sent.', 'vegam-sports' ),
			'no'    => __( 'Your message could not be sent because email is not working on this site. Please try again later.', 'vegam-sports' ),
			'check' => __( 'Please fill in your name, a correct email and a message.', 'vegam-sports' ),
		);
		ob_start();
		?>
		<form class="f" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php if ( isset( $notes[ $state ] ) ) : ?>
				<p class="note" role="status"><?php echo esc_html( $notes[ $state ] ); ?></p>
			<?php endif; ?>
			<input type="hidden" name="action" value="vegam_sports_contact">
			<?php wp_nonce_field( 'vegam_sports_contact', 'vs_nonce' ); ?>
			<p class="trap" aria-hidden="true"><label>Website<input name="vs_url" tabindex="-1" autocomplete="off"></label></p>
			<label><?php esc_html_e( 'Name', 'vegam-sports' ); ?><input name="vs_name" type="text" required autocomplete="name"></label>
			<label><?php esc_html_e( 'Email', 'vegam-sports' ); ?><input name="vs_mail" type="email" required autocomplete="email"></label>
			<label><?php esc_html_e( 'Message', 'vegam-sports' ); ?><textarea name="vs_msg" required></textarea></label>
			<button class="btn" type="submit"><?php esc_html_e( 'Send message', 'vegam-sports' ); ?></button>
		</form>
		<?php
		return ob_get_clean();
	}
);

function vegam_sports_contact_send() {
	$back = wp_get_referer() ? remove_query_arg( 'sent', wp_get_referer() ) : home_url( '/' );
	$ok   = isset( $_POST['vs_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['vs_nonce'] ), 'vegam_sports_contact' );
	$name = isset( $_POST['vs_name'] ) ? sanitize_text_field( wp_unslash( $_POST['vs_name'] ) ) : '';
	$mail = isset( $_POST['vs_mail'] ) ? sanitize_email( wp_unslash( $_POST['vs_mail'] ) ) : '';
	$msg  = isset( $_POST['vs_msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['vs_msg'] ) ) : '';
	if ( ! $ok || ! empty( $_POST['vs_url'] ) || ! $name || ! is_email( $mail ) || ! $msg ) {
		$state = 'check';
	} else {
		/* translators: 1: site name, 2: sender name */
		$subject = sprintf( __( '[%1$s] Message from %2$s', 'vegam-sports' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $name );
		$state   = wp_mail( get_option( 'admin_email' ), $subject, $msg . "\n\n" . $name . ' <' . $mail . '>', array( 'Reply-To: ' . $mail ) ) ? 'yes' : 'no';
	}
	wp_safe_redirect( add_query_arg( 'sent', $state, $back ) );
	exit;
}
add_action( 'admin_post_vegam_sports_contact', 'vegam_sports_contact_send' );
add_action( 'admin_post_nopriv_vegam_sports_contact', 'vegam_sports_contact_send' );

<?php
/**
 * Plugin Name: Vegam Pro
 * Plugin URI:  https://github.com/Tnaveenrohini/vegam
 * Description: Pro add-ons for the Vegam theme: WhatsApp button, phone contact bar, UPI QR block, Open now badge, offer bar and one-click site import.
 * Version:     0.2.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author:      Naveen Reddy
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: vegam-pro
 *
 * @package VegamPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VEGAM_PRO_VERSION', '0.2.0' );
define( 'VEGAM_PRO_DIR', plugin_dir_path( __FILE__ ) );
define( 'VEGAM_PRO_URL', plugin_dir_url( __FILE__ ) );
define( 'VEGAM_PRO_OPTION', 'vegam_pro_settings' );

/**
 * Settings with defaults.
 *
 * @return array
 */
function vegam_pro_settings() {
	return wp_parse_args(
		get_option( VEGAM_PRO_OPTION, array() ),
		array(
			'phone'      => '',
			'whatsapp'   => '',
			'message'    => __( 'Hi, I found you on your website.', 'vegam-pro' ),
			'address'    => '',
			'float_on'   => 1,
			'float_side' => 'right',
			'bar_on'     => 1,
			'upi_id'     => '',
			'upi_name'   => '',
			'hours'      => vegam_pro_default_hours(),
			'offer_on'   => 0,
			'offer_text' => '',
			'offer_link' => '',
			'offer_end'  => '',
		)
	);
}

/**
 * Default opening hours: 9 AM to 9 PM every day.
 *
 * @return array Keyed 0 (Sunday) to 6 (Saturday).
 */
function vegam_pro_default_hours() {
	$hours = array();
	for ( $d = 0; $d < 7; $d++ ) {
		$hours[ $d ] = array(
			'open'   => '09:00',
			'close'  => '21:00',
			'closed' => 0,
		);
	}
	return $hours;
}

/**
 * Check an HH:MM time.
 *
 * @param string $t Time.
 * @param string $fallback Fallback.
 * @return string
 */
function vegam_pro_clean_time( $t, $fallback ) {
	return preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', (string) $t ) ? $t : $fallback;
}

/**
 * Keep digits and a leading plus only.
 *
 * @param string $number Raw number.
 * @return string
 */
function vegam_pro_clean_number( $number ) {
	$number = trim( (string) $number );
	$plus   = ( 0 === strpos( $number, '+' ) ) ? '+' : '';
	return $plus . preg_replace( '/\D+/', '', $number );
}

/**
 * Link builders.
 */
function vegam_pro_tel_url() {
	$s = vegam_pro_settings();
	return $s['phone'] ? 'tel:' . vegam_pro_clean_number( $s['phone'] ) : '';
}
function vegam_pro_whatsapp_url() {
	$s      = vegam_pro_settings();
	$number = ltrim( vegam_pro_clean_number( $s['whatsapp'] ? $s['whatsapp'] : $s['phone'] ), '+' );
	if ( ! $number ) {
		return '';
	}
	$url = 'https://wa.me/' . $number;
	if ( $s['message'] ) {
		$url .= '?text=' . rawurlencode( $s['message'] );
	}
	return $url;
}
function vegam_pro_maps_url() {
	$s = vegam_pro_settings();
	return $s['address'] ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $s['address'] ) : '';
}

/* ---------- Settings page ---------- */

add_action(
	'admin_menu',
	function () {
		add_menu_page( __( 'Vegam Pro', 'vegam-pro' ), __( 'Vegam Pro', 'vegam-pro' ), 'manage_options', 'vegam-pro', 'vegam_pro_settings_page', 'dashicons-superhero', 59 );
		add_submenu_page( 'vegam-pro', __( 'Settings', 'vegam-pro' ), __( 'Settings', 'vegam-pro' ), 'manage_options', 'vegam-pro', 'vegam_pro_settings_page' );
		add_submenu_page( 'vegam-pro', __( 'Site Library', 'vegam-pro' ), __( 'Site Library', 'vegam-pro' ), 'manage_options', 'vegam-pro-sites', 'vegam_pro_sites_page' );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'vegam_pro',
			VEGAM_PRO_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'vegam_pro_sanitize',
			)
		);
	}
);

/**
 * Sanitize settings before saving.
 *
 * @param array $in Raw input.
 * @return array
 */
function vegam_pro_sanitize( $in ) {
	$in    = is_array( $in ) ? $in : array();
	$hours = vegam_pro_default_hours();
	if ( isset( $in['hours'] ) && is_array( $in['hours'] ) ) {
		foreach ( $hours as $d => $h ) {
			$row         = isset( $in['hours'][ $d ] ) && is_array( $in['hours'][ $d ] ) ? $in['hours'][ $d ] : array();
			$hours[ $d ] = array(
				'open'   => vegam_pro_clean_time( isset( $row['open'] ) ? $row['open'] : '', $h['open'] ),
				'close'  => vegam_pro_clean_time( isset( $row['close'] ) ? $row['close'] : '', $h['close'] ),
				'closed' => empty( $row['closed'] ) ? 0 : 1,
			);
		}
	}
	return array(
		'phone'      => vegam_pro_clean_number( isset( $in['phone'] ) ? $in['phone'] : '' ),
		'whatsapp'   => vegam_pro_clean_number( isset( $in['whatsapp'] ) ? $in['whatsapp'] : '' ),
		'message'    => sanitize_text_field( isset( $in['message'] ) ? $in['message'] : '' ),
		'address'    => sanitize_text_field( isset( $in['address'] ) ? $in['address'] : '' ),
		'float_on'   => empty( $in['float_on'] ) ? 0 : 1,
		'float_side' => ( isset( $in['float_side'] ) && 'left' === $in['float_side'] ) ? 'left' : 'right',
		'bar_on'     => empty( $in['bar_on'] ) ? 0 : 1,
		'upi_id'     => preg_replace( '/[^a-zA-Z0-9.\-_@]/', '', isset( $in['upi_id'] ) ? $in['upi_id'] : '' ),
		'upi_name'   => sanitize_text_field( isset( $in['upi_name'] ) ? $in['upi_name'] : '' ),
		'hours'      => $hours,
		'offer_on'   => empty( $in['offer_on'] ) ? 0 : 1,
		'offer_text' => sanitize_text_field( isset( $in['offer_text'] ) ? $in['offer_text'] : '' ),
		'offer_link' => esc_url_raw( isset( $in['offer_link'] ) ? $in['offer_link'] : '' ),
		'offer_end'  => ( isset( $in['offer_end'] ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $in['offer_end'] ) ) ? $in['offer_end'] : '',
	);
}

/**
 * Settings screen.
 */
function vegam_pro_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s    = vegam_pro_settings();
	$name = VEGAM_PRO_OPTION;
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Vegam Pro', 'vegam-pro' ); ?></h1>
		<p><?php esc_html_e( 'Fill this once. Every Call, WhatsApp and UPI button on the site uses it.', 'vegam-pro' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'vegam_pro' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="vp-phone"><?php esc_html_e( 'Phone number', 'vegam-pro' ); ?></label></th>
					<td><input id="vp-phone" type="tel" class="regular-text" name="<?php echo esc_attr( $name ); ?>[phone]" value="<?php echo esc_attr( $s['phone'] ); ?>" placeholder="+91 98xxxxxxxx">
					<p class="description"><?php esc_html_e( 'With country code, for example +91.', 'vegam-pro' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="vp-wa"><?php esc_html_e( 'WhatsApp number', 'vegam-pro' ); ?></label></th>
					<td><input id="vp-wa" type="tel" class="regular-text" name="<?php echo esc_attr( $name ); ?>[whatsapp]" value="<?php echo esc_attr( $s['whatsapp'] ); ?>">
					<p class="description"><?php esc_html_e( 'Leave empty to use the phone number.', 'vegam-pro' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="vp-msg"><?php esc_html_e( 'WhatsApp first message', 'vegam-pro' ); ?></label></th>
					<td><input id="vp-msg" type="text" class="large-text" name="<?php echo esc_attr( $name ); ?>[message]" value="<?php echo esc_attr( $s['message'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><label for="vp-addr"><?php esc_html_e( 'Shop address', 'vegam-pro' ); ?></label></th>
					<td><input id="vp-addr" type="text" class="large-text" name="<?php echo esc_attr( $name ); ?>[address]" value="<?php echo esc_attr( $s['address'] ); ?>">
					<p class="description"><?php esc_html_e( 'Used for the Directions button.', 'vegam-pro' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Floating WhatsApp button', 'vegam-pro' ); ?></th>
					<td>
						<label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[float_on]" value="1" <?php checked( $s['float_on'] ); ?>> <?php esc_html_e( 'Show', 'vegam-pro' ); ?></label>
						&nbsp;
						<select name="<?php echo esc_attr( $name ); ?>[float_side]" aria-label="<?php esc_attr_e( 'Side', 'vegam-pro' ); ?>">
							<option value="right" <?php selected( $s['float_side'], 'right' ); ?>><?php esc_html_e( 'Right', 'vegam-pro' ); ?></option>
							<option value="left" <?php selected( $s['float_side'], 'left' ); ?>><?php esc_html_e( 'Left', 'vegam-pro' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Phone bottom bar', 'vegam-pro' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[bar_on]" value="1" <?php checked( $s['bar_on'] ); ?>> <?php esc_html_e( 'Show Call, WhatsApp and Directions on phones', 'vegam-pro' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><label for="vp-upi"><?php esc_html_e( 'UPI ID', 'vegam-pro' ); ?></label></th>
					<td><input id="vp-upi" type="text" class="regular-text" name="<?php echo esc_attr( $name ); ?>[upi_id]" value="<?php echo esc_attr( $s['upi_id'] ); ?>" placeholder="shopname@okaxis">
					<p class="description"><?php esc_html_e( 'Used by the UPI Pay block.', 'vegam-pro' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="vp-upi-name"><?php esc_html_e( 'Name shown in UPI apps', 'vegam-pro' ); ?></label></th>
					<td><input id="vp-upi-name" type="text" class="regular-text" name="<?php echo esc_attr( $name ); ?>[upi_name]" value="<?php echo esc_attr( $s['upi_name'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Opening hours', 'vegam-pro' ); ?></th>
					<td>
						<p class="description"><?php esc_html_e( 'Used by the Open now badge. If you close after midnight, set the closing time earlier than the opening time.', 'vegam-pro' ); ?></p>
						<table>
						<?php
						global $wp_locale;
						for ( $d = 0; $d < 7; $d++ ) :
							$h = $s['hours'][ $d ];
							?>
							<tr>
								<td><?php echo esc_html( $wp_locale->get_weekday( $d ) ); ?></td>
								<td><input type="time" name="<?php echo esc_attr( $name ); ?>[hours][<?php echo (int) $d; ?>][open]" value="<?php echo esc_attr( $h['open'] ); ?>" aria-label="<?php esc_attr_e( 'Opens', 'vegam-pro' ); ?>"></td>
								<td><input type="time" name="<?php echo esc_attr( $name ); ?>[hours][<?php echo (int) $d; ?>][close]" value="<?php echo esc_attr( $h['close'] ); ?>" aria-label="<?php esc_attr_e( 'Closes', 'vegam-pro' ); ?>"></td>
								<td><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[hours][<?php echo (int) $d; ?>][closed]" value="1" <?php checked( $h['closed'] ); ?>> <?php esc_html_e( 'Closed all day', 'vegam-pro' ); ?></label></td>
							</tr>
						<?php endfor; ?>
						</table>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Offer bar', 'vegam-pro' ); ?></th>
					<td>
						<p><label><input type="checkbox" name="<?php echo esc_attr( $name ); ?>[offer_on]" value="1" <?php checked( $s['offer_on'] ); ?>> <?php esc_html_e( 'Show a message across the top of the site', 'vegam-pro' ); ?></label></p>
						<p><input type="text" class="large-text" name="<?php echo esc_attr( $name ); ?>[offer_text]" value="<?php echo esc_attr( $s['offer_text'] ); ?>" placeholder="<?php esc_attr_e( 'Diwali offer: 10% off on all orders', 'vegam-pro' ); ?>" aria-label="<?php esc_attr_e( 'Offer message', 'vegam-pro' ); ?>"></p>
						<p><input type="url" class="regular-text" name="<?php echo esc_attr( $name ); ?>[offer_link]" value="<?php echo esc_attr( $s['offer_link'] ); ?>" placeholder="https://" aria-label="<?php esc_attr_e( 'Offer link', 'vegam-pro' ); ?>"></p>
						<p><label><?php esc_html_e( 'Last day', 'vegam-pro' ); ?> <input type="date" name="<?php echo esc_attr( $name ); ?>[offer_end]" value="<?php echo esc_attr( $s['offer_end'] ); ?>"></label></p>
						<p class="description"><?php esc_html_e( 'With a last day, the bar shows a countdown and hides itself when the offer ends.', 'vegam-pro' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=vegam-pro' ) ) . '">' . esc_html__( 'Settings', 'vegam-pro' ) . '</a>' );
		return $links;
	}
);

/* ---------- Make pattern buttons work ---------- */

/**
 * Vegam patterns use #call and #whatsapp as button links. Swap them for real links.
 *
 * @param string $content Block HTML.
 * @return string
 */
function vegam_pro_fill_button_links( $content ) {
	if ( false === strpos( $content, '#call' ) && false === strpos( $content, '#whatsapp' ) ) {
		return $content;
	}
	$tel = vegam_pro_tel_url();
	$wa  = vegam_pro_whatsapp_url();
	if ( $tel ) {
		$content = str_replace( 'href="#call"', 'href="' . esc_url( $tel, array( 'tel' ) ) . '"', $content );
	}
	if ( $wa ) {
		$content = str_replace( 'href="#whatsapp"', 'href="' . esc_url( $wa ) . '" target="_blank" rel="noopener"', $content );
	}
	return $content;
}
add_filter( 'render_block_core/button', 'vegam_pro_fill_button_links' );

/* ---------- Front end ---------- */

/**
 * WhatsApp icon (inline SVG, no image request).
 */
function vegam_pro_icon( $name ) {
	$icons = array(
		'whatsapp' => '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.3a.5.5 0 0 0 0-.4l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.2 2.2 2.2 0 0 0 .1-1.3c0-.1-.2-.2-.5-.3Z"/></svg>',
		'call'     => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.6 3.6a1 1 0 0 1-.25 1l-2.25 2.2Z"/></svg>',
		'map'      => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Print the floating button and the phone bar.
 */
function vegam_pro_render_front() {
	static $done = false;
	if ( $done || is_admin() ) {
		return;
	}
	$done = true;
	$s    = vegam_pro_settings();
	$tel  = vegam_pro_tel_url();
	$wa   = vegam_pro_whatsapp_url();
	$map  = vegam_pro_maps_url();
	$bar  = $s['bar_on'] && ( $tel || $wa || $map );

	if ( $s['float_on'] && $wa ) {
		printf(
			'<a class="vp-float vp-float--%1$s%2$s" href="%3$s" target="_blank" rel="noopener" aria-label="%4$s">%5$s</a>',
			esc_attr( $s['float_side'] ),
			$bar ? ' vp-float--with-bar' : '',
			esc_url( $wa ),
			esc_attr__( 'Chat on WhatsApp', 'vegam-pro' ),
			vegam_pro_icon( 'whatsapp' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup.
		);
	}

	if ( $bar ) {
		echo '<nav class="vp-bar" aria-label="' . esc_attr__( 'Quick contact', 'vegam-pro' ) . '">';
		if ( $tel ) {
			echo '<a href="' . esc_url( $tel, array( 'tel' ) ) . '">' . vegam_pro_icon( 'call' ) . '<span>' . esc_html__( 'Call', 'vegam-pro' ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( $wa ) {
			echo '<a class="vp-bar__wa" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener">' . vegam_pro_icon( 'whatsapp' ) . '<span>' . esc_html__( 'WhatsApp', 'vegam-pro' ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( $map ) {
			echo '<a href="' . esc_url( $map ) . '" target="_blank" rel="noopener">' . vegam_pro_icon( 'map' ) . '<span>' . esc_html__( 'Directions', 'vegam-pro' ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</nav>';
	}
}
/* Use the Vegam hook when the theme is active, otherwise plain wp_footer. */
add_action( 'vegam_after_footer', 'vegam_pro_render_front' );
add_action( 'wp_footer', 'vegam_pro_render_front', 20 );

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'vegam-pro', plugins_url( 'assets/vegam-pro.css', __FILE__ ), array(), VEGAM_PRO_VERSION );
	}
);

require_once VEGAM_PRO_DIR . 'inc/blocks.php';
require_once VEGAM_PRO_DIR . 'inc/offer-bar.php';
require_once VEGAM_PRO_DIR . 'inc/site-library.php';

add_action(
	'init',
	function () {
		load_plugin_textdomain( 'vegam-pro', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}
);

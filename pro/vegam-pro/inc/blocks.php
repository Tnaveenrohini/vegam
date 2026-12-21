<?php
/**
 * Vegam Pro blocks: UPI Pay and Open now badge.
 *
 * @package VegamPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		wp_register_style( 'vegam-pro', VEGAM_PRO_URL . 'assets/vegam-pro.css', array(), VEGAM_PRO_VERSION );
		wp_register_script( 'vegam-pro-qrcode', VEGAM_PRO_URL . 'assets/qrcode.min.js', array(), '2.0.4', array( 'in_footer' => true ) );
		wp_register_script( 'vegam-pro-upi', VEGAM_PRO_URL . 'assets/upi.js', array( 'vegam-pro-qrcode' ), VEGAM_PRO_VERSION, array( 'in_footer' => true ) );
		wp_register_script( 'vegam-pro-open-status', VEGAM_PRO_URL . 'assets/open-status.js', array(), VEGAM_PRO_VERSION, array( 'in_footer' => true ) );
		wp_register_script(
			'vegam-pro-blocks-editor',
			VEGAM_PRO_URL . 'assets/blocks-editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render' ),
			VEGAM_PRO_VERSION,
			true
		);
		wp_set_script_translations( 'vegam-pro-blocks-editor', 'vegam-pro', VEGAM_PRO_DIR . 'languages' );

		register_block_type( VEGAM_PRO_DIR . 'blocks/upi-pay', array( 'render_callback' => 'vegam_pro_render_upi' ) );
		register_block_type( VEGAM_PRO_DIR . 'blocks/open-status', array( 'render_callback' => 'vegam_pro_render_open_status' ) );
	}
);

/**
 * Build a upi://pay link.
 *
 * @param string $amount Optional amount.
 * @param string $note   Optional note.
 * @return string
 */
function vegam_pro_upi_uri( $amount = '', $note = '' ) {
	$s = vegam_pro_settings();
	if ( ! $s['upi_id'] ) {
		return '';
	}
	$name  = $s['upi_name'] ? $s['upi_name'] : get_bloginfo( 'name' );
	$query = 'pa=' . $s['upi_id'] . '&pn=' . rawurlencode( $name ) . '&cu=INR';
	$amount = preg_replace( '/[^0-9.]/', '', (string) $amount );
	if ( '' !== $amount && (float) $amount > 0 ) {
		$query .= '&am=' . number_format( (float) $amount, 2, '.', '' );
	}
	if ( $note ) {
		$query .= '&tn=' . rawurlencode( $note );
	}
	return 'upi://pay?' . $query;
}

/**
 * Render the UPI Pay block.
 *
 * @param array $attr Block attributes.
 * @return string
 */
function vegam_pro_render_upi( $attr ) {
	$s   = vegam_pro_settings();
	$uri = vegam_pro_upi_uri( isset( $attr['amount'] ) ? $attr['amount'] : '', isset( $attr['note'] ) ? $attr['note'] : '' );
	if ( ! $uri ) {
		if ( current_user_can( 'manage_options' ) ) {
			return '<p class="vp-upi vp-upi--empty">' . esc_html__( 'Add your UPI ID in Vegam Pro settings to show the QR code.', 'vegam-pro' ) . '</p>';
		}
		return '';
	}
	$heading = isset( $attr['heading'] ) ? $attr['heading'] : '';
	$wrapper = get_block_wrapper_attributes( array( 'class' => 'vp-upi' ) );
	ob_start();
	?>
	<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes it. ?>>
		<?php if ( $heading ) : ?>
			<p class="vp-upi__heading"><?php echo esc_html( $heading ); ?></p>
		<?php endif; ?>
		<div class="vp-upi__qr" data-upi="<?php echo esc_attr( $uri ); ?>" role="img" aria-label="<?php esc_attr_e( 'UPI QR code', 'vegam-pro' ); ?>"></div>
		<?php if ( ! empty( $attr['amount'] ) ) : ?>
			<p class="vp-upi__amount">₹<?php echo esc_html( $attr['amount'] ); ?></p>
		<?php endif; ?>
		<p class="vp-upi__id">
			<span><?php echo esc_html( $s['upi_id'] ); ?></span>
			<button type="button" class="vp-upi__copy" data-copy="<?php echo esc_attr( $s['upi_id'] ); ?>" data-done="<?php esc_attr_e( 'Copied', 'vegam-pro' ); ?>"><?php esc_html_e( 'Copy', 'vegam-pro' ); ?></button>
		</p>
		<a class="vp-upi__pay wp-element-button" href="<?php echo esc_url( $uri, array( 'upi' ) ); ?>"><?php esc_html_e( 'Pay with UPI app', 'vegam-pro' ); ?></a>
		<p class="vp-upi__hint"><?php esc_html_e( 'Scan with GPay, PhonePe, Paytm or any UPI app.', 'vegam-pro' ); ?></p>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Work out open or closed right now, in the site's time zone.
 *
 * @param array $hours Hours by weekday (0 = Sunday).
 * @param int   $now   Unix time.
 * @return array open (bool) and label (string).
 */
function vegam_pro_open_status( $hours, $now = null ) {
	$tz   = wp_timezone();
	$now  = $now ? $now : time();
	$date = ( new DateTimeImmutable( '@' . $now ) )->setTimezone( $tz );
	$min  = (int) $date->format( 'G' ) * 60 + (int) $date->format( 'i' );
	$day  = (int) $date->format( 'w' );
	$m    = function ( $t ) {
		list( $h, $i ) = array_map( 'intval', explode( ':', $t ) );
		return $h * 60 + $i;
	};
	$fmt  = function ( $t ) {
		return date_i18n( get_option( 'time_format' ), strtotime( '2000-01-01 ' . $t ) );
	};

	$today = $hours[ $day ];
	$prev  = $hours[ ( $day + 6 ) % 7 ];

	// Still open from yesterday's late shift.
	if ( ! $prev['closed'] && $m( $prev['close'] ) < $m( $prev['open'] ) && $min < $m( $prev['close'] ) ) {
		/* translators: %s: closing time */
		return array( true, sprintf( __( 'Open now · closes %s', 'vegam-pro' ), $fmt( $prev['close'] ) ) );
	}
	if ( ! $today['closed'] ) {
		$o = $m( $today['open'] );
		$c = $m( $today['close'] );
		if ( $c <= $o ) {
			$c += 1440;
		}
		if ( $min >= $o && $min < $c ) {
			/* translators: %s: closing time */
			return array( true, sprintf( __( 'Open now · closes %s', 'vegam-pro' ), $fmt( $today['close'] ) ) );
		}
		if ( $min < $o ) {
			/* translators: %s: opening time */
			return array( false, sprintf( __( 'Closed · opens today at %s', 'vegam-pro' ), $fmt( $today['open'] ) ) );
		}
	}
	for ( $i = 1; $i <= 7; $i++ ) {
		$d = ( $day + $i ) % 7;
		if ( ! $hours[ $d ]['closed'] ) {
			global $wp_locale;
			$when = 1 === $i ? __( 'tomorrow', 'vegam-pro' ) : $wp_locale->get_weekday( $d );
			/* translators: 1: day, 2: opening time */
			return array( false, sprintf( __( 'Closed · opens %1$s at %2$s', 'vegam-pro' ), $when, $fmt( $hours[ $d ]['open'] ) ) );
		}
	}
	return array( false, __( 'Closed', 'vegam-pro' ) );
}

/**
 * Render the Open now badge. The page may be cached, so a tiny script
 * asks the server again on load (REST below) and updates the badge.
 *
 * @return string
 */
function vegam_pro_render_open_status() {
	$s      = vegam_pro_settings();
	$status = vegam_pro_open_status( $s['hours'] );
	$wrap   = get_block_wrapper_attributes(
		array(
			'class' => 'vp-open ' . ( $status[0] ? 'is-open' : 'is-closed' ),
		)
	);
	return sprintf(
		'<p %1$s data-endpoint="%2$s"><span class="vp-open__dot" aria-hidden="true"></span><span class="vp-open__text">%3$s</span></p>',
		$wrap, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core escapes it.
		esc_url( rest_url( 'vegam-pro/v1/open-status' ) ),
		esc_html( $status[1] )
	);
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'vegam-pro/v1',
			'/open-status',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function () {
					$s      = vegam_pro_settings();
					$status = vegam_pro_open_status( $s['hours'] );
					return array(
						'open'  => (bool) $status[0],
						'label' => $status[1],
					);
				},
			)
		);
	}
);

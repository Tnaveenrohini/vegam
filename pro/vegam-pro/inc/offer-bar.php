<?php
/**
 * Vegam Pro offer bar: a message across the top of the site, with a countdown.
 *
 * @package VegamPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * End of the offer's last day, as a Unix time, or 0 when there is none.
 *
 * @param string $date YYYY-MM-DD.
 * @return int
 */
function vegam_pro_offer_end_time( $date ) {
	if ( ! $date ) {
		return 0;
	}
	$end = date_create_immutable( $date . ' 23:59:59', wp_timezone() );
	return $end ? $end->getTimestamp() : 0;
}

/**
 * Print the bar at the top of the page.
 */
function vegam_pro_render_offer_bar() {
	if ( is_admin() ) {
		return;
	}
	$s = vegam_pro_settings();
	if ( ! $s['offer_on'] || ! $s['offer_text'] ) {
		return;
	}
	$end = vegam_pro_offer_end_time( $s['offer_end'] );
	if ( $end && $end < time() ) {
		return;
	}
	$key = 'vp-offer-' . substr( md5( $s['offer_text'] . $s['offer_end'] ), 0, 8 );
	wp_enqueue_script( 'vegam-pro-offer', VEGAM_PRO_URL . 'assets/offer-bar.js', array(), VEGAM_PRO_VERSION, array( 'in_footer' => true ) );
	?>
	<div class="vp-offer" data-key="<?php echo esc_attr( $key ); ?>" role="region" aria-label="<?php esc_attr_e( 'Offer', 'vegam-pro' ); ?>">
		<p class="vp-offer__text">
			<?php if ( $s['offer_link'] ) : ?>
				<a href="<?php echo esc_url( $s['offer_link'] ); ?>"><?php echo esc_html( $s['offer_text'] ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $s['offer_text'] ); ?>
			<?php endif; ?>
			<?php if ( $end ) : ?>
				<span class="vp-offer__count" data-end="<?php echo esc_attr( $end ); ?>"
					data-days="<?php esc_attr_e( '%d days left', 'vegam-pro' ); ?>"
					data-hours="<?php esc_attr_e( 'Ends in %s', 'vegam-pro' ); ?>"></span>
			<?php endif; ?>
		</p>
		<button type="button" class="vp-offer__close" aria-label="<?php esc_attr_e( 'Close offer', 'vegam-pro' ); ?>">×</button>
	</div>
	<?php
}
add_action( 'wp_body_open', 'vegam_pro_render_offer_bar', 1 );

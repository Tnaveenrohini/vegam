<?php
/**
 * Vegam Pro Site Library: turn any Vegam page design into your home page in one click.
 *
 * @package VegamPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Full-page designs that the active Vegam theme registers.
 *
 * @return array slug => array( title, content )
 */
function vegam_pro_site_designs() {
	$out = array();
	foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $p ) {
		if ( 0 !== strpos( $p['name'], 'vegam/page-' ) || in_array( $p['name'], array( 'vegam/page-about', 'vegam/page-contact' ), true ) ) {
			continue;
		}
		$out[ $p['name'] ] = $p;
	}
	return $out;
}

/**
 * Find or make a page with this title, using a pattern's content.
 *
 * @param string $title   Page title.
 * @param string $pattern Pattern name.
 * @return int Page ID.
 */
function vegam_pro_page_from_pattern( $title, $pattern ) {
	$found = get_posts(
		array(
			'post_type'   => 'page',
			'title'       => $title,
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	$p = WP_Block_Patterns_Registry::get_instance()->get_registered( $pattern );
	if ( ! $p ) {
		return 0;
	}
	$id = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_content' => $p['content'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
		)
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_wp_page_template', 'page-wide' );
		return $id;
	}
	return 0;
}

/**
 * Handle an import request.
 */
add_action(
	'admin_post_vegam_pro_import',
	function () {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'vegam-pro' ) );
		}
		check_admin_referer( 'vegam_pro_import' );
		$design  = isset( $_POST['design'] ) ? sanitize_text_field( wp_unslash( $_POST['design'] ) ) : '';
		$designs = vegam_pro_site_designs();
		if ( ! isset( $designs[ $design ] ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=vegam-pro-sites&vp=missing' ) );
			exit;
		}
		$home = wp_insert_post(
			array(
				/* translators: %s: design name */
				'post_title'   => sprintf( __( 'Home (%s)', 'vegam-pro' ), $designs[ $design ]['title'] ),
				'post_content' => $designs[ $design ]['content'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
			)
		);
		if ( ! $home || is_wp_error( $home ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=vegam-pro-sites&vp=failed' ) );
			exit;
		}
		update_post_meta( $home, '_wp_page_template', 'page-wide' );
		if ( ! empty( $_POST['extra_pages'] ) ) {
			vegam_pro_page_from_pattern( __( 'About', 'vegam-pro' ), 'vegam/page-about' );
			vegam_pro_page_from_pattern( __( 'Contact', 'vegam-pro' ), 'vegam/page-contact' );
		}
		if ( ! empty( $_POST['set_front'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $home );
		}
		wp_safe_redirect( admin_url( 'admin.php?page=vegam-pro-sites&vp=done&home=' . (int) $home ) );
		exit;
	}
);

/**
 * Site Library screen.
 */
function vegam_pro_sites_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$designs = vegam_pro_site_designs();
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- only reads a notice flag.
	$flag = isset( $_GET['vp'] ) ? sanitize_key( $_GET['vp'] ) : '';
	$home = isset( $_GET['home'] ) ? absint( $_GET['home'] ) : 0;
	// phpcs:enable
	?>
	<div class="wrap vp-sites">
		<h1><?php esc_html_e( 'Vegam Site Library', 'vegam-pro' ); ?></h1>
		<p><?php esc_html_e( 'Pick a design. Vegam Pro makes it a new page, and can set it as your home page. Your other pages stay as they are.', 'vegam-pro' ); ?></p>
		<?php if ( 'done' === $flag && $home ) : ?>
			<div class="notice notice-success"><p>
				<?php esc_html_e( 'Done. Your new page is ready.', 'vegam-pro' ); ?>
				<a href="<?php echo esc_url( get_permalink( $home ) ); ?>"><?php esc_html_e( 'View it', 'vegam-pro' ); ?></a> ·
				<a href="<?php echo esc_url( get_edit_post_link( $home ) ); ?>"><?php esc_html_e( 'Edit it', 'vegam-pro' ); ?></a>
			</p></div>
		<?php elseif ( $flag ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'That design could not be imported. Please try again.', 'vegam-pro' ); ?></p></div>
		<?php endif; ?>

		<?php if ( ! $designs && ! function_exists( 'vegam_icon' ) ) : ?>
			<div class="notice notice-warning"><p><?php esc_html_e( 'Activate the Vegam theme to use the Site Library.', 'vegam-pro' ); ?></p></div>
		<?php elseif ( ! $designs ) : ?>
			<div class="notice notice-info"><p><?php esc_html_e( 'No page designs yet. New Vegam designs will show here when they are added to the theme.', 'vegam-pro' ); ?></p></div>
		<?php else : ?>
			<div class="vp-sites__grid">
				<?php foreach ( $designs as $slug => $d ) : ?>
					<form class="vp-sites__card" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<h2><?php echo esc_html( $d['title'] ); ?></h2>
						<p><label><input type="checkbox" name="set_front" value="1" checked> <?php esc_html_e( 'Make it my home page', 'vegam-pro' ); ?></label></p>
						<p><label><input type="checkbox" name="extra_pages" value="1" checked> <?php esc_html_e( 'Also add About and Contact pages', 'vegam-pro' ); ?></label></p>
						<input type="hidden" name="action" value="vegam_pro_import">
						<input type="hidden" name="design" value="<?php echo esc_attr( $slug ); ?>">
						<?php wp_nonce_field( 'vegam_pro_import' ); ?>
						<?php submit_button( __( 'Import this design', 'vegam-pro' ), 'primary', 'submit', false ); ?>
					</form>
				<?php endforeach; ?>
			</div>
			<style>
				.vp-sites__grid { display: grid; grid-template-columns: repeat( auto-fill, minmax( 240px, 1fr ) ); gap: 16px; margin-top: 16px; }
				.vp-sites__card { background: #fff; border: 1px solid #dcdcde; border-radius: 10px; padding: 16px 18px; }
				.vp-sites__card h2 { margin-top: 0; font-size: 16px; }
			</style>
		<?php endif; ?>
	</div>
	<?php
}

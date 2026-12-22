<?php
/**
 * Appearance > Demo content: fills an empty site with the sample items in one click, and takes them away again.
 *
 * It never changes the site title, the profile, or anything that was there before.
 * Sample items the owner has edited are kept when the rest is removed.
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** What this theme adds: sample things, posts page, settings screen. */
function vegam_store_demo_info() {
	return array(
		'items'    => array( __( '6 templates and 2 plans with prices', 'vegam-store' ), __( '9 pages, such as Prices, Setup, Help and Order', 'vegam-store' ) ),
		'blog'     => '',
		'settings' => 'options-general.php?page=vegam-store',
	);
}

/** What the last import did: when it ended, which options it set, which pages were already there. */
function vegam_store_demo_state() {
	$s = get_option( 'vegam_store_demo_state', array() );
	return array_merge( array( 'done' => 0, 'options' => array(), 'kept' => array() ), is_array( $s ) ? $s : array() );
}

/**
 * Run demo/import.php on a real site, with everything that could disturb the owner switched off.
 */
function vegam_store_demo_add() {
	$file = get_stylesheet_directory() . '/demo/import.php';
	if ( ! vegam_store_has_woo() || ! is_readable( $file ) || get_option( 'vegam_store_demo' ) ) {
		return;
	}
	define( 'VEGAM_DEMO_BUTTON', true );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, Squiz.PHP.DiscouragedFunctions.Discouraged -- some hosts switch it off.
	}
	require_once ABSPATH . 'wp-admin/includes/taxonomy.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';

	$state = vegam_store_demo_state();
	$info  = vegam_store_demo_info();

	// Links such as /contact/ need pretty addresses. Leave them alone if the owner has chosen some.
	if ( ! get_option( 'permalink_structure' ) ) {
		$GLOBALS['wp_rewrite']->set_permalink_structure( '/%postname%/' );
	}

	// The owner's title, tagline and page size stay.
	$old = function ( $new, $before ) {
		return $before;
	};
	foreach ( array( 'blogname', 'blogdescription', 'posts_per_page' ) as $o ) {
		add_filter( 'pre_update_option_' . $o, $old, 10, 2 );
	}

	// The theme's own settings are filled in only where the owner has not typed anything.
	add_filter(
		'pre_update_option',
		function ( $new, $name, $before ) use ( &$state ) {
			if ( 0 !== strpos( $name, 'vegam_store' ) || in_array( $name, array( 'vegam_store_demo', 'vegam_store_demo_state' ), true ) ) {
				return $new;
			}
			if ( is_array( $new ) ) {
				$mine                      = is_array( $before ) ? array_filter( $before, 'strlen' ) : array();
				$state['options'][ $name ] = array_diff_key( $new, $mine );
				return $mine + $new;
			}
			if ( is_string( $before ) && '' !== $before ) {
				return $before;
			}
			$state['options'][ $name ] = $new;
			return $new;
		},
		10,
		3
	);

	// A page with the same address stays as it is. The sample page is not made.
	add_filter(
		'wp_insert_post_empty_content',
		function ( $stop, $p ) use ( &$state ) {
			if ( empty( $p['ID'] ) && 'page' === $p['post_type'] ) {
				$have = get_page_by_path( $p['post_name'] );
				if ( $have ) {
					$state['kept'][ $p['post_name'] ] = $have->ID;
					return true;
				}
			}
			return $stop;
		},
		10,
		2
	);
	foreach ( array( 'page_on_front' => 'home', 'page_for_posts' => $info['blog'] ) as $o => $slug ) {
		add_filter(
			'pre_update_option_' . $o,
			function ( $new ) use ( &$state, $slug ) {
				return $new ? $new : ( isset( $state['kept'][ $slug ] ) ? $state['kept'][ $slug ] : 0 );
			}
		);
	}

	// Everything new belongs to the person who pressed the button, and carries a mark.
	$author = function ( $data ) {
		$data['post_author'] = get_current_user_id();
		return $data;
	};
	add_filter( 'wp_insert_post_data', $author );
	add_filter( 'wp_insert_attachment_data', $author );
	$mark = function ( $id ) {
		update_post_meta( $id, '_vegam_demo', 'store' );
	};
	add_action(
		'wp_insert_post',
		function ( $id, $p, $update ) use ( $mark ) {
			if ( ! $update && 'revision' !== $p->post_type ) {
				$mark( $id );
			}
		},
		10,
		3
	);
	add_action( 'add_attachment', $mark );
	add_action(
		'created_term',
		function ( $id ) {
			update_term_meta( $id, '_vegam_demo', 'store' );
		}
	);

	// Saved even if the host stops the work half way, so that "Remove" can still clean up.
	$save = function () use ( &$state ) {
		$state['done'] = time();
		update_option( 'vegam_store_demo_state', $state, false );
	};
	register_shutdown_function( $save );

	require $file;

	$save();
	flush_rewrite_rules();
}

/** Take the sample items away. Pages stay, because the menu and the home page use them. */
function vegam_store_demo_remove() {
	$state = vegam_store_demo_state();
	$left  = array();
	$pics  = array();
	$gone  = 0;
	foreach ( get_posts( array( 'post_type' => 'any', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_vegam_demo', 'meta_value' => 'store' ) ) as $p ) { // phpcs:ignore WordPress.DB.SlowDBQuery -- runs once, by hand.
		if ( 'page' === $p->post_type ) {
			continue;
		}
		if ( 'attachment' === $p->post_type ) {
			$pics[] = $p->ID;
		} elseif ( strtotime( $p->post_modified_gmt . ' UTC' ) > $state['done'] + 5 ) {
			$left[] = $p->ID; // The owner has worked on this one.
			delete_post_meta( $p->ID, '_vegam_demo' );
		} else {
			wp_delete_post( $p->ID, true );
			++$gone;
		}
	}
	foreach ( $pics as $id ) {
		$used = get_posts( array( 'post_type' => 'any', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_thumbnail_id', 'meta_value' => $id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		$url  = wp_basename( (string) get_attached_file( $id ) );
		$in   = $url ? get_posts( array( 'post_type' => 'any', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 's' => $url, 'search_columns' => array( 'post_content' ) ) ) : array();
		if ( $used || $in ) {
			delete_post_meta( $id, '_vegam_demo' );
		} else {
			wp_delete_attachment( $id, true );
		}
	}
	foreach ( get_terms( array( 'taxonomy' => get_taxonomies(), 'hide_empty' => false, 'meta_key' => '_vegam_demo', 'meta_value' => 'store' ) ) as $t ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		wp_update_term_count_now( array( $t->term_taxonomy_id ), $t->taxonomy );
		$t = get_term( $t->term_id, $t->taxonomy );
		if ( $t instanceof WP_Term && ! $t->count ) {
			wp_delete_term( $t->term_id, $t->taxonomy );
		}
	}
	// Sample phone, address and notice go, unless the owner has changed them.
	foreach ( $state['options'] as $name => $demo ) {
		$now = get_option( $name );
		if ( is_array( $demo ) && is_array( $now ) ) {
			foreach ( $demo as $k => $v ) {
				if ( isset( $now[ $k ] ) && $now[ $k ] === $v ) {
					unset( $now[ $k ] );
				}
			}
			update_option( $name, $now );
		} elseif ( $now === $demo ) {
			delete_option( $name );
		}
	}
	delete_option( 'vegam_store_demo' );
	delete_option( 'vegam_store_demo_state' );
	return array( $gone, count( $left ) );
}

/* ---------- The screen ---------- */

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Demo content', 'vegam-store' ), __( 'Demo content', 'vegam-store' ), 'manage_options', 'vegam-store-demo', 'vegam_store_demo_page' );
	}
);

function vegam_store_demo_url( $args = array() ) {
	return add_query_arg( $args, admin_url( 'themes.php?page=vegam-store-demo' ) );
}

/** One button. */
function vegam_store_demo_button( $do, $label, $class ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" onsubmit="const b=this.querySelector(\'button\');b.disabled=true;b.textContent=\'' . esc_js( __( 'Please wait…', 'vegam-store' ) ) . '\'"><input type="hidden" name="action" value="vegam_store_demo"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
	wp_nonce_field( 'vegam_store_demo' );
	echo '<button class="button ' . esc_attr( $class ) . '" style="min-height:44px;font-size:16px">' . esc_html( $label ) . '</button></form>';
}

function vegam_store_demo_page() {
	$info  = vegam_store_demo_info();
	$state = vegam_store_demo_state();
	$done  = isset( $_GET['done'] ) ? sanitize_key( $_GET['done'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks a message.
	$gone  = isset( $_GET['gone'] ) ? absint( $_GET['gone'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$left  = isset( $_GET['left'] ) ? absint( $_GET['left'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	echo '<div class="wrap" style="max-width:680px"><h1>' . esc_html__( 'Demo content', 'vegam-store' ) . '</h1><style>.vd p,.vd li{font-size:16px;line-height:1.55}.vd ul{list-style:disc;padding-left:22px}.vd h2{font-size:20px;margin-top:28px}</style><div class="vd">';
	if ( ! vegam_store_has_woo() ) {
		echo '<p>' . esc_html__( 'Install the free WooCommerce plugin first. Then come back here.', 'vegam-store' ) . '</p><p><a class="button button-primary" href="' . esc_url( admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ) . '">' . esc_html__( 'Install WooCommerce', 'vegam-store' ) . '</a></p></div></div>';
		return;
	}
	if ( 'added' === $done ) {
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Done. Your site is ready to look at.', 'vegam-store' ) . '</p></div>';
	} elseif ( 'removed' === $done ) {
		/* translators: 1: removed, 2: kept */
		echo '<div class="notice notice-success"><p>' . esc_html( sprintf( __( 'Removed %1$d sample items. Kept %2$d that you had changed.', 'vegam-store' ), $gone, $left ) ) . '</p></div>';
	}
	if ( get_option( 'vegam_store_demo' ) || $state['done'] ) {
		$set = $info['settings'] ? admin_url( $info['settings'] ) : '';
		echo '<h2>' . esc_html__( 'Now make it yours', 'vegam-store' ) . '</h2><ul><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'See your site', 'vegam-store' ) . '</a></li>'
			. ( $set ? '<li><a href="' . esc_url( $set ) . '">' . esc_html__( 'Change the phone number and other settings', 'vegam-store' ) . '</a></li>' : '' )
			. '<li><a href="' . esc_url( admin_url( 'edit.php?post_type=product' ) ) . '">' . esc_html__( 'Add the zip file and your price to each product', 'vegam-store' ) . '</a></li><li><a href="' . esc_url( admin_url( 'admin.php?page=wc-settings&tab=checkout' ) ) . '">' . esc_html__( 'Turn on a way to pay', 'vegam-store' ) . '</a></li><li><a href="' . esc_url( admin_url( 'admin.php?page=wc-settings&tab=site-visibility' ) ) . '">' . esc_html__( 'When all is ready, set the store to Live', 'vegam-store' ) . '</a></li><li><a href="' . esc_url( admin_url( 'edit.php?post_type=page' ) ) . '">' . esc_html__( 'Edit the Licence, Refund and Privacy pages', 'vegam-store' ) . '</a> ' . esc_html__( 'Their text is only a sample. Change it before you share your site.', 'vegam-store' ) . '</li></ul>';
		if ( $state['kept'] ) {
			/* translators: %s: addresses of pages */
			echo '<p>' . esc_html( sprintf( __( 'You already had these pages, so they were not touched: %s', 'vegam-store' ), implode( ', ', array_keys( $state['kept'] ) ) ) ) . '</p>';
		}
		if ( $state['done'] ) {
			echo '<h2>' . esc_html__( 'Remove the samples', 'vegam-store' ) . '</h2><p>' . esc_html__( 'Do this when you have added your own. Anything you edited is kept. Pages are kept too.', 'vegam-store' ) . '</p>';
			vegam_store_demo_button( 'remove', __( 'Remove sample items', 'vegam-store' ), '' );
		}
	} else {
		echo '<p>' . esc_html__( 'Fill your site with samples, so that it looks like the demo. Then change them one by one.', 'vegam-store' ) . '</p><h2>' . esc_html__( 'What is added', 'vegam-store' ) . '</h2><ul>';
		foreach ( $info['items'] as $i ) {
			echo '<li>' . esc_html( $i ) . '</li>';
		}
		echo '</ul><h2>' . esc_html__( 'What is not touched', 'vegam-store' ) . '</h2><ul><li>' . esc_html__( 'Your site title and your profile', 'vegam-store' ) . '</li><li>' . esc_html__( 'Posts, pages and settings you already have', 'vegam-store' ) . '</li></ul><p>' . esc_html__( 'The home page of your site will change to the new design.', 'vegam-store' ) . '</p>';
		vegam_store_demo_button( 'add', __( 'Add demo content', 'vegam-store' ), 'button-primary' );
	}
	echo '</div></div>';
}

add_action(
	'admin_post_vegam_store_demo',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'vegam_store_demo' ) ) {
			wp_die( esc_html__( 'You cannot do this.', 'vegam-store' ) );
		}
		if ( isset( $_POST['do'] ) && 'remove' === $_POST['do'] ) {
			$n    = vegam_store_demo_remove();
			$args = array( 'done' => 'removed', 'gone' => $n[0], 'left' => $n[1] );
		} else {
			vegam_store_demo_add();
			$args = array( 'done' => 'added' );
		}
		wp_safe_redirect( vegam_store_demo_url( $args ) );
		exit;
	}
);

/** After the theme is switched on, say where the button is. */
add_action(
	'admin_notices',
	function () {
		$s = get_current_screen();
		if ( ! $s || ! in_array( $s->id, array( 'themes', 'dashboard' ), true ) || ! current_user_can( 'manage_options' ) || get_option( 'vegam_store_demo' ) || get_option( 'vegam_store_demo_seen' ) ) {
			return;
		}
		echo '<div class="notice notice-info is-dismissible"><p style="font-size:15px">' . esc_html__( 'Your new theme is on. Do you want your site to look like the demo?', 'vegam-store' ) . '</p><p><a class="button button-primary" href="' . esc_url( vegam_store_demo_url() ) . '">' . esc_html__( 'Add demo content', 'vegam-store' ) . '</a> <a class="button" href="' . esc_url( wp_nonce_url( add_query_arg( 'vegam_store_demo_seen', 1, admin_url( 'themes.php' ) ), 'vegam_store_demo_seen' ) ) . '">' . esc_html__( 'No, thanks', 'vegam-store' ) . '</a></p></div>';
	}
);
add_action(
	'admin_init',
	function () {
		if ( isset( $_GET['vegam_store_demo_seen'], $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'vegam_store_demo_seen' ) && current_user_can( 'manage_options' ) ) {
			update_option( 'vegam_store_demo_seen', 1, false );
			wp_safe_redirect( admin_url( 'themes.php' ) );
			exit;
		}
	}
);

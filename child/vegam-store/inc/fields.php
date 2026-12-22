<?php
/**
 * "Template details" form under each product.
 *
 * @package VegamStore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bundled pictures: key => template, screen => size and where the shop name sits. */
function vegam_store_shots() {
	static $s = null;
	if ( null === $s ) {
		$s = json_decode( file_get_contents( get_stylesheet_directory() . '/assets/shots/info.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $s;
}

/** Fields: key => label, input type, help. */
function vegam_store_fields() {
	return array(
		'shot'     => array( __( 'Pictures', 'vegam-store' ), 'shot', __( 'Bundled pictures can show the visitor’s shop name. For your own: choose “Product pictures”, set a long phone screenshot as the product image and a long computer screenshot as the first gallery image.', 'vegam-store' ) ),
		'business' => array( __( 'Kind of business', 'vegam-store' ), 'text', __( 'Shown on the button on the home page. Example: Tiffin centre', 'vegam-store' ) ),
		'field'    => array( __( 'Background colour', 'vegam-store' ), 'color', '' ),
		'ink'      => array( __( 'Text colour on it', 'vegam-store' ), 'color', '' ),
		'demo'     => array( __( 'Live demo address', 'vegam-store' ), 'url', '' ),
		'tool'     => array( __( 'What a visitor can do on it', 'vegam-store' ), 'text', __( 'One sentence.', 'vegam-store' ) ),
		'inside'   => array( __( 'Inside', 'vegam-store' ), 'textarea', __( 'One per line.', 'vegam-store' ) ),
		'change'   => array( __( 'You can change', 'vegam-store' ), 'textarea', __( 'One per line.', 'vegam-store' ) ),
		'points'   => array( __( 'For a plan: what is included', 'vegam-store' ), 'textarea', __( 'One per line. Only for products in the category “Plans”.', 'vegam-store' ) ),
		'ask'      => array( __( 'For a plan: ask the buyer to pick a template', 'vegam-store' ), 'checkbox', '' ),
	);
}

function vegam_store_get( $id, $key ) {
	return (string) get_post_meta( $id, 'vo_' . $key, true );
}

/** Save details. Also used by the demo import. */
function vegam_store_save( $id, $data ) {
	foreach ( vegam_store_fields() as $key => $f ) {
		if ( ! isset( $data[ $key ] ) ) {
			continue;
		}
		$v = trim( (string) $data[ $key ] );
		switch ( $f[1] ) {
			case 'textarea':
				$v = sanitize_textarea_field( $v );
				break;
			case 'color':
				$v = (string) sanitize_hex_color( $v );
				break;
			case 'url':
				$v = esc_url_raw( $v );
				break;
			case 'shot':
				$v = array_key_exists( $v, vegam_store_shots() ) ? $v : '';
				break;
			case 'checkbox':
				$v = $v ? '1' : '';
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		if ( '' === $v ) {
			delete_post_meta( $id, 'vo_' . $key );
		} else {
			update_post_meta( $id, 'vo_' . $key, wp_slash( $v ) );
		}
	}
}

add_action(
	'add_meta_boxes_product',
	function () {
		add_meta_box( 'vegam-store', __( 'Template details', 'vegam-store' ), 'vegam_store_box', 'product', 'normal', 'high' );
	}
);

function vegam_store_box( $post ) {
	wp_nonce_field( 'vegam_store_save', 'vegam_store_nonce' );
	echo '<style>#vo-f{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}#vo-f label{font-weight:600}#vo-f :is(input:not([type=checkbox]),select,textarea){width:100%;margin-top:4px;font-weight:400}#vo-f input[type=color]{height:38px;padding:3px}#vo-f .t{grid-column:1/-1}#vo-f small{display:block;font-weight:400;color:#646970}</style><div id="vo-f">';
	foreach ( vegam_store_fields() as $key => $f ) {
		$v = vegam_store_get( $post->ID, $key );
		$n = 'vo[' . $key . ']';
		echo '<label' . ( in_array( $f[1], array( 'textarea', 'checkbox' ), true ) ? ' class="t"' : '' ) . '>';
		if ( 'checkbox' === $f[1] ) {
			echo '<input type="hidden" name="' . esc_attr( $n ) . '" value=""><input type="checkbox" name="' . esc_attr( $n ) . '" value="1"' . checked( $v, '1', false ) . '> ' . esc_html( $f[0] );
		} else {
			echo esc_html( $f[0] );
		}
		if ( 'textarea' === $f[1] ) {
			echo '<textarea rows="5" name="' . esc_attr( $n ) . '">' . esc_textarea( $v ) . '</textarea>';
		} elseif ( 'shot' === $f[1] ) {
			echo '<select name="' . esc_attr( $n ) . '"><option value="">' . esc_html__( 'Product pictures', 'vegam-store' ) . '</option>';
			foreach ( array_keys( vegam_store_shots() ) as $k ) {
				echo '<option value="' . esc_attr( $k ) . '"' . selected( $v, $k, false ) . '>' . esc_html( 'Vegam ' . ucfirst( $k ) ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'checkbox' !== $f[1] ) {
			echo '<input type="' . esc_attr( $f[1] ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( 'color' === $f[1] && ! $v ? ( 'ink' === $key ? '#ffffff' : '#17171c' ) : $v ) . '">';
		}
		echo ( $f[2] ? '<small>' . esc_html( $f[2] ) . '</small>' : '' ) . '</label>';
	}
	echo '</div>';
}

add_action(
	'save_post_product',
	function ( $id ) {
		if ( ! isset( $_POST['vegam_store_nonce'], $_POST['vo'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vegam_store_nonce'] ), 'vegam_store_save' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
			return;
		}
		vegam_store_save( $id, map_deep( wp_unslash( (array) $_POST['vo'] ), 'strval' ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is cleaned by its type in vegam_store_save().
	}
);

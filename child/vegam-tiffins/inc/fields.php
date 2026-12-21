<?php
/**
 * "Dish details" form under the editor. Posts get a small version for the picture.
 *
 * @package VegamTiffins
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bundled drawings. */
function vegam_tiffins_drawings() {
	return array(
		'idli'       => __( 'Idli', 'vegam-tiffins' ),
		'karam'      => __( 'Karam idli', 'vegam-tiffins' ),
		'vada'       => __( 'Vada', 'vegam-tiffins' ),
		'dosa'       => __( 'Dosa, folded', 'vegam-tiffins' ),
		'masala'     => __( 'Dosa, rolled', 'vegam-tiffins' ),
		'pesara'     => __( 'Pesarattu', 'vegam-tiffins' ),
		'poori'      => __( 'Poori', 'vegam-tiffins' ),
		'upma'       => __( 'Upma', 'vegam-tiffins' ),
		'pongal'     => __( 'Pongal', 'vegam-tiffins' ),
		'uttapam'    => __( 'Uttapam', 'vegam-tiffins' ),
		'meals'      => __( 'Full meals', 'vegam-tiffins' ),
		'lemon'      => __( 'Pulihora', 'vegam-tiffins' ),
		'curd'       => __( 'Curd rice', 'vegam-tiffins' ),
		'sambarrice' => __( 'Sambar rice', 'vegam-tiffins' ),
		'punugu'     => __( 'Punugulu', 'vegam-tiffins' ),
		'bajji'      => __( 'Mirchi bajji', 'vegam-tiffins' ),
		'bonda'      => __( 'Bonda', 'vegam-tiffins' ),
		'coffee'     => __( 'Filter coffee', 'vegam-tiffins' ),
		'tea'        => __( 'Tea', 'vegam-tiffins' ),
		'majjiga'    => __( 'Buttermilk', 'vegam-tiffins' ),
		'bobbatlu'   => __( 'Bobbatlu', 'vegam-tiffins' ),
	);
}

function vegam_tiffins_heats() {
	return array( __( 'No chilli', 'vegam-tiffins' ), __( 'Mild', 'vegam-tiffins' ), __( 'Medium', 'vegam-tiffins' ), __( 'Hot', 'vegam-tiffins' ) );
}

/** Fields: key => label, input type, also on posts, help. */
function vegam_tiffins_fields() {
	return array(
		'picture' => array( __( 'Picture', 'vegam-tiffins' ), 'picture', true, __( 'To use your own photo, choose “Featured image” and set one. A square photo from above looks best.', 'vegam-tiffins' ) ),
		'name2'   => array( __( 'Name in a second language', 'vegam-tiffins' ), 'text', false, '' ),
		'price'   => array( __( 'Price (₹)', 'vegam-tiffins' ), 'number', false, '' ),
		'unit'    => array( __( 'How many', 'vegam-tiffins' ), 'text', false, __( 'Example: 2 pieces. Leave empty for one plate.', 'vegam-tiffins' ) ),
		'comes'   => array( __( 'Comes with', 'vegam-tiffins' ), 'text', false, '' ),
		'heat'    => array( __( 'Heat', 'vegam-tiffins' ), 'heat', false, '' ),
	);
}

function vegam_tiffins_get( $id, $key ) {
	return (string) get_post_meta( $id, 'vf_' . $key, true );
}

/** Save details. Also used by the demo import. */
function vegam_tiffins_save( $id, $data ) {
	foreach ( vegam_tiffins_fields() as $key => $f ) {
		if ( ! isset( $data[ $key ] ) ) {
			continue;
		}
		$v = trim( (string) $data[ $key ] );
		if ( 'number' === $f[1] ) {
			$v = '' === $v ? '' : (string) absint( $v );
		} elseif ( 'picture' === $f[1] ) {
			$v = array_key_exists( $v, vegam_tiffins_drawings() ) ? $v : '';
		} elseif ( 'heat' === $f[1] ) {
			$v = (string) min( 3, absint( $v ) );
		} else {
			$v = sanitize_text_field( $v );
		}
		if ( '' === $v ) {
			delete_post_meta( $id, 'vf_' . $key );
		} else {
			update_post_meta( $id, 'vf_' . $key, wp_slash( $v ) );
		}
	}
}

add_action(
	'add_meta_boxes',
	function ( $type ) {
		if ( in_array( $type, array( 'vf_dish', 'post' ), true ) ) {
			add_meta_box( 'vegam-tiffins', 'post' === $type ? __( 'Picture for this post', 'vegam-tiffins' ) : __( 'Dish details', 'vegam-tiffins' ), 'vegam_tiffins_box', $type, 'normal', 'high' );
		}
	}
);

function vegam_tiffins_box( $post ) {
	wp_nonce_field( 'vegam_tiffins_save', 'vegam_tiffins_nonce' );
	echo '<style>#vf-f{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}#vf-f label{font-weight:600}#vf-f :is(input,select){width:100%;margin-top:4px;font-weight:400}#vf-f small{display:block;font-weight:400;color:#646970}</style><div id="vf-f">';
	foreach ( vegam_tiffins_fields() as $key => $f ) {
		if ( 'post' === $post->post_type && ! $f[2] ) {
			continue;
		}
		$v = vegam_tiffins_get( $post->ID, $key );
		$n = 'vf[' . $key . ']';
		echo '<label>' . esc_html( $f[0] );
		if ( in_array( $f[1], array( 'picture', 'heat' ), true ) ) {
			echo '<select name="' . esc_attr( $n ) . '">';
			foreach ( 'heat' === $f[1] ? vegam_tiffins_heats() : array( '' => __( 'Featured image', 'vegam-tiffins' ) ) + vegam_tiffins_drawings() as $k => $label ) {
				echo '<option value="' . esc_attr( $k ) . '"' . selected( $v, (string) $k, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
		} else {
			echo '<input type="' . esc_attr( $f[1] ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '">';
		}
		echo ( $f[3] ? '<small>' . esc_html( $f[3] ) . '</small>' : '' ) . '</label>';
	}
	echo '</div>';
}

function vegam_tiffins_on_save( $id ) {
	if ( ! isset( $_POST['vegam_tiffins_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vegam_tiffins_nonce'] ), 'vegam_tiffins_save' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
		return;
	}
	vegam_tiffins_save( $id, isset( $_POST['vf'] ) ? map_deep( wp_unslash( (array) $_POST['vf'] ), 'strval' ) : array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is cleaned by its type in vegam_tiffins_save().
}
add_action( 'save_post_vf_dish', 'vegam_tiffins_on_save' );
add_action( 'save_post_post', 'vegam_tiffins_on_save' );

<?php
/**
 * "Design details" form under the editor. Tips get a small version for the picture.
 *
 * @package VegamEvents
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Bundled drawings. */
function vegam_events_scenes() {
	return array(
		'mandap'  => __( 'Mandapam', 'vegam-events' ),
		'stage'   => __( 'Stage with flower arch', 'vegam-events' ),
		'gate'    => __( 'Door with mango leaves', 'vegam-events' ),
		'walk'    => __( 'Walkway with arches', 'vegam-events' ),
		'haldi'   => __( 'Haldi swing', 'vegam-events' ),
		'ring'    => __( 'Seemantham ring', 'vegam-events' ),
		'cradle'  => __( 'Cradle', 'vegam-events' ),
		'balloon' => __( 'Balloon arch', 'vegam-events' ),
		'car'     => __( 'Wedding car', 'vegam-events' ),
		'muggu'   => __( 'Flower muggu', 'vegam-events' ),
	);
}

/** Fields: key => label, input type, also on tips, help. */
function vegam_events_fields() {
	return array(
		'scene'    => array( __( 'Picture', 'vegam-events' ), 'scene', true, __( 'Use your own photo: set a featured image. A drawing changes colour with the visitor’s choice, a photo does not.', 'vegam-events' ) ),
		'wall'     => array( __( 'Colour behind the drawing', 'vegam-events' ), 'color', true, '' ),
		'cloth'    => array( __( 'Cloth', 'vegam-events' ), 'cloth', true, '' ),
		'flowers'  => array( __( 'Flowers', 'vegam-events' ), 'flowers', true, '' ),
		'price'    => array( __( 'Price (₹)', 'vegam-events' ), 'number', false, __( 'For the cloth, flowers and size above.', 'vegam-events' ) ),
		'hours'    => array( __( 'Hours to set up', 'vegam-events' ), 'number', false, '' ),
		'size'     => array( __( 'Size', 'vegam-events' ), 'text', false, __( 'Example: 16 ft x 16 ft', 'vegam-events' ) ),
		'included' => array( __( 'What is included', 'vegam-events' ), 'textarea', false, __( 'One per line.', 'vegam-events' ) ),
	);
}

function vegam_events_get( $id, $key ) {
	return (string) get_post_meta( $id, 've_' . $key, true );
}

/** Save details. Also used by the demo import. */
function vegam_events_save( $id, $data ) {
	foreach ( vegam_events_fields() as $key => $f ) {
		if ( ! isset( $data[ $key ] ) ) {
			continue;
		}
		$v = trim( (string) $data[ $key ] );
		switch ( $f[1] ) {
			case 'textarea':
				$v = sanitize_textarea_field( $v );
				break;
			case 'number':
				$v = '' === $v ? '' : (string) absint( $v );
				break;
			case 'color':
				$v = (string) sanitize_hex_color( $v );
				break;
			case 'scene':
				$v = array_key_exists( $v, vegam_events_scenes() ) ? $v : '';
				break;
			case 'cloth':
			case 'flowers':
				$v = array_key_exists( $v, vegam_events_choices( $f[1] ) ) ? $v : '';
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		if ( '' === $v && 'price' !== $key ) {
			delete_post_meta( $id, 've_' . $key );
		} else {
			update_post_meta( $id, 've_' . $key, wp_slash( 'price' === $key ? (string) (int) $v : $v ) );
		}
	}
}

add_action(
	'add_meta_boxes',
	function ( $type ) {
		if ( in_array( $type, array( 've_design', 'post' ), true ) ) {
			add_meta_box( 'vegam-events', 'post' === $type ? __( 'Picture for this tip', 'vegam-events' ) : __( 'Design details', 'vegam-events' ), 'vegam_events_box', $type, 'normal', 'high' );
		}
	}
);

function vegam_events_box( $post ) {
	wp_nonce_field( 'vegam_events_save', 'vegam_events_nonce' );
	echo '<style>#ve-f{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}#ve-f label{font-weight:600}#ve-f :is(input,textarea,select){width:100%;margin-top:4px;font-weight:400}#ve-f input[type=color]{height:38px;padding:3px}#ve-f .t{grid-column:1/-1}#ve-f small{display:block;font-weight:400;color:#646970}</style><div id="ve-f">';
	foreach ( vegam_events_fields() as $key => $f ) {
		if ( 'post' === $post->post_type && ! $f[2] ) {
			continue;
		}
		$v = vegam_events_get( $post->ID, $key );
		$n = 've[' . $key . ']';
		echo '<label' . ( 'textarea' === $f[1] ? ' class="t"' : '' ) . '>' . esc_html( $f[0] );
		if ( 'textarea' === $f[1] ) {
			echo '<textarea rows="6" name="' . esc_attr( $n ) . '">' . esc_textarea( $v ) . '</textarea>';
		} elseif ( in_array( $f[1], array( 'scene', 'cloth', 'flowers' ), true ) ) {
			$list = 'scene' === $f[1] ? array( '' => __( 'Featured image', 'vegam-events' ) ) + vegam_events_scenes() : wp_list_pluck( vegam_events_choices( $f[1] ), 0 );
			echo '<select name="' . esc_attr( $n ) . '">';
			foreach ( $list as $k => $label ) {
				echo '<option value="' . esc_attr( $k ) . '"' . selected( $v, (string) $k, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
		} else {
			echo '<input type="' . esc_attr( $f[1] ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( 'color' === $f[1] && ! $v ? '#ffdf8e' : $v ) . '">';
		}
		echo ( $f[3] ? '<small>' . esc_html( $f[3] ) . '</small>' : '' ) . '</label>';
	}
	echo '</div>';
}

function vegam_events_on_save( $id ) {
	if ( ! isset( $_POST['vegam_events_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vegam_events_nonce'] ), 'vegam_events_save' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
		return;
	}
	vegam_events_save( $id, isset( $_POST['ve'] ) ? map_deep( wp_unslash( (array) $_POST['ve'] ), 'strval' ) : array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is cleaned by its type in vegam_events_save().
}
add_action( 'save_post_ve_design', 'vegam_events_on_save' );
add_action( 'save_post_post', 'vegam_events_on_save' );

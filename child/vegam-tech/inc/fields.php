<?php
/**
 * "Post details" form under the post editor. No plugin needed.
 *
 * @package VegamTech
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Fields: key => label, input type, kinds that use it, help. */
function vegam_tech_fields() {
	$l = __( 'One per line.', 'vegam-tech' );
	$c = __( 'For phones. Used in the compare tool.', 'vegam-tech' );
	return array(
		'colour'  => array( __( 'Colour behind the picture', 'vegam-tech' ), 'color', 'review news howto', '' ),
		'fit'     => array( __( 'Main picture', 'vegam-tech' ), 'fit', 'review news howto', __( 'Cut-out: the product alone with a clear background.', 'vegam-tech' ) ),
		'top'     => array( __( 'Show at the top of the home page', 'vegam-tech' ), 'check', 'review', __( 'The newest four are shown.', 'vegam-tech' ) ),
		'product' => array( __( 'Product name', 'vegam-tech' ), 'text', 'review', '' ),
		'price'   => array( __( 'Price (₹)', 'vegam-tech' ), 'number', 'review', '' ),
		'buy_url' => array( __( 'Shop link', 'vegam-tech' ), 'url', 'review', __( 'Your affiliate link can go here.', 'vegam-tech' ) ),
		'scores'  => array( __( 'Scores out of 10', 'vegam-tech' ), 'textarea', 'review', $l . ' ' . __( 'Example: Camera | 8.5. The big score is their average.', 'vegam-tech' ) ),
		'good'    => array( __( 'What we like', 'vegam-tech' ), 'textarea', 'review', $l ),
		'bad'     => array( __( 'What we don’t like', 'vegam-tech' ), 'textarea', 'review', $l ),
		'verdict' => array( __( 'Should you buy it?', 'vegam-tech' ), 'textarea', 'review', __( 'Leave empty for a short answer based on the score.', 'vegam-tech' ) ),
		'display' => array( __( 'Screen size (inch)', 'vegam-tech' ), 'decimal', 'review', $c ),
		'hz'      => array( __( 'Refresh rate (Hz)', 'vegam-tech' ), 'number', 'review', $c ),
		'cam'     => array( __( 'Main camera (MP)', 'vegam-tech' ), 'number', 'review', $c ),
		'ram'     => array( __( 'Memory (GB)', 'vegam-tech' ), 'number', 'review', $c ),
		'gb'      => array( __( 'Storage (GB)', 'vegam-tech' ), 'number', 'review', $c ),
		'mah'     => array( __( 'Battery (mAh)', 'vegam-tech' ), 'number', 'review', $c ),
		'watt'    => array( __( 'Charging (W)', 'vegam-tech' ), 'number', 'review', $c ),
		'g'       => array( __( 'Weight (g)', 'vegam-tech' ), 'number', 'review', $c ),
		'hrs'     => array( __( 'Your battery test (hours)', 'vegam-tech' ), 'decimal', 'review', $c ),
		'specs'   => array( __( 'Other details', 'vegam-tech' ), 'textarea', 'review', $l . ' ' . __( 'Example: Water rating | IPX4', 'vegam-tech' ) ),
	);
}

function vegam_tech_get( $id, $key ) {
	return (string) get_post_meta( $id, 'vt_' . $key, true );
}

/** Kind of a post, from its category. */
function vegam_tech_kind( $id ) {
	foreach ( vegam_tech_kinds() as $kind => $k ) {
		if ( has_category( $k[0], $id ) ) {
			return $kind;
		}
	}
	return 'news';
}

/** "a | b" lines to rows. */
function vegam_tech_lines( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$out[] = array_map( 'trim', explode( '|', $line ) );
		}
	}
	return $out;
}

/** Scores as label => number from 0 to 10. */
function vegam_tech_scores( $id ) {
	$out = array();
	foreach ( vegam_tech_lines( vegam_tech_get( $id, 'scores' ) ) as $r ) {
		if ( isset( $r[1] ) && is_numeric( $r[1] ) ) {
			$out[ $r[0] ] = min( 10, max( 0, (float) $r[1] ) );
		}
	}
	return $out;
}

/** Save details. Also used by the demo import. */
function vegam_tech_save( $id, $data ) {
	foreach ( vegam_tech_fields() as $key => $f ) {
		if ( ! isset( $data[ $key ] ) ) {
			continue;
		}
		$v = trim( (string) $data[ $key ] );
		switch ( $f[1] ) {
			case 'textarea':
				$v = sanitize_textarea_field( $v );
				break;
			case 'url':
				$v = esc_url_raw( $v );
				break;
			case 'number':
				$v = '' === $v ? '' : (string) absint( $v );
				break;
			case 'decimal':
				$v = is_numeric( $v ) ? (string) abs( (float) $v ) : '';
				break;
			case 'color':
				$v = (string) sanitize_hex_color( $v );
				break;
			case 'fit':
				$v = 'cut' === $v ? 'cut' : 'photo';
				break;
			case 'check':
				$v = $v ? '1' : '';
				break;
			default:
				$v = sanitize_text_field( $v );
		}
		if ( '' === $v ) {
			delete_post_meta( $id, 'vt_' . $key );
		} else {
			update_post_meta( $id, 'vt_' . $key, wp_slash( $v ) );
		}
	}
	$s = vegam_tech_scores( $id );
	if ( $s ) {
		update_post_meta( $id, 'vt_total', number_format( array_sum( $s ) / count( $s ), 2, '.', '' ) );
	} else {
		delete_post_meta( $id, 'vt_total' );
	}
}

add_action(
	'add_meta_boxes_post',
	function () {
		add_meta_box( 'vegam-tech', __( 'Post details', 'vegam-tech' ), 'vegam_tech_box', 'post', 'normal', 'high' );
	}
);

function vegam_tech_box( $post ) {
	wp_nonce_field( 'vegam_tech_save', 'vegam_tech_nonce' );
	$new = 'auto-draft' === $post->post_status;
	$now = $new ? 'review' : vegam_tech_kind( $post->ID );
	echo '<style>#vt-f{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}#vt-f label{font-weight:600}#vt-f :is(input:not([type=checkbox]),textarea,select){width:100%;margin-top:4px;font-weight:400}#vt-f input[type=color]{height:38px;padding:3px}#vt-f .t{grid-column:1/-1}#vt-f small{display:block;font-weight:400;color:#646970}#vt-f [hidden]{display:none}</style><div id="vt-f">';
	echo '<label class="t">' . esc_html__( 'What is this post?', 'vegam-tech' ) . '<select name="vt_kind" id="vt-kind">';
	foreach ( vegam_tech_kinds() as $kind => $k ) {
		echo '<option value="' . esc_attr( $kind ) . '"' . selected( $now, $kind, false ) . '>' . esc_html( $k[2] ) . '</option>';
	}
	echo '</select><small>' . esc_html__( 'Then pick the product type in the post settings and set a featured image.', 'vegam-tech' ) . '</small></label>';
	foreach ( vegam_tech_fields() as $key => $f ) {
		$v = vegam_tech_get( $post->ID, $key );
		$n = 'vt[' . $key . ']';
		if ( $new && 'scores' === $key ) {
			$v = "Design | \nSpeed | \nCamera | \nBattery | \nValue | ";
		}
		echo '<label data-k="' . esc_attr( $f[2] ) . '"' . ( 'textarea' === $f[1] ? ' class="t"' : '' ) . '>' . esc_html( $f[0] );
		if ( 'textarea' === $f[1] ) {
			echo '<textarea rows="4" name="' . esc_attr( $n ) . '">' . esc_textarea( $v ) . '</textarea>';
		} elseif ( 'fit' === $f[1] ) {
			echo '<select name="' . esc_attr( $n ) . '"><option value="photo">' . esc_html__( 'Full photo', 'vegam-tech' ) . '</option><option value="cut"' . selected( $v, 'cut', false ) . '>' . esc_html__( 'Product cut-out', 'vegam-tech' ) . '</option></select>';
		} elseif ( 'check' === $f[1] ) {
			echo '<input type="hidden" name="' . esc_attr( $n ) . '" value=""> <input type="checkbox" name="' . esc_attr( $n ) . '" value="1"' . checked( $v, '1', false ) . '>';
		} elseif ( 'decimal' === $f[1] ) {
			echo '<input type="number" step="0.1" name="' . esc_attr( $n ) . '" value="' . esc_attr( $v ) . '">';
		} else {
			echo '<input type="' . esc_attr( $f[1] ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( 'color' === $f[1] && ! $v ? '#a8dcff' : $v ) . '">';
		}
		echo ( $f[3] ? '<small>' . esc_html( $f[3] ) . '</small>' : '' ) . '</label>';
	}
	echo '</div><script>(()=>{const s=document.getElementById("vt-kind"),f=()=>document.querySelectorAll("#vt-f [data-k]").forEach(l=>l.hidden=!l.dataset.k.split(" ").includes(s.value));s.onchange=f;f()})()</script>';
}

add_action(
	'save_post_post',
	function ( $id ) {
		if ( ! isset( $_POST['vegam_tech_nonce'], $_POST['vt_kind'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vegam_tech_nonce'] ), 'vegam_tech_save' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
			return;
		}
		$kinds = vegam_tech_kinds();
		$kind  = sanitize_key( $_POST['vt_kind'] );
		if ( ! isset( $kinds[ $kind ] ) ) {
			return;
		}
		// Keep the person's other categories, but only one kind.
		$slugs = wp_list_pluck( $kinds, 0 );
		$keep  = array();
		foreach ( wp_get_post_categories( $id, array( 'fields' => 'all' ) ) as $c ) {
			if ( ! in_array( $c->slug, $slugs, true ) && (int) get_option( 'default_category' ) !== $c->term_id ) {
				$keep[] = $c->term_id;
			}
		}
		$cat = get_category_by_slug( $kinds[ $kind ][0] );
		if ( $cat ) {
			$keep[] = $cat->term_id;
		}
		wp_set_post_categories( $id, $keep );
		vegam_tech_save( $id, isset( $_POST['vt'] ) ? map_deep( wp_unslash( (array) $_POST['vt'] ), 'strval' ) : array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is cleaned by its type in vegam_tech_save().
	}
);

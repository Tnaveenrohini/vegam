<?php
/**
 * "Job details" form under the post editor. No plugin needed.
 *
 * @package VegamJobs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Fields: key => label, input type, kinds that use it, help. */
function vegam_jobs_fields() {
	$lines = __( 'One per line.', 'vegam-jobs' );
	return array(
		'org'        => array( __( 'Organisation', 'vegam-jobs' ), 'text', 'job admit result syllabus', '' ),
		'role'       => array( __( 'Post or exam name', 'vegam-jobs' ), 'text', 'job admit result syllabus', '' ),
		'notice'     => array( __( 'Notice date', 'vegam-jobs' ), 'date', 'job', '' ),
		'start'      => array( __( 'Apply from', 'vegam-jobs' ), 'date', 'job', '' ),
		'end'        => array( __( 'Last date', 'vegam-jobs' ), 'date', 'job', '' ),
		'exam'       => array( __( 'Exam date', 'vegam-jobs' ), 'date', 'job admit', '' ),
		'age_min'    => array( __( 'Lowest age', 'vegam-jobs' ), 'number', 'job', '' ),
		'age_max'    => array( __( 'Highest age', 'vegam-jobs' ), 'number', 'job', '' ),
		'pay'        => array( __( 'Pay', 'vegam-jobs' ), 'text', 'job', '' ),
		'fee'        => array( __( 'Fee, General and OBC (₹)', 'vegam-jobs' ), 'number', 'job', __( 'Leave empty when there is no fee.', 'vegam-jobs' ) ),
		'fee_other'  => array( __( 'Fee, SC, ST and disability (₹)', 'vegam-jobs' ), 'number', 'job', __( '0 means no fee.', 'vegam-jobs' ) ),
		'vacancies'  => array( __( 'Vacancies', 'vegam-jobs' ), 'textarea', 'job', $lines . ' ' . __( 'Example: Clerk, Telangana | 140', 'vegam-jobs' ) ),
		'selection'  => array( __( 'Selection steps', 'vegam-jobs' ), 'textarea', 'job', $lines ),
		'minutes'    => array( __( 'Exam time in minutes', 'vegam-jobs' ), 'number', 'syllabus', '' ),
		'subjects'   => array( __( 'Subjects', 'vegam-jobs' ), 'textarea', 'syllabus', $lines . ' ' . __( 'Example: English | 30 | 30 | Reading, grammar (subject | questions | marks | topics)', 'vegam-jobs' ) ),
		'cutoff'     => array( __( 'Cut-off marks out of 100', 'vegam-jobs' ), 'textarea', 'result', $lines . ' ' . __( 'Example: General | 88', 'vegam-jobs' ) ),
		'steps'      => array( __( 'Steps for the reader', 'vegam-jobs' ), 'textarea', 'job admit result', $lines . ' ' . __( 'Leave empty to show the usual steps.', 'vegam-jobs' ) ),
		'apply_url'  => array( __( 'Main button link (apply, download or result)', 'vegam-jobs' ), 'url', 'job admit result syllabus', '' ),
		'notice_url' => array( __( 'Notice or merit list PDF link', 'vegam-jobs' ), 'url', 'job result', '' ),
		'site_url'   => array( __( 'Official website', 'vegam-jobs' ), 'url', 'job', '' ),
	);
}

function vegam_jobs_get( $id, $key ) {
	return (string) get_post_meta( $id, 'vj_' . $key, true );
}

/** Kind of a post, from its category. */
function vegam_jobs_kind( $id ) {
	foreach ( vegam_jobs_kinds() as $kind => $k ) {
		if ( has_category( $k[0], $id ) ) {
			return $kind;
		}
	}
	return 'tip';
}

/** "a | b" lines to rows. */
function vegam_jobs_lines( $text ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $line ) {
		if ( '' !== trim( $line ) ) {
			$out[] = array_map( 'trim', explode( '|', $line ) );
		}
	}
	return $out;
}

/** Save details. Also used by the demo import. */
function vegam_jobs_save( $id, $data ) {
	foreach ( vegam_jobs_fields() as $key => $f ) {
		if ( ! isset( $data[ $key ] ) ) {
			continue;
		}
		$v = (string) $data[ $key ];
		if ( 'textarea' === $f[1] ) {
			$v = sanitize_textarea_field( $v );
		} elseif ( 'url' === $f[1] ) {
			$v = esc_url_raw( $v );
		} elseif ( 'number' === $f[1] ) {
			$v = '' === trim( $v ) ? '' : (string) absint( $v );
		} elseif ( 'date' === $f[1] ) {
			$v = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? $v : '';
		} else {
			$v = sanitize_text_field( $v );
		}
		if ( '' === $v ) {
			delete_post_meta( $id, 'vj_' . $key );
		} else {
			update_post_meta( $id, 'vj_' . $key, wp_slash( $v ) );
		}
	}
	$total = 0;
	foreach ( vegam_jobs_lines( vegam_jobs_get( $id, 'vacancies' ) ) as $row ) {
		$total += isset( $row[1] ) ? (int) preg_replace( '/\D/', '', $row[1] ) : 0;
	}
	update_post_meta( $id, 'vj_total', $total );
	// Sorting and filters use these three, so they always have a value.
	$end = vegam_jobs_get( $id, 'end' );
	$min = vegam_jobs_get( $id, 'age_min' );
	$max = vegam_jobs_get( $id, 'age_max' );
	update_post_meta( $id, 'vj_sort', $end ? $end : '9999-12-31' );
	update_post_meta( $id, 'vj_lo', '' === $min ? 0 : $min );
	update_post_meta( $id, 'vj_hi', '' === $max ? 99 : $max );
}

add_action(
	'add_meta_boxes_post',
	function () {
		add_meta_box( 'vegam-jobs', __( 'Job details', 'vegam-jobs' ), 'vegam_jobs_box', 'post', 'normal', 'high' );
	}
);

function vegam_jobs_box( $post ) {
	wp_nonce_field( 'vegam_jobs_save', 'vegam_jobs_nonce' );
	$now = 'auto-draft' === $post->post_status ? 'job' : vegam_jobs_kind( $post->ID );
	echo '<style>#vj-f{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}#vj-f label{font-weight:600}#vj-f :is(input,textarea,select){width:100%;margin-top:4px;font-weight:400}#vj-f .t{grid-column:1/-1}#vj-f small{display:block;font-weight:400;color:#646970}</style><div id="vj-f">';
	echo '<label class="t">' . esc_html__( 'What is this post?', 'vegam-jobs' ) . '<select name="vj_kind" id="vj-kind">';
	foreach ( vegam_jobs_kinds() as $kind => $k ) {
		echo '<option value="' . esc_attr( $kind ) . '"' . selected( $now, $kind, false ) . '>' . esc_html( $k[2] ) . '</option>';
	}
	echo '</select><small>' . esc_html__( 'Then pick the sector, study and place in the post settings.', 'vegam-jobs' ) . '</small></label>';
	foreach ( vegam_jobs_fields() as $key => $f ) {
		$v = vegam_jobs_get( $post->ID, $key );
		echo '<label data-k="' . esc_attr( $f[2] ) . '"' . ( 'textarea' === $f[1] ? ' class="t"' : '' ) . '>' . esc_html( $f[0] );
		if ( 'textarea' === $f[1] ) {
			echo '<textarea rows="4" name="vj[' . esc_attr( $key ) . ']">' . esc_textarea( $v ) . '</textarea>';
		} else {
			echo '<input type="' . esc_attr( $f[1] ) . '" name="vj[' . esc_attr( $key ) . ']" value="' . esc_attr( $v ) . '">';
		}
		echo ( $f[3] ? '<small>' . esc_html( $f[3] ) . '</small>' : '' ) . '</label>';
	}
	echo '</div><script>(()=>{const s=document.getElementById("vj-kind"),f=()=>document.querySelectorAll("#vj-f [data-k]").forEach(l=>l.hidden=!l.dataset.k.split(" ").includes(s.value));s.onchange=f;f()})()</script><style>#vj-f [hidden]{display:none}</style>';
}

add_action(
	'save_post_post',
	function ( $id ) {
		if ( ! isset( $_POST['vegam_jobs_nonce'], $_POST['vj_kind'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vegam_jobs_nonce'] ), 'vegam_jobs_save' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
			return;
		}
		$kinds = vegam_jobs_kinds();
		$kind  = sanitize_key( $_POST['vj_kind'] );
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
		vegam_jobs_save( $id, isset( $_POST['vj'] ) ? map_deep( wp_unslash( (array) $_POST['vj'] ), 'strval' ) : array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- each field is cleaned by its type in vegam_jobs_save().
	}
);

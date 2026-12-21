<?php
/**
 * Small helpers that write core block markup for the patterns.
 *
 * @package VegamSports
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Block comment attributes, safe inside HTML comments. */
function vegam_sports_attrs( $a ) {
	return serialize_block_attributes( $a );
}

/** Group block. */
function vegam_sports_group( $class, $inner, $tag = 'div' ) {
	$a = array( 'className' => $class );
	if ( 'div' !== $tag ) {
		$a['tagName'] = $tag;
	}
	return '<!-- wp:group ' . vegam_sports_attrs( $a ) . " -->\n<" . $tag . ' class="wp-block-group ' . esc_attr( $class ) . '">' . $inner . '</' . $tag . ">\n<!-- /wp:group -->\n\n";
}

/** Section heading with a line and a "See more" button. */
function vegam_sports_head( $title, $url = '', $level = 2 ) {
	$h = '<!-- wp:heading {"level":' . (int) $level . "} -->\n<h" . (int) $level . ' class="wp-block-heading">' . esc_html( $title ) . '</h' . (int) $level . ">\n<!-- /wp:heading -->\n\n";
	if ( $url ) {
		$h .= "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_url( $url ) . '">' . esc_html__( 'See more', 'vegam-sports' ) . "</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
	}
	return vegam_sports_group( 'sh', $h );
}

/** What one post looks like: card, row, rev (picture on the right), over (title on the picture), story, lead. */
function vegam_sports_item( $type ) {
	$img   = "<!-- wp:post-featured-image {\"isLink\":true} /-->\n\n";
	$date  = "<!-- wp:post-date {\"className\":\"meta\"} /-->\n\n";
	$title = '<!-- wp:post-title {"level":' . ( 'lead' === $type ? 2 : 3 ) . ",\"isLink\":true} /-->\n\n";
	$by    = vegam_sports_group( 'meta', "<!-- wp:paragraph -->\n<p>" . esc_html__( 'By', 'vegam-sports' ) . "</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:post-author-name {\"isLink\":true} /-->\n\n<!-- wp:paragraph -->\n<p>|</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:post-date /-->" );
	switch ( $type ) {
		case 'row':
			return $img . vegam_sports_group( 'it', $title . $date );
		case 'rev':
			return vegam_sports_group( 'it', $title . $date ) . $img;
		case 'over':
			return $img . vegam_sports_group( 'it', $date . $title );
		case 'story':
			return $img . vegam_sports_group( 'it', $title );
		default:
			return $img . vegam_sports_group( 'it', $title . $by );
	}
}

/** A post query. */
function vegam_sports_query( $query, $class, $type, $extra = '' ) {
	static $n = 100;
	$query += array(
		'perPage'  => 3,
		'pages'    => 0,
		'offset'   => 0,
		'postType' => 'post',
		'order'    => 'desc',
		'orderBy'  => 'date',
		'inherit'  => false,
	);
	$a      = array(
		'queryId' => ++$n,
		'query'   => $query,
	);
	return '<!-- wp:query ' . vegam_sports_attrs( $a ) . " -->\n<div class=\"wp-block-query\"><!-- wp:post-template " . vegam_sports_attrs( array( 'className' => $class ) ) . " -->\n" . vegam_sports_item( $type ) . "<!-- /wp:post-template -->\n\n" . $extra . "</div>\n<!-- /wp:query -->\n\n";
}

/** The main list on archives, with page numbers. */
function vegam_sports_list() {
	$page = "<!-- wp:query-pagination {\"className\":\"pg\"} -->\n<!-- wp:query-pagination-numbers /-->\n\n<!-- wp:query-pagination-next {\"label\":\"" . esc_attr__( 'Next', 'vegam-sports' ) . "\"} /-->\n<!-- /wp:query-pagination -->\n\n";
	return vegam_sports_query( array( 'inherit' => true ), 'list', 'list', $page );
}

/** Category by slug. */
function vegam_sports_cat( $slug ) {
	$t = get_category_by_slug( $slug );
	return $t ? $t : null;
}

/** Categories for menus: the sports ones in order, or else the fullest ones on the site. */
function vegam_sports_cats() {
	$out = array_filter( array_map( 'vegam_sports_cat', array( 'cricket', 't20', 'football', 'kabaddi', 'badminton' ) ) );
	return $out ? $out : get_categories(
		array(
			'number'  => 5,
			'orderby' => 'count',
			'order'   => 'DESC',
		)
	);
}

/** URL of the posts page. */
function vegam_sports_latest_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/' );
}

/** One navigation link block. */
function vegam_sports_link( $label, $url, $more = array() ) {
	return '<!-- wp:navigation-link ' . vegam_sports_attrs( array( 'label' => $label, 'url' => $url ) + $more ) . " /-->\n";
}

/** Main menu. */
function vegam_sports_menu() {
	$blog = (int) get_option( 'page_for_posts' );
	$out  = vegam_sports_link( __( 'Latest', 'vegam-sports' ), vegam_sports_latest_url(), $blog ? array( 'type' => 'page', 'id' => $blog, 'kind' => 'post-type' ) : array() );
	foreach ( vegam_sports_cats() as $c ) {
		$out .= vegam_sports_link( $c->name, get_category_link( $c ), array( 'type' => 'category', 'id' => $c->term_id, 'kind' => 'taxonomy' ) );
	}
	$s = get_page_by_path( 'web-stories' );
	if ( $s ) {
		$out .= vegam_sports_link( $s->post_title, get_permalink( $s ), array( 'type' => 'page', 'id' => $s->ID, 'kind' => 'post-type' ) );
	}
	return '<!-- wp:navigation {"overlayMenu":"never","className":"vs-nav","ariaLabel":"' . esc_attr__( 'Main', 'vegam-sports' ) . "\"} -->\n" . $out . "<!-- /wp:navigation -->\n";
}

/** List block of links. */
function vegam_sports_ul( $links, $class ) {
	$li = '';
	foreach ( $links as $l ) {
		$li .= "<!-- wp:list-item -->\n<li><a href=\"" . esc_url( $l[1] ) . '">' . esc_html( $l[0] ) . "</a></li>\n<!-- /wp:list-item -->\n";
	}
	return $li ? '<!-- wp:list ' . vegam_sports_attrs( array( 'className' => $class ) ) . " -->\n<ul class=\"wp-block-list " . esc_attr( $class ) . '">' . $li . "</ul>\n<!-- /wp:list -->\n" : '';
}

/** Topic links under the header: posts and pages of the demo, or else the site's own tags. */
function vegam_sports_topics() {
	$out  = array( array( __( 'Latest news', 'vegam-sports' ), vegam_sports_latest_url() ) );
	$find = array(
		'final-preview'              => __( 'T20 final', 'vegam-sports' ),
		'net-run-rate-explained'     => __( 'Net run rate', 'vegam-sports' ),
		'nellore-derby-late-goal'    => __( 'Coastal derby', 'vegam-sports' ),
		'telugu-training-tips'       => 'తెలుగు',
		'kabaddi-rules-beginners'    => __( 'Kabaddi rules', 'vegam-sports' ),
		'badminton-open-title'       => __( 'Deccan Open', 'vegam-sports' ),
	);
	foreach ( $find as $slug => $label ) {
		$p = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $p ) {
			$out[] = array( $label, get_permalink( $p ) );
		}
	}
	if ( count( $out ) > 1 ) {
		$out[] = array( __( 'Our writer', 'vegam-sports' ), get_author_posts_url( (int) $p->post_author ) );
	} else {
		foreach ( get_tags( array( 'number' => 8, 'orderby' => 'count', 'order' => 'DESC' ) ) as $t ) {
			$out[] = array( $t->name, get_tag_link( $t ) );
		}
	}
	foreach ( array( 'about' => __( 'About', 'vegam-sports' ), 'contact' => __( 'Contact', 'vegam-sports' ) ) as $slug => $label ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$out[] = array( $label, get_permalink( $p ) );
		}
	}
	return vegam_sports_ul( $out, 'w subs' );
}

/** Footer link lists. */
function vegam_sports_links( $what ) {
	$out = array();
	if ( 'cats' === $what ) {
		foreach ( vegam_sports_cats() as $c ) {
			$out[] = array( $c->name, get_category_link( $c ) );
		}
	} else {
		foreach ( array( 'about', 'contact', 'disclaimer', 'privacy' ) as $slug ) {
			$p = get_page_by_path( $slug );
			if ( $p ) {
				$out[] = array( $p->post_title, get_permalink( $p ) );
			}
		}
	}
	return vegam_sports_ul( $out, 'fl' );
}

/** Home page sections. A section is left out when its category does not exist. */
function vegam_sports_home() {
	$q    = 'vegam_sports_query';
	$in   = function ( $c, $per, $offset = 0 ) {
		return array(
			'perPage'  => $per,
			'offset'   => $offset,
			'taxQuery' => array( 'category' => array( $c->term_id ) ),
		);
	};
	$cr   = vegam_sports_cat( 'cricket' );
	$t20  = vegam_sports_cat( 't20' );
	$foot = vegam_sports_cat( 'football' );
	$page = get_page_by_path( 'web-stories' );

	$out = vegam_sports_group(
		'sec first',
		vegam_sports_head( __( 'Latest news', 'vegam-sports' ), vegam_sports_latest_url() ) . vegam_sports_group(
			'g1',
			$q( array( 'perPage' => 1 ), 'cards big', 'lead' ) . $q( array( 'perPage' => 3, 'offset' => 1 ), 'rows', 'row' ) . $q( array( 'perPage' => 3, 'offset' => 4 ), 'rows', 'row' )
		),
		'section'
	);
	if ( $t20 ) {
		$side = $q( $in( $t20, 1, 3 ), 'rows', 'row' ) . ( $cr ? $q( $in( $cr, 2, 2 ), 'rows', 'row' ) : '' );
		$out .= vegam_sports_group( 'sec', vegam_sports_head( $t20->name, get_category_link( $t20 ) ) . vegam_sports_group( 'g2', $q( $in( $t20, 2, 1 ), 'cards g2c', 'card' ) . vegam_sports_group( 'stack', $side ) ), 'section' );
	}
	if ( $foot ) {
		$out .= vegam_sports_group( 'sec', vegam_sports_head( $foot->name, get_category_link( $foot ) ) . $q( $in( $foot, 4 ), 'cards g4', 'card' ), 'section' );
	}
	$arrow = function ( $d, $label, $sign ) {
		return "<!-- wp:html -->\n<button class=\"arr " . ( $d > 0 ? 'n' : 'p' ) . '" type="button" data-go="' . $d . '" aria-label="' . esc_attr( $label ) . '">' . $sign . "</button>\n<!-- /wp:html -->\n\n";
	};
	$out  .= vegam_sports_group( 'sec', vegam_sports_head( __( 'Web stories', 'vegam-sports' ), $page ? get_permalink( $page ) : '' ) . vegam_sports_group( 'car', $arrow( -1, __( 'Previous stories', 'vegam-sports' ), '‹' ) . $q( array( 'perPage' => 10 ), 'strip stories', 'story' ) . $arrow( 1, __( 'Next stories', 'vegam-sports' ), '›' ) ), 'section' );

	$cols = '';
	foreach ( array( 'cricket', 'kabaddi', 'badminton' ) as $slug ) {
		$c = vegam_sports_cat( $slug );
		if ( ! $c ) {
			continue;
		}
		$own  = min( 4, max( 1, (int) $c->count ) );
		$col  = vegam_sports_head( $c->name, get_category_link( $c ) ) . $q( $in( $c, 1 ), 'over', 'over' );
		$col .= $own > 1 ? $q( $in( $c, 3, 1 ), 'rows rev', 'rev' ) : '';
		if ( $own < 4 ) {
			$col .= $q(
				array(
					'perPage'     => 4 - $own,
					'vegamSports' => 'fill',
					'vegamSkip'   => array_values( array_filter( array( $c->term_id, $t20 ? $t20->term_id : 0 ) ) ),
				),
				'rows rev',
				'rev'
			);
		}
		$cols .= vegam_sports_group( 'col', $col );
	}
	return $out . ( $cols ? vegam_sports_group( 'sec g3', $cols, 'section' ) : '' );
}

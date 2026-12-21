<?php
/**
 * Small helpers that print block markup for Vegam patterns.
 * Each business page pattern reuses these with its own words.
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hero: eyebrow, big heading, line of text, two buttons, and a colour panel.
 *
 * @param array $a eyebrow, title, text, primary, secondary, emoji, from, to.
 */
function vegam_block_hero( $a ) {
	$a = wp_parse_args(
		$a,
		array(
			'eyebrow'   => '',
			'title'     => '',
			'text'      => '',
			'primary'   => __( 'Call now', 'vegam' ),
			'secondary' => __( 'Order on WhatsApp', 'vegam' ),
			'emoji'     => '🍽️',
			'from'      => '#ffb38a',
			'to'        => '#e4572e',
		)
	);
	$grad = sprintf( 'linear-gradient(135deg,%s 0%%,%s 100%%)', sanitize_hex_color( $a['from'] ), sanitize_hex_color( $a['to'] ) );
	ob_start();
	?>
<!-- wp:group {"align":"full","className":"vegam-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull vegam-hero has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:paragraph {"textColor":"primary","style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.08em"}},"fontSize":"small"} -->
<p class="has-primary-color has-text-color has-small-font-size" style="font-weight:700;letter-spacing:0.08em;text-transform:uppercase"><?php echo esc_html( $a['eyebrow'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html( $a['title'] ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} -->
<p class="has-muted-color has-text-color has-large-font-size"><?php echo esc_html( $a['text'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#call"><?php echo esc_html( $a['primary'] ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"secondary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#whatsapp"><?php echo esc_html( $a['secondary'] ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:group {"className":"vegam-hero-art","style":{"color":{"gradient":"<?php echo esc_attr( $grad ); ?>"},"border":{"radius":"24px"},"dimensions":{"minHeight":"300px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group vegam-hero-art has-background" style="border-radius:24px;background:<?php echo esc_attr( $grad ); ?>;min-height:300px"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"6rem","lineHeight":"1"}}} -->
<p class="has-text-align-center" style="font-size:6rem;line-height:1"><?php echo esc_html( $a['emoji'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Section heading with optional intro.
 */
function vegam_block_section_title( $title, $intro = '' ) {
	ob_start();
	?>
<!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html( $title ); ?></h2>
<!-- /wp:heading -->
	<?php if ( $intro ) : ?>

<!-- wp:paragraph {"align":"center","textColor":"muted"} -->
<p class="has-text-align-center has-muted-color has-text-color"><?php echo esc_html( $intro ); ?></p>
<!-- /wp:paragraph -->
	<?php endif; ?>
	<?php
	return ob_get_clean();
}

/**
 * Cards: each item is array( name, text, price ). Price may be empty.
 */
function vegam_block_cards( $title, $intro, $items ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title, $intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?>

<!-- wp:columns {"className":"vegam-cards","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns vegam-cards">
	<?php foreach ( $items as $item ) : ?>
<!-- wp:column {"backgroundColor":"surface","style":{"border":{"radius":"14px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}}} -->
<div class="wp-block-column has-surface-background-color has-background" style="border-radius:14px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $item[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html( $item[1] ); ?></p>
<!-- /wp:paragraph -->
		<?php if ( ! empty( $item[2] ) ) : ?>

<!-- wp:paragraph {"textColor":"primary","style":{"typography":{"fontWeight":"800"}},"fontSize":"large"} -->
<p class="has-primary-color has-text-color has-large-font-size" style="font-weight:800"><?php echo esc_html( $item[2] ); ?></p>
<!-- /wp:paragraph -->
		<?php endif; ?></div>
<!-- /wp:column -->
	<?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Feature row: each item is array( emoji, title, text ).
 */
function vegam_block_features( $title, $items ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"surface","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:columns -->
<div class="wp-block-columns">
	<?php foreach ( $items as $item ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"style":{"typography":{"fontSize":"2.5rem","lineHeight":"1"}}} -->
<p style="font-size:2.5rem;line-height:1"><?php echo esc_html( $item[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html( $item[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php echo esc_html( $item[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
	<?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Opening hours table: rows are array( day, time ).
 */
function vegam_block_timings( $title, $rows ) {
	ob_start();
	?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:table {"className":"is-style-stripes"} -->
<figure class="wp-block-table is-style-stripes"><table><tbody><?php foreach ( $rows as $row ) : ?><tr><td><?php echo esc_html( $row[0] ); ?></td><td><?php echo esc_html( $row[1] ); ?></td></tr><?php endforeach; ?></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Testimonials: items are array( quote, name ).
 */
function vegam_block_testimonials( $title, $items ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:columns -->
<div class="wp-block-columns">
	<?php foreach ( $items as $item ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php echo esc_html( $item[0] ); ?></p>
<!-- /wp:paragraph --><cite><?php echo esc_html( $item[1] ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->
	<?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * FAQ with details blocks: items are array( question, answer ).
 */
function vegam_block_faq( $title, $items ) {
	ob_start();
	?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php foreach ( $items as $item ) : ?>

<!-- wp:details {"className":"vegam-faq"} -->
<details class="wp-block-details vegam-faq"><summary><?php echo esc_html( $item[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $item[1] ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
	<?php endforeach; ?></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Contact band with Call and WhatsApp buttons.
 */
function vegam_block_cta( $title, $text ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"primary","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-primary-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:heading {"textAlign":"center","level":2} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html( $title ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html( $text ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background wp-element-button" href="#call"><?php esc_html_e( 'Call now', 'vegam' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"backgroundColor":"secondary"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="#whatsapp"><?php esc_html_e( 'WhatsApp us', 'vegam' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Latest posts as a 3-card grid.
 */
function vegam_block_latest_posts( $title ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:query {"queryId":9,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"vegam-mini-cards","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"14px"}}} /-->

<!-- wp:post-terms {"term":"category","className":"vegam-badge","fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":18,"textColor":"muted","fontSize":"small"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Term id for a category slug, or 0 when the site has no such category.
 */
function vegam_cat_id( $slug ) {
	if ( ! $slug ) {
		return 0;
	}
	$term = get_term_by( 'slug', $slug, 'category' );
	return $term ? (int) $term->term_id : 0;
}

/**
 * Query attributes as JSON. Filters by category when the site has it.
 */
function vegam_query_json( $qid, $count, $offset = 0, $cat_slug = '' ) {
	$q = array(
		'perPage'  => (int) $count,
		'pages'    => 0,
		'offset'   => (int) $offset,
		'postType' => 'post',
		'order'    => 'desc',
		'orderBy'  => 'date',
		'inherit'  => false,
	);
	$cat = vegam_cat_id( $cat_slug );
	if ( $cat ) {
		$q['taxQuery'] = array( 'category' => array( $cat ) );
	}
	return wp_json_encode(
		array(
			'queryId' => (int) $qid,
			'query'   => $q,
		)
	);
}

/**
 * Breaking news strip: a label and a moving line of headlines.
 */
function vegam_block_ticker( $label, $items ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","className":"vegam-ticker","style":{"spacing":{"padding":{"top":"0.6rem","bottom":"0.6rem"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull vegam-ticker has-base-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:0.6rem;padding-bottom:0.6rem"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"vegam-ticker-label","backgroundColor":"primary","textColor":"base","fontSize":"small"} -->
<p class="vegam-ticker-label has-base-color has-primary-background-color has-text-color has-background has-small-font-size"><?php echo esc_html( $label ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vegam-ticker-line","fontSize":"small"} -->
<p class="vegam-ticker-line has-small-font-size"><span><?php echo esc_html( implode( '   •   ', $items ) ); ?></span></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * News top story with a side list of the next stories.
 */
function vegam_block_news_lead( $title, $cat_slug = '', $qid = 21 ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","className":"vegam-news-lead","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull vegam-news-lead" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"className":"vegam-rule-title","fontSize":"large"} -->
<h2 class="wp-block-heading vegam-rule-title has-large-font-size"><?php echo esc_html( $title ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:query <?php echo vegam_query_json( $qid, 1, 0, $cat_slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON from integers. ?> -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"14px"}}} /-->

<!-- wp:post-terms {"term":"category","className":"vegam-badge","fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"excerptLength":30,"textColor":"muted"} /-->

<!-- wp:post-date {"textColor":"muted","fontSize":"small"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:query <?php echo vegam_query_json( $qid + 1, 4, 1, $cat_slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON from integers. ?> -->
<div class="wp-block-query"><!-- wp:post-template {"className":"vegam-news-list"} -->
<!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"left":"0.85rem"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","style":{"border":{"radius":"10px"}}} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66%"} -->
<div class="wp-block-column" style="flex-basis:66%"><!-- wp:post-title {"level":4,"isLink":true,"style":{"typography":{"fontSize":"1rem","lineHeight":"1.3"}}} /-->

<!-- wp:post-date {"textColor":"muted","fontSize":"small"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Post grid with a ruled heading.
 */
function vegam_block_post_grid( $title, $offset = 0, $count = 6, $cols = 3, $qid = 31, $cat_slug = '', $surface = false ) {
	$bg_attr  = $surface ? ',"backgroundColor":"surface"' : '';
	$bg_class = $surface ? ' has-surface-background-color has-background' : '';
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}}<?php echo $bg_attr; // phpcs:ignore ?>,"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull<?php echo esc_attr( $bg_class ); ?>" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"className":"vegam-rule-title","fontSize":"large"} -->
<h2 class="wp-block-heading vegam-rule-title has-large-font-size"><?php echo esc_html( $title ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query <?php echo vegam_query_json( $qid, $count, $offset, $cat_slug ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> -->
<div class="wp-block-query"><!-- wp:post-template {"className":"vegam-mini-cards","layout":{"type":"grid","columnCount":<?php echo (int) $cols; ?>}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"12px"}}} /-->

<!-- wp:post-terms {"term":"category","className":"vegam-badge","fontSize":"small"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"fontSize":"1.125rem","lineHeight":"1.3"}}} /-->

<!-- wp:post-date {"textColor":"muted","fontSize":"small"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"textColor":"muted"} -->
<p class="has-muted-color has-text-color"><?php esc_html_e( 'Your posts will show here once you publish them.', 'vegam' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Product or package cards: items are array( emoji, name, text, price, old price ).
 * $button is the label of each card's button.
 */
function vegam_block_products( $title, $intro, $items, $button, $from = '#ffe1cc', $to = '#ffb38a' ) {
	$grad = sprintf( 'linear-gradient(135deg,%s 0%%,%s 100%%)', sanitize_hex_color( $from ), sanitize_hex_color( $to ) );
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title, $intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:columns {"className":"vegam-cards vegam-cards-5 vegam-products"} -->
<div class="wp-block-columns vegam-cards vegam-cards-5 vegam-products">
	<?php foreach ( $items as $item ) : ?>
<!-- wp:column {"backgroundColor":"surface","style":{"border":{"radius":"14px"},"spacing":{"padding":{"top":"0.75rem","bottom":"1rem","left":"0.75rem","right":"0.75rem"}}}} -->
<div class="wp-block-column has-surface-background-color has-background" style="border-radius:14px;padding-top:0.75rem;padding-right:0.75rem;padding-bottom:1rem;padding-left:0.75rem"><!-- wp:group {"className":"vegam-product-art","style":{"color":{"gradient":"<?php echo esc_attr( $grad ); ?>"},"border":{"radius":"10px"},"dimensions":{"minHeight":"150px"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group vegam-product-art has-background" style="border-radius:10px;background:<?php echo esc_attr( $grad ); ?>;min-height:150px"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"3.5rem","lineHeight":"1"}}} -->
<p class="has-text-align-center" style="font-size:3.5rem;line-height:1"><?php echo esc_html( $item[0] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem","lineHeight":"1.3"}}} -->
<h3 class="wp-block-heading" style="font-size:1.05rem;line-height:1.3"><?php echo esc_html( $item[1] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $item[2] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"vegam-price"} -->
<p class="vegam-price"><strong><?php echo esc_html( $item[3] ); ?></strong><?php if ( ! empty( $item[4] ) ) : ?> <s><?php echo esc_html( $item[4] ); ?></s><?php endif; ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100,"fontSize":"small"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 has-custom-font-size has-small-font-size"><a class="wp-block-button__link wp-element-button" href="#whatsapp"><?php echo esc_html( $button ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->
	<?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Picture tiles: items are array( emoji, label, from, to ). For categories, galleries and work.
 */
function vegam_block_tiles( $title, $intro, $items, $surface = false ) {
	$bg_attr  = $surface ? ',"backgroundColor":"surface"' : '';
	$bg_class = $surface ? ' has-surface-background-color has-background' : '';
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}}<?php echo $bg_attr; // phpcs:ignore ?>,"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull<?php echo esc_attr( $bg_class ); ?>" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title, $intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:group {"className":"vegam-tiles","layout":{"type":"grid","minimumColumnWidth":"150px"}} -->
<div class="wp-block-group vegam-tiles">
	<?php
	foreach ( $items as $item ) :
		$g = sprintf( 'linear-gradient(135deg,%s 0%%,%s 100%%)', sanitize_hex_color( $item[2] ), sanitize_hex_color( $item[3] ) );
		?>
<!-- wp:group {"className":"vegam-tile","style":{"color":{"gradient":"<?php echo esc_attr( $g ); ?>"},"border":{"radius":"16px"},"dimensions":{"minHeight":"150px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"1rem","right":"1rem"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"left","verticalAlignment":"space-between"}} -->
<div class="wp-block-group vegam-tile has-background" style="border-radius:16px;background:<?php echo esc_attr( $g ); ?>;min-height:150px;padding-top:1rem;padding-right:1rem;padding-bottom:1rem;padding-left:1rem"><!-- wp:paragraph {"style":{"typography":{"fontSize":"2.5rem","lineHeight":"1"}}} -->
<p style="font-size:2.5rem;line-height:1"><?php echo esc_html( $item[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}}} -->
<p style="font-weight:700"><?php echo esc_html( $item[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Big numbers row: items are array( number, label ).
 */
function vegam_block_stats( $items ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","className":"vegam-stats","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast","textColor":"base","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull vegam-stats has-base-color has-contrast-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"isStackedOnMobile":false} -->
<div class="wp-block-columns is-not-stacked-on-mobile">
	<?php foreach ( $items as $item ) : ?>
<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"clamp(1.5rem, 5vw, 2.75rem)","fontWeight":"800","lineHeight":"1.1"}}} -->
<p class="has-text-align-center" style="font-size:clamp(1.5rem, 5vw, 2.75rem);font-weight:800;line-height:1.1"><?php echo esc_html( $item[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","fontSize":"small"} -->
<p class="has-text-align-center has-small-font-size"><?php echo esc_html( $item[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
	<?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Table with a heading row; the last cell of each row can be a link.
 * $rows are arrays of cells; when $link is set, the last cell becomes a link with that text.
 */
function vegam_block_link_table( $title, $intro, $headers, $rows, $link = '' ) {
	ob_start();
	?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"960px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:heading {"className":"vegam-rule-title","fontSize":"large"} -->
<h2 class="wp-block-heading vegam-rule-title has-large-font-size"><?php echo esc_html( $title ); ?></h2>
<!-- /wp:heading -->
	<?php if ( $intro ) : ?>

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php echo esc_html( $intro ); ?></p>
<!-- /wp:paragraph -->
	<?php endif; ?>

<!-- wp:table {"className":"is-style-stripes vegam-link-table"} -->
<figure class="wp-block-table is-style-stripes vegam-link-table"><table><thead><tr><?php foreach ( $headers as $h ) : ?><th><?php echo esc_html( $h ); ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach ( $rows as $row ) : ?><tr><?php foreach ( $row as $i => $cell ) : ?><td><?php if ( $link && count( $row ) - 1 === $i ) : ?><a href="#"><?php echo esc_html( $link ); ?></a><?php else : ?><?php echo esc_html( $cell ); ?><?php endif; ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Quote cards, each with a button that shares the quote on WhatsApp.
 * Items are array( quote, author ).
 */
function vegam_block_quotes( $title, $items ) {
	ob_start();
	?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><?php echo vegam_block_section_title( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

<!-- wp:group {"className":"vegam-quotes","layout":{"type":"grid","minimumColumnWidth":"260px"}} -->
<div class="wp-block-group vegam-quotes">
	<?php foreach ( $items as $item ) : ?>
<!-- wp:group {"className":"vegam-quote-card","backgroundColor":"surface","style":{"border":{"radius":"16px"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","left":"1.25rem","right":"1.25rem"}}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group vegam-quote-card has-surface-background-color has-background" style="border-radius:16px;padding-top:1.25rem;padding-right:1.25rem;padding-bottom:1.25rem;padding-left:1.25rem"><!-- wp:paragraph {"style":{"typography":{"fontSize":"1.2rem","fontWeight":"600","lineHeight":"1.5"}}} -->
<p style="font-size:1.2rem;font-weight:600;line-height:1.5">“<?php echo esc_html( $item[0] ); ?>”</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size">— <?php echo esc_html( $item[1] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"secondary","fontSize":"small"} -->
<div class="wp-block-button has-custom-font-size has-small-font-size"><a class="wp-block-button__link has-secondary-background-color has-background wp-element-button" href="<?php echo esc_url( 'https://wa.me/?text=' . rawurlencode( $item[0] ) ); ?>"><?php esc_html_e( 'Share on WhatsApp', 'vegam' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
	<?php endforeach; ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

/**
 * Search box band.
 */
function vegam_block_search( $label, $placeholder ) {
	ob_start();
	?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"720px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:search {"label":"<?php echo esc_attr( $label ); ?>","placeholder":"<?php echo esc_attr( $placeholder ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'vegam' ); ?>","className":"vegam-big-search"} /--></div>
<!-- /wp:group -->
	<?php
	return ob_get_clean();
}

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

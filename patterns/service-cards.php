<?php
/**
 * Title: Service or menu cards
 * Slug: vegam/service-cards
 * Categories: vegam-local, services
 * Keywords: cards, menu, price, services
 * Description: Three cards with a name, a short line and a price.
 *
 * @package Vegam
 */

$vegam_cards = array(
	array( __( 'Plate idli', 'vegam' ), __( '4 idli with chutney and sambar', 'vegam' ), '₹40' ),
	array( __( 'Masala dosa', 'vegam' ), __( 'Crispy dosa with potato curry', 'vegam' ), '₹60' ),
	array( __( 'Full meals', 'vegam' ), __( 'Rice, dal, curry, curd', 'vegam' ), '₹90' ),
);
?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:columns -->
	<div class="wp-block-columns">
	<?php foreach ( $vegam_cards as $vegam_card ) : ?>
		<!-- wp:column {"backgroundColor":"surface","style":{"border":{"radius":"12px"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}}} -->
		<div class="wp-block-column has-surface-background-color has-background" style="border-radius:12px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $vegam_card[0] ); ?></h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted"} -->
			<p class="has-muted-color has-text-color"><?php echo esc_html( $vegam_card[1] ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"700"}},"fontSize":"large"} -->
			<p class="has-large-font-size" style="font-weight:700"><?php echo esc_html( $vegam_card[2] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->

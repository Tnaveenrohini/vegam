<?php
/**
 * Title: Service or menu cards
 * Slug: vegam/service-cards
 * Categories: vegam-local, services
 * Keywords: cards, menu, price, services
 *
 * @package Vegam
 */

echo vegam_block_cards( __( 'Our menu', 'vegam' ), __( 'Made fresh every day.', 'vegam' ), array(
	array( __( 'Plate idli', 'vegam' ), __( '4 idli with chutney and sambar', 'vegam' ), '₹40' ),
	array( __( 'Masala dosa', 'vegam' ), __( 'Crispy dosa with potato curry', 'vegam' ), '₹60' ),
	array( __( 'Full meals', 'vegam' ), __( 'Rice, dal, curry, curd', 'vegam' ), '₹90' ),
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

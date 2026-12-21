<?php
/**
 * Title: Customer reviews
 * Slug: vegam/testimonials
 * Categories: vegam-local, testimonials
 *
 * @package Vegam
 */

echo vegam_block_testimonials( __( 'What customers say', 'vegam' ), array(
	array( __( 'Sample review: replace this with words from a real customer.', 'vegam' ), __( 'Customer name', 'vegam' ) ),
	array( __( 'Sample review: say what they liked, in their own words.', 'vegam' ), __( 'Customer name', 'vegam' ) ),
	array( __( 'Sample review: keep it short and true.', 'vegam' ), __( 'Customer name', 'vegam' ) ),
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

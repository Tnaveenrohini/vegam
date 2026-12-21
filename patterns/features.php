<?php
/**
 * Title: Why choose us
 * Slug: vegam/features
 * Categories: vegam-local, featured
 *
 * @package Vegam
 */

echo vegam_block_features( __( 'Why people choose us', 'vegam' ), array(
	array( '⚡', __( 'Quick service', 'vegam' ), __( 'Your order is ready in minutes, not hours.', 'vegam' ) ),
	array( '🧼', __( 'Clean and safe', 'vegam' ), __( 'Clean kitchen, fresh stock, every single day.', 'vegam' ) ),
	array( '💸', __( 'Fair prices', 'vegam' ), __( 'Honest rates, no hidden charges. Pay by UPI or cash.', 'vegam' ) ),
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

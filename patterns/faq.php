<?php
/**
 * Title: Questions and answers
 * Slug: vegam/faq
 * Categories: vegam-local, text
 *
 * @package Vegam
 */

echo vegam_block_faq( __( 'Questions people ask', 'vegam' ), array(
	array( __( 'Do you deliver?', 'vegam' ), __( 'Yes, within 3 km. Message us on WhatsApp with your order and address.', 'vegam' ) ),
	array( __( 'How can I pay?', 'vegam' ), __( 'UPI, cash, or card at the counter.', 'vegam' ) ),
	array( __( 'Can I order for a function?', 'vegam' ), __( 'Yes. Tell us the date and number of people two days ahead.', 'vegam' ) ),
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

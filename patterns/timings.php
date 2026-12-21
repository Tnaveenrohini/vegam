<?php
/**
 * Title: Opening hours
 * Slug: vegam/timings
 * Categories: vegam-local
 * Keywords: hours, timings, open
 *
 * @package Vegam
 */

echo vegam_block_timings( __( 'Opening hours', 'vegam' ), array(
	array( __( 'Monday to Friday', 'vegam' ), __( '6:00 AM to 10:00 PM', 'vegam' ) ),
	array( __( 'Saturday', 'vegam' ), __( '6:00 AM to 11:00 PM', 'vegam' ) ),
	array( __( 'Sunday', 'vegam' ), __( '7:00 AM to 1:00 PM', 'vegam' ) ),
) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

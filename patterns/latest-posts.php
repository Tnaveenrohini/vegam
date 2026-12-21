<?php
/**
 * Title: Latest posts grid
 * Slug: vegam/latest-posts
 * Categories: vegam-local, query
 *
 * @package Vegam
 */

echo vegam_block_latest_posts( __( 'From our blog', 'vegam' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- helpers escape every string.

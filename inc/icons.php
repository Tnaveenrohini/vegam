<?php
/**
 * Vegam two-tone SVG icons. Each icon is a soft fill shape and a line drawing.
 *
 * @package Vegam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon paths: name => array( fill path, line path ).
 * @return array
 */
function vegam_icon_paths() {
	return array(
		'home' => array( 'M4 10.5 12 4l8 6.5V20H4z', 'M4 10.5 12 4l8 6.5M6 9v11h12V9M10 20v-5h4v5' ),
		'briefcase' => array( 'M3 8h18v11H3z', 'M3 8h18v11H3zM9 8V5.5h6V8M3 13h18M11 12h2v2h-2z' ),
		'ticket' => array( 'M3 7h18v3a2 2 0 0 0 0 4v3H3v-3a2 2 0 0 0 0-4z', 'M3 7h18v3a2 2 0 0 0 0 4v3H3v-3a2 2 0 0 0 0-4zM14 7v10' ),
		'trophy' => array( 'M7 4h10v5a5 5 0 0 1-10 0z', 'M7 4h10v5a5 5 0 0 1-10 0zM7 6H4a3 3 0 0 0 3 4M17 6h3a3 3 0 0 1-3 4M12 14v3M8 20h8M9 20l1-3h4l1 3' ),
		'key' => array( 'M8 10a4 4 0 1 1 0 .01z', 'M12 10h8l-2 2 2 2M15 10v3M8 6a4 4 0 1 0 .01 0zM7 10h.01' ),
		'book' => array( 'M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z', 'M5 17V4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3 3 3 0 0 1 3-3h11M9 8h6' ),
		'cap' => array( 'M2 9l10-5 10 5-10 5z', 'M2 9l10-5 10 5-10 5zM6 11v5c3 2.5 9 2.5 12 0v-5M22 9v5' ),
		'bell' => array( 'M6 16V11a6 6 0 0 1 12 0v5l1.5 2h-15z', 'M6 16V11a6 6 0 0 1 12 0v5l1.5 2h-15zM10 21h4' ),
		'flask' => array( 'M6 20l4.5-9V4h3v7L18 20z', 'M9 4h6M10.5 4v7L6 20h12l-4.5-9V4M8 15h8' ),
		'board' => array( 'M3 4h18v12H3z', 'M3 4h18v12H3zM7 20l3-4M17 20l-3-4M7 8h6M7 11h10' ),
		'wrench' => array( 'M14 4a5 5 0 0 0 5 7l-9 9-3-3 9-9a5 5 0 0 0-2-4z', 'M15 3a5 5 0 0 0 6 6l-2.5-.5-3 3-11 11-3-3 11-11 3-3z' ),
		'bolt' => array( 'M13 2 4 14h7l-1 8 9-12h-7z', 'M13 2 4 14h7l-1 8 9-12h-7z' ),
		'bat' => array( 'M15 3l6 6-9 9-6-6z', 'M15 3l6 6-9 9-6-6zM6 12l-3.5 3.5a1.5 1.5 0 0 0 2 2L8 14M18 18.5a2 2 0 1 0 .01 0' ),
		'users' => array( 'M4 20a5 5 0 0 1 10 0z', 'M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM2 20a7 7 0 0 1 14 0M16 4.5a3.5 3.5 0 0 1 0 6.5M18 13.5A6.5 6.5 0 0 1 22 20' ),
		'ball' => array( 'M12 3a9 9 0 1 0 .01 0z', 'M12 3a9 9 0 1 0 .01 0zM12 8l4 3-1.5 4.5h-5L8 11zM12 3v5M16 11l4.5-1.5M14.5 15.5l2.5 4M9.5 15.5 7 19.5M8 11 3.5 9.5' ),
		'shuttle' => array( 'M6 14l4 4 9-12-1-1z', 'M5 19a2 2 0 1 0 0-.01zM6.5 17.5 10 14M10 14 18 5l1 1-9 8zM13 11l-3-3M16 8l-3-3' ),
		'hockey' => array( 'M5 3l9 14h5v3h-7L3 5z', 'M5 3l8.5 14H19v3h-7L3 5M18 15h.01' ),
		'pawn' => array( 'M8 20h8l-1-6H9z', 'M12 4a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM10 9h4l1 5H9zM7 20h10l-1-3H8z' ),
		'live' => array( 'M12 9a3 3 0 1 0 .01 0z', 'M12 9a3 3 0 1 0 .01 0zM7 7a7 7 0 0 0 0 10M17 7a7 7 0 0 1 0 10M4.5 4.5a10.5 10.5 0 0 0 0 15M19.5 4.5a10.5 10.5 0 0 1 0 15' ),
		'calendar' => array( 'M3 6h18v15H3z', 'M3 6h18v15H3zM3 10h18M8 3v5M16 3v5M7 14h2M11 14h2M15 14h2M7 17h2M11 17h2' ),
		'chart' => array( 'M4 20V10h4v10zM10 20V4h4v16zM16 20v-7h4v7z', 'M3 20h18M5 20V10h3v10M10.5 20V4h3v16M16 20v-7h3v7' ),
		'star' => array( 'M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z', 'M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z' ),
		'mobile' => array( 'M7 2h10v20H7z', 'M7 2h10v20H7zM11 18h2M10 5h4' ),
		'headphones' => array( 'M4 14h4v6H4zM16 14h4v6h-4z', 'M4 18v-5a8 8 0 0 1 16 0v5M4 14h4v6H4zM16 14h4v6h-4z' ),
		'laptop' => array( 'M5 5h14v10H5z', 'M5 5h14v10H5zM2 19h20l-2-4H4z' ),
		'robot' => array( 'M12 4a8 8 0 1 0 .01 0z', 'M12 4a8 8 0 1 0 .01 0zM12 8a4 4 0 1 0 .01 0zM12 4V2M17 18l1.5 2M7 18l-1.5 2' ),
		'pot' => array( 'M4 10h16v6a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z', 'M4 10h16v6a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM2 10h20M9 10V7a3 3 0 0 1 6 0v3M9 4V3M15 4V3' ),
		'flame' => array( 'M12 22a7 7 0 0 0 7-7c0-5-5-7-5-12-3 2-5 5-5 8-1-1-2-2-2-3-2 2-2 4-2 7a7 7 0 0 0 7 7z', 'M12 22a7 7 0 0 0 7-7c0-5-5-7-5-12-3 2-5 5-5 8-1-1-2-2-2-3-2 2-2 4-2 7a7 7 0 0 0 7 7zM12 22a3 3 0 0 1-3-3c0-2 3-4 3-4s3 2 3 4a3 3 0 0 1-3 3z' ),
		'search' => array( 'M10.5 4a6.5 6.5 0 1 0 .01 0z', 'M10.5 4a6.5 6.5 0 1 0 .01 0zM15.5 15.5 21 21' ),
		'bank' => array( 'M3 9l9-5 9 5z', 'M3 9l9-5 9 5zM5 9v9M9.5 9v9M14.5 9v9M19 9v9M3 21h18M3 18h18' ),
		'trend' => array( 'M3 17l6-6 4 4 8-8v6', 'M3 17l6-6 4 4 8-8M15 7h6v6M3 21h18' ),
		'shield' => array( 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z', 'M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6zM8.5 12l2.5 2.5 4.5-5' ),
		'receipt' => array( 'M5 3h14v18l-2.5-1.5L14 21l-2-1.5L10 21l-2.5-1.5L5 21z', 'M5 3h14v18l-2.5-1.5L14 21l-2-1.5L10 21l-2.5-1.5L5 21zM9 8h6M9 12h6M9 16h3' ),
		'house' => array( 'M3 11l9-7 9 7v9H3z', 'M3 11l9-7 9 7M5 9.5V20h14V9.5M10 20v-6h4v6' ),
		'card' => array( 'M2 6h20v12H2z', 'M2 6h20v12H2zM2 10h20M6 15h4' ),
		'calc' => array( 'M5 3h14v18H5z', 'M5 3h14v18H5zM8 6h8v4H8zM8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01' ),
		'news' => array( 'M4 4h13v16H6a2 2 0 0 1-2-2z', 'M17 8h3v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4h13v14a2 2 0 0 0 2 2M8 8h5v4H8zM8 15h6' ),
		'film' => array( 'M3 9h18v11H3z', 'M3 9h18v11H3zM3 9l2-5 4 1-2 4M9 5l4 1-2 3M13 6l4 1-2 2M17 7l4 1v1' ),
		'tv' => array( 'M3 6h18v12H3z', 'M3 6h18v12H3zM8 21h8M12 18v3M8 2l4 4 4-4' ),
		'coins' => array( 'M9 9a6 3 0 1 0 .01 0z', 'M3 6c0 1.7 2.7 3 6 3s6-1.3 6-3-2.7-3-6-3-6 1.3-6 3zM3 6v4c0 1.7 2.7 3 6 3M3 10v4c0 1.7 2.7 3 6 3M15 12c0 1.7 2.7 3 3 3M9 13c0-1.7 2.7-3 6-3s6 1.3 6 3-2.7 3-6 3-6-1.3-6-3zM9 13v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5' ),
		'toolbox' => array( 'M3 9h18v11H3z', 'M3 9h18v11H3zM8 9V6h8v3M3 14h18M10 13v2M14 13v2' ),
		'cake' => array( 'M4 12h16v8H4z', 'M4 12h16v8H4zM4 16c2 1.5 4-1.5 6 0s4-1.5 6 0 4-1.5 4 0M12 12V8M12 5a1 1 0 0 0 1-1c0-1-1-2-1-2s-1 1-1 2a1 1 0 0 0 1 1z' ),
		'percent' => array( 'M7 4a3 3 0 1 0 .01 0zM17 14a3 3 0 1 0 .01 0z', 'M19 5 5 19M7 4a3 3 0 1 0 .01 0zM17 14a3 3 0 1 0 .01 0z' ),
		'pen' => array( 'M4 20l1-5L16 4l4 4L9 19z', 'M4 20l1-5L16 4l4 4L9 19zM13.5 6.5l4 4M4 20h16' ),
		'qr' => array( 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3z', 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM18 18h3v3h-3zM18 14h3M14 18v3' ),
		'image' => array( 'M3 5h18v14H3z', 'M3 5h18v14H3zM3 16l5-5 4 4 3-3 6 6M15.5 8.5a1.5 1.5 0 1 0 .01 0' ),
		'file' => array( 'M6 2h9l5 5v15H6z', 'M6 2h9l5 5v15H6zM15 2v5h5M9 13h6M9 17h6' ),
		'type' => array( 'M4 5h16v4H4z', 'M4 7V5h16v2M12 5v14M9 19h6' ),
		'heart' => array( 'M12 20s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6.5-8 11-8 11z', 'M12 20s-8-4.5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6.5-8 11-8 11z' ),
		'sprout' => array( 'M12 20v-8M12 12c0-4 3-7 8-7 0 5-3 7-8 7z', 'M12 20v-8M12 12c0-4 3-7 8-7 0 5-3 7-8 7zM12 14c0-3-2-5-6-5 0 4 2 5 6 5zM7 20h10' ),
		'sun' => array( 'M12 7a5 5 0 1 0 .01 0z', 'M12 7a5 5 0 1 0 .01 0zM12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4' ),
		'hands' => array( 'M3 11l5-5 4 3 4-3 5 5-9 9z', 'M3 11l5-5 4 3M21 11l-5-5-4 3-3 3 2 2 3-2 3 3M3 11l9 9 4-4M8 15l2 2M10.5 12.5l2 2' ),
		'quote' => array( 'M4 7h6v6H4zM14 7h6v6h-6z', 'M4 13V7h6v6c0 3-2 5-5 5M14 13V7h6v6c0 3-2 5-5 5' ),
		'check' => array( 'M12 3a9 9 0 1 0 .01 0z', 'M12 3a9 9 0 1 0 .01 0zM8 12l3 3 5-6' ),
		'download' => array( 'M5 16h14v4H5z', 'M12 3v12M7 10l5 5 5-5M4 16v4h16v-4' ),
		'globe' => array( 'M12 3a9 9 0 1 0 .01 0z', 'M12 3a9 9 0 1 0 .01 0zM3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18' ),
		'megaphone' => array( 'M3 10h4l10-5v14L7 14H3z', 'M3 10h4l10-5v14L7 14H3zM7 14l2 6h3l-2-6M20 9v6' ),
		'pkg' => array( 'M3 7l9-4 9 4v10l-9 4-9-4z', 'M3 7l9-4 9 4-9 4zM3 7v10l9 4 9-4V7M12 11v10M7.5 5l9 4' ),
		'code' => array( 'M3 5h18v14H3z', 'M3 5h18v14H3zM9 10l-2 2 2 2M15 10l2 2-2 2M13 9l-2 6' ),
		'play' => array( 'M8 5l11 7-11 7z', 'M12 3a9 9 0 1 0 .01 0zM10 8.5v7l6-3.5z' ),
		'cart' => array( 'M6 6h15l-2 8H8z', 'M2 3h3l3 11h11l2-8H6M9 20a1 1 0 1 0 .01 0M18 20a1 1 0 1 0 .01 0' ),
		'lock' => array( 'M5 11h14v10H5z', 'M5 11h14v10H5zM8 11V8a4 4 0 0 1 8 0v3M12 15v2' ),
		'mail' => array( 'M3 5h18v14H3z', 'M3 5h18v14H3zM3 6l9 7 9-7' ),
		'rupee' => array( 'M12 3a9 9 0 1 0 .01 0z', 'M8 7h8M8 10h8M11 7c4 0 4 6 0 6H8.5l5 5' ),
		'windows' => array( 'M3 5l8-1v8H3zM13 4l8-1v9h-8zM3 13h8v8l-8-1zM13 13h8v9l-8-1z', 'M3 5l8-1v8H3zM13 4l8-1v9h-8zM3 13h8v8l-8-1zM13 13h8v9l-8-1z' ),
		'android' => array( 'M5 10h14v8H5z', 'M5 10a7 7 0 0 1 14 0zM5 10h14v8H5zM9 18v3M15 18v3M2 11v5M22 11v5M7 3l1.5 2.5M17 3l-1.5 2.5M9.5 7h.01M14.5 7h.01' ),
		'apple' => array( 'M12 7c-2-1.5-7-1-7 5 0 4 3 9 5 9 1 0 1.5-.5 2-.5s1 .5 2 .5c2 0 5-5 5-9 0-6-5-6.5-7-5z', 'M12 7c-2-1.5-7-1-7 5 0 4 3 9 5 9 1 0 1.5-.5 2-.5s1 .5 2 .5c2 0 5-5 5-9 0-6-5-6.5-7-5zM12 7c0-2 1-4 3-4' ),
		'terminal' => array( 'M3 4h18v16H3z', 'M3 4h18v16H3zM7 9l3 3-3 3M12 15h5' ),
		'virus' => array( 'M12 6a6 6 0 1 0 .01 0z', 'M12 6a6 6 0 1 0 .01 0zM12 2v4M12 18v4M2 12h4M18 12h4M5 5l3 3M16 16l3 3M5 19l3-3M16 8l3-3M10 10h.01M14 13h.01' ),
		'map' => array( 'M3 6l6-2 6 2 6-2v14l-6 2-6-2-6 2z', 'M3 6l6-2 6 2 6-2v14l-6 2-6-2-6 2zM9 4v14M15 6v14' ),
		'cloud' => array( 'M7 18a4 4 0 0 1-.5-8A6 6 0 0 1 18 9a4.5 4.5 0 0 1 0 9z', 'M7 18a4 4 0 0 1-.5-8A6 6 0 0 1 18 9a4.5 4.5 0 0 1 0 9zM9 21l1-2M13 21l1-2' ),
		'pin' => array( 'M12 21s7-6 7-12a7 7 0 0 0-14 0c0 6 7 12 7 12z', 'M12 21s7-6 7-12a7 7 0 0 0-14 0c0 6 7 12 7 12zM12 6.5a2.5 2.5 0 1 0 .01 0' ),
		'layers' => array( 'M12 3l9 5-9 5-9-5z', 'M12 3l9 5-9 5-9-5zM3 12l9 5 9-5M3 16l9 5 9-5' ),
		'copy' => array( 'M8 8h12v12H8z', 'M8 8h12v12H8zM4 16V4h12' ),
		'share' => array( 'M18 3a3 3 0 1 0 .01 0zM6 9a3 3 0 1 0 .01 0zM18 15a3 3 0 1 0 .01 0z', 'M18 3a3 3 0 1 0 .01 0zM6 9a3 3 0 1 0 .01 0zM18 15a3 3 0 1 0 .01 0zM8.6 10.5l6.8-4M8.6 13.5l6.8 4' ),
		'whatsapp' => array( 'M12 3a9 9 0 0 0-7.7 13.6L3 21l4.5-1.2A9 9 0 1 0 12 3z', 'M12 3a9 9 0 0 0-7.7 13.6L3 21l4.5-1.2A9 9 0 1 0 12 3zM9 8c0 4 3 7 7 7l1-2-2-1-1 1c-1.5-.5-2.5-1.5-3-3l1-1-1-2z' ),
		'rocket' => array( 'M12 15l-3-3c2-6 6-9 12-9 0 6-3 10-9 12z', 'M12 15l-3-3c2-6 6-9 12-9 0 6-3 10-9 12zM9 12H5l2-4h5M12 15v4l4-2v-5M6 18c-1 1-2 3-2 3s2-1 3-2' ),
		'target' => array( 'M12 3a9 9 0 1 0 .01 0z', 'M12 3a9 9 0 1 0 .01 0zM12 7a5 5 0 1 0 .01 0zM12 11a1 1 0 1 0 .01 0' ),
		'at' => array( 'M12 8a4 4 0 1 0 .01 0z', 'M12 8a4 4 0 1 0 .01 0zM16 12v1.5a2.5 2.5 0 0 0 5 0V12a9 9 0 1 0-3.5 7.1' ),
		'user' => array( 'M12 4a4 4 0 1 0 .01 0z', 'M12 4a4 4 0 1 0 .01 0zM4 21a8 8 0 0 1 16 0' ),
		'clock' => array( 'M12 3a9 9 0 1 0 .01 0z', 'M12 3a9 9 0 1 0 .01 0zM12 7v5l3 2' ),
		'menu' => array( '', 'M4 7h16M4 12h16M4 17h16' ),
		'scissors' => array( 'M6 3a3 3 0 1 0 .01 0zM6 15a3 3 0 1 0 .01 0z', 'M6 3a3 3 0 1 0 .01 0zM6 15a3 3 0 1 0 .01 0zM8.5 7.5 20 19M8.5 16.5 20 5' ),
		'music' => array( 'M9 6l11-3v12M9 6v12', 'M9 18a3 3 0 1 1-3-3h3zM20 15a3 3 0 1 1-3-3h3zM9 18V6l11-3v12M9 10l11-3' ),
	);
}

/**
 * One icon as inline SVG.
 * @param string $name  Icon name.
 * @param string $class Extra class.
 * @return string
 */
function vegam_icon( $name, $class = '' ) {
	$paths = vegam_icon_paths();
	if ( empty( $paths[ $name ] ) ) {
		$name = 'star';
	}
	$p   = $paths[ $name ];
	$out = '<svg class="vi ' . esc_attr( $class ) . '" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">';
	if ( $p[0] ) {
		$out .= '<path d="' . esc_attr( $p[0] ) . '" fill="currentColor" opacity=".18"/>';
	}
	$out .= '<path d="' . esc_attr( $p[1] ) . '" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	return $out;
}

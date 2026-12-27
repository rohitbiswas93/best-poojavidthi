<?php
/**
 * Inline SVG icons (stroke style). No icon fonts, no CDN.
 *
 * @package PoojaVidhi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Icon markup map (inner SVG markup keyed by icon name).
 *
 * @return array<string,string>
 */
function pv_icon_paths() {
	$paths = array(
		'search'        => '<circle cx="11" cy="11" r="7.5"/><path d="m21 21-4.3-4.3"/>',
		'close'         => '<path d="M18 6 6 18M6 6l12 12"/>',
		'menu'          => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
		'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
		'arrow-right'   => '<path d="M5 12h14M12 5l7 7-7 7"/>',
		'arrow-up'      => '<path d="m5 12 7-7 7 7M12 19V5"/>',
		'check'         => '<path d="M20 6 9 17l-5-5"/>',
		'check-circle'  => '<circle cx="12" cy="12" r="9.5"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',

		'sun'           => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M6.3 17.7l-1.4 1.4M19.1 4.9l-1.4 1.4"/>',
		'moon'          => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
		'star'          => '<path d="m12 2.5 3 6.2 6.8 1-5 4.8 1.2 6.8L12 17.9l-6 3.4 1.2-6.8-5-4.8 6.8-1z"/>',
		'clock'         => '<circle cx="12" cy="12" r="9.5"/><path d="M12 6.5V12l3.5 2"/>',
		'play'          => '<circle cx="12" cy="12" r="9.5"/><path d="m10 8.5 5.5 3.5-5.5 3.5z"/>',
		'pause'         => '<circle cx="12" cy="12" r="9.5"/><path d="M10 9v6M14 9v6"/>',
		'book'          => '<path d="M2 4h6a4 4 0 0 1 4 4v12a3 3 0 0 0-3-3H2zM22 4h-6a4 4 0 0 0-4 4v12a3 3 0 0 1 3-3h7z"/>',
		'calendar'      => '<rect x="3" y="4.5" width="18" height="17" rx="2"/><path d="M16 2.5v4M8 2.5v4M3 10h18"/>',
		'temple'        => '<path d="M3 21h18M5 21V11M19 21V11M2.5 11 12 3.5 21.5 11M9.5 21v-6h5v6"/>',
		'home'          => '<path d="m3 10 9-7 9 7v10a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 20z"/><path d="M9.5 21.5v-7h5v7"/>',
		'flame'         => '<path d="M12 22a7 7 0 0 0 7-7c0-3-2-5-3.5-7-.8-1-1.2-2.4-1.5-4-2.8 1.6-4 4-4 6.5-1.5-.5-2.5-1.5-3-3-1.7 2-2 4-2 5.5a7 7 0 0 0 7 9z"/>',
		'droplet'       => '<path d="M12 22a7 7 0 0 0 7-7c0-4-4-7.5-7-13-3 5.5-7 9-7 13a7 7 0 0 0 7 7z"/>',
		'lotus'         => '<path d="M12 20c-4-1.8-6.5-5-6.5-9.5C8.5 10.5 11 12 12 14.5c1-2.5 3.5-4 6.5-4C18.5 15 16 18.2 12 20z"/><path d="M12 14.5c-1.8-2.2-1.8-6 0-9.5 1.8 3.5 1.8 7.3 0 9.5z"/><path d="M3 15c1.5 2.5 4 4.3 7 5M21 15c-1.5 2.5-4 4.3-7 5"/>',
		'sparkles'      => '<path d="M12 3l1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8zM19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/>',
		'mail'          => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/>',
		'phone'         => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
		'pin'           => '<path d="M12 21.5s7-6 7-11.5a7 7 0 0 0-14 0c0 5.5 7 11.5 7 11.5z"/><circle cx="12" cy="10" r="2.5"/>',
		'share'         => '<circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="m8.2 10.8 7.6-3.6M8.2 13.2l7.6 3.6"/>',
		'video'         => '<rect x="2.5" y="5" width="13" height="14" rx="2"/><path d="m15.5 10 6-3v10l-6-3"/>',
		'bell'          => '<path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10.3 20a2 2 0 0 0 3.4 0"/>',
		'praying'       => '<path d="M12 3v7M9 10h6M8 21l-1-8 5-3 5 3-1 8z"/>',
		'dharmachakra'  => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2"/><path d="M12 3v7M12 14v7M3 12h7M14 12h7M5.6 5.6l5 5M13.4 13.4l5 5M18.4 5.6l-5 5M10.6 13.4l-5 5"/>',
		'gopuram'       => '<path d="M3 21h18M5 21l1.5-5h11L19 21M7 16l1-4h8l1 4M9 12l.8-3.5h4.4L15 12M10.5 8.5 11.3 5h1.4l.8 3.5M12 5V2.5"/>',
		'leaf'          => '<path d="M5 19C4 11 9 4 20 4c0 11-6 16-13 15M5 19l8-8"/>',
		'gem'           => '<path d="m6 3h12l4 6-10 12L2 9zM2 9h20M9 3l-1 6 4 12 4-12-1-6"/>',
		'camera'        => '<path d="M3 8a2 2 0 0 1 2-2h2l1.5-2h7L17 6h2a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><circle cx="12" cy="13" r="3.5"/>',
		'images'        => '<rect x="3" y="5" width="14" height="14" rx="2"/><path d="m3 15 4-4 5 5M17 9h4v10H7"/>',
		'heart'         => '<path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.5A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z"/>',
		'users'         => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>',
		'handshake'     => '<path d="m3 12 5-5 4 3 4-3 5 5-9 8z"/>',
		'award'         => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 7 5-3 5 3-1.5-7"/>',
		'shield'        => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/>',
		'map'           => '<path d="M9 4 3 6v14l6-2 6 2 6-2V4l-6 2z"/><path d="M9 4v14M15 6v14"/>',
		'mountain'      => '<path d="m3 20 6-11 4 6 3-4 5 9z"/>',
		'seedling'      => '<path d="M12 21v-9M12 12c0-4-3-6-7-6 0 4 3 6 7 6zM12 14c0-3 2-5 6-5 0 3-2 5-6 5z"/>',
		'gift'          => '<rect x="3" y="8" width="18" height="5" rx="1"/><path d="M5 13v8h14v-8M12 8v13M12 8S10 3 7.5 4.5 8 8 12 8zm0 0s2-5 4.5-3.5S16 8 12 8z"/>',
		'lightbulb'     => '<path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.5.4.5 1.1.5 2.1h6c0-1 0-1.7.5-2.1A6 6 0 0 0 12 3z"/>',
		'hourglass'     => '<path d="M6 3h12M6 21h12M7 3c0 5 5 6 5 9s-5 4-5 9M17 3c0 5-5 6-5 9s5 4 5 9"/>',
		'ticket'        => '<path d="M3 8a2 2 0 0 0 0 8v2h18v-2a2 2 0 0 1 0-8V6H3zM14 6v12"/>',
		'comments'      => '<path d="M4 5h12v9H9l-4 3v-3H4zM18 9h2v9h-1v3l-4-3h-4"/>',
		'quote'         => '<path d="M5 17c0-4 1-7 4-9M13 17c0-4 1-7 4-9M4 17h6v-5H4zM12 17h6v-5h-6z"/>',
		'question'      => '<circle cx="12" cy="12" r="9.5"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7M12 17v.2"/>',
		'info'          => '<circle cx="12" cy="12" r="9.5"/><path d="M12 11v6M12 7.5v.2"/>',
		'external'      => '<path d="M14 4h6v6M20 4 10 14M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/>',
		'filter'        => '<path d="M3 5h18l-7 8v6l-4-2v-4z"/>',
		'expand'        => '<path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>',
		'globe'         => '<circle cx="12" cy="12" r="9.5"/><path d="M2.5 12h19M12 2.5c3 3 3 16 0 19M12 2.5c-3 3-3 16 0 19"/>',

		/* =========================================================
		 * SOCIAL / PLATFORM ICONS
		 * Modern platforms only — no obsolete networks.
		 * ========================================================= */

		'facebook' => '<path d="M14 8h3V4h-3c-3.3 0-5 1.7-5 5v3H6v4h3v6h4v-6h3.5l.5-4H13V9c0-.7.3-1 1-1z"/>',

		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',

		'x' => '<path d="M5 4h4.5l3.1 4.2L16.2 4H19l-5.1 6.1L19.5 20H15l-3.7-5-4.6 5H4l5.2-6.3z"/>',

		'twitter' => '<path d="M19.6 7.1v.5c0 5.1-3.9 11-11 11-2.2 0-4.2-.6-5.9-1.7h.9c1.8 0 3.5-.6 4.8-1.6-1.7 0-3.1-1.1-3.6-2.6.3.1.7.1 1 .1.5 0 .9-.1 1.3-.2-1.8-.4-3.1-2-3.1-3.9v-.1c.5.3 1 .5 1.6.5-1-.7-1.6-1.9-1.6-3.2 0-.7.2-1.3.5-1.9 1.9 2.4 4.7 4 7.8 4.2-.1-.3-.1-.6-.1-.9 0-2.2 1.8-4 4-4 1.1 0 2.1.5 2.8 1.2.9-.2 1.7-.5 2.4-.9-.3.9-.9 1.6-1.6 2.1.8-.1 1.5-.3 2.2-.6-.5.8-1.1 1.4-1.8 2z"/>',

		'linkedin' => '<path d="M5 8H2V21H5V8ZM3.5 3C2.4 3 1.5 3.9 1.5 5S2.4 7 3.5 7 5.5 6.1 5.5 5 4.6 3 3.5 3ZM8 8h3v1.8c.7-1.2 2-2.3 4.3-2.3 4.1 0 4.7 2.7 4.7 6.2V21h-3v-4.7c0-1.1 0-4-2.5-4s-2.9 1.8-2.9 3.9V21H8V8Z"/>',

		'youtube' => '<path d="M21.6 7.2a2.8 2.8 0 0 0-2-2C17.8 4.7 12 4.7 12 4.7s-5.8 0-7.6.5a2.8 2.8 0 0 0-2 2C2 9 2 12 2 12s0 3 .4 4.8a2.8 2.8 0 0 0 2 2c1.8.5 7.6.5 7.6.5s5.8 0 7.6-.5a2.8 2.8 0 0 0 2-2C22 15 22 12 22 12s0-3-.4-4.8Z"/><path d="m10 9 5 3-5 3z" fill="currentColor" stroke="none"/>',

		'tiktok' => '<path d="M15 4c.5 2.2 1.8 3.6 4 4v3.2c-1.5 0-2.8-.4-4-1.2v5.5a5.5 5.5 0 1 1-4.5-5.4v3.3a2.3 2.3 0 1 0 1.3 2.1V4H15Z"/>',

		'pinterest' => '<path d="M12 2.5a9.5 9.5 0 0 0-3.5 18.3c-.1-1.6 0-3.5.4-5.1l1.2-5s-.3-.7-.3-1.7c0-1.6.9-2.8 2.1-2.8 1 0 1.5.7 1.5 1.7 0 1-.6 2.5-.9 3.9-.3 1.2.6 2.2 1.8 2.2 2.2 0 3.7-2.3 3.7-5.6 0-2.9-2.1-5-5.2-5-3.5 0-5.5 2.6-5.5 5.3 0 1 .4 2 .9 2.6.1.1.1.2.1.4l-.3 1.2c-.1.4-.4.5-.8.3-1.8-.7-2.7-2.7-2.7-4.9 0-3.6 2.7-7.8 8.1-7.8 4.3 0 7.2 3.1 7.2 6.5 0 4.5-2.5 7.9-6.1 7.9-1.2 0-2.4-.7-2.8-1.5l-.7 2.7c-.3 1.2-1.1 2.8-1.6 3.7.9.3 1.8.5 2.8.5a9.5 9.5 0 1 0 0-19Z"/>',

		'github' => '<path d="M12 2.5a9.5 9.5 0 0 0-3 18.5c.5.1.7-.2.7-.5v-1.8c-2.8.6-3.4-1.2-3.4-1.2-.5-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 0 1.5 1 1.5 1 .9 1.5 2.4 1.1 3 .8.1-.7.4-1.1.6-1.4-2.2-.3-4.5-1.1-4.5-4.9 0-1.1.4-2 1-2.7-.1-.3-.4-1.3.1-2.7 0 0 .8-.3 2.8 1A9.6 9.6 0 0 1 12 7c.8 0 1.6.1 2.3.3 2-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7.6.7 1 1.6 1 2.7 0 3.8-2.3 4.6-4.5 4.9.4.3.7 1 .7 2v2.9c0 .3.2.6.7.5A9.5 9.5 0 0 0 12 2.5Z"/>',

		'reddit' => '<path d="M20.5 12.2c.1-.3.2-.7.2-1.1a2.3 2.3 0 0 0-4.2-1.3 10.5 10.5 0 0 0-3.7-1.1l.7-3.1 2.1.5a1.7 1.7 0 1 0 .3-1.3l-2.7-.6c-.4-.1-.7.2-.8.6l-.9 3.8a10.5 10.5 0 0 0-3.7 1.1A2.3 2.3 0 0 0 3.6 12c0 .4.1.8.2 1.1a3 3 0 0 0-.3 1.2c0 3.3 3.8 6 8.5 6s8.5-2.7 8.5-6c0-.4-.1-.8-.3-1.2Z"/><circle cx="8.5" cy="13.5" r="1"/><circle cx="15.5" cy="13.5" r="1"/><path d="M8.5 16c1.8 1.2 3.2 1.2 5 0"/>',

		'threads' => '<path d="M12 3.5c-4.8 0-8.5 2.8-8.5 8.5s3.7 8.5 8.5 8.5c4.7 0 8.5-2.6 8.5-7.2 0-4.4-2.9-7.1-7.3-7.1-3.5 0-5.8 1.7-5.8 4.2 0 2.2 1.8 3.6 4.5 3.6 3.3 0 5.5-1.4 5.5-4.2 0-3.8-2.8-6.3-6.8-6.3"/><path d="M10.5 13.5c2.2-1.3 5.2-1.1 7.4.3"/>',

		'whatsapp' => '<path d="M20.5 3.5A10 10 0 0 0 4.9 16.7L3 22l5.5-1.8A10 10 0 1 0 20.5 3.5Z"/><path d="M8.5 7.8c.3-.3.7-.3 1-.1l1.2 1.8c.2.3.2.6 0 .9l-.7.8c.7 1.4 1.8 2.5 3.2 3.2l.8-.7c.3-.2.6-.2.9 0l1.8 1.2c.3.2.3.7.1 1-.5.7-1.3 1.1-2.1 1-4.1-.8-7.2-3.9-8-8-.2-.8.3-1.6 1-2.1Z"/>',

		'telegram' => '<path d="m21 3-3.2 18-6.2-5.1-3.5 2.9.5-5.5L21 3Z"/><path d="m8.6 13.3 7.5-6.5-5.9 7.7"/>',

		'discord' => '<path d="M8.2 7.2A14 14 0 0 1 12 6.5c1.3 0 2.6.2 3.8.7l1.1 1.1c1.2 1.8 1.8 4 1.8 6.4 0 0-1.6 2.3-5.5 2.4l-.8-1.1c.9-.2 1.8-.6 2.5-1.1-.2.1-.4.2-.6.3-2.1 1-4.8 1-6.9 0-.2-.1-.4-.2-.6-.3.7.5 1.6.9 2.5 1.1l-.8 1.1c-3.9-.1-5.5-2.4-5.5-2.4 0-2.4.6-4.6 1.8-6.4l1.4-1.1Z"/><circle cx="9.5" cy="12.5" r="1"/><circle cx="14.5" cy="12.5" r="1"/>',

		'twitch' => '<path d="M4 3h16v11l-4 4h-4l-3 3v-3H4V3Z"/><path d="M9 7v4M14 7v4"/>',

		'spotify' => '<circle cx="12" cy="12" r="9.5"/><path d="M7 10.2c3.2-1 6.8-.8 9.8.6M7.5 13c2.8-.8 5.8-.6 8.3.5M8.5 15.7c2.2-.5 4.4-.3 6.4.4"/>',

		'dribbble' => '<circle cx="12" cy="12" r="9.5"/><path d="M4.8 8.2c4.6.5 8.6 2.1 11.8 4.7M7.1 18c1.9-3 4.3-5.3 7.2-7M5 5.5c2.7 2.8 4.7 6.1 5.7 10M14.5 3.2c-.7 2.8-2 5.3-3.8 7.6M4 12h16"/>',

		'behance' => '<path d="M3 5h5.5c2.7 0 4.2 1.4 4.2 3.4 0 1.3-.7 2.3-1.8 2.8 1.5.4 2.4 1.5 2.4 3.1 0 2.3-1.8 3.7-4.7 3.7H3V5Zm3 2.4v2.8h2.1c1 0 1.6-.5 1.6-1.4s-.6-1.4-1.6-1.4H6Zm0 5.1v3h2.4c1.1 0 1.8-.5 1.8-1.5s-.7-1.5-1.8-1.5H6ZM15 8h6v2h-6V8Zm-.7 4.7c0-2.9 2-5 4.8-5 2.7 0 4.5 2 4.5 5v.8h-6.3c.2 1.2.9 1.8 2 1.8.8 0 1.5-.3 2-.9l2 1.2c-.9 1.3-2.2 2-4.1 2-3 0-4.9-2-4.9-4.9Zm3-1.2h3.3c-.2-1-.7-1.5-1.6-1.5-.9 0-1.5.5-1.7 1.5Z"/>',

		'medium' => '<path d="M4 7.5c0-.8.1-1 .7-1.4L7 4.9l7.7 7.4v5.1c0 .6-.3.8-.9.8l-9.1-4.5c-.5-.3-.7-.6-.7-1.2V7.5Z"/><path d="m14.7 6.1 2.8-1.2c.6-.3 1.1-.1 1.1.5v10.8c0 .6-.3.9-.9.6l-3-1.5V6.1Z"/><path d="m19.2 5.2 1.4-.7c.7-.3 1.1 0 1.1.7v9.9c0 .6-.4.9-1 .6l-1.5-.7V5.2Z"/>',

		'stack-overflow' => '<path d="M5 18h13v3H5zM6 14.5h11.5v2H6zM7 11.1l10.7 2.2-.4 2L6.6 13zM8.2 7.7l9.8 4.7-.9 1.8-9.8-4.7zM10.1 4.7l8.2 6.9-1.3 1.5-8.2-6.9z"/>',

		'google' => '<path d="M21.5 12.2c0-.7-.1-1.4-.2-2H12v3.8h5.3a4.5 4.5 0 0 1-2 3v2.5h3.2c1.9-1.8 3-4.4 3-7.3Z"/><path d="M12 22c2.7 0 5-.9 6.7-2.5l-3.2-2.5c-.9.6-2 1-3.5 1-2.7 0-5-1.8-5.8-4.2H2.9v2.6A10 10 0 0 0 12 22Z"/><path d="M6.2 13.8A6 6 0 0 1 5.9 12c0-.6.1-1.2.3-1.8V7.6H2.9A10 10 0 0 0 2 12c0 1.6.4 3.1.9 4.4l3.3-2.6Z"/><path d="M12 6c1.5 0 2.9.5 4 1.6l3-3A10 10 0 0 0 2.9 7.6l3.3 2.6C7 7.8 9.3 6 12 6Z"/>',

		'apple' => '<path d="M15.7 7.2c-.9 1-1.7 2.4-1.5 3.8 1.3.1 2.6-.7 3.4-1.7.8-1 .9-2.4.8-3.7-1.1.1-2.1.6-2.7 1.6ZM19.5 13.1c0-2.5 2-3.7 2.1-3.8-1.1-1.7-2.9-1.9-3.5-1.9-1.5-.2-2.9.9-3.6.9-.8 0-2-.9-3.3-.9-1.7 0-3.3 1-4.2 2.5-1.8 3.1-.5 7.7 1.3 10.2.9 1.2 1.9 2.5 3.3 2.5 1.3-.1 1.8-.8 3.3-.8s1.9.8 3.3.8c1.4 0 2.3-1.2 3.2-2.4 1-1.4 1.4-2.7 1.4-2.8-.1 0-3.3-1.3-3.3-4.3Z"/>',
	);

	/**
	 * Filter the icon map so a child theme can add or replace icons.
	 *
	 * @param array $paths Icon name => inner SVG markup.
	 */
	return apply_filters( 'pv_icon_paths', $paths );
}


/**
 * Font Awesome (Free, self-hosted) class for an icon key.
 *
 * Icons listed here render as Font Awesome glyphs; any other key falls back to
 * the inline SVG map below. Child themes can add/replace entries with the
 * `pv_icon_fa_map` filter, or return false from `pv_use_fontawesome` to go
 * back to pure SVG.
 *
 * @return array<string,string> Icon key => "style fa-name" (e.g. "solid house").
 */
function pv_icon_fa_map() {
	$map = array(
		// Interface.
		'search'        => 'solid magnifying-glass',
		'close'         => 'solid xmark',
		'menu'          => 'solid bars',
		'chevron-down'  => 'solid chevron-down',
		'chevron-left'  => 'solid chevron-left',
		'chevron-right' => 'solid chevron-right',
		'arrow-right'   => 'solid arrow-right',
		'arrow-up'      => 'solid arrow-up',
		'check'         => 'solid check',
		'check-circle'  => 'solid circle-check',
		'play'          => 'solid circle-play',
		'pause'         => 'solid circle-pause',
		'share'         => 'solid share-nodes',
		'filter'        => 'solid filter',
		'expand'        => 'solid expand',
		'quote'         => 'solid quote-left',
		'question'      => 'solid circle-question',
		'info'          => 'solid circle-info',
		'external'      => 'solid up-right-from-square',
		// Content.
		'sun'           => 'solid sun',
		'moon'          => 'solid moon',
		'star'          => 'solid star',
		'clock'         => 'solid clock',
		'book'          => 'solid book-open',
		'calendar'      => 'solid calendar-days',
		'temple'        => 'solid vihara',
		'home'          => 'solid house',
		'flame'         => 'solid fire-flame-curved',
		'droplet'       => 'solid droplet',
		'lotus'         => 'solid spa',
		'sparkles'      => 'solid wand-magic-sparkles',
		'mail'          => 'solid envelope',
		'phone'         => 'solid phone',
		'pin'           => 'solid location-dot',
		'video'         => 'solid video',
		'globe'         => 'solid globe',
		'bell'          => 'solid bell',
		'gopuram'       => 'solid gopuram',
		'dharmachakra'  => 'solid dharmachakra',
		'praying'       => 'solid hands-praying',
		'leaf'          => 'solid leaf',
		'gem'           => 'solid gem',
		'camera'        => 'solid camera',
		'images'        => 'solid images',
		'heart'         => 'solid heart',
		'users'         => 'solid users',
		'handshake'     => 'solid handshake',
		'award'         => 'solid award',
		'shield'        => 'solid shield-halved',
		'map'           => 'solid map-location-dot',
		'mountain'      => 'solid mountain',
		'seedling'      => 'solid seedling',
		'gift'          => 'solid gift',
		'lightbulb'     => 'solid lightbulb',
		'hourglass'     => 'solid hourglass-half',
		'ticket'        => 'solid ticket',
		'comments'      => 'solid comments',
		// Brands.
		'facebook'      => 'brands facebook-f',
		'instagram'     => 'brands instagram',
		'x'             => 'brands x-twitter',
		'twitter'       => 'brands twitter',
		'linkedin'      => 'brands linkedin-in',
		'youtube'       => 'brands youtube',
		'tiktok'        => 'brands tiktok',
		'pinterest'     => 'brands pinterest-p',
		'github'        => 'brands github',
		'reddit'        => 'brands reddit-alien',
		'threads'       => 'brands threads',
		'whatsapp'      => 'brands whatsapp',
		'telegram'      => 'brands telegram',
		'discord'       => 'brands discord',
		'twitch'        => 'brands twitch',
		'spotify'       => 'brands spotify',
		'dribbble'      => 'brands dribbble',
		'behance'       => 'brands behance',
		'medium'        => 'brands medium',
		'stack-overflow' => 'brands stack-overflow',
		'google'        => 'brands google',
		'apple'         => 'brands apple',
	);

	/**
	 * Filter the Font Awesome icon map.
	 *
	 * @param array $map Icon key => "style fa-name".
	 */
	return apply_filters( 'pv_icon_fa_map', $map );
}

/**
 * Choices for icon <select> fields (value => label).
 *
 * @return array<string,string>
 */
if ( ! function_exists( 'pv_icon_choices' ) ) :
function pv_icon_choices() {
	$choices = array( '' => __( 'None', 'pooja-vidhi' ), 'om' => 'Om' );
	foreach ( array_keys( pv_icon_paths() ) as $name ) {
		if ( in_array( $name, array( 'close', 'menu', 'chevron-down', 'chevron-left', 'chevron-right', 'arrow-right', 'arrow-up', 'pause' ), true ) ) {
			continue;
		}
		$choices[ $name ] = ucwords( str_replace( '-', ' ', $name ) );
	}
	return $choices;
}
endif;

/**
 * Return an icon: a Font Awesome <i> tag when the key is in pv_icon_fa_map(), else an inline SVG,
 * or the Om glyph for "om". Output is already escaped.
 *
 * @param string $name  Icon key.
 * @param string $class Extra CSS class.
 * @param int    $size  Pixel size.
 * @return string Icon markup, or an empty string for an unknown key.
 */
if ( ! function_exists( 'pv_icon' ) ) :
function pv_icon( $name, $class = '', $size = 24 ) {
	if ( 'om' === $name ) {
		return '<span class="om-glyph ' . esc_attr( $class ) . '" aria-hidden="true">ॐ</span>';
	}

	// Font Awesome first (self-hosted, enqueued by PV_Assets).
	if ( apply_filters( 'pv_use_fontawesome', true ) ) {
		$fa = pv_icon_fa_map();
		if ( isset( $fa[ $name ] ) ) {
			list( $style, $glyph ) = array_pad( explode( ' ', $fa[ $name ], 2 ), 2, '' );
			$style                 = in_array( $style, array( 'solid', 'regular', 'brands' ), true ) ? $style : 'solid';
			return sprintf(
				'<i class="fa-%1$s fa-%2$s icon icon-fa icon-%3$s %4$s" style="font-size:%5$dpx" aria-hidden="true"></i>',
				esc_attr( $style ),
				esc_attr( sanitize_html_class( $glyph ) ),
				esc_attr( sanitize_html_class( $name ) ),
				esc_attr( $class ),
				(int) round( $size * 0.86 )
			);
		}
	}

	$paths = pv_icon_paths();
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="icon icon-%1$s %2$s" width="%3$d" height="%3$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%4$s</svg>',
		esc_attr( $name ),
		esc_attr( $class ),
		(int) $size,
		$paths[ $name ] // phpcs:ignore WordPress.Security.EscapeOutput -- static markup.
	);
}
endif;

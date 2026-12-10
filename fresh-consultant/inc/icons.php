<?php
/**
 * Inline SVG icon set.
 *
 * @package fresh-consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_icon( $name, $class = '' ) {
	$stroke = '<svg class="ico %s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>';

	$paths = array(
		'search'      => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'chevron-right' => '<path d="m9 6 6 6-6 6"/>',
		'chevron-left' => '<path d="m15 6-6 6 6 6"/>',
		'arrow-right' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
		'arrow-left'  => '<path d="M19 12H5"/><path d="m11 18-6-6 6-6"/>',
		'calendar'    => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/>',
		'clock'       => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'pin'         => '<path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		'check'       => '<path d="m4 12.5 5 5L20 6.5"/>',
		'phone'       => '<path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 6 6L16.5 12l4 1.5v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4 5.2 2 2 0 0 1 6 3Z"/>',
		'mail'        => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 7 8.5 6 8.5-6"/>',
		'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'       => '<path d="m6 6 12 12M18 6 6 18"/>',
		'linkedin'    => '<path d="M4.5 9h3v10h-3zM6 4.5a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4Z"/><path d="M10.5 19V9h3v1.4c.6-1 1.6-1.7 3-1.7 2.2 0 3.5 1.4 3.5 4V19h-3v-5.3c0-1.4-.5-2.2-1.7-2.2-1.2 0-1.8.9-1.8 2.2V19z"/>',
		'instagram'   => '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="3.8"/><circle cx="17" cy="7" r="1" fill="currentColor" stroke="none"/>',
		'facebook'    => '<path d="M14.5 8.5h2.2V5.4h-2.4c-2.3 0-3.8 1.4-3.8 3.8v1.9H8.3v3.2h2.2V21h3.3v-6.7h2.4l.4-3.2h-2.8V9.6c0-.8.2-1.1.7-1.1Z"/>',
		'youtube'     => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10.5 9.5 5 2.5-5 2.5z" fill="currentColor" stroke="none"/>',
		'tiktok'      => '<path d="M14.5 4v8.2a3.3 3.3 0 1 1-3.3-3.3"/><path d="M14.5 6.2A4.3 4.3 0 0 0 18.8 10"/>',
		'user'        => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6 8-6s8 2 8 6"/>',
		'link'        => '<path d="M10 14a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 10a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/>',
		'tag'         => '<path d="M12 3H4a1 1 0 0 0-1 1v8l8 9a1 1 0 0 0 1.4 0l8.6-8.6a1 1 0 0 0 0-1.4l-9-8A1 1 0 0 0 12 3Z"/><circle cx="8" cy="8" r="1.4" fill="currentColor" stroke="none"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	$svg = sprintf( $stroke, esc_attr( $class ), $paths[ $name ] );

	if ( in_array( $name, array( 'linkedin', 'facebook', 'youtube' ), true ) ) {
		$svg = str_replace( 'fill="none"', 'fill="currentColor"', $svg );
	}

	return $svg;
}

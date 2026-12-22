<?php
/**
 * The plugin's own icons: phone and social brands, which WordPress's icon
 * library does not have. They join that library, so every block that offers
 * its icons shows them too.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the plugin's icons. The keys are file names in icons/ and are saved
 * in lists: never rename one.
 *
 * @return string[] Labels keyed by slug.
 */
function doil_get_icons() {
	return array(
		'phone'     => __( 'Phone', 'icon-list' ),
		'whatsapp'  => 'WhatsApp',
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X',
		'linkedin'  => 'LinkedIn',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'telegram'  => 'Telegram',
		'pinterest' => 'Pinterest',
		'threads'   => 'Threads',
		'bluesky'   => 'Bluesky',
		'mastodon'  => 'Mastodon',
		'discord'   => 'Discord',
		'reddit'    => 'Reddit',
		'snapchat'  => 'Snapchat',
		'skype'     => 'Skype',
		'vimeo'     => 'Vimeo',
		'spotify'   => 'Spotify',
		'github'    => 'GitHub',
		'google'    => 'Google',
		'yelp'      => 'Yelp',
	);
}

/**
 * Adds the icons to WordPress's icon library. Their files are only read when
 * an icon is used.
 */
function doil_register_icons() {
	wp_register_icon_collection( 'icon-list', array( 'label' => __( 'Icon List', 'icon-list' ) ) );

	foreach ( doil_get_icons() as $slug => $label ) {
		wp_register_icon(
			'icon-list/' . $slug,
			array(
				'label'     => $label,
				'file_path' => DOIL_DIR . 'icons/' . $slug . '.svg',
			)
		);
	}
}
add_action( 'init', 'doil_register_icons' );

/**
 * Returns the SVG of an icon that the editor's icon picker offers.
 *
 * @param mixed $name Icon name, like "core/check".
 * @return string SVG markup, hidden from screen readers, or an empty string.
 */
function doil_get_svg( $name ) {
	if ( ! is_string( $name ) || ! WP_Icons_Registry::get_instance()->get_registered_icon( $name ) ) {
		return '';
	}

	// Icons that WordPress keeps for its own screens are not offered.
	$collection = WP_Icon_Collections_Registry::get_instance()->get_registered( strtok( $name, '/' ) );

	if ( isset( $collection['public'] ) && ! $collection['public'] ) {
		return '';
	}

	return trim( wp_get_icon( $name ) );
}

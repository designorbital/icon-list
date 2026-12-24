<?php
/**
 * Plugin Name:       Icon List
 * Plugin URI:        https://wordpress.org/plugins/icon-list/
 * Description:       Adds icons to the WordPress List block: check lists, contact details, features and more, with ready-made designs.
 * Version:           1.0.1
 * Requires at least: 7.1
 * Requires PHP:      7.4
 * Author:            DesignOrbital
 * Author URI:        https://designorbital.com/
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       icon-list
 * Domain Path:       /languages
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOIL_VERSION', '1.0.1' );
define( 'DOIL_FILE', __FILE__ );
define( 'DOIL_DIR', trailingslashit( plugin_dir_path( DOIL_FILE ) ) );
define( 'DOIL_ADMIN_PAGE', 'icon-list-page' );

require_once DOIL_DIR . 'includes/icons.php';
require_once DOIL_DIR . 'includes/list.php';
require_once DOIL_DIR . 'includes/patterns.php';
require_once DOIL_DIR . 'includes/editor.php';
require_once DOIL_DIR . 'includes/links.php';
require_once DOIL_DIR . 'includes/widget.php';
require_once DOIL_DIR . 'includes/admin-page.php';
require_once DOIL_DIR . 'includes/review-notice.php';

/**
 * Asks for the plugin's page to open after activation.
 *
 * Only a short-lived flag is set here; the redirect happens on the next admin
 * load. Network-wide activation does not redirect.
 *
 * @param bool $network_wide Whether the plugin is activated for the whole network.
 */
function doil_activate( $network_wide = false ) {
	if ( ! $network_wide ) {
		set_transient( 'doil_activation_redirect', 1, 30 );
	}
}
register_activation_hook( __FILE__, 'doil_activate' );

/**
 * Opens the plugin's page once, right after the plugin is activated.
 *
 * Skipped when several plugins are activated together, in the network admin
 * and for users who cannot open the page.
 */
function doil_activation_redirect() {
	// Background requests leave the flag for the next page load.
	if ( wp_doing_ajax() || ! get_transient( 'doil_activation_redirect' ) ) {
		return;
	}

	delete_transient( 'doil_activation_redirect' );

	if (
		is_network_admin() ||
		! current_user_can( 'manage_options' ) ||
		isset( $_GET['activate-multi'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checks which WordPress screen this is.
	) {
		return;
	}

	wp_safe_redirect( admin_url( 'options-general.php?page=' . DOIL_ADMIN_PAGE ) );
	exit;
}
add_action( 'admin_init', 'doil_activation_redirect' );

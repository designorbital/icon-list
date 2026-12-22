<?php
/**
 * Plugin Name:       Icon List
 * Plugin URI:        https://wordpress.org/plugins/icon-list/
 * Description:       Adds icons to the WordPress List block: check lists, contact details, features and more, with ready-made designs.
 * Version:           1.0.0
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

define( 'DOIL_VERSION', '1.0.0' );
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

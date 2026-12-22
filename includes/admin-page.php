<?php
/**
 * Settings → Icon List: the plugin's admin page, with its Dashboard and Settings
 * screens.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the page to the Settings menu.
 */
function doil_add_admin_page() {
	$hook = add_options_page(
		__( 'Icon List', 'icon-list' ),
		__( 'Icon List', 'icon-list' ),
		'manage_options',
		DOIL_ADMIN_PAGE,
		'doil_render_admin_page'
	);

	if ( $hook ) {
		add_action( 'admin_print_scripts-' . $hook, 'doil_enqueue_admin_page' );
		add_action( 'load-' . $hook, 'doil_prepare_admin_page' );
	}
}
add_action( 'admin_menu', 'doil_add_admin_page' );

/**
 * Hooks up what only this page needs.
 */
function doil_prepare_admin_page() {
	add_filter( 'admin_body_class', 'doil_admin_body_class' );
}

/**
 * Marks the page so its styles can adjust the wp-admin layout.
 *
 * @param string $classes Body classes.
 * @return string Body classes.
 */
function doil_admin_body_class( $classes ) {
	return $classes . ' doil-admin-page';
}

/**
 * Prints the element the page is drawn into by build/admin/index.js.
 */
function doil_render_admin_page() {
	printf(
		'<div id="doil-admin"><p class="doil-loading">%s</p></div>',
		esc_html__( 'Loading…', 'icon-list' )
	);
}

/**
 * Enqueues the page's script and styles.
 */
function doil_enqueue_admin_page() {
	$asset_file = DOIL_DIR . 'build/admin/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;
	$data  = array(
		'version'          => DOIL_VERSION,
		'links'            => doil_get_links(),
		'newPageUrl'       => admin_url( 'post-new.php?post_type=page' ),
		'hasStarterBlocks' => defined( 'DOSB_VERSION' ),
		'fontAwesome'      => doil_loads_font_awesome(),
	);

	wp_enqueue_script( 'icon-list-admin', plugins_url( 'build/admin/index.js', DOIL_FILE ), $asset['dependencies'], $asset['version'], true );
	wp_set_script_translations( 'icon-list-admin', 'icon-list' );
	wp_add_inline_script(
		'icon-list-admin',
		'window.doilAdmin = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
		'before'
	);
	wp_enqueue_style( 'icon-list-admin', plugins_url( 'build/admin/index.css', DOIL_FILE ), array( 'wp-components' ), $asset['version'] );
	wp_style_add_data( 'icon-list-admin', 'rtl', 'replace' );
}

/**
 * Adds a link to the page to the plugin's row on the Plugins screen.
 *
 * @param string[] $links Action links.
 * @return string[] Action links.
 */
function doil_plugin_action_links( $links ) {
	array_unshift(
		$links,
		sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( admin_url( 'options-general.php?page=' . DOIL_ADMIN_PAGE ) ),
			esc_html__( 'Get started', 'icon-list' )
		)
	);

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( DOIL_FILE ), 'doil_plugin_action_links' );

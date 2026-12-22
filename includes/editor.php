<?php
/**
 * The block editor: the script with the icon settings, the styles in the
 * canvas and the inserter category.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The inserter category, shared with the other DesignOrbital plugins so all
 * DesignOrbital blocks sit together.
 */
define( 'DOIL_BLOCK_CATEGORY', 'designorbital-starter-blocks' );

/**
 * Adds the "DesignOrbital Blocks" category at the top of the inserter, unless
 * another DesignOrbital plugin has already added it.
 *
 * Other block plugins also put their category first, so this runs last.
 *
 * @param array $categories Block categories.
 * @return array Block categories.
 */
function doil_block_categories( $categories ) {
	$categories = (array) $categories;

	if ( in_array( DOIL_BLOCK_CATEGORY, wp_list_pluck( $categories, 'slug' ), true ) ) {
		return $categories;
	}

	// The logo is set in src/editor/category.js.
	array_unshift(
		$categories,
		array(
			'slug'  => DOIL_BLOCK_CATEGORY,
			'title' => __( 'DesignOrbital Blocks', 'icon-list' ),
			'icon'  => null,
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'doil_block_categories', PHP_INT_MAX );

/**
 * Enqueues the editor script.
 */
function doil_enqueue_editor_script() {
	$asset_file = DOIL_DIR . 'build/editor/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_enqueue_script( 'icon-list-editor', plugins_url( 'build/editor/index.js', DOIL_FILE ), $asset['dependencies'], $asset['version'], true );
	wp_set_script_translations( 'icon-list-editor', 'icon-list' );
	wp_add_inline_script(
		'icon-list-editor',
		'window.doilEditor = ' . wp_json_encode( array( 'category' => DOIL_BLOCK_CATEGORY ), JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'doil_enqueue_editor_script' );

/**
 * Loads the styles inside the editor's canvas and for its panels. On the site
 * they load with the first icon list of a page.
 */
function doil_enqueue_canvas_styles() {
	if ( ! is_admin() || ! wp_style_is( 'icon-list', 'registered' ) ) {
		return;
	}

	wp_enqueue_style( 'icon-list' );
	wp_enqueue_style(
		'icon-list-editor',
		plugins_url( 'build/editor/index.css', DOIL_FILE ),
		array( 'icon-list' ),
		wp_styles()->registered['icon-list']->ver
	);
}
add_action( 'enqueue_block_assets', 'doil_enqueue_canvas_styles' );

<?php
/**
 * The pages the admin page links to.
 *
 * One central list. A link left empty is not shown, so a page that is not
 * online yet never becomes a broken link.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the admin page's links.
 *
 * @return string[] URLs keyed by `docs`, `preview`, `contact` and `starterBlocks`.
 */
function doil_get_links() {
	/**
	 * Filters the admin page's links.
	 *
	 * @param string[] $links Links; an empty one is not shown.
	 */
	return (array) apply_filters(
		'doil_links',
		array(
			'docs'          => 'https://designorbital.com/wordpress-doc/how-to-use-icon-list-block/',
			'preview'       => 'https://plugins.designorbital.com/icon-list-plugin/',
			'contact'       => 'https://designorbital.com/contact/',
			'starterBlocks' => 'https://wordpress.org/plugins/designorbital-starter-blocks/',
		)
	);
}

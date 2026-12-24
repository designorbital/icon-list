<?php
/**
 * The pages the admin page links to, and the card of its Blocks screen.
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
 * @return string[] URLs keyed by `docs`, `preview`, `contact` and `starterBlocks`, and
 *                  `review` from includes/review-notice.php.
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

/**
 * Returns the cards of the Blocks screen. Icon List is an entry of its own in
 * the inserter, but in PHP it is WordPress's List block, so it is named here.
 *
 * @return array[] Arrays with `name`, `title`, `description` and `links`.
 */
function doil_get_block_cards() {
	return array(
		array(
			'name'        => 'icon-list',
			'title'       => __( 'Icon List', 'icon-list' ),
			'description' => __( 'A list with icons: check lists, contact details, features and more.', 'icon-list' ),
			'links'       => doil_get_links(),
		),
	);
}

<?php
/**
 * Ready designs for the Icon List, shown by its Choose and Change design
 * buttons and in the inserter's Patterns tab.
 *
 * Made only of the List block, without colors or fonts, so they follow the
 * theme.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the markup of an icon list.
 *
 * @param array $settings List settings.
 * @param array $items    Items: a text, or an array of text and icon name. Escaped.
 * @return string Block markup.
 */
function doil_pattern_list( $settings, $items ) {
	$content = '';

	foreach ( $items as $item ) {
		list( $text, $icon ) = array_pad( (array) $item, 2, '' );

		$content .= get_comment_delimited_block_content(
			'core/list-item',
			$icon ? array( 'doilItem' => array( 'icon' => $icon ) ) : array(),
			"\n<li>" . $text . "</li>\n"
		) . "\n\n";
	}

	return get_comment_delimited_block_content(
		'core/list',
		array( 'doilList' => $settings ),
		"\n" . '<ul class="wp-block-list">' . rtrim( $content ) . "</ul>\n"
	);
}

/**
 * Returns an item with a title and a line below it.
 *
 * @param string $title Title.
 * @param string $text  Text.
 * @return string Escaped HTML.
 */
function doil_pattern_title( $title, $text ) {
	return '<strong>' . esc_html( $title ) . '</strong><br>' . esc_html( $text );
}

/**
 * Returns the designs.
 *
 * @return array[] Designs keyed by name: `title` and `content`.
 */
function doil_get_patterns() {
	return array(
		'check-list'   => array(
			'title'   => __( 'Icon list: check list', 'icon-list' ),
			'content' => doil_pattern_list(
				array( 'icon' => 'core/check' ),
				array(
					esc_html__( 'Free delivery on every order', 'icon-list' ),
					esc_html__( '30 days to change your mind', 'icon-list' ),
					esc_html__( 'Two-year guarantee', 'icon-list' ),
					esc_html__( 'Friendly help by phone and email', 'icon-list' ),
				)
			),
		),
		'contact-info' => array(
			'title'   => __( 'Icon list: contact details', 'icon-list' ),
			'content' => doil_pattern_list(
				array(
					'icon'  => 'core/map-marker',
					'space' => 0.75,
				),
				array(
					esc_html__( '24 Market Street, Springfield', 'icon-list' ),
					array( '<a href="tel:+15550100123">+1 555 010 0123</a>', 'icon-list/phone' ),
					array( '<a href="mailto:hello@example.com">hello@example.com</a>', 'core/envelope' ),
					array( esc_html__( 'Monday to Friday, 9 am to 5 pm', 'icon-list' ), 'core/scheduled' ),
				)
			),
		),
		'circles'      => array(
			'title'   => __( 'Icon list: icons in circles', 'icon-list' ),
			'content' => doil_pattern_list(
				array(
					'icon'  => 'core/star-filled',
					'shape' => 'circle',
					'size'  => 1.5,
					'gap'   => 1,
					'space' => 1.25,
				),
				array(
					array( doil_pattern_title( __( 'Tell us what you need', 'icon-list' ), __( 'A short call is enough to get started.', 'icon-list' ) ), 'core/comment' ),
					array( doil_pattern_title( __( 'Get a clear plan', 'icon-list' ), __( 'You see the price and the dates first.', 'icon-list' ) ), 'core/calendar' ),
					array( doil_pattern_title( __( 'Enjoy the result', 'icon-list' ), __( 'We stay in touch after the work is done.', 'icon-list' ) ), 'core/star-filled' ),
				)
			),
		),
		'lines'        => array(
			'title'   => __( 'Icon list: lines between items', 'icon-list' ),
			'content' => doil_pattern_list(
				array(
					'icon'  => 'core/chevron-right',
					'items' => 'lines',
				),
				array(
					esc_html__( 'Kitchens and bathrooms', 'icon-list' ),
					esc_html__( 'Floors and tiles', 'icon-list' ),
					esc_html__( 'Painting and decorating', 'icon-list' ),
					esc_html__( 'Garden and terrace', 'icon-list' ),
				)
			),
		),
		'row'          => array(
			'title'   => __( 'Icon list: in a row', 'icon-list' ),
			'content' => doil_pattern_list(
				array(
					'icon'   => 'core/check',
					'layout' => 'row',
				),
				array(
					array( esc_html__( 'Free delivery', 'icon-list' ), 'core/cart' ),
					array( esc_html__( 'Secure payment', 'icon-list' ), 'core/shield' ),
					array( esc_html__( 'Easy returns', 'icon-list' ), 'core/receipt' ),
				)
			),
		),
		'cards'        => array(
			'title'   => __( 'Icon list: cards in two columns', 'icon-list' ),
			'content' => doil_pattern_list(
				array(
					'icon'   => 'core/check',
					'shape'  => 'rounded',
					'layout' => 'columns',
					'items'  => 'cards',
					'gap'    => 0.9,
					'space'  => 1,
				),
				array(
					array( doil_pattern_title( __( 'For the whole team', 'icon-list' ), __( 'Everyone works in one place.', 'icon-list' ) ), 'core/people' ),
					array( doil_pattern_title( __( 'Clear reports', 'icon-list' ), __( 'See the numbers that matter.', 'icon-list' ) ), 'core/chart-bar' ),
					array( doil_pattern_title( __( 'Safe by default', 'icon-list' ), __( 'Your data stays yours.', 'icon-list' ) ), 'core/shield' ),
					array( doil_pattern_title( __( 'Works everywhere', 'icon-list' ), __( 'On desktop, tablet and phone.', 'icon-list' ) ), 'core/mobile' ),
				)
			),
		),
	);
}

/**
 * Registers the designs.
 */
function doil_register_patterns() {
	register_block_pattern_category( 'icon-list', array( 'label' => __( 'Icon List', 'icon-list' ) ) );

	foreach ( doil_get_patterns() as $name => $pattern ) {
		register_block_pattern(
			'icon-list/' . $name,
			array_merge(
				$pattern,
				array(
					'categories'    => array( 'icon-list' ),
					'blockTypes'    => array( 'core/list' ),
					'viewportWidth' => 640,
				)
			)
		);
	}
}
add_action( 'init', 'doil_register_patterns' );

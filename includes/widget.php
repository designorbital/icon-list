<?php
/**
 * The classic Icon List widget of the versions before 1.0.0. It keeps working
 * as it was: same widget ID, settings, HTML and class names.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once DOIL_DIR . 'includes/class-kamn-widget-iconlist.php';

/**
 * Registers the widget.
 */
function doil_register_widget() {
	register_widget( 'Kamn_Widget_Iconlist' );
}
add_action( 'widgets_init', 'doil_register_widget' );

/**
 * Leaves the widget out of the Legacy Widget block's choices: new lists are
 * made with the block. Widgets that exist can still be edited.
 *
 * @param string[] $widgets Hidden widget IDs.
 * @return string[] Hidden widget IDs.
 */
function doil_hide_legacy_widget( $widgets ) {
	$widgets[] = 'widget-iconlist-kamn';

	return $widgets;
}
add_filter( 'widget_types_to_hide_from_legacy_widget_block', 'doil_hide_legacy_widget' );

/**
 * Whether the widget loads Font Awesome. Themes that have it switch it off.
 *
 * @return bool True to load it.
 */
function doil_loads_font_awesome() {
	$options = get_option( 'kamn_iconlist_options' );

	return ! isset( $options['kamn_iconlist_fontawesome_control'] ) || (bool) $options['kamn_iconlist_fontawesome_control'];
}

/**
 * Enqueues the widget's styles.
 */
function doil_enqueue_widget_styles() {
	if ( doil_loads_font_awesome() ) {
		wp_enqueue_style( 'kamn-iconlist-css-fontawesome', plugins_url( 'legacy/css/font-awesome.css', DOIL_FILE ), array(), '4.7.0' );
	}

	wp_enqueue_style( 'kamn-css-iconlist', plugins_url( 'legacy/css/widget.css', DOIL_FILE ), array(), DOIL_VERSION );
}

/**
 * Loads the styles in the page head when the widget is in a widget area. The
 * widget itself loads them when it is shown in another way.
 */
function doil_maybe_enqueue_widget_styles() {
	if ( is_active_widget( false, false, 'widget-iconlist-kamn' ) ) {
		doil_enqueue_widget_styles();
	}
}
add_action( 'wp_enqueue_scripts', 'doil_maybe_enqueue_widget_styles', 20 );

/**
 * Registers the widget's one option, so the admin page can save it.
 */
function doil_register_widget_option() {
	$switch = array(
		'type' => 'integer',
		'enum' => array( 0, 1 ),
	);

	register_setting(
		'kamn_iconlist_options_group',
		'kamn_iconlist_options',
		array(
			'type'              => 'object',
			'sanitize_callback' => 'doil_sanitize_widget_option',
			'show_in_rest'      => array(
				'schema' => array(
					'type'       => 'object',
					'properties' => array(
						'kamn_iconlist_fontawesome_control' => $switch,
						// Saved by versions before 1.0.0.
						'kamn_iconlist_reset_control' => $switch,
					),
				),
			),
		)
	);
}
add_action( 'init', 'doil_register_widget_option' );

/**
 * Sanitizes the option.
 *
 * @param mixed $value New value.
 * @return int[] Option.
 */
function doil_sanitize_widget_option( $value ) {
	return array(
		'kamn_iconlist_fontawesome_control' => empty( $value['kamn_iconlist_fontawesome_control'] ) ? 0 : 1,
	);
}

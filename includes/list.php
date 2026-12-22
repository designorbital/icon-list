<?php
/**
 * Icons for WordPress's own List block.
 *
 * A list without the plugin's setting is not touched. The icons are added when
 * the page is shown and never saved in the content, so without the plugin a
 * normal list stays.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds the settings to the List and List Item blocks, and passes a list's
 * settings on to its items and to the lists inside them.
 *
 * @param array  $args Block type arguments.
 * @param string $name Block name.
 * @return array Block type arguments.
 */
function doil_block_type_args( $args, $name ) {
	if ( 'core/list' === $name ) {
		$args['attributes']['doilList'] = array( 'type' => 'object' );

		$args['provides_context'] = array_merge(
			$args['provides_context'] ?? array(),
			array(
				'icon-list/settings' => 'doilList',
				'icon-list/ordered'  => 'ordered',
			)
		);
	} elseif ( 'core/list-item' === $name ) {
		$args['attributes']['doilItem'] = array( 'type' => 'object' );
	} else {
		return $args;
	}

	$args['uses_context'] = array_merge(
		$args['uses_context'] ?? array(),
		array( 'icon-list/settings', 'icon-list/ordered' )
	);

	return $args;
}
add_filter( 'register_block_type_args', 'doil_block_type_args', 10, 2 );

/**
 * Registers the stylesheet, small enough for WordPress to print it in the page.
 */
function doil_register_style() {
	$asset_file = DOIL_DIR . 'build/editor/index.asset.php';

	if ( ! file_exists( $asset_file ) ) {
		return;
	}

	$asset = require $asset_file;

	wp_register_style( 'icon-list', plugins_url( 'build/editor/style-index.css', DOIL_FILE ), array(), $asset['version'] );
	wp_style_add_data( 'icon-list', 'path', DOIL_DIR . 'build/editor/style-index.css' );
}
add_action( 'init', 'doil_register_style' );

/**
 * Returns a saved color as CSS.
 *
 * @param mixed $value `var:preset|color|slug` or a hex color.
 * @return string CSS color, or an empty string when the value is neither.
 */
function doil_get_css_color( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}

	if ( preg_match( '/^var:preset\|color\|([a-z0-9-]+)$/', $value, $matches ) ) {
		return 'var(--wp--preset--color--' . $matches[1] . ')';
	}

	return preg_match( '/^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value ) ? $value : '';
}

/**
 * Returns the class names and variables of a list's settings.
 *
 * Must match getListProps() in src/editor/settings.js.
 *
 * @param array $settings List settings.
 * @return array{classes: string[], style: string} Class names and CSS.
 */
function doil_get_list_props( $settings ) {
	$classes = array();
	$style   = '';
	$options = array(
		'shape'  => array( 'circle', 'rounded', 'square' ),
		'layout' => array( 'row', 'columns' ),
		'items'  => array( 'lines', 'cards' ),
	);

	foreach ( $options as $key => $values ) {
		$value = $settings[ $key ] ?? '';

		if ( in_array( $value, $values, true ) ) {
			$classes[] = 'doil-' . $value;
		}
	}

	// Lowest and highest value of each number, and its unit.
	$numbers = array(
		'size'    => array( 0.5, 6, 'em' ),
		'gap'     => array( 0, 3, 'em' ),
		'space'   => array( 0, 4, 'em' ),
		'columns' => array( 2, 4, '' ),
	);

	foreach ( $numbers as $key => list( $min, $max, $unit ) ) {
		if ( isset( $settings[ $key ] ) && is_numeric( $settings[ $key ] ) ) {
			$style .= '--doil-' . $key . ':' . min( $max, max( $min, (float) $settings[ $key ] ) ) . $unit . ';';
		}
	}

	foreach ( array( 'color', 'background' ) as $key ) {
		$color = doil_get_css_color( $settings[ $key ] ?? '' );

		if ( '' !== $color ) {
			$style .= '--doil-' . $key . ':' . $color . ';';
		}
	}

	return array(
		'classes' => $classes,
		'style'   => $style,
	);
}

/**
 * Whether settings turn a list into an icon list.
 *
 * @param mixed $settings List settings.
 * @return bool True for an icon list.
 */
function doil_is_icon_list( $settings ) {
	return is_array( $settings ) && ! empty( $settings['icon'] ) && is_string( $settings['icon'] );
}

/**
 * Prepares the list itself: classes, variables and styles.
 *
 * @param string   $content Rendered block.
 * @param array    $block   Parsed block.
 * @param WP_Block $instance Block instance.
 * @return string Rendered block.
 */
function doil_render_list( $content, $block, $instance ) {
	$own      = $block['attrs']['doilList'] ?? null;
	$settings = $own ?? ( $instance->context['icon-list/settings'] ?? null );

	// A numbered list keeps its numbers.
	if ( ! empty( $block['attrs']['ordered'] ) || ! doil_is_icon_list( $settings ) ) {
		return $content;
	}

	$tags = new WP_HTML_Tag_Processor( $content );

	if ( ! $tags->next_tag( 'UL' ) ) {
		return $content;
	}

	$tags->add_class( 'doil-list' );

	// Safari does not announce a list without bullets as a list.
	$tags->set_attribute( 'role', 'list' );

	// A list inside an item takes icon, colors and sizes from the outer list,
	// but not its layout.
	if ( $own ) {
		$props = doil_get_list_props( $own );

		foreach ( $props['classes'] as $class_name ) {
			$tags->add_class( $class_name );
		}

		if ( '' !== $props['style'] ) {
			$style = rtrim( trim( (string) $tags->get_attribute( 'style' ) ), ';' );
			$tags->set_attribute( 'style', ltrim( $style . ';' . rtrim( $props['style'], ';' ), ';' ) );
		}
	}

	wp_enqueue_style( 'icon-list' );

	return $tags->get_updated_html();
}
add_filter( 'render_block_core/list', 'doil_render_list', 10, 3 );

/**
 * Whether an item's text is one link and nothing else. The icon then belongs
 * to the link as well.
 *
 * @param string $text Item content.
 * @return bool True for a single link.
 */
function doil_is_single_link( $text ) {
	$text = trim( $text );

	return 1 === preg_match( '/^<a\s/i', $text )
		&& '</a>' === strtolower( substr( $text, -4 ) )
		&& 1 === substr_count( strtolower( $text ), '</a>' );
}

/**
 * Puts the icon in front of an item's content.
 *
 * @param string   $content  Rendered block.
 * @param array    $block    Parsed block.
 * @param WP_Block $instance Block instance.
 * @return string Rendered block.
 */
function doil_render_list_item( $content, $block, $instance ) {
	$settings = $instance->context['icon-list/settings'] ?? null;

	if ( ! empty( $instance->context['icon-list/ordered'] ) || ! doil_is_icon_list( $settings ) ) {
		return $content;
	}

	// Reads the positions WordPress's own HTML parser found.
	$tags = new class( $content ) extends WP_HTML_Tag_Processor {
		/**
		 * Returns where the current tag ends.
		 *
		 * @return int Offset.
		 */
		public function get_tag_end() {
			$this->set_bookmark( 'doil-tag' );
			$span = $this->bookmarks['doil-tag'];

			return $span->start + $span->length;
		}
	};
	$end  = strripos( $content, '</li>' );

	if ( ! $tags->next_tag( 'LI' ) || false === $end ) {
		return $content;
	}

	$start = $tags->get_tag_end();
	$open  = substr( $content, 0, $start );
	$text  = substr( $content, $start, $end - $start );

	if ( doil_is_single_link( $text ) ) {
		$tags->add_class( 'doil-linked' );
		$open = substr( $tags->get_updated_html(), 0, -( strlen( $content ) - $start ) );
	}

	$svg = doil_get_svg( $block['attrs']['doilItem']['icon'] ?? '' );

	if ( '' === $svg ) {
		$svg = doil_get_svg( $settings['icon'] );
	}

	return $open . '<span class="doil-icon" aria-hidden="true">' . $svg . '</span><div class="doil-text">' . $text . '</div>' . substr( $content, $end );
}
add_filter( 'render_block_core/list-item', 'doil_render_list_item', 10, 3 );

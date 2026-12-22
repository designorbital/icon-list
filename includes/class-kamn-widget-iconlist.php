<?php
/**
 * The classic Icon List widget.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icon List widget.
 */
class Kamn_Widget_Iconlist extends WP_Widget {

	/**
	 * The highest number of items.
	 */
	const MAX_ITEMS = 50;

	/**
	 * Sets up the widget.
	 */
	public function __construct() {
		parent::__construct(
			'widget-iconlist-kamn',
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- used since version 0.1.
			apply_filters( 'icon_list_widget_name', esc_html__( 'Icon List', 'icon-list' ) ),
			array(
				'classname'   => 'widget-iconlist-kamn',
				'description' => esc_html__( 'A widget to display list using icons.', 'icon-list' ),
			)
		);
	}

	/**
	 * Shows the widget.
	 *
	 * @param array $args     Widget area arguments.
	 * @param array $instance Widget settings.
	 */
	public function widget( $args, $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->get_defaults() );
		$items    = is_array( $instance['iconlist_skeleton'] ) ? $instance['iconlist_skeleton'] : array();

		doil_enqueue_widget_styles();

		// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- the theme's own widget area HTML.
		echo $args['before_widget'];
		?>
		<div class="widget-iconlist-global-wrapper">
			<div class="widget-iconlist-container">

				<?php if ( ! empty( $instance['title'] ) ) : ?>
				<div class="widget-iconlist-row">
					<div class="widget-iconlist-col">
					<?php
					// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress's own filter.
					$title = apply_filters( 'widget_title', $instance['title'], $instance, $this->id_base );
					echo $args['before_title'] . '<span>' . wp_kses_post( $title ) . '</span>' . $args['after_title'];
					?>
					</div>
				</div>
				<?php endif; ?>

				<div class="widget-iconlist-row">
					<div class="widget-iconlist-col">

						<ul class="widget-iconlist <?php echo esc_attr( $args['widget_id'] ?? '' ); ?>">
							<?php
							foreach ( $items as $item ) :
								$item = wp_parse_args(
									(array) $item,
									array(
										'title' => '',
										'link'  => '',
										'icon'  => '',
									)
								);
								?>
							<li>
								<span class="iconlist-icon fa fa-fw <?php echo esc_attr( $item['icon'] ); ?>"></span>
								<?php if ( ! empty( $item['link'] ) ) : ?>
								<a href="<?php echo esc_url( $item['link'] ); ?>">
								<?php endif; ?>
									<span class="iconlist-title"><?php echo wp_kses_post( $item['title'] ); ?></span>
								<?php if ( ! empty( $item['link'] ) ) : ?>
								</a>
								<?php endif; ?>
							</li>
							<?php endforeach; ?>
						</ul>

					</div>
				</div>

			</div>
		</div>
		<?php
		echo $args['after_widget'];
		// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Sanitizes the settings before they are saved.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Old settings.
	 * @return array Settings.
	 */
	public function update( $new_instance, $old_instance ) {
		$instance = (array) $old_instance;
		$items    = $new_instance['iconlist_skeleton'] ?? array();

		$instance['title']             = sanitize_text_field( $new_instance['title'] ?? '' );
		$instance['iconlist_number']   = min( self::MAX_ITEMS, max( 1, absint( $new_instance['iconlist_number'] ?? 1 ) ) );
		$instance['iconlist_skeleton'] = array();

		foreach ( is_array( $items ) ? $items : array() as $key => $item ) {
			$icon = preg_split( '/\s+/', (string) ( $item['icon'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );

			$instance['iconlist_skeleton'][ absint( $key ) ] = array(
				'title' => wp_kses_post( $item['title'] ?? '' ),
				'link'  => sanitize_url( $item['link'] ?? '' ),
				'icon'  => implode( ' ', array_map( 'sanitize_html_class', $icon ) ),
			);
		}

		return $instance;
	}

	/**
	 * Shows the settings.
	 *
	 * @param array $instance Widget settings.
	 */
	public function form( $instance ) {
		$instance = wp_parse_args( (array) $instance, $this->get_defaults() );
		$number   = min( self::MAX_ITEMS, max( 1, (int) $instance['iconlist_number'] ) );
		$fields   = array(
			'title' => __( 'Title:', 'icon-list' ),
			'link'  => __( 'Title Link (if any):', 'icon-list' ),
			'icon'  => __( 'Icon Code:', 'icon-list' ),
		);
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', 'icon-list' ); ?></label>
			<input type="text" class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" value="<?php echo esc_attr( $instance['title'] ); ?>" />
		</p>

		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'iconlist_number' ) ); ?>"><?php esc_html_e( 'Number of icon list to display:', 'icon-list' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'iconlist_number' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'iconlist_number' ) ); ?>">
				<?php for ( $option = 1; $option <= self::MAX_ITEMS; $option++ ) : ?>
				<option value="<?php echo esc_attr( $option ); ?>" <?php selected( $number, $option ); ?>><?php echo esc_html( $option ); ?></option>
				<?php endfor; ?>
			</select>
		</p>
		<?php
		for ( $index = 1; $index <= $number; $index++ ) :
			?>
		<p><strong><?php esc_html_e( 'Icon List', 'icon-list' ); ?> <?php echo esc_html( $index ); ?></strong></p>
			<?php
			foreach ( $fields as $key => $label ) :
				$id = $this->get_field_id( 'iconlist_skeleton' ) . '-' . $index . '-' . $key;
				?>
		<p>
			<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
			<input type="text" class="widefat" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'iconlist_skeleton' ) . '[' . $index . '][' . $key . ']' ); ?>" value="<?php echo esc_attr( $instance['iconlist_skeleton'][ $index ][ $key ] ?? '' ); ?>" />
		</p>
				<?php
			endforeach;
		endfor;
		?>
		<p>
			<?php esc_html_e( 'For Font Awesome:', 'icon-list' ); ?> <code>fa-phone</code>
			<a href="https://fontawesome.com/v4/icons/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Choose Font Awesome Icons', 'icon-list' ); ?></a>
		</p>
		<?php
	}

	/**
	 * Returns the settings of a new widget.
	 *
	 * @return array Settings.
	 */
	private function get_defaults() {
		return array(
			'title'             => __( 'Icon List', 'icon-list' ),
			'iconlist_number'   => 1,
			'iconlist_skeleton' => array(),
		);
	}
}

<?php
/**
 * Asks administrators, now and then, for a review on WordPress.org.
 *
 * The notice first shows two weeks after the plugin is first seen on the site,
 * on the Dashboard, the Plugins screen and the plugin's settings page. "Remind
 * me later" brings it back twice at most; every other button, and the close
 * button, ends it for good. Nothing is sent anywhere.
 *
 * @package IconList
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DOIL_REVIEW_URL', 'https://wordpress.org/support/plugin/icon-list/reviews/#new-post' );
define( 'DOIL_REVIEW_FIRST_DELAY', 14 * DAY_IN_SECONDS );
define( 'DOIL_REVIEW_LATER_DELAY', 30 * DAY_IN_SECONDS );
define( 'DOIL_REVIEW_MAX_REMINDERS', 2 );

/**
 * Returns when the notice is due. Starts the two weeks on the first call.
 *
 * @return array `done` (bool), `due` (timestamp) and `reminders` (times put off).
 */
function doil_get_review_state() {
	$state = get_option( 'doil_review_notice' );

	if ( ! is_array( $state ) ) {
		$state = array( 'due' => time() + DOIL_REVIEW_FIRST_DELAY );
		update_option( 'doil_review_notice', $state, false );
	}

	return wp_parse_args(
		$state,
		array(
			'done'      => false,
			'due'       => 0,
			'reminders' => 0,
		)
	);
}

/**
 * Shows the notice when it is due.
 */
function doil_show_review_notice() {
	$screen  = get_current_screen();
	$screens = array( 'dashboard', 'plugins', 'settings_page_' . DOIL_ADMIN_PAGE );

	if ( ! $screen || ! in_array( $screen->id, $screens, true ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$state = doil_get_review_state();

	if ( $state['done'] || time() < $state['due'] ) {
		return;
	}

	// DesignOrbital plugins share this action, so only one of them asks at a time.
	if ( did_action( 'designorbital_review_notice' ) ) {
		return;
	}

	/**
	 * Fires when a DesignOrbital plugin shows its review notice.
	 */
	do_action( 'designorbital_review_notice' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Shared by all DesignOrbital plugins on purpose.

	doil_enqueue_review_assets();
	?>
	<div class="notice is-dismissible doil-review-notice" data-nonce="<?php echo esc_attr( wp_create_nonce( 'doil_review_notice' ) ); ?>">
		<img src="<?php echo esc_url( plugin_dir_url( DOIL_FILE ) . 'images/logo.webp' ); ?>" alt="" width="48" height="48">
		<div>
			<p class="doil-review-notice__title"><strong><?php esc_html_e( 'Enjoying Icon List?', 'icon-list' ); ?></strong></p>
			<p><?php esc_html_e( 'Thank you for using our icon lists! Would you take a minute to write an honest review on WordPress.org? It helps other people find the plugin and helps us make it better.', 'icon-list' ); ?></p>
			<p class="doil-review-notice__actions">
				<a class="button button-primary" href="<?php echo esc_url( DOIL_REVIEW_URL ); ?>" target="_blank" rel="noopener noreferrer" data-answer="done">
					<?php esc_html_e( 'Write a review', 'icon-list' ); ?>
					<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'icon-list' ); ?></span>
				</a>
				<?php if ( $state['reminders'] < DOIL_REVIEW_MAX_REMINDERS ) : ?>
					<button type="button" class="button" data-answer="later"><?php esc_html_e( 'Remind me later', 'icon-list' ); ?></button>
				<?php endif; ?>
				<button type="button" class="button-link" data-answer="done"><?php esc_html_e( 'I already did', 'icon-list' ); ?></button>
			</p>
		</div>
	</div>
	<?php
}
add_action( 'admin_notices', 'doil_show_review_notice' );

/**
 * Adds the notice's few styles and its script, only where the notice shows.
 */
function doil_enqueue_review_assets() {
	$handle = 'doil-review-notice';

	// The page's head is already printed, so WordPress prints these in the footer.
	wp_register_style( $handle, false, array(), DOIL_VERSION );
	wp_enqueue_style( $handle );
	wp_add_inline_style(
		$handle,
		'.doil-review-notice{display:flex;gap:16px;align-items:flex-start;padding-top:12px;padding-bottom:12px;border-left-color:var(--wp-admin-theme-color,#2271b1)}
		.doil-review-notice[hidden]{display:none}
		.doil-review-notice img{flex:none}
		.doil-review-notice p{margin:0 0 8px;padding:0}
		.doil-review-notice .doil-review-notice__title{font-size:14px}
		.doil-review-notice .doil-review-notice__actions{display:flex;flex-wrap:wrap;gap:8px 12px;align-items:center;margin:12px 0 0}'
	);

	wp_register_script( $handle, false, array(), DOIL_VERSION, true );
	wp_enqueue_script( $handle );
	wp_add_inline_script(
		$handle,
		"( function () {
			const notice = document.querySelector( '.doil-review-notice' );
			if ( ! notice ) {
				return;
			}
			notice.addEventListener( 'click', function ( event ) {
				const button = event.target.closest( '[data-answer], .notice-dismiss' );
				if ( ! button ) {
					return;
				}
				const body = new FormData();
				body.append( 'action', 'doil_review_notice' );
				body.append( 'nonce', notice.dataset.nonce );
				body.append( 'answer', button.dataset.answer || 'done' );
				window.fetch( window.ajaxurl, { method: 'POST', body: body, keepalive: true } );
				// WordPress fades the notice out itself for its close button.
				if ( button.dataset.answer ) {
					notice.hidden = true;
				}
			} );
		} )();"
	);
}

/**
 * Saves the answer: ask again in a month, or never again.
 */
function doil_save_review_answer() {
	check_ajax_referer( 'doil_review_notice', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( null, 403 );
	}

	$answer = isset( $_POST['answer'] ) ? sanitize_key( $_POST['answer'] ) : '';
	$state  = doil_get_review_state();

	if ( 'later' === $answer && $state['reminders'] < DOIL_REVIEW_MAX_REMINDERS ) {
		$state['due'] = time() + DOIL_REVIEW_LATER_DELAY;
		++$state['reminders'];
	} else {
		$state['done'] = true;
	}

	update_option( 'doil_review_notice', $state, false );
	wp_send_json_success();
}
add_action( 'wp_ajax_doil_review_notice', 'doil_save_review_answer' );

/**
 * Adds the review card to the plugin's Dashboard.
 *
 * @param array $links Links of the admin page.
 * @return array Links.
 */
function doil_add_review_card( $links ) {
	$links['review'] = DOIL_REVIEW_URL;

	return $links;
}
add_filter( 'doil_links', 'doil_add_review_card' );

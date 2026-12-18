<?php
/**
 * Site Options: admin menu page for site-wide settings (option tales2tiles_site), administrators only.
 * Field format and types: inc/fields.php. Templates read values with tales2tiles_site( 'key' ).
 *
 * @package Tales2Tiles
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions grouped by section: key => array( type, label, default, options ).
 *
 * @return array
 */
function tales2tiles_site_fields() {
	return array(
		__( 'Holiday closure', 'tales2tiles' ) => array(
			'holiday_on'    => array( 'checkbox', __( 'Close the shop', 'tales2tiles' ), '', array( 'help' => __( 'Every public page shows the closed page. Order tracking stays open, and Shop orders works while you are logged in. New orders are refused.', 'tales2tiles' ) ) ),
			'holiday_title' => array( 'text', __( 'Headline', 'tales2tiles' ), __( 'Closed for the holidays', 'tales2tiles' ) ),
			'holiday_text'  => array( 'textarea', __( 'Message', 'tales2tiles' ), __( 'We are taking a short break from printing. We will be back making your photos into magnets soon.', 'tales2tiles' ) ),
			'holiday_until' => array( 'datetime', __( 'Open again', 'tales2tiles' ), '', array( 'help' => __( 'Optional. The shop opens itself at this time (Settings → General time zone). Leave empty to stay closed until you untick the box.', 'tales2tiles' ) ) ),
		),
		__( 'Top banner', 'tales2tiles' ) => array(
			'bar_on'    => array( 'checkbox', __( 'Show the scrolling banner', 'tales2tiles' ), '', array( 'help' => __( 'A moving strip of messages above the header on every page.', 'tales2tiles' ) ) ),
			'bar_items' => array(
				'list',
				__( 'Messages', 'tales2tiles' ),
				array(),
				array(
					'columns' => array( array( 'text', __( 'Message', 'tales2tiles' ) ), array( 'text', __( 'Link (optional)', 'tales2tiles' ) ) ),
					'add'     => __( 'Add message', 'tales2tiles' ),
				),
			),
			'bar_start' => array( 'datetime', __( 'Start showing', 'tales2tiles' ), '', array( 'help' => __( 'Optional. Leave empty to start right away. Uses the site time zone (Settings → General).', 'tales2tiles' ) ) ),
			'bar_end'   => array( 'datetime', __( 'Stop showing', 'tales2tiles' ), '', array( 'help' => __( 'Optional. Leave empty to keep it on until you untick the box.', 'tales2tiles' ) ) ),
		),
	);
}

/**
 * A Site Options value.
 *
 * @param string $key Field key.
 * @return mixed
 */
function tales2tiles_site( $key ) {
	return tales2tiles_field( 'site', $key );
}

/**
 * Admin menu entry; its screen loads the field scripts.
 */
function tales2tiles_site_menu() {
	$hook = add_menu_page( __( 'Site Options', 'tales2tiles' ), __( 'Site Options', 'tales2tiles' ), 'manage_options', 'tales2tiles-site', 'tales2tiles_site_page', 'dashicons-admin-generic', 59 );
	add_action( 'load-' . $hook, 'tales2tiles_field_assets' );
}
add_action( 'admin_menu', 'tales2tiles_site_menu' );

/**
 * Site Options screen.
 */
function tales2tiles_site_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Site Options', 'tales2tiles' ); ?></h1>
		<?php if ( isset( $_GET['updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only. ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'tales2tiles' ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="tales2tiles_site">
			<?php tales2tiles_fields_html( 'site' ); ?>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Save Site Options.
 */
function tales2tiles_site_save() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'tales2tiles' ), 403 );
	}
	check_admin_referer( 'tales2tiles_site', 'tales2tiles_site_nonce' );
	update_option( 'tales2tiles_site', array_merge( (array) get_option( 'tales2tiles_site', array() ), tales2tiles_clean_fields( 'site' ) ), false );
	wp_safe_redirect( admin_url( 'admin.php?page=tales2tiles-site&updated=1' ) );
	exit;
}
add_action( 'admin_post_tales2tiles_site', 'tales2tiles_site_save' );

/**
 * Shop is closed for the holidays: the box is ticked and "Open again" has not passed.
 *
 * @return bool
 */
function tales2tiles_shop_closed() {
	if ( '1' !== tales2tiles_site( 'holiday_on' ) ) {
		return false;
	}
	$until = (string) tales2tiles_site( 'holiday_until' );
	return ! $until || current_datetime()->format( 'Y-m-d\TH:i' ) < $until;
}

/**
 * Refusal for checkout and photo uploads while the shop is closed.
 *
 * @return WP_Error|null
 */
function tales2tiles_shop_closed_error() {
	if ( ! tales2tiles_shop_closed() ) {
		return null;
	}
	return new WP_Error( 'tales2tiles_closed', __( 'The shop is closed for the holidays.', 'tales2tiles' ), array( 'status' => 503 ) );
}

/**
 * Pages that stay accessible while the shop is closed.
 *
 * @return bool
 */
function tales2tiles_holiday_allowed() {
	return is_page( 'track' ) || ( is_page( 'shop-orders' ) && current_user_can( 'manage_options' ) );
}

/**
 * Replace every public page with the closed page. Order tracking stays open; Shop orders stays up for a logged-in owner.
 */
function tales2tiles_holiday_screen() {
	if ( ! tales2tiles_shop_closed() || is_robots() || is_feed() || is_trackback() || tales2tiles_holiday_allowed() ) {
		return;
	}
	$until = (string) tales2tiles_site( 'holiday_until' );
	status_header( 503 );
	if ( $until && ( $dt = date_create_immutable( $until, wp_timezone() ) ) ) {
		header( 'Retry-After: ' . gmdate( 'D, d M Y H:i:s', $dt->getTimestamp() ) . ' GMT' );
	}
	nocache_headers();
	foreach ( array( 'tales2tiles-app', 'tales2tiles-swiper', 'tales2tiles-photoswipe', 'tales2tiles-photoswipe-lightbox' ) as $handle ) {
		wp_dequeue_script( $handle );
	}
	wp_dequeue_style( 'tales2tiles-editor-fonts' );
	include get_template_directory() . '/holiday.php';
	exit;
}
add_action( 'template_redirect', 'tales2tiles_holiday_screen', 0 );

/**
 * Browser tab title on the closed page.
 *
 * @param array $parts Title parts.
 * @return array
 */
function tales2tiles_holiday_title( $parts ) {
	if ( is_admin() || ! tales2tiles_shop_closed() || tales2tiles_holiday_allowed() ) {
		return $parts;
	}
	$parts['title'] = tales2tiles_site( 'holiday_title' ) ?: __( 'Closed for the holidays', 'tales2tiles' );
	return $parts;
}
add_filter( 'document_title_parts', 'tales2tiles_holiday_title' );

/**
 * Reminder in wp-admin while the closed page is live.
 */
function tales2tiles_holiday_notice() {
	if ( ! tales2tiles_shop_closed() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	esc_html_e( 'The shop is closed for the holidays. Visitors see the closed page on every page.', 'tales2tiles' );
	echo ' <a href="' . esc_url( admin_url( 'admin.php?page=tales2tiles-site' ) ) . '">' . esc_html__( 'Site Options', 'tales2tiles' ) . '</a>';
	echo '</p></div>';
}
add_action( 'admin_notices', 'tales2tiles_holiday_notice' );

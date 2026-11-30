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

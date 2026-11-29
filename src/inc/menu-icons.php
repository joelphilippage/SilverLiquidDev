<?php
/**
 * Icons for menu items and buttons.
 *
 * Adds an "Icon" dropdown to each item under Appearance > Menus. The chosen
 * icon is shown before the item's label.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Icons that can be picked for menu items and buttons.
 *
 * @return array Icon key => label.
 */
function turn_da_page_icon_choices() {
	return array(
		''          => __( 'None', 'turn-da-page' ),
		'gamepad'   => __( 'Game controller', 'turn-da-page' ),
		'dice'      => __( 'Dice', 'turn-da-page' ),
		'cards'     => __( 'Cards', 'turn-da-page' ),
		'news'      => __( 'Newspaper', 'turn-da-page' ),
		'book'      => __( 'Book', 'turn-da-page' ),
		'user'      => __( 'Person', 'turn-da-page' ),
		'users'     => __( 'People', 'turn-da-page' ),
		'home'      => __( 'Home', 'turn-da-page' ),
		'chat'      => __( 'Chat bubble', 'turn-da-page' ),
		'mail'      => __( 'Mail', 'turn-da-page' ),
		'star'      => __( 'Star', 'turn-da-page' ),
		'trophy'    => __( 'Trophy', 'turn-da-page' ),
		'heart'     => __( 'Heart', 'turn-da-page' ),
		'play'      => __( 'Play', 'turn-da-page' ),
		'info'      => __( 'Info', 'turn-da-page' ),
		'code'      => __( 'Code', 'turn-da-page' ),
		'cart'      => __( 'Shopping cart', 'turn-da-page' ),
		'link'      => __( 'Link', 'turn-da-page' ),
		'arrow'     => __( 'Arrow', 'turn-da-page' ),
		'discord'   => __( 'Discord', 'turn-da-page' ),
		'github'    => __( 'GitHub', 'turn-da-page' ),
		'instagram' => __( 'Instagram', 'turn-da-page' ),
		'rss'       => __( 'RSS', 'turn-da-page' ),
	);
}

/**
 * Sanitize an icon choice.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function turn_da_page_sanitize_icon( $value ) {
	$value = is_string( $value ) ? $value : '';
	return array_key_exists( $value, turn_da_page_icon_choices() ) ? $value : '';
}

/**
 * "Icon" dropdown on each menu item (Appearance > Menus).
 *
 * @param int     $item_id Menu item ID.
 * @param WP_Post $item    Menu item.
 */
function turn_da_page_menu_item_icon_field( $item_id, $item ) {
	$current = get_post_meta( $item_id, '_turn_da_page_menu_icon', true );
	?>
	<p class="field-turn-da-page-icon description description-wide">
		<label for="edit-menu-item-icon-<?php echo esc_attr( $item_id ); ?>">
			<?php esc_html_e( 'Icon', 'turn-da-page' ); ?><br>
			<select id="edit-menu-item-icon-<?php echo esc_attr( $item_id ); ?>" class="widefat" name="turn_da_page_menu_icon[<?php echo esc_attr( $item_id ); ?>]">
				<?php foreach ( turn_da_page_icon_choices() as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current, $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'turn_da_page_menu_item_icon_field', 10, 2 );

/**
 * Save the menu item icon. WordPress has already checked the menu form's nonce.
 *
 * @param int $menu_id         Menu ID.
 * @param int $menu_item_db_id Menu item ID.
 */
function turn_da_page_save_menu_item_icon( $menu_id, $menu_item_db_id ) {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified by wp-admin/nav-menus.php.
	if ( ! current_user_can( 'edit_theme_options' ) || ! isset( $_POST['turn_da_page_menu_icon'] ) || ! is_array( $_POST['turn_da_page_menu_icon'] ) ) {
		return;
	}
	$icons = wp_unslash( $_POST['turn_da_page_menu_icon'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized below.
	// phpcs:enable
	if ( ! array_key_exists( $menu_item_db_id, $icons ) ) {
		return;
	}
	$icon = turn_da_page_sanitize_icon( sanitize_key( $icons[ $menu_item_db_id ] ) );
	if ( '' === $icon ) {
		delete_post_meta( $menu_item_db_id, '_turn_da_page_menu_icon' );
	} else {
		update_post_meta( $menu_item_db_id, '_turn_da_page_menu_icon', $icon );
	}
}
add_action( 'wp_update_nav_menu_item', 'turn_da_page_save_menu_item_icon', 10, 2 );

/**
 * Show the chosen icon before the menu item's label.
 *
 * @param string  $title Menu item title.
 * @param WP_Post $item  Menu item.
 * @return string
 */
function turn_da_page_menu_item_icon_output( $title, $item ) {
	$icon = isset( $item->ID ) ? get_post_meta( $item->ID, '_turn_da_page_menu_icon', true ) : '';
	$svg  = $icon ? turn_da_page_icon( $icon ) : '';
	if ( '' === $svg ) {
		return $title;
	}
	return '<span class="menu-icon">' . $svg . '</span>' . $title;
}
add_filter( 'nav_menu_item_title', 'turn_da_page_menu_item_icon_output', 10, 2 );

<?php
/**
 * Store links for game posts (Steam, Google Play, itch.io).
 *
 * Adds a "Store links" box to the post editor. Links that are set show as
 * icon buttons on post cards, featured cards, and the post itself.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Supported stores: meta key suffix => label and icon.
 *
 * @return array
 */
function turn_da_page_stores() {
	return array(
		'steam'      => array(
			'label'       => __( 'Steam', 'turn-da-page' ),
			'icon'        => 'steam',
			'placeholder' => 'https://store.steampowered.com/app/…',
		),
		'googleplay' => array(
			'label'       => __( 'Google Play', 'turn-da-page' ),
			'icon'        => 'googleplay',
			'placeholder' => 'https://play.google.com/store/apps/details?id=…',
		),
		'itch'       => array(
			'label'       => __( 'itch.io', 'turn-da-page' ),
			'icon'        => 'itch',
			'placeholder' => 'https://yourname.itch.io/your-game',
		),
	);
}

/**
 * Register the post meta (also available to the REST API / block editor).
 */
function turn_da_page_register_store_meta() {
	foreach ( array_keys( turn_da_page_stores() ) as $store ) {
		register_post_meta(
			'post',
			'_turn_da_page_store_' . $store,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
				'show_in_rest'      => true,
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'turn_da_page_register_store_meta' );

/**
 * Add the "Store links" box to the post editor.
 */
function turn_da_page_add_store_meta_box() {
	add_meta_box(
		'turn-da-page-store-links',
		__( 'Store links', 'turn-da-page' ),
		'turn_da_page_store_meta_box',
		'post',
		'side'
	);
}
add_action( 'add_meta_boxes', 'turn_da_page_add_store_meta_box' );

/**
 * Render the "Store links" box.
 *
 * @param WP_Post $post Post being edited.
 */
function turn_da_page_store_meta_box( $post ) {
	wp_nonce_field( 'turn_da_page_store_links', 'turn_da_page_store_nonce' );
	echo '<p class="description">' . esc_html__( 'Links that are filled in show as icons on this post\'s previews and on the post.', 'turn-da-page' ) . '</p>';
	foreach ( turn_da_page_stores() as $store => $info ) {
		$id    = 'turn-da-page-store-' . $store;
		$value = get_post_meta( $post->ID, '_turn_da_page_store_' . $store, true );
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="url" class="widefat" id="%1$s" name="turn_da_page_store[%3$s]" value="%4$s" placeholder="%5$s"></p>',
			esc_attr( $id ),
			esc_html( $info['label'] ),
			esc_attr( $store ),
			esc_attr( $value ),
			esc_attr( $info['placeholder'] )
		);
	}
}

/**
 * Save the store links.
 *
 * @param int $post_id Post ID.
 */
function turn_da_page_save_store_links( $post_id ) {
	if ( ! isset( $_POST['turn_da_page_store_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['turn_da_page_store_nonce'] ) ), 'turn_da_page_store_links' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$input = isset( $_POST['turn_da_page_store'] ) && is_array( $_POST['turn_da_page_store'] ) ? wp_unslash( $_POST['turn_da_page_store'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized per field below.
	foreach ( array_keys( turn_da_page_stores() ) as $store ) {
		$url = isset( $input[ $store ] ) ? esc_url_raw( trim( (string) $input[ $store ] ) ) : '';
		if ( '' === $url ) {
			delete_post_meta( $post_id, '_turn_da_page_store_' . $store );
		} else {
			update_post_meta( $post_id, '_turn_da_page_store_' . $store, $url );
		}
	}
}
add_action( 'save_post_post', 'turn_da_page_save_store_links' );

/**
 * Store icon links for a post, or '' when none are set.
 *
 * @param int|null $post_id Post ID (defaults to the current post).
 * @return string HTML.
 */
function turn_da_page_get_store_links( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$links   = array();
	foreach ( turn_da_page_stores() as $store => $info ) {
		$url = get_post_meta( $post_id, '_turn_da_page_store_' . $store, true );
		if ( $url ) {
			$label   = sprintf(
				/* translators: 1: game title, 2: store name. */
				__( '%1$s on %2$s', 'turn-da-page' ),
				get_the_title( $post_id ),
				$info['label']
			);
			$links[] = sprintf(
				'<a class="store-link store-link--%1$s" href="%2$s" target="_blank" rel="noopener" aria-label="%3$s" title="%4$s">%5$s</a>',
				esc_attr( $store ),
				esc_url( $url ),
				esc_attr( $label ),
				esc_attr( $info['label'] ),
				turn_da_page_icon( $info['icon'] )
			);
		}
	}
	return $links ? '<div class="store-links">' . implode( '', $links ) . '</div>' : '';
}

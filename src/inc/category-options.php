<?php
/**
 * Per-category display options.
 *
 * Adds a "Reading time" choice (site default / show / hide) to the category
 * add and edit screens (Posts > Categories). Subcategories inherit from their
 * parent unless they set their own value.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allowed values for the reading-time option. An empty string means "use the site default".
 *
 * @return array
 */
function turn_da_page_reading_time_choices() {
	return array(
		''     => __( 'Use site default', 'turn-da-page' ),
		'show' => __( 'Show', 'turn-da-page' ),
		'hide' => __( 'Hide', 'turn-da-page' ),
	);
}

/**
 * Register the term meta.
 */
function turn_da_page_register_category_meta() {
	register_term_meta(
		'category',
		'turn_da_page_reading_time',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'sanitize_callback' => 'turn_da_page_sanitize_reading_time_choice',
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'turn_da_page_register_category_meta' );

/**
 * Sanitize a reading-time choice.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function turn_da_page_sanitize_reading_time_choice( $value ) {
	$value = is_string( $value ) ? $value : '';
	return array_key_exists( $value, turn_da_page_reading_time_choices() ) ? $value : '';
}

/**
 * Render the <select> options.
 *
 * @param string $current Selected value.
 */
function turn_da_page_reading_time_options( $current ) {
	foreach ( turn_da_page_reading_time_choices() as $value => $label ) {
		printf(
			'<option value="%1$s"%2$s>%3$s</option>',
			esc_attr( $value ),
			selected( $current, $value, false ),
			esc_html( $label )
		);
	}
}

/**
 * Field on the "Add New Category" form.
 */
function turn_da_page_category_add_field() {
	wp_nonce_field( 'turn_da_page_category_meta', 'turn_da_page_category_nonce' );
	?>
	<div class="form-field">
		<label for="turn-da-page-reading-time"><?php esc_html_e( 'Reading time', 'turn-da-page' ); ?></label>
		<select name="turn_da_page_reading_time" id="turn-da-page-reading-time">
			<?php turn_da_page_reading_time_options( '' ); ?>
		</select>
		<p><?php esc_html_e( 'Show or hide "min read" on posts in this category and its subcategories.', 'turn-da-page' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'turn_da_page_category_add_field' );

/**
 * Field on the "Edit Category" form.
 *
 * @param WP_Term $term Category being edited.
 */
function turn_da_page_category_edit_field( $term ) {
	$current = get_term_meta( $term->term_id, 'turn_da_page_reading_time', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="turn-da-page-reading-time"><?php esc_html_e( 'Reading time', 'turn-da-page' ); ?></label></th>
		<td>
			<?php wp_nonce_field( 'turn_da_page_category_meta', 'turn_da_page_category_nonce' ); ?>
			<select name="turn_da_page_reading_time" id="turn-da-page-reading-time">
				<?php turn_da_page_reading_time_options( (string) $current ); ?>
			</select>
			<p class="description"><?php esc_html_e( 'Show or hide "min read" on posts in this category and its subcategories. "Use site default" follows Customize > Post Cards (or the parent category\'s setting).', 'turn-da-page' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'turn_da_page_category_edit_field' );

/**
 * Save the field when a category is created or updated.
 *
 * @param int $term_id Term ID.
 */
function turn_da_page_save_category_meta( $term_id ) {
	if ( ! isset( $_POST['turn_da_page_category_nonce'], $_POST['turn_da_page_reading_time'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['turn_da_page_category_nonce'] ) ), 'turn_da_page_category_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}
	$value = turn_da_page_sanitize_reading_time_choice( sanitize_key( wp_unslash( $_POST['turn_da_page_reading_time'] ) ) );
	if ( '' === $value ) {
		delete_term_meta( $term_id, 'turn_da_page_reading_time' );
	} else {
		update_term_meta( $term_id, 'turn_da_page_reading_time', $value );
	}
}
add_action( 'created_category', 'turn_da_page_save_category_meta' );
add_action( 'edited_category', 'turn_da_page_save_category_meta' );

/**
 * The reading-time choice that applies to one category, walking up to its
 * parents until one has a setting.
 *
 * @param int $term_id Category ID.
 * @return string '', 'show', or 'hide'.
 */
function turn_da_page_category_reading_time( $term_id ) {
	$chain = array_merge( array( $term_id ), get_ancestors( $term_id, 'category', 'taxonomy' ) );
	foreach ( $chain as $id ) {
		$value = get_term_meta( $id, 'turn_da_page_reading_time', true );
		if ( 'show' === $value || 'hide' === $value ) {
			return $value;
		}
	}
	return '';
}

/**
 * Whether to show the reading time for a post.
 *
 * If any of the post's categories (or their parents) says "hide", it's hidden.
 * Otherwise "show" from a category wins, and with no category setting the
 * site-wide Post Cards option applies.
 *
 * @param int|null $post_id Post ID (defaults to the current post).
 * @return bool
 */
function turn_da_page_show_reading_time( $post_id = null ) {
	$post_id  = $post_id ? $post_id : get_the_ID();
	$explicit = '';
	foreach ( wp_get_post_categories( $post_id ) as $cat_id ) {
		$value = turn_da_page_category_reading_time( $cat_id );
		if ( 'hide' === $value ) {
			return false;
		}
		if ( 'show' === $value ) {
			$explicit = 'show';
		}
	}
	if ( 'show' === $explicit ) {
		return true;
	}
	return (bool) turn_da_page_card_option( 'show_reading_time' );
}

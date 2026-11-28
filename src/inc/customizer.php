<?php
/**
 * Theme Customizer options.
 *
 * Adds a "Theme Options" section with an accent color picker and a default
 * color-scheme choice. Both settings are sanitized and drive CSS custom
 * properties printed in the document head.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function turn_da_page_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'turn_da_page_options',
		array(
			'title'    => __( 'Theme Options', 'turn-da-page' ),
			'priority' => 30,
		)
	);

	// Accent color.
	$wp_customize->add_setting(
		'turn_da_page_accent_color',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'turn_da_page_accent_color',
			array(
				'label'       => __( 'Accent color', 'turn-da-page' ),
				'description' => __( 'Overrides the iridescent accent used for links, pills, and highlights. Leave empty for the theme default.', 'turn-da-page' ),
				'section'     => 'turn_da_page_options',
				'settings'    => 'turn_da_page_accent_color',
			)
		)
	);

	// Social profile links (empty by default — the theme ships no author links).
	$wp_customize->add_setting(
		'turn_da_page_github_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_github_url',
		array(
			'type'        => 'url',
			'label'       => __( 'GitHub URL', 'turn-da-page' ),
			'description' => __( 'Your GitHub profile. Leave empty to hide the icon.', 'turn-da-page' ),
			'section'     => 'turn_da_page_options',
			'settings'    => 'turn_da_page_github_url',
		)
	);

	$wp_customize->add_setting(
		'turn_da_page_instagram_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_instagram_url',
		array(
			'type'        => 'url',
			'label'       => __( 'Instagram URL', 'turn-da-page' ),
			'description' => __( 'Your Instagram profile, e.g. https://www.instagram.com/yourname/. Leave empty to hide the icon.', 'turn-da-page' ),
			'section'     => 'turn_da_page_options',
			'settings'    => 'turn_da_page_instagram_url',
		)
	);

	$wp_customize->add_setting(
		'turn_da_page_nuget_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_nuget_url',
		array(
			'type'        => 'url',
			'label'       => __( 'NuGet URL', 'turn-da-page' ),
			'description' => __( 'Your NuGet profile. Leave empty to hide the icon.', 'turn-da-page' ),
			'section'     => 'turn_da_page_options',
			'settings'    => 'turn_da_page_nuget_url',
		)
	);

	// Default color scheme.
	$wp_customize->add_setting(
		'turn_da_page_default_scheme',
		array(
			'default'           => 'light',
			'sanitize_callback' => 'turn_da_page_sanitize_scheme',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_default_scheme',
		array(
			'type'        => 'radio',
			'label'       => __( 'Default color scheme', 'turn-da-page' ),
			'description' => __( 'The scheme visitors see. If the header toggle is shown, visitors can switch and their choice is remembered.', 'turn-da-page' ),
			'section'     => 'turn_da_page_options',
			'choices'     => array(
				'auto'  => __( 'Follow the visitor\'s system setting', 'turn-da-page' ),
				'light' => __( 'Light', 'turn-da-page' ),
				'dark'  => __( 'Dark', 'turn-da-page' ),
			),
		)
	);

	// Light/dark toggle button in the header.
	$wp_customize->add_setting(
		'turn_da_page_show_scheme_toggle',
		array(
			'default'           => false,
			'sanitize_callback' => 'turn_da_page_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_show_scheme_toggle',
		array(
			'type'        => 'checkbox',
			'label'       => __( 'Show light/dark toggle in the header', 'turn-da-page' ),
			'description' => __( 'When hidden, every visitor sees the default color scheme above.', 'turn-da-page' ),
			'section'     => 'turn_da_page_options',
		)
	);

	// Front page: which category the latest-posts section lists.
	$category_choices = array( 0 => __( 'All categories', 'turn-da-page' ) );
	foreach ( get_categories( array( 'hide_empty' => false ) ) as $category ) {
		$category_choices[ $category->term_id ] = $category->name;
	}

	$wp_customize->add_setting(
		'turn_da_page_front_category',
		array(
			'default'           => 0,
			'sanitize_callback' => 'absint',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_front_category',
		array(
			'type'        => 'select',
			'label'       => __( 'Front page posts category', 'turn-da-page' ),
			'description' => __( 'Only posts in this category are listed on the front page (e.g. Games).', 'turn-da-page' ),
			'section'     => 'turn_da_page_options',
			'choices'     => $category_choices,
		)
	);

	$wp_customize->add_setting(
		'turn_da_page_front_heading',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_front_heading',
		array(
			'type'        => 'text',
			'label'       => __( 'Front page posts heading', 'turn-da-page' ),
			'description' => __( 'Heading for that section and the hero button. Leave empty for "Latest [category]" or "Latest news".', 'turn-da-page' ),
			'section'     => 'turn_da_page_options',
		)
	);

	// Content width for pages and single posts.
	$width_choices = array(
		'narrow' => __( 'Narrow (comfortable reading width)', 'turn-da-page' ),
		'wide'   => __( 'Wide (matches the front page)', 'turn-da-page' ),
	);
	$width_controls = array(
		'turn_da_page_page_width' => __( 'Page width', 'turn-da-page' ),
		'turn_da_page_post_width' => __( 'Post width', 'turn-da-page' ),
	);
	foreach ( $width_controls as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => 'narrow',
				'sanitize_callback' => 'turn_da_page_sanitize_width',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'type'    => 'radio',
				'label'   => $label,
				'section' => 'turn_da_page_options',
				'choices' => $width_choices,
			)
		);
	}

	// Optional front-page extras.
	$front_toggles = array(
		'turn_da_page_front_show_hero_button' => __( 'Show a button in the hero that jumps to the posts section', 'turn-da-page' ),
		'turn_da_page_front_show_topics'      => __( 'Show the Topics row (category tags) on the front page', 'turn-da-page' ),
	);
	foreach ( $front_toggles as $setting_id => $label ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => false,
				'sanitize_callback' => 'turn_da_page_sanitize_checkbox',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			$setting_id,
			array(
				'type'    => 'checkbox',
				'label'   => $label,
				'section' => 'turn_da_page_options',
			)
		);
	}

	// Post cards (front page, category/archive pages, blog, search).
	$wp_customize->add_section(
		'turn_da_page_cards',
		array(
			'title'       => __( 'Post Cards', 'turn-da-page' ),
			'description' => __( 'What each post card shows on the front page, category pages, blog, and search results.', 'turn-da-page' ),
			'priority'    => 31,
		)
	);

	$card_toggles = array(
		'show_image'        => __( 'Show featured image', 'turn-da-page' ),
		'show_category'     => __( 'Show category', 'turn-da-page' ),
		'show_date'         => __( 'Show date', 'turn-da-page' ),
		'show_reading_time' => __( 'Show reading time', 'turn-da-page' ),
	);
	foreach ( $card_toggles as $key => $label ) {
		$wp_customize->add_setting(
			'turn_da_page_card_' . $key,
			array(
				'default'           => turn_da_page_card_defaults()[ $key ],
				'sanitize_callback' => 'turn_da_page_sanitize_checkbox',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'turn_da_page_card_' . $key,
			array(
				'type'    => 'checkbox',
				'label'   => $label,
				'section' => 'turn_da_page_cards',
			)
		);
	}

	$wp_customize->add_setting(
		'turn_da_page_card_link_text',
		array(
			'default'           => turn_da_page_card_defaults()['link_text'],
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_card_link_text',
		array(
			'type'        => 'text',
			'label'       => __( 'Link text', 'turn-da-page' ),
			'description' => __( 'The link at the bottom of each card, e.g. "Learn more". Leave empty to hide it.', 'turn-da-page' ),
			'section'     => 'turn_da_page_cards',
		)
	);
}

/**
 * Default values for the post-card options.
 *
 * @return array
 */
function turn_da_page_card_defaults() {
	return array(
		'show_image'        => true,
		'show_category'     => true,
		'show_date'         => true,
		'show_reading_time' => true,
		'link_text'         => __( 'Read more', 'turn-da-page' ),
	);
}

/**
 * Read one post-card option.
 *
 * @param string $key Option key (see turn_da_page_card_defaults()).
 * @return bool|string
 */
function turn_da_page_card_option( $key ) {
	$defaults = turn_da_page_card_defaults();
	$value    = get_theme_mod( 'turn_da_page_card_' . $key, $defaults[ $key ] );
	return is_bool( $defaults[ $key ] ) ? (bool) $value : trim( (string) $value );
}

/**
 * Sanitize a content-width choice.
 *
 * @param string $value Raw value.
 * @return string
 */
function turn_da_page_sanitize_width( $value ) {
	return in_array( $value, array( 'narrow', 'wide' ), true ) ? $value : 'narrow';
}

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function turn_da_page_sanitize_checkbox( $value ) {
	return (bool) $value;
}
add_action( 'customize_register', 'turn_da_page_customize_register' );

/**
 * Settings for the front page's latest-posts section.
 *
 * @return array {
 *     @type int    $cat       Category ID to list, or 0 for all posts.
 *     @type string $heading   Section heading (also the hero button label).
 *     @type string $link      URL for the "view all" link.
 *     @type string $link_text Label for the "view all" link.
 * }
 */
function turn_da_page_front_section() {
	$cat      = absint( get_theme_mod( 'turn_da_page_front_category', 0 ) );
	$category = $cat ? get_category( $cat ) : null;
	if ( ! $category || is_wp_error( $category ) ) {
		$cat      = 0;
		$category = null;
	}

	$heading = trim( (string) get_theme_mod( 'turn_da_page_front_heading', '' ) );
	if ( '' === $heading ) {
		$heading = $category
			/* translators: %s: category name. */
			? sprintf( __( 'Latest %s', 'turn-da-page' ), $category->name )
			: __( 'Latest news', 'turn-da-page' );
	}

	if ( $category ) {
		$link = get_category_link( $category );
		/* translators: %s: category name. */
		$link_text = sprintf( __( 'All %s', 'turn-da-page' ), $category->name );
	} else {
		$posts_page = get_option( 'page_for_posts' );
		$link       = $posts_page ? get_permalink( $posts_page ) : home_url( '/' );
		$link_text  = __( 'All posts', 'turn-da-page' );
	}

	return array(
		'cat'       => $cat,
		'heading'   => $heading,
		'link'      => $link,
		'link_text' => $link_text,
	);
}

/**
 * Sanitize the color-scheme choice against the allowed set.
 *
 * @param string $value Raw value.
 * @return string
 */
function turn_da_page_sanitize_scheme( $value ) {
	$allowed = array( 'auto', 'light', 'dark' );
	return in_array( $value, $allowed, true ) ? $value : 'auto';
}

/**
 * Convert a hex color to an "r, g, b" triplet for rgba() output.
 *
 * @param string $hex Hex color (#rgb or #rrggbb).
 * @return string|null Comma-separated channels, or null if invalid.
 */
function turn_da_page_hex_to_rgb( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return null;
	}
	return sprintf(
		'%d, %d, %d',
		hexdec( substr( $hex, 0, 2 ) ),
		hexdec( substr( $hex, 2, 2 ) ),
		hexdec( substr( $hex, 4, 2 ) )
	);
}

/**
 * Print the accent-color override in the document head.
 */
function turn_da_page_customize_css() {
	$accent = sanitize_hex_color( get_theme_mod( 'turn_da_page_accent_color', '' ) );
	if ( ! $accent ) {
		return;
	}

	$rgb  = turn_da_page_hex_to_rgb( $accent );
	$soft = $rgb ? 'rgba(' . $rgb . ', 0.16)' : $accent;

	$css = sprintf(
		':root, [data-theme="dark"] { --accent: %1$s; --accent-hover: %1$s; --accent-soft: %2$s; }',
		$accent,
		$soft
	);

	printf( "<style id=\"turn-da-page-customize\">%s</style>\n", wp_strip_all_tags( $css ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Values are sanitized hex / derived rgba.
}
add_action( 'wp_head', 'turn_da_page_customize_css', 20 );

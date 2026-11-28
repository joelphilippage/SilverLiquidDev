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
			'default'           => 'auto',
			'sanitize_callback' => 'turn_da_page_sanitize_scheme',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_default_scheme',
		array(
			'type'        => 'radio',
			'label'       => __( 'Default color scheme', 'turn-da-page' ),
			'description' => __( 'The scheme shown to first-time visitors. Visitors can still toggle, and their choice is remembered.', 'turn-da-page' ),
			'section'     => 'turn_da_page_options',
			'choices'     => array(
				'auto'  => __( 'Follow the visitor\'s system setting', 'turn-da-page' ),
				'light' => __( 'Light', 'turn-da-page' ),
				'dark'  => __( 'Dark', 'turn-da-page' ),
			),
		)
	);
}
add_action( 'customize_register', 'turn_da_page_customize_register' );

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

<?php
/**
 * Header and front-page hero options.
 *
 * Customizer sections:
 * - "Header": header style, the small line under the site name, and the
 *   call-to-action button in the top right.
 * - "Front Page Hero": logo, heading, highlighted heading, intro text,
 *   buttons, font, and background colors.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for the header and hero options.
 *
 * @return array
 */
function turn_da_page_hero_defaults() {
	return array(
		'header_style'       => 'light',
		'brand_subtitle'     => '',
		'cta_text'           => '',
		'cta_page'           => 0,
		'cta_url'            => '',
		'cta_icon'           => '',
		'hero_show_logo'     => true,
		'hero_heading'       => '',
		'hero_highlight'     => '',
		'hero_text'          => '',
		'hero_button_text'   => '',
		'hero_button_icon'   => '',
		'hero_show_cta'      => true,
		'hero_font'          => 'serif',
		'hero_color_start'   => '#1c1240',
		'hero_color_end'     => '#c2410c',
	);
}

/**
 * Read one header/hero option.
 *
 * @param string $key Option key (see turn_da_page_hero_defaults()).
 * @return mixed
 */
function turn_da_page_hero_option( $key ) {
	$defaults = turn_da_page_hero_defaults();
	$value    = get_theme_mod( 'turn_da_page_' . $key, $defaults[ $key ] );
	if ( is_bool( $defaults[ $key ] ) ) {
		return (bool) $value;
	}
	if ( is_int( $defaults[ $key ] ) ) {
		return absint( $value );
	}
	return trim( (string) $value );
}

/**
 * Sanitize the hero intro text: plain text plus bold/italic/links/line breaks.
 *
 * @param string $value Raw value.
 * @return string
 */
function turn_da_page_sanitize_hero_text( $value ) {
	return wp_kses(
		(string) $value,
		array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
			'a'      => array(
				'href'   => array(),
				'target' => array(),
				'rel'    => array(),
			),
		)
	);
}

/**
 * Sanitize a choice against a list.
 *
 * @param string $value   Raw value.
 * @param array  $allowed Allowed values; the first is the fallback.
 * @return string
 */
function turn_da_page_sanitize_choice( $value, $allowed ) {
	return in_array( $value, $allowed, true ) ? $value : $allowed[0];
}

/**
 * Sanitize the header style.
 *
 * @param string $value Raw value.
 * @return string
 */
function turn_da_page_sanitize_header_style( $value ) {
	return turn_da_page_sanitize_choice( $value, array( 'light', 'dark' ) );
}

/**
 * Sanitize the hero font.
 *
 * @param string $value Raw value.
 * @return string
 */
function turn_da_page_sanitize_hero_font( $value ) {
	return turn_da_page_sanitize_choice( $value, array( 'serif', 'display' ) );
}

/**
 * Register the Header and Front Page Hero sections.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function turn_da_page_hero_customize_register( $wp_customize ) {
	$defaults = turn_da_page_hero_defaults();
	$icons    = turn_da_page_icon_choices();

	$add = function ( $key, $sanitize, $control ) use ( $wp_customize, $defaults ) {
		$id = 'turn_da_page_' . $key;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);
		if ( 'color' === $control['type'] ) {
			unset( $control['type'] );
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $control ) );
		} else {
			$wp_customize->add_control( $id, $control );
		}
	};

	// Header.
	$wp_customize->add_section(
		'turn_da_page_header',
		array(
			'title'    => __( 'Header', 'turn-da-page' ),
			'priority' => 29,
		)
	);

	$add(
		'header_style',
		'turn_da_page_sanitize_header_style',
		array(
			'type'    => 'radio',
			'label'   => __( 'Header style', 'turn-da-page' ),
			'section' => 'turn_da_page_header',
			'choices' => array(
				'light' => __( 'Light (default)', 'turn-da-page' ),
				'dark'  => __( 'Dark (matches the front-page hero)', 'turn-da-page' ),
			),
		)
	);
	$add(
		'brand_subtitle',
		'sanitize_text_field',
		array(
			'type'        => 'text',
			'label'       => __( 'Text under the site name', 'turn-da-page' ),
			'description' => __( 'A short line such as "Indie Game Studio". Leave empty to hide it.', 'turn-da-page' ),
			'section'     => 'turn_da_page_header',
		)
	);
	$add(
		'cta_text',
		'sanitize_text_field',
		array(
			'type'        => 'text',
			'label'       => __( 'Call-to-action button text', 'turn-da-page' ),
			'description' => __( 'The button in the top right, e.g. "Join Community". Leave empty to hide it.', 'turn-da-page' ),
			'section'     => 'turn_da_page_header',
		)
	);
	$add(
		'cta_page',
		'absint',
		array(
			'type'        => 'dropdown-pages',
			'label'       => __( 'Call-to-action page', 'turn-da-page' ),
			'description' => __( 'The page the button goes to.', 'turn-da-page' ),
			'section'     => 'turn_da_page_header',
		)
	);
	$add(
		'cta_url',
		'esc_url_raw',
		array(
			'type'        => 'url',
			'label'       => __( 'Or a custom link', 'turn-da-page' ),
			'description' => __( 'Overrides the page above, e.g. a Discord invite. Links to other sites open in a new tab.', 'turn-da-page' ),
			'section'     => 'turn_da_page_header',
		)
	);
	$add(
		'cta_icon',
		'turn_da_page_sanitize_icon',
		array(
			'type'    => 'select',
			'label'   => __( 'Call-to-action icon', 'turn-da-page' ),
			'section' => 'turn_da_page_header',
			'choices' => $icons,
		)
	);

	// Front Page Hero.
	$wp_customize->add_section(
		'turn_da_page_hero',
		array(
			'title'       => __( 'Front Page Hero', 'turn-da-page' ),
			'description' => __( 'The banner at the top of the front page. A Header Image, if set, is shown faintly behind it.', 'turn-da-page' ),
			'priority'    => 30,
		)
	);

	$add(
		'hero_show_logo',
		'turn_da_page_sanitize_checkbox',
		array(
			'type'    => 'checkbox',
			'label'   => __( 'Show the site logo / Site Icon above the heading', 'turn-da-page' ),
			'section' => 'turn_da_page_hero',
		)
	);
	$add(
		'hero_heading',
		'sanitize_text_field',
		array(
			'type'        => 'text',
			'label'       => __( 'Heading', 'turn-da-page' ),
			'description' => __( 'Leave empty to use the site title.', 'turn-da-page' ),
			'section'     => 'turn_da_page_hero',
		)
	);
	$add(
		'hero_highlight',
		'sanitize_text_field',
		array(
			'type'        => 'text',
			'label'       => __( 'Highlighted heading text', 'turn-da-page' ),
			'description' => __( 'Shown after the heading in a gold gradient. Optional.', 'turn-da-page' ),
			'section'     => 'turn_da_page_hero',
		)
	);
	$add(
		'hero_text',
		'turn_da_page_sanitize_hero_text',
		array(
			'type'        => 'textarea',
			'label'       => __( 'Intro text', 'turn-da-page' ),
			'description' => __( 'Leave empty to use the tagline. Wrap words in <strong>…</strong> to highlight them.', 'turn-da-page' ),
			'section'     => 'turn_da_page_hero',
		)
	);

	$wp_customize->add_setting(
		'turn_da_page_front_show_hero_button',
		array(
			'default'           => true,
			'sanitize_callback' => 'turn_da_page_sanitize_checkbox',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_front_show_hero_button',
		array(
			'type'    => 'checkbox',
			'label'   => __( 'Show a button that scrolls down to the posts section', 'turn-da-page' ),
			'section' => 'turn_da_page_hero',
		)
	);
	$add(
		'hero_button_text',
		'sanitize_text_field',
		array(
			'type'        => 'text',
			'label'       => __( 'Scroll button text', 'turn-da-page' ),
			'description' => __( 'Leave empty for "Explore" plus the posts heading, e.g. "Explore Latest Games".', 'turn-da-page' ),
			'section'     => 'turn_da_page_hero',
		)
	);
	$add(
		'hero_button_icon',
		'turn_da_page_sanitize_icon',
		array(
			'type'    => 'select',
			'label'   => __( 'Scroll button icon', 'turn-da-page' ),
			'section' => 'turn_da_page_hero',
			'choices' => $icons,
		)
	);
	$add(
		'hero_show_cta',
		'turn_da_page_sanitize_checkbox',
		array(
			'type'        => 'checkbox',
			'label'       => __( 'Also show the header call-to-action button here', 'turn-da-page' ),
			'description' => __( 'Uses the text, link, and icon set under Header.', 'turn-da-page' ),
			'section'     => 'turn_da_page_hero',
		)
	);
	$add(
		'hero_font',
		'turn_da_page_sanitize_hero_font',
		array(
			'type'    => 'radio',
			'label'   => __( 'Heading font', 'turn-da-page' ),
			'section' => 'turn_da_page_hero',
			'choices' => array(
				'serif'   => __( 'Classic serif (Cinzel)', 'turn-da-page' ),
				'display' => __( 'Modern sans (Space Grotesk)', 'turn-da-page' ),
			),
		)
	);
	$add(
		'hero_color_start',
		'sanitize_hex_color',
		array(
			'type'        => 'color',
			'label'       => __( 'Background color (top left)', 'turn-da-page' ),
			'section'     => 'turn_da_page_hero',
		)
	);
	$add(
		'hero_color_end',
		'sanitize_hex_color',
		array(
			'type'        => 'color',
			'label'       => __( 'Background color (bottom right)', 'turn-da-page' ),
			'section'     => 'turn_da_page_hero',
		)
	);
}
add_action( 'customize_register', 'turn_da_page_hero_customize_register' );

/**
 * The call-to-action button settings, or null when no text is set.
 *
 * @return array|null { text, url, icon, external }
 */
function turn_da_page_cta() {
	$text = turn_da_page_hero_option( 'cta_text' );
	if ( '' === $text ) {
		return null;
	}

	$url = turn_da_page_hero_option( 'cta_url' );
	if ( '' === $url ) {
		$page = turn_da_page_hero_option( 'cta_page' );
		$url  = $page ? get_permalink( $page ) : '';
	}
	if ( ! $url ) {
		return null;
	}

	$host     = wp_parse_url( $url, PHP_URL_HOST );
	$external = $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host;

	return array(
		'text'     => $text,
		'url'      => $url,
		'icon'     => turn_da_page_hero_option( 'cta_icon' ),
		'external' => $external,
	);
}

/**
 * Print a call-to-action link.
 *
 * @param array  $cta   From turn_da_page_cta().
 * @param string $class Button classes.
 */
function turn_da_page_cta_button( $cta, $class ) {
	printf(
		'<a class="%1$s" href="%2$s"%3$s>%4$s%5$s</a>',
		esc_attr( $class ),
		esc_url( $cta['url'] ),
		$cta['external'] ? ' target="_blank" rel="noopener"' : '',
		$cta['icon'] ? turn_da_page_icon( $cta['icon'] ) : '', // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
		'<span>' . esc_html( $cta['text'] ) . '</span>'
	);
}

/**
 * The image to show as the brand mark: custom logo, else Site Icon.
 *
 * @param string $class CSS class for the <img>.
 * @param int    $size  Site Icon size in pixels.
 * @return string Image HTML, or '' when neither is set.
 */
function turn_da_page_brand_image( $class, $size = 96 ) {
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		return wp_get_attachment_image(
			$logo_id,
			'full',
			false,
			array(
				'class' => $class,
				'alt'   => '',
			)
		);
	}
	if ( has_site_icon() ) {
		return sprintf( '<img class="%1$s" src="%2$s" alt="" width="%3$d" height="%3$d">', esc_attr( $class ), esc_url( get_site_icon_url( $size ) ), (int) $size );
	}
	return '';
}

/**
 * Body classes for the header style and the front-page hero.
 *
 * @param array $classes Body classes.
 * @return array
 */
function turn_da_page_hero_body_classes( $classes ) {
	$classes[] = 'header-' . turn_da_page_hero_option( 'header_style' );
	if ( is_front_page() && is_home() ) {
		$classes[] = 'has-hero';
	}
	return $classes;
}
add_filter( 'body_class', 'turn_da_page_hero_body_classes' );

/**
 * Print the hero colors as CSS custom properties.
 */
function turn_da_page_hero_css() {
	$defaults = turn_da_page_hero_defaults();
	$start    = sanitize_hex_color( turn_da_page_hero_option( 'hero_color_start' ) );
	$end      = sanitize_hex_color( turn_da_page_hero_option( 'hero_color_end' ) );
	$css      = sprintf(
		':root { --hero-start: %1$s; --hero-end: %2$s; }',
		$start ? $start : $defaults['hero_color_start'],
		$end ? $end : $defaults['hero_color_end']
	);
	printf( "<style id=\"turn-da-page-hero\">%s</style>\n", wp_strip_all_tags( $css ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized hex colors.
}
add_action( 'wp_head', 'turn_da_page_hero_css', 21 );

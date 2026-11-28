<?php
/**
 * Custom block patterns.
 *
 * Registers a "Turn Da Page" pattern category and a starter
 * pattern that showcases the theme's custom block styles.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the pattern category and patterns.
 */
function turn_da_page_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern_category(
		'turn-da-page',
		array( 'label' => __( 'Turn Da Page', 'turn-da-page' ) )
	);

	// Call to action — a frosted "glass" group with a ghost button.
	$cta_heading = esc_html__( 'Let\'s build something', 'turn-da-page' );
	$cta_text    = esc_html__( 'A short, friendly pitch goes here — tell readers what to do next.', 'turn-da-page' );
	$cta_button  = esc_html__( 'Get in touch', 'turn-da-page' );

	register_block_pattern(
		'turn-da-page/call-to-action',
		array(
			'title'      => __( 'Call to action', 'turn-da-page' ),
			'categories' => array( 'turn-da-page', 'call-to-action' ),
			'content'    => '<!-- wp:group {"className":"is-style-glass","layout":{"type":"constrained"}} -->'
				. '<div class="wp-block-group is-style-glass">'
				. '<!-- wp:heading --><h2 class="wp-block-heading">' . $cta_heading . '</h2><!-- /wp:heading -->'
				. '<!-- wp:paragraph --><p>' . $cta_text . '</p><!-- /wp:paragraph -->'
				. '<!-- wp:buttons --><div class="wp-block-buttons">'
				. '<!-- wp:button {"className":"is-style-ghost"} -->'
				. '<div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button">' . $cta_button . '</a></div>'
				. '<!-- /wp:button --></div><!-- /wp:buttons -->'
				. '</div><!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'turn_da_page_register_block_patterns' );

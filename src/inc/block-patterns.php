<?php
/**
 * Custom block patterns.
 *
 * Registers a "Silver Liquid Dev" pattern category and a couple of starter
 * patterns that showcase the theme's custom block styles.
 *
 * @package Silver_Liquid_Dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the pattern category and patterns.
 */
function silver_liquid_dev_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern_category(
		'silver-liquid-dev',
		array( 'label' => __( 'Silver Liquid Dev', 'silver-liquid-dev' ) )
	);

	// Call to action — a frosted "glass" group with a ghost button.
	$cta_heading = esc_html__( 'Let\'s build something', 'silver-liquid-dev' );
	$cta_text    = esc_html__( 'A short, friendly pitch goes here — tell readers what to do next.', 'silver-liquid-dev' );
	$cta_button  = esc_html__( 'Get in touch', 'silver-liquid-dev' );

	register_block_pattern(
		'silver-liquid-dev/call-to-action',
		array(
			'title'      => __( 'Call to action', 'silver-liquid-dev' ),
			'categories' => array( 'silver-liquid-dev', 'call-to-action' ),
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

	// Terminal note — a mono, code-surface quote.
	$note_line = esc_html__( '$ echo "a quotable note, terminal-style"', 'silver-liquid-dev' );
	$note_cite = esc_html__( '~/notes', 'silver-liquid-dev' );

	register_block_pattern(
		'silver-liquid-dev/terminal-note',
		array(
			'title'      => __( 'Terminal note', 'silver-liquid-dev' ),
			'categories' => array( 'silver-liquid-dev', 'text' ),
			'content'    => '<!-- wp:quote {"className":"is-style-terminal"} -->'
				. '<blockquote class="wp-block-quote is-style-terminal">'
				. '<!-- wp:paragraph --><p>' . $note_line . '</p><!-- /wp:paragraph -->'
				. '<cite>' . $note_cite . '</cite></blockquote>'
				. '<!-- /wp:quote -->',
		)
	);
}
add_action( 'init', 'silver_liquid_dev_register_block_patterns' );

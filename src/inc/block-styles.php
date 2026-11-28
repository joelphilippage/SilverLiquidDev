<?php
/**
 * Custom block styles.
 *
 * Registers a few block styles that echo the theme's glass look.
 * The matching CSS lives in style.css (front end) and assets/css/editor-style.css
 * (editor), keyed on the generated `.is-style-{name}` classes.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme's custom block styles.
 */
function turn_da_page_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'glass',
			'label' => __( 'Glass panel', 'turn-da-page' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'ghost',
			'label' => __( 'Ghost', 'turn-da-page' ),
		)
	);
}
add_action( 'init', 'turn_da_page_register_block_styles' );

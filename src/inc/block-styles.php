<?php
/**
 * Custom block styles.
 *
 * Registers a few block styles that echo the theme's glass / terminal look.
 * The matching CSS lives in style.css (front end) and assets/css/editor-style.css
 * (editor), keyed on the generated `.is-style-{name}` classes.
 *
 * @package Silver_Liquid_Dev
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the theme's custom block styles.
 */
function silver_liquid_dev_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'glass',
			'label' => __( 'Glass panel', 'silver-liquid-dev' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'terminal',
			'label' => __( 'Terminal', 'silver-liquid-dev' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'ghost',
			'label' => __( 'Ghost', 'silver-liquid-dev' ),
		)
	);
}
add_action( 'init', 'silver_liquid_dev_register_block_styles' );

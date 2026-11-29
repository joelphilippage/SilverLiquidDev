<?php
/**
 * Front-page "Featured" section.
 *
 * Customize > Featured Posts lets you pick up to four posts, in order, shown
 * between the hero and the latest-posts section. The section is hidden when
 * no posts are picked.
 *
 * @package Turn_Da_Page
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Number of featured slots.
 */
const TURN_DA_PAGE_FEATURED_SLOTS = 4;

/**
 * Register the Featured Posts section.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function turn_da_page_featured_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'turn_da_page_featured',
		array(
			'title'       => __( 'Featured Posts', 'turn-da-page' ),
			'description' => __( 'Posts shown in a featured section on the front page, between the hero and the latest posts. Leave every slot empty to hide the section.', 'turn-da-page' ),
			'priority'    => 31,
		)
	);

	$wp_customize->add_setting(
		'turn_da_page_featured_heading',
		array(
			'default'           => __( 'Featured', 'turn-da-page' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_featured_heading',
		array(
			'type'    => 'text',
			'label'   => __( 'Heading', 'turn-da-page' ),
			'section' => 'turn_da_page_featured',
		)
	);

	$wp_customize->add_setting(
		'turn_da_page_featured_note',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'turn_da_page_featured_note',
		array(
			'type'        => 'text',
			'label'       => __( 'Note beside the heading', 'turn-da-page' ),
			'description' => __( 'Optional small text on the right. Use %d for the number of featured posts, e.g. "Showing %d featured games".', 'turn-da-page' ),
			'section'     => 'turn_da_page_featured',
		)
	);

	$choices = array( 0 => __( '— None —', 'turn-da-page' ) );
	$posts   = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'numberposts'      => 300,
			'orderby'          => 'date',
			'order'            => 'DESC',
			'suppress_filters' => false,
		)
	);
	foreach ( $posts as $post ) {
		$cats                  = get_the_category( $post->ID );
		$label                 = get_the_title( $post );
		$choices[ $post->ID ] = $cats ? $label . ' (' . $cats[0]->name . ')' : $label;
	}

	for ( $i = 1; $i <= TURN_DA_PAGE_FEATURED_SLOTS; $i++ ) {
		$wp_customize->add_setting(
			'turn_da_page_featured_' . $i,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'turn_da_page_featured_' . $i,
			array(
				'type'    => 'select',
				/* translators: %d: slot number. */
				'label'   => sprintf( __( 'Featured post %d', 'turn-da-page' ), $i ),
				'section' => 'turn_da_page_featured',
				'choices' => $choices,
			)
		);
	}
}
add_action( 'customize_register', 'turn_da_page_featured_customize_register' );

/**
 * The featured posts, in slot order (published posts only, no duplicates).
 *
 * @return WP_Post[]
 */
function turn_da_page_featured_posts() {
	$ids = array();
	for ( $i = 1; $i <= TURN_DA_PAGE_FEATURED_SLOTS; $i++ ) {
		$id = absint( get_theme_mod( 'turn_da_page_featured_' . $i, 0 ) );
		if ( $id && ! in_array( $id, $ids, true ) ) {
			$ids[] = $id;
		}
	}
	if ( ! $ids ) {
		return array();
	}
	return get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'post__in'            => $ids,
			'orderby'             => 'post__in',
			'numberposts'         => count( $ids ),
			'ignore_sticky_posts' => true,
		)
	);
}

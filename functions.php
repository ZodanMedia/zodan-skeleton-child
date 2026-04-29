<?php

/*
 * zodan-skeleton-child
 * - a child theme for the default zodan skeleton theme
 * ======================================================== */

if ( ! defined( 'ZODAN_SKELETON_CHILD_VERSION' ) ) {
	define( 'ZODAN_SKELETON_CHILD_VERSION', '0.0.2' );
}


/* Enqueue parent theme styles first
–––––––––––––––––––––––––––––––––––––––––––––––––– */
add_action( 'wp_enqueue_scripts', 'z_enqueue_parent_styles', 10 );
function z_enqueue_parent_styles() {
	wp_enqueue_style( 'z-parent-styles', get_template_directory_uri().'/style.css' );
}


/* Enqueue child theme styles 
–––––––––––––––––––––––––––––––––––––––––––––––––– */
add_action( 'wp_enqueue_scripts', 'z_add_child_stylesheet_styles', 15 );
function z_add_child_stylesheet_styles() {
	wp_register_style(
		'z-child-stylesheet',
		get_stylesheet_directory_uri() . '/style.css?' . date('YmdHis'),
		array(), null, 'all');
	wp_enqueue_style( 'z-child-stylesheet');
}


/* Enqueue inline CSS from Theme Settings
–––––––––––––––––––––––––––––––––––––––––––––––––– */
add_action( 'wp_enqueue_scripts', 'z_add_inline_custom_theme_colors_vars', 999 );
function z_add_inline_custom_theme_colors_vars() {

	$custom_theme_colors = get_field('theme_colors', 'option');

	if( ! empty( $custom_theme_colors ) ) {

		wp_register_style( 'z-custom-theme-vars', false );
    	wp_enqueue_style( 'z-custom-theme-vars' );

		$custom_css = ':root{';
		foreach( $custom_theme_colors as $custom_color ){
			$custom_css .= $custom_color['custom_variable_name'] .':'. $custom_color['custom_variable_color'].';';
		}
		$custom_css .= '}';

    	wp_add_inline_style( 'z-custom-theme-vars', $custom_css );

	}
}


/* Remove Fluent Forms styles
–––––––––––––––––––––––––––––––––––––––––––––––––– */
add_filter('fluentform/load_default_public', '__return_false');


/* Enqueue the child theme scripts
–––––––––––––––––––––––––––––––––––––––––––––––––– */



add_action( 'wp_enqueue_scripts', 'zodan_skeleton_child_scripts' );
function zodan_skeleton_child_scripts() {
	wp_enqueue_script( 'zodan-skeleton-child-main', get_stylesheet_directory_uri() . '/js/main.js', array(), ZODAN_SKELETON_CHILD_VERSION, true );
}



?>
<?php

function shl_vina_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'shl-vina' ),
		)
	);
}
add_action( 'after_setup_theme', 'shl_vina_setup' );

function shl_vina_enqueue_styles() {
	wp_enqueue_style( 'shl-vina-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'shl_vina_enqueue_styles' );

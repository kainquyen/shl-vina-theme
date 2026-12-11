<?php

require_once __DIR__ . '/inc/catalog.php';
require_once __DIR__ . '/inc/partners.php';

function shl_vina_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'primary' => 'Primary Menu',
		)
	);
}
add_action( 'after_setup_theme', 'shl_vina_setup' );

add_filter( 'document_title_parts', static function ( $parts ) {
	$site_part = is_front_page() ? 'title' : 'site';
	if ( 'SHL Vina' === ( $parts[ $site_part ] ?? '' ) ) {
		$parts[ $site_part ] = 'APLE Trading Thai';
	}

	return $parts;
} );

function shl_vina_enqueue_styles() {
	wp_enqueue_style( 'shl-vina-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

	$css  = 'assets/build/theme.css';
	$site = 'assets/build/site.js';
	$home = 'assets/build/home.js';

	if ( is_file( get_theme_file_path( $css ) ) ) {
		wp_enqueue_style( 'shl-vina-theme', get_theme_file_uri( $css ), array( 'shl-vina-style' ), filemtime( get_theme_file_path( $css ) ) );
	}
	if ( is_file( get_theme_file_path( $site ) ) ) {
		wp_enqueue_script( 'shl-vina-site', get_theme_file_uri( $site ), array(), filemtime( get_theme_file_path( $site ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
	if ( is_front_page() && is_file( get_theme_file_path( $home ) ) ) {
		wp_enqueue_script( 'shl-vina-home', get_theme_file_uri( $home ), array(), filemtime( get_theme_file_path( $home ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
	$motion = 'assets/build/motion.js';
	if ( ( is_front_page() || is_page_template( 'template-about.php' ) ) && is_file( get_theme_file_path( $motion ) ) ) {
		wp_enqueue_script( 'shl-vina-motion', get_theme_file_uri( $motion ), array(), filemtime( get_theme_file_path( $motion ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
}
add_action( 'wp_enqueue_scripts', 'shl_vina_enqueue_styles' );

function shl_vina_section_url( $id ) {
	if ( 'contact' === $id && ( $contact_url = shl_vina_contact_url() ) ) {
		return $contact_url;
	}
	if ( 'about' === $id && ( $about_url = shl_vina_template_url( 'template-about.php' ) ) ) {
		return $about_url;
	}

	$home = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
	return ( is_front_page() ? '' : $home ) . '#' . $id;
}

function shl_vina_contact_url() {
	return shl_vina_template_url( 'template-contact.php' );
}

function shl_vina_template_url( $template ) {
	static $urls = array();
	$key = get_current_blog_id() . ':' . get_locale() . ':' . $template;
	if ( ! isset( $urls[ $key ] ) ) {
		$pages = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				'meta_key'         => '_wp_page_template',
				'meta_value'       => $template,
				'posts_per_page'   => 1,
				'orderby'          => 'ID',
				'order'            => 'ASC',
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);
		$urls[ $key ] = $pages ? get_permalink( $pages[0] ) : '';
	}

	return $urls[ $key ];
}

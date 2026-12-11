<?php

require_once __DIR__ . '/inc/catalog.php';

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
}
add_action( 'wp_enqueue_scripts', 'shl_vina_enqueue_styles' );

function shl_vina_section_url( $id ) {
	if ( 'contact' === $id && ( $contact_url = shl_vina_contact_url() ) ) {
		return $contact_url;
	}

	return ( is_front_page() ? '' : home_url( '/' ) ) . '#' . $id;
}

function shl_vina_contact_url() {
	static $url = null;

	if ( null === $url ) {
		$pages = get_pages(
			array(
				'meta_key'     => '_wp_page_template',
				'meta_value'   => 'template-contact.php',
				'hierarchical' => false,
				'number'       => 1,
				'sort_column'  => 'ID',
			)
		);
		$url = $pages ? get_permalink( $pages[0] ) : '';
	}

	return $url;
}

<?php

require_once __DIR__ . '/inc/catalog.php';
require_once __DIR__ . '/inc/site-settings.php';

function aple_trading_setup() {
	load_theme_textdomain( 'aple-trading', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'primary' => 'Primary Menu',
		)
	);
}
add_action( 'after_setup_theme', 'aple_trading_setup' );

function aple_trading_enqueue_styles() {
	wp_enqueue_style( 'aple-trading-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );

	$css  = 'assets/build/theme.css';
	$site = 'assets/build/site.js';
	$home = 'assets/build/home.js';

	if ( is_file( get_theme_file_path( $css ) ) ) {
		wp_enqueue_style( 'aple-trading-theme', get_theme_file_uri( $css ), array( 'aple-trading-style' ), filemtime( get_theme_file_path( $css ) ) );
	}
	if ( is_file( get_theme_file_path( $site ) ) ) {
		wp_enqueue_script( 'aple-trading-site', get_theme_file_uri( $site ), array(), filemtime( get_theme_file_path( $site ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
	if ( is_front_page() && is_file( get_theme_file_path( $home ) ) ) {
		wp_enqueue_script( 'aple-trading-home', get_theme_file_uri( $home ), array(), filemtime( get_theme_file_path( $home ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
	$motion = 'assets/build/motion.js';
	wp_enqueue_script( 'aple-trading-motion', get_theme_file_uri( $motion ), array(), filemtime( get_theme_file_path( $motion ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
}
add_action( 'wp_enqueue_scripts', 'aple_trading_enqueue_styles' );

function aple_trading_enqueue_product_admin_script( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) || 'products' !== get_current_screen()->post_type ) {
		return;
	}

	$script = 'assets/src/product-specs-admin.js';
	wp_enqueue_script( 'aple-trading-product-specs-admin', get_theme_file_uri( $script ), array(), filemtime( get_theme_file_path( $script ) ), true );
}
add_action( 'admin_enqueue_scripts', 'aple_trading_enqueue_product_admin_script' );

function aple_trading_product_table_data_instructions( $field ) {
	$field['instructions'] = trim( $field['instructions'] . ' Press Tab to insert a column separator. To go to the next field, press Esc, then Tab. Shift+Tab goes to the previous field.' );
	return $field;
}
add_filter( 'acf/prepare_field/key=field_6b21ffc160bd9', 'aple_trading_product_table_data_instructions' );

function aple_trading_section_url( $id ) {
	if ( 'contact' === $id && ( $contact_url = aple_trading_contact_url() ) ) {
		return $contact_url;
	}
	if ( 'about' === $id && ( $about_url = aple_trading_template_url( 'template-about.php' ) ) ) {
		return $about_url;
	}
	if ( 'products' === $id && ( $products_url = aple_trading_template_url( 'page-products.php' ) ) ) {
		return $products_url;
	}
	if ( 'services' === $id && ( $services_url = aple_trading_template_url( 'template-services.php' ) ) ) {
		return $services_url;
	}
	if ( 'news-events' === $id && ( $news_events_url = aple_trading_template_url( 'template-news-events.php' ) ) ) {
		return $news_events_url;
	}

	return ( is_front_page() ? '' : home_url( '/' ) ) . '#' . $id;
}

function aple_trading_contact_url() {
	return aple_trading_template_url( 'template-contact.php' );
}

function aple_trading_template_url( $template ) {
	static $urls = array();
	$key = get_current_blog_id() . ':' . $template;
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


add_filter( 'manage_posts_columns', 'add_featured_image_column' );
function add_featured_image_column( $columns ) {
    $new = [];
    foreach ( $columns as $key => $value ) {
        if ( $key === 'title' ) {
            $new['featured_image'] = __( 'Featured Image' );
        }
        $new[ $key ] = $value;
    }
    return $new;
}

add_action( 'manage_posts_custom_column', 'display_featured_image_column', 10, 2 );
function display_featured_image_column( $column, $post_id ) {
    if ( $column === 'featured_image' ) {
        $thumbnail = get_the_post_thumbnail( $post_id, [ 60, 60 ] );
        echo $thumbnail ?: '-';
    }
}

add_action( 'admin_head', 'featured_image_column_style' );
function featured_image_column_style() {
    echo '<style>
        .column-featured_image { width: 100px; text-align: center; }
        .column-featured_image img { border-radius: 4px; }
    </style>';
}

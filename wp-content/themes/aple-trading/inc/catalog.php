<?php

function aple_trading_catalog_url() {
	$url = aple_trading_template_url( 'page-products.php' );
	if ( ! $url && post_type_exists( 'shl_products' ) ) {
		$url = get_post_type_archive_link( 'shl_products' );
	}
	if ( ! $url ) {
		$page = get_page_by_path( 'products' );
		if ( $page && 'publish' === $page->post_status ) {
			$url = get_permalink( $page );
		}
	}

	return apply_filters( 'aple_trading_catalog_url', $url ?: '' );
}

function aple_trading_mark_product_menu_parent( $items, $args ) {
	if ( 'primary' !== $args->theme_location || ! is_singular( array( 'products', 'shl_products' ) ) ) {
		return $items;
	}

	$catalog_url = aple_trading_catalog_url();
	if ( ! $catalog_url ) {
		return $items;
	}

	$catalog_urls = array( untrailingslashit( set_url_scheme( $catalog_url ) ), untrailingslashit( wp_make_link_relative( $catalog_url ) ) );
	$items_by_id  = array_column( $items, null, 'db_id' );

	foreach ( $items as $item ) {
		if ( ! in_array( untrailingslashit( set_url_scheme( $item->url ) ), $catalog_urls, true ) ) {
			continue;
		}

		$item->classes[] = 'current-menu-parent';
		$parent_id       = (int) $item->menu_item_parent;
		$seen            = array( (int) $item->db_id => true );
		while ( isset( $items_by_id[ $parent_id ] ) && ! isset( $seen[ $parent_id ] ) ) {
			$seen[ $parent_id ]                   = true;
			$items_by_id[ $parent_id ]->classes[] = 'current-menu-ancestor';
			$parent_id                           = (int) $items_by_id[ $parent_id ]->menu_item_parent;
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'aple_trading_mark_product_menu_parent', 10, 2 );

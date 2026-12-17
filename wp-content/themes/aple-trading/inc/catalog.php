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

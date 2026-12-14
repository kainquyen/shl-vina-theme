<?php

function shl_vina_catalog_url() {
	$url = shl_vina_template_url( 'page-products.php' );
	if ( ! $url && post_type_exists( 'shl_products' ) ) {
		$url = get_post_type_archive_link( 'shl_products' );
	}
	if ( ! $url ) {
		$page = get_page_by_path( 'products' );
		if ( $page && 'publish' === $page->post_status ) {
			$url = get_permalink( $page );
		}
	}

	return apply_filters( 'shl_vina_catalog_url', $url ?: '' );
}

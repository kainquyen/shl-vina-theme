<?php

function shl_vina_catalog_url() {
	$url = post_type_exists( 'shl_products' ) ? get_post_type_archive_link( 'shl_products' ) : false;
	if ( ! $url ) {
		$page = get_page_by_path( 'products' );
		if ( $page && 'publish' === $page->post_status ) {
			$url = get_permalink( $page );
		}
	}

	return apply_filters( 'shl_vina_catalog_url', $url ?: '' );
}

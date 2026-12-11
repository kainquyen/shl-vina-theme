<?php

function shl_vina_catalog_url() {
	$url = post_type_exists( 'shl_products' ) ? get_post_type_archive_link( 'shl_products' ) : false;
	if ( ! $url ) {
		$page = get_page_by_path( 'products' );
		if ( $page ) {
			$id = function_exists( 'pll_get_post' )
				? pll_get_post( $page->ID )
				: apply_filters( 'wpml_object_id', $page->ID, 'page', false );
			if ( $id && 'publish' === get_post_status( $id ) ) {
				$url = get_permalink( $id );
			}
		}
	}

	return apply_filters( 'shl_vina_catalog_url', $url ?: '' );
}

function shl_vina_catalog_term_link( $term ) {
	$url = get_term_link( $term );
	if ( is_wp_error( $url ) ) {
		return shl_vina_section_url( 'featured-products' );
	}

	// The catalog shares WordPress categories with standard posts.
	return add_query_arg( 'post_type', 'shl_products', $url );
}

function shl_vina_catalog_categories() {
	$published = is_object_in_taxonomy( 'shl_products', 'category' ) ? get_posts(
		array(
			'post_type'              => 'shl_products',
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'orderby'                => 'none',
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'suppress_filters'       => false,
		)
	) : array();

	$terms = $published ? get_terms(
		array(
			'taxonomy'   => 'category',
			'object_ids' => $published,
			'exclude'    => (int) get_option( 'default_category' ),
		)
	) : array();

	$items = array();
	if ( is_array( $terms ) && $terms ) {
		foreach ( $terms as $term ) {
			$ancestors = get_ancestors( $term->term_id, 'category', 'taxonomy' );
			$root      = $ancestors ? get_term( end( $ancestors ), 'category' ) : $term;
			if ( ! $root instanceof WP_Term || (int) get_option( 'default_category' ) === $root->term_id ) {
				$root = $term;
			}
			$items[ $root->term_id ] = $root;
		}
		usort( $items, static function ( $first, $second ) {
			return strnatcasecmp( $first->name, $second->name ) ?: ( $first->term_id <=> $second->term_id );
		} );
	}

	return $items;
}

<?php

$catalog_url = aple_trading_catalog_url();
$home_id     = (int) get_option( 'page_on_front' );
$home_fields = $home_id && function_exists( 'get_fields' ) ? ( get_fields( $home_id ) ?: array() ) : array();

get_header();
?>

<main id="main-content" tabindex="-1">
	<?php
	foreach ( array( 'hero', 'products', 'categories', 'about', 'location', 'production', 'news-events', 'partners' ) as $part ) {
		$field = 'news-events' === $part ? 'home_news' : 'home_' . $part;
		get_template_part( 'template-parts/home/' . $part, null, array(
			'content'     => $home_fields[ $field ] ?? array(),
			'catalog_url' => $catalog_url,
		) );
	}
	?>
</main>

<?php get_footer(); ?>

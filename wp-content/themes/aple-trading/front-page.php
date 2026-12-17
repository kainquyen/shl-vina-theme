<?php

$catalog_url = aple_trading_catalog_url();

get_header();
?>

<main id="main-content" tabindex="-1">
	<?php
	get_template_part( 'template-parts/home/hero', null, array( 'catalog_url' => $catalog_url ) );
	get_template_part( 'template-parts/home/products' );
	get_template_part( 'template-parts/home/categories', null, array( 'catalog_url' => $catalog_url ) );
	get_template_part( 'template-parts/home/about' );
	get_template_part( 'template-parts/home/location' );
	get_template_part( 'template-parts/home/production' );
	get_template_part( 'template-parts/home/news-events' );
	get_template_part( 'template-parts/home/partners' );
	?>
</main>

<?php get_footer(); ?>

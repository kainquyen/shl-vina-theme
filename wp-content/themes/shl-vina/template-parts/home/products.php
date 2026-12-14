<?php
$products = post_type_exists( 'shl_products' ) ? get_posts(
	array(
		'post_type'        => 'shl_products',
		'post_status'      => 'publish',
		'posts_per_page'   => 10,
		'tag'              => 'featured-product',
		'orderby'          => array( 'date' => 'DESC', 'ID' => 'DESC' ),
		'suppress_filters' => false,
	)
) : array();

// Gom cả sản phẩm thật lẫn dữ liệu dự phòng về cùng một cấu trúc để chỉ render bằng một vòng lặp.
$cards = array();
foreach ( $products as $product ) {
	$terms = get_the_terms( $product, 'category' );
	$terms = is_array( $terms ) ? wp_list_filter( $terms, array( 'term_id' => (int) get_option( 'default_category' ) ), 'NOT' ) : array();
	$term  = reset( $terms );

	$cards[] = array(
		'category' => $term ? $term->name : '',
		'title'    => get_the_title( $product ) ?: 'Product',
		'url'      => get_permalink( $product ),
		'thumb'    => get_the_post_thumbnail( $product, 'medium_large', array( 'class' => 'size-full object-cover', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ),
		'image'    => '',
	);
}

if ( ! $cards ) {
	$fallback = array(
		array( 'Dow Silicone', 'DOWSIL™ 3-1953 Conformal Coating', 'unnamed.jpg' ),
		array( 'Loctite', 'LOCTITE 263', 'LOCTITE-263-44068_1307415.jpg' ),
		array( 'Solder', 'Cored solder wire', 'p_170511_06730.jpg' ),
		array( 'Henkel', 'BERGQUIST GAP FILLER TGF 3500LV', 'packshot-grp-bergquist-gap-filler-tgf-3500lvo-112239-11-2019.jpg' ),
		array( 'Dow Silicone', 'DOWSIL™ 7091 Adhesive Sealant', 'dow-corning-7091-gray-310ml_431x431.jpg' ),
		array( 'Loctite', 'LOCTITE 5452', 'Loctite_5452_1265769_thread_sealant_50ml_tube.jpg' ),
		array( 'Dow Silicone', 'DOWSIL™ 3140 RTV Coating', 'unnamed-1.jpg' ),
		array( 'Loctite', 'LOCTITE 404', 'Loctite_404_135355_adhesive_9g_NA.jpg' ),
	);

	foreach ( $fallback as $row ) {
		$cards[] = array(
			'category' => $row[0],
			'title'    => $row[1],
			'url'      => '#contact',
			'thumb'    => '',
			'image'    => $row[2],
		);
	}
}
?>
<section id="featured-products" class="relative z-1 -mt-8 rounded-t-[clamp(1.4rem,3vw,2rem)] bg-surface pt-[clamp(3rem,5.25vw,5rem)] pb-[clamp(2.4rem,4vw,4.25rem)]" aria-labelledby="products-title" tabindex="-1">
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10">
		<div class="splide home-carousel visible min-w-0" aria-labelledby="products-title" data-carousel>
			<div class="mb-[clamp(1.4rem,3vw,2.4rem)] flex items-end justify-between gap-4 max-[521px]:flex-wrap
				max-[521px]:items-start max-[521px]:[&>div:first-child]:basis-full">
				<div>
					<h2 id="products-title" class="font-serif text-section font-medium text-balance">Featured products</h2>
				</div>
				<?php get_template_part( 'template-parts/home/carousel-arrows' ); ?>
			</div>
			<div class="splide__track py-[5px]">
				<ul class="splide__list">
					<?php foreach ( $cards as $card ) : ?>
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="<?php echo esc_url( $card['url'] ); ?>">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<?php if ( $card['thumb'] ) : ?>
										<?php echo $card['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php elseif ( $card['image'] ) : ?>
										<img alt="" class="w-full h-full object-cover" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/products/' . $card['image'] ) ); ?>">
									<?php else : ?>
										<span class="grid place-items-center gap-3 text-[0.74rem] text-muted" aria-hidden="true">
											<svg class="lucide lucide-image shrink-0 size-12 text-edge"
												xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
												stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
												<rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
												<circle cx="9" cy="9" r="2" />
												<path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
											</svg>
											Image pending
										</span>
									<?php endif; ?>
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<?php if ( $card['category'] ) : ?>
										<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase"><?php echo esc_html( $card['category'] ); ?></p>
									<?php endif; ?>
									<h3 class="font-serif text-card font-medium"><?php echo esc_html( $card['title'] ); ?></h3>
									<span class="font-semibold underline underline-offset-4 mt-auto pt-[0.4rem] text-[0.78rem] group-hover:text-brand-hover">View details
										<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
											xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
											stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
											<path d="M7 7h10v10" />
											<path d="M7 17 17 7" />
										</svg>
									</span>
								</div>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
<?php
$products = post_type_exists( 'shl_products' ) ? get_posts(
	array(
		'post_type'        => 'shl_products',
		'post_status'      => 'publish',
		'posts_per_page'   => 10,
		'orderby'          => array( 'date' => 'DESC', 'ID' => 'DESC' ),
		'suppress_filters' => false,
	)
) : array();
?>
<section id="featured-products" class="relative z-1 -mt-8 rounded-t-[clamp(1.4rem,3vw,2rem)] bg-surface pt-[clamp(3rem,5.25vw,5rem)] pb-[clamp(2.4rem,4vw,4.25rem)]" aria-labelledby="products-title" tabindex="-1">
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10">
		<div class="splide home-carousel visible min-w-0" aria-labelledby="products-title" data-carousel>
			<div class="mb-[clamp(1.4rem,3vw,2.4rem)] flex items-end justify-between gap-4 max-[521px]:flex-wrap
				max-[521px]:items-start max-[521px]:[&>div:first-child]:basis-full">
				<div>
					<p class="text-[0.73rem] leading-[1.45] font-semibold tracking-[0.13em] uppercase mb-[0.55rem] text-muted">Product catalog</p>
					<h2 id="products-title" class="font-serif text-section font-medium text-balance">Featured products</h2>
				</div>
				<?php get_template_part( 'template-parts/home/carousel-arrows' ); ?>
			</div>
			<div class="splide__track py-[5px]">
				<ul class="splide__list">
					<?php if ( $products ) : ?>
						<?php foreach ( $products as $product ) : ?>
							<?php
							$categories = get_the_terms( $product, 'category' );
							$categories = is_array( $categories ) ? wp_list_filter( $categories, array( 'term_id' => (int) get_option( 'default_category' ) ), 'NOT' ) : array();
							$category   = reset( $categories );
							?>
							<li class="splide__slide h-auto min-w-0">
								<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="<?php echo esc_url( get_permalink( $product ) ); ?>">
									<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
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
									</div>
									<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
										<?php if ( $category ) : ?>
											<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase"><?php echo esc_html( $category->name ); ?></p>
										<?php endif; ?>
										<h3 class="font-serif text-card font-medium"><?php echo esc_html( get_the_title( $product ) ?: 'Product' ); ?></h3>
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
					<?php else : ?>
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="#contact">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<img alt="" class="w-full h-full object-cover" src=<?php echo esc_url( get_theme_file_uri( 'assets/images/products/unnamed.jpg' ) ); ?> />
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase">DOW SILICONE</p>
									<h3 class="font-serif text-card font-medium">DOWSIL™ 3-1953 Conformal Coating</h3>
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
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="#contact">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<img alt="" class="w-full h-full object-cover" src=<?php echo esc_url( get_theme_file_uri( 'assets/images/products/LOCTITE-263-44068_1307415.jpg' ) ); ?> />
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase">LOCTITE</p>
									<h3 class="font-serif text-card font-medium">LOCTITE 263</h3>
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
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="#contact">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<img alt="" class="w-full h-full object-cover" src=<?php echo esc_url( get_theme_file_uri( 'assets/images/products/p_170511_06730.jpg' ) ); ?> />
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase">SOLDER</p>
									<h3 class="font-serif text-card font-medium">Cored solder wire</h3>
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
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="#contact">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<img alt="" class="w-full h-full object-cover" src=<?php echo esc_url( get_theme_file_uri( 'assets/images/products/packshot-grp-bergquist-gap-filler-tgf-3500lvo-112239-11-2019.jpg' ) ); ?> />
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase">HENKEL</p>
									<h3 class="font-serif text-card font-medium">BERGQUIST GAP FILLER TGF 3500LV</h3>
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
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="#contact">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<img alt="" class="w-full h-full object-cover" src=<?php echo esc_url( get_theme_file_uri( 'assets/images/products/dow-corning-7091-gray-310ml_431x431.jpg' ) ); ?> />
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase">DOW SILICONE</p>
									<h3 class="font-serif text-card font-medium">DOWSIL™ 7091 Adhesive Sealant</h3>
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
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="#contact">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<img alt="" class="w-full h-full object-cover" src=<?php echo esc_url( get_theme_file_uri( 'assets/images/products/Loctite_5452_1265769_thread_sealant_50ml_tube.jpg' ) ); ?> />
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase">LOCTITE</p>
									<h3 class="font-serif text-card font-medium">LOCTITE 5452</h3>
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
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="#contact">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<img alt="" class="w-full h-full object-cover" src=<?php echo esc_url( get_theme_file_uri( 'assets/images/products/unnamed-1.jpg' ) ); ?> />
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase">DOW SILICONE</p>
									<h3 class="font-serif text-card font-medium">DOWSIL™ 3140 RTV Coating</h3>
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
						<li class="splide__slide h-auto min-w-0">
							<a class="product-card group grid h-full grid-rows-[auto_1fr] overflow-hidden rounded-card border border-line bg-surface no-underline" href="#contact">
								<div class="grid aspect-square place-items-center overflow-hidden border-b border-line bg-soft">
									<img alt="" class="w-full h-full object-cover" src=<?php echo esc_url( get_theme_file_uri( 'assets/images/products/Loctite_404_135355_adhesive_9g_NA.jpg' ) ); ?> />
								</div>
								<div class="flex flex-col items-start gap-2 px-[clamp(0.8rem,1.45vw,1.3rem)] pt-[0.95rem] pb-[1.2rem]">
									<p class="text-[0.7rem] font-semibold tracking-[0.075em] text-muted uppercase">LOCTITE</p>
									<h3 class="font-serif text-card font-medium">LOCTITE 404</h3>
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
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

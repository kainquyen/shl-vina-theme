<section id="services" class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 py-[clamp(3.5rem,7vw,7rem)]" aria-labelledby="services-title" tabindex="-1">
	<div class="splide home-carousel visible min-w-0" aria-labelledby="services-title" data-carousel data-services>
		<div class="mb-[clamp(1.4rem,3vw,2.4rem)] flex items-end justify-between gap-4 max-[521px]:flex-wrap
			max-[521px]:items-start max-[521px]:[&>div:first-child]:basis-full">
			<div>
				<h2 id="services-title" class="font-serif text-section font-medium text-balance">Services</h2>
				<p class="mt-[0.65rem] text-muted">Support from product selection through equipment setup.</p>
				<?php if ( $services_url = shl_vina_template_url( 'template-services.php' ) ) : ?>
					<a class="inline-flex min-h-11 items-center text-sm font-semibold text-brand underline underline-offset-4" href="<?php echo esc_url( $services_url ); ?>">Explore our services</a>
				<?php endif; ?>
			</div>
			<?php get_template_part( 'template-parts/home/carousel-arrows' ); ?>
		</div>
		<div class="splide__track py-[5px]">
			<ul class="splide__list">

				<li class="splide__slide service-card h-auto min-h-44 min-w-0 rounded-card border border-rule border-t-2 border-t-edge bg-surface p-[1.4rem]">
					<h3 class="font-serif text-card font-medium">Product selection</h3>
					<p class="mt-[0.6rem] max-w-[34ch] text-muted">Discuss your application with us to identify suitable materials and equipment.</p>
				</li>
				<li class="splide__slide service-card h-auto min-h-44 min-w-0 rounded-card border border-rule border-t-2 border-t-edge bg-surface p-[1.4rem]">
					<h3 class="font-serif text-card font-medium">Samples and testing</h3>
					<p class="mt-[0.6rem] max-w-[34ch] text-muted">Ask about samples for the grade, quantity and process you want to test.</p>
				</li>
				<li class="splide__slide service-card h-auto min-h-44 min-w-0 rounded-card border border-rule border-t-2 border-t-edge bg-surface p-[1.4rem]">
					<h3 class="font-serif text-card font-medium">Equipment setup</h3>
					<p class="mt-[0.6rem] max-w-[34ch] text-muted">Ask about installation and setup support for adhesive dispensers and UV equipment.</p>
				</li>
			</ul>
		</div>
	</div>
</section>

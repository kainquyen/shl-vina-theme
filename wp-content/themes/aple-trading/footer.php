<footer class="site-footer bg-white text-ink">
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 pt-10 pb-5 sm:px-8 md:pt-16 lg:pt-20">
		<div class="grid grid-cols-1 items-start gap-x-5 gap-y-7 md:grid-cols-5">
			<div class="order-2 md:order-1 md:col-span-2">
				<p class="mb-4 text-[0.7rem] font-semibold tracking-[0.18em] text-muted uppercase">Company</p>
				<p class="max-w-[18ch] font-serif text-[clamp(1.4rem,1.85vw,1.95rem)] leading-tight font-medium tracking-tight">Materials for production and assembly.</p>
				<div class="mt-5 text-sm leading-relaxed text-muted">
					<?php get_template_part( 'template-parts/company-contact' ); ?>
				</div>
			</div>

			<nav class="order-4 md:order-3" aria-labelledby="footer-navigation-title">
				<p id="footer-navigation-title" class="mb-3 text-[0.7rem] font-semibold tracking-[0.18em] text-muted uppercase">Explore</p>
				<ul class="grid grid-cols-2 justify-items-start gap-x-6 text-sm sm:max-w-72 md:grid-cols-1 [&_a]:inline-flex [&_a]:min-h-8 [&_a]:items-center [&_a:hover]:underline [&_a:hover]:underline-offset-4">
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'about' ) ); ?>">About</a></li>
					<li><a href="/products">Products</a></li>
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'services' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'news-events' ) ); ?>">Events & News</a></li>
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'contact' ) ); ?>">Contact us</a></li>
				</ul>
			</nav>

			<nav class="order-3 md:order-2" aria-labelledby="footer-navigation-title">
				<p id="footer-navigation-title" class="mb-3 text-[0.7rem] font-semibold tracking-[0.18em] text-muted uppercase">Categories</p>
				<ul class="grid grid-cols-2 justify-items-start gap-x-6 text-sm sm:max-w-72 md:grid-cols-1 [&_a]:inline-flex [&_a]:min-h-8 [&_a]:items-center [&_a:hover]:underline [&_a:hover]:underline-offset-4">
					<li><a href="/products/#category-dow-silicone">Dow Silicon</a></li>
					<li><a href="/products/#category-henkel">Henkel</a></li>
					<li><a href="/products/#category-loctite">Loctite</a></li>
					<li><a href="/products/#category-solder">Solder</a></li>
					<li><a href="/products/#category-uav-led-curing">UAV Led Curing</a></li>
				</ul>
			</nav>

			<a class="group flex flex-col items-end justify-self-end order-1 md:order-4" href="#main-content">
				<p id="footer-navigation-title" class="mb-3 text-[0.7rem] font-semibold tracking-[0.18em] text-muted uppercase">Back to top</p>
				<span class="grid size-12 place-items-center rounded-full border border-edge text-xl group-hover:border-brand group-hover:bg-accent sm:size-14" aria-hidden="true">
					<svg class="lucide lucide-arrow-up shrink-0 size-5"
						xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
						stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="m5 12 7-7 7 7" />
						<path d="M12 19V5" />
					</svg>
				</span>
			</a>
		</div>

		<!-- <div class="mt-[clamp(3.25rem,8vw,8.5rem)] overflow-clip [container-type:inline-size]">
			<p class="text-center font-[Arial_Black,Arial,sans-serif] text-[32cqw] leading-[0.82] font-black tracking-[-0.055em] text-deep">APLE</p>
		</div> -->

		<div class="mt-[clamp(2rem,4vw,4.5rem)] flex flex-col gap-2 text-xs leading-relaxed text-muted items-center md:flex-row md:items-end md:justify-between md:gap-8">
			<small class="text-xs">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> APLE Trading Thai CO., Ltd.</small>
			<address class="not-italic md:text-right">Design by Avalon Software</address>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

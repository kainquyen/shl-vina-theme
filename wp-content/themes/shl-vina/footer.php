<footer class="site-footer border-t border-line bg-footer pt-[clamp(2rem,4.3vw,4.5rem)] pb-4 text-ink">
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10">
		<div class="mb-10 grid grid-cols-2 gap-[clamp(1.4rem,4vw,4rem)] md:grid-cols-[1.1fr_0.65fr_1fr]">
			<div>
				<a class="mb-3 inline-block w-48 max-w-full" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img class="h-auto w-full" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/main logo.png' ) ); ?>"
						alt="APLE Trading Thai Co., Ltd. — Homepage" width="1668" height="943" loading="lazy" decoding="async">
				</a>
				<!-- <p class="text-[0.87rem]">APLE Trading Thai Co., Ltd.</p> -->
			</div>
			<nav aria-label="Footer menu">
				<ul class="grid gap-1">
					<li><a class="text-[0.87rem] hover:underline hover:underline-offset-[5px]" href="<?php echo esc_url( shl_vina_section_url( 'categories' ) ); ?>">Products</a></li>
					<li><a class="text-[0.87rem] hover:underline hover:underline-offset-[5px]" href="<?php echo esc_url( shl_vina_section_url( 'about' ) ); ?>">About</a></li>
					<li><a class="text-[0.87rem] hover:underline hover:underline-offset-[5px]" href="<?php echo esc_url( shl_vina_section_url( 'services' ) ); ?>">Services</a></li>
					<li><a class="text-[0.87rem] hover:underline hover:underline-offset-[5px]" href="<?php echo esc_url( shl_vina_section_url( 'contact' ) ); ?>">Contact</a></li>
				</ul>
			</nav>
			<address class="col-span-full grid justify-items-start gap-[0.35rem] not-italic md:col-span-1">
				<p class="text-[0.87rem]">Room 624, Floor 6, CIC Tower, No. 2, Lane 219 Trung Kinh, Cau Giay, Hanoi, Vietnam</p>
				<a class="text-[0.87rem] wrap-anywhere underline underline-offset-[3px]" href="mailto:bella@dongyangls.com">bella@dongyangls.com</a>
				<a class="text-[0.87rem] wrap-anywhere underline underline-offset-[3px]" href="tel:+842471018688">+84 24 7101 8688</a>
			</address>
		</div>
		<div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-[0.45rem] border-t border-rule pt-[0.85rem] pb-[0.3rem] text-muted">
			<small class="text-[0.72rem]">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> APLE Trading Thai Co., Ltd.</small>
			<a class="text-[0.72rem]" href="#main-content">Back to top <span aria-hidden="true">↑</span></a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

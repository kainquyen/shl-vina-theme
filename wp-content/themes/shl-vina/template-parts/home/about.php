<section id="about" class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 py-[clamp(3.5rem,7vw,7rem)]" aria-labelledby="about-title" tabindex="-1">
	<div class="grid gap-[0.8rem] md:grid-cols-[0.95fr_1.05fr]">
		<div class="grid content-center justify-items-start gap-[0.95rem] rounded-card bg-panel p-[clamp(1.75rem,4.5vw,4.7rem)]">
			<p class="text-[0.73rem] leading-[1.45] font-semibold tracking-[0.13em] uppercase text-muted">About APLE Trading Thai</p>
			<h2 id="about-title" class="font-serif text-[clamp(2.1rem,1.65rem+2.35vw,3.65rem)] leading-[1.08] font-medium tracking-[-0.035em] text-pretty">Materials and equipment for the production floor</h2>
			<p class="max-w-[43ch]">APLE Trading Thai supplies adhesives, additives and industrial materials for manufacturing, assembly and construction. We help teams identify suitable products and support testing for their applications.</p>
			<a class="inline-flex min-h-[46px] items-center justify-center gap-[0.85rem] rounded-[100px] border px-[1.15rem]
				py-[0.65rem] text-center text-[0.84rem] leading-[1.35] font-semibold no-underline mt-[0.35rem]
				hover:bg-panel-hover" href="<?php echo esc_url( shl_vina_section_url( 'contact' ) ); ?>">Talk to APLE Trading Thai
				<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
					xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
					stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path d="M7 7h10v10" />
					<path d="M7 17 17 7" />
				</svg>
			</a>
		</div>
		<div class="about-image relative aspect-[4/3] overflow-hidden rounded-card md:aspect-auto md:min-h-[420px]" data-parallax>
			<img class="parallax-image absolute -top-[12%] h-[124%] w-full object-cover object-[59%_50%]"
				src="<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer.webp' ) ); ?>" alt="" width="1120" height="840"
				srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer-small.webp' ) ); ?> 560w,
					<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer.webp' ) ); ?> 1120w"
				sizes="(max-width: 767px) 100vw, 52vw" loading="lazy" decoding="async">
		</div>
	</div>
</section>

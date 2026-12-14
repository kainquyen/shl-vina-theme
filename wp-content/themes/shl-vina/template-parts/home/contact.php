<section id="contact" class="contact-panel bg-panel py-[clamp(2.75rem,5.5vw,5rem)]" aria-labelledby="contact-title" tabindex="-1">
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 grid items-center justify-between gap-[1.4rem] md:flex">
		<div>
			<p class="text-[0.73rem] leading-[1.45] font-semibold tracking-[0.13em] uppercase text-muted">Contact APLE Trading Thai</p>
			<h2 id="contact-title" class="mt-[0.6rem] max-w-[20ch] font-serif text-[clamp(1.9rem,1.5rem+2vw,3.35rem)] leading-[1.08] font-medium tracking-[-0.035em] text-pretty">Need product information or technical documents?</h2>
		</div>
		<?php if ( $contact_url = shl_vina_contact_url() ) : ?>
		<div class="flex flex-wrap items-center gap-4">
			<a class="inline-flex min-h-[46px] items-center justify-center gap-[0.85rem] rounded-[100px] border px-[1.15rem]
				py-[0.65rem] text-center text-[0.84rem] leading-[1.35] font-semibold no-underline border-brand bg-brand
				whitespace-nowrap text-surface hover:bg-brand-hover" href="<?php echo esc_url( $contact_url ); ?>">Contact our team
				<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
					xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
					stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path d="M7 7h10v10" />
					<path d="M7 17 17 7" />
				</svg>
			</a>
		</div>
		<?php endif; ?>
	</div>
</section>

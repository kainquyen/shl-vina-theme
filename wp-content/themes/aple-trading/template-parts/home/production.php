<?php
/*
 * CTA duy nhất của homepage (gộp production.php + contact.php).
 * Giữ id="contact" để các link aple_trading_section_url( 'contact' ) vẫn cuộn tới đúng chỗ.
 * Nút dẫn thẳng tới trang liên hệ thật, không còn bước trung gian.
 */
$contact_url = aple_trading_contact_url();
?>
<section id="contact" class="production-band relative isolate grid min-h-[clamp(360px,41vw,580px)] items-center overflow-hidden bg-deep text-surface" aria-labelledby="production-title" tabindex="-1">
	<div class="absolute inset-0 -z-[2] overflow-hidden" data-parallax aria-hidden="true">
		<img class="parallax-image absolute -top-[12%] h-[124%] w-full object-cover object-[68%_52%]"
			src="https://images.unsplash.com/photo-1717386255950-f7fbe05eb6c0?auto=format&amp;fit=crop&amp;w=1600&amp;h=960&amp;q=80" alt="" width="1600" height="960"
			srcset="https://images.unsplash.com/photo-1717386255950-f7fbe05eb6c0?auto=format&amp;fit=crop&amp;w=800&amp;h=480&amp;q=80 800w,
				https://images.unsplash.com/photo-1717386255950-f7fbe05eb6c0?auto=format&amp;fit=crop&amp;w=1600&amp;h=960&amp;q=80 1600w"
			sizes="100vw" loading="lazy" decoding="async">
	</div>
	<div class="production-band__shade absolute inset-0 -z-1"></div>
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 py-[clamp(3rem,7vw,6rem)]">
		<h2 id="production-title" class="max-w-[16ch] font-serif text-section font-medium text-pretty">Planning your next production run?</h2>
		<p class="mt-4 mb-6 max-w-[48ch]">Tell us what you are assembling, bonding or coating. We can also send product information and technical documents.</p>
		<?php if ( $contact_url ) : ?>
			<div class="flex flex-wrap items-center gap-x-7 gap-y-3">
				<a class="inline-flex min-h-[46px] items-center justify-center gap-[0.85rem] rounded-[100px] border px-[1.15rem]
					py-[0.65rem] text-center text-[0.84rem] leading-[1.35] font-semibold no-underline border-accent bg-accent
					text-ink hover:border-accent-hover hover:bg-accent-hover" href="<?php echo esc_url( $contact_url ); ?>">Discuss your application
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

<form class="grid w-full max-w-[33rem] gap-5 lg:col-start-2 lg:self-end" method="post" aria-label="Contact form" data-contact-form>
	<div class="grid gap-5 sm:grid-cols-2">
		<div class="grid gap-1">
			<label class="text-sm font-semibold" for="contact-first-name">First name</label>
			<input class="min-h-11 w-full rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
				focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-invalid:border-rose-300"
				id="contact-first-name" name="first_name" type="text" autocomplete="given-name" maxlength="80"
				aria-describedby="contact-first-name-error" required>
			<p class="text-sm text-rose-200" id="contact-first-name-error" hidden></p>
		</div>
		<div class="grid gap-1">
			<label class="text-sm font-semibold" for="contact-last-name">Last name <span class="font-normal text-white/85">(optional)</span></label>
			<input class="min-h-11 w-full rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
				focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-invalid:border-rose-300"
				id="contact-last-name" name="last_name" type="text" autocomplete="family-name" maxlength="80"
				aria-describedby="contact-last-name-error">
			<p class="text-sm text-rose-200" id="contact-last-name-error" hidden></p>
		</div>
	</div>

	<div class="grid gap-1">
		<label class="text-sm font-semibold" for="contact-email">Email</label>
		<input class="min-h-11 w-full rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
			focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-invalid:border-rose-300"
			id="contact-email" name="email" type="email" autocomplete="email" maxlength="254" aria-describedby="contact-email-error" required>
		<p class="text-sm text-rose-200" id="contact-email-error" hidden></p>
	</div>

	<div class="grid gap-1">
		<label class="text-sm font-semibold" for="contact-message">How can we help?</label>
		<textarea class="min-h-20 w-full resize-y rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
			focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-invalid:border-rose-300"
			id="contact-message" name="message" rows="2" minlength="10" maxlength="3000" aria-describedby="contact-message-error" required></textarea>
		<p class="text-sm text-rose-200" id="contact-message-error" hidden></p>
	</div>

	<div class="grid justify-items-start gap-3">
		<button class="inline-flex min-h-11 items-center gap-3 rounded-sm bg-surface px-5 py-2 text-sm font-semibold text-ink
			hover:bg-panel disabled:cursor-default disabled:opacity-60" type="submit" disabled>
			Submit <span class="arrow arrow--diagonal" aria-hidden="true"></span>
		</button>
		<p class="text-sm text-white/85">For now, use the email above to send your inquiry.</p>
		<p class="text-sm text-white" role="status" data-contact-status></p>
	</div>
	<noscript><p class="text-sm">Enable JavaScript to validate this form.</p></noscript>
</form>

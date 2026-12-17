<?php
$topic   = isset( $_GET['topic'] ) && is_string( $_GET['topic'] ) ? sanitize_text_field( wp_unslash( $_GET['topic'] ) ) : '';
$product = isset( $_GET['product'] ) && is_string( $_GET['product'] ) ? sanitize_text_field( wp_unslash( $_GET['product'] ) ) : '';
$topics  = array(
	'product'   => 'Product inquiry',
	'services'  => 'Services inquiry',
	'trial'     => 'Material trial',
	'compare'   => 'Compare adhesives',
	'equipment' => 'Equipment installation',
	'delivery'  => 'Delivery issue',
);
$topic = $product ?: ( $topics[ $topic ] ?? $topic );
$fields = $args['fields'];
?>
<form id="contact-form" class="grid w-full max-w-[36rem] scroll-mt-8 gap-5 lg:justify-self-end" action="<?php echo esc_url( $args['url'] . '#contact-form' ); ?>" method="post" aria-label="Contact form">
	<?php wp_nonce_field( 'aple_trading_contact', 'aple_contact[nonce]', false ); ?>
	<div hidden>
		<label for="contact-website">Leave this field empty</label>
		<input id="contact-website" name="aple_contact[website]" type="text" tabindex="-1" autocomplete="off">
	</div>
	<?php if ( $args['error'] ) : ?>
		<p class="rounded-sm border border-rose-300/55 bg-black/50 px-4 py-3 text-sm text-rose-100" role="alert"><?php echo esc_html( $args['error'] ); ?></p>
	<?php elseif ( $args['sent'] ) : ?>
		<p class="rounded-sm border border-emerald-300/55 bg-black/50 px-4 py-3 text-sm text-emerald-100" role="status">Thank you. Your inquiry was sent to our team.</p>
	<?php endif; ?>
	<div class="grid gap-1">
		<label class="text-sm font-semibold" for="contact-name">Full name</label>
		<input class="min-h-11 w-full rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
			focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
			id="contact-name" name="aple_contact[name]" type="text" value="<?php echo esc_attr( $fields['name'] ?? '' ); ?>" autocomplete="name" maxlength="100" required>
	</div>

	<div class="grid gap-1">
		<label class="text-sm font-semibold" for="contact-email">Email</label>
		<input class="min-h-11 w-full rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
			focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
			id="contact-email" name="aple_contact[email]" type="email" value="<?php echo esc_attr( $fields['email'] ?? '' ); ?>" autocomplete="email" maxlength="254" required>
	</div>

	<div class="grid gap-5 sm:grid-cols-[minmax(0,1fr)_minmax(0,2fr)]">
		<div class="grid content-start gap-1">
			<label class="text-sm font-semibold" for="contact-language">Inquiry language</label>
			<select class="min-h-11 w-full rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
				focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
				id="contact-language" name="aple_contact[language]" required>
				<option class="bg-deep" value="" disabled <?php selected( ! in_array( $fields['language'] ?? '', array( 'th', 'en', 'ko' ), true ) ); ?>>Select language</option>
				<option class="bg-deep" value="th" <?php selected( $fields['language'] ?? '', 'th' ); ?>>Thai</option>
				<option class="bg-deep" value="en" <?php selected( $fields['language'] ?? '', 'en' ); ?>>English</option>
				<option class="bg-deep" value="ko" <?php selected( $fields['language'] ?? '', 'ko' ); ?>>Korean</option>
			</select>
		</div>
		<div class="grid content-start gap-1">
			<label class="text-sm font-semibold" for="contact-topic">Topic</label>
			<input class="min-h-11 w-full rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
				focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
				id="contact-topic" name="aple_contact[topic]" type="text" value="<?php echo esc_attr( $fields['topic'] ?? $topic ); ?>" maxlength="200" required>
		</div>
	</div>

	<div class="grid gap-1">
		<label class="text-sm font-semibold" for="contact-message">How can we help?</label>
		<textarea class="min-h-20 w-full resize-y rounded-none border-b border-white/55 bg-transparent py-2 text-base text-white
			focus:border-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
			id="contact-message" name="aple_contact[message]" rows="3" minlength="10" maxlength="3000" required><?php echo esc_textarea( $fields['message'] ?? '' ); ?></textarea>
	</div>

	<div class="grid justify-items-start gap-3">
		<button class="inline-flex min-h-11 items-center gap-3 rounded-sm bg-surface px-5 py-2 text-sm font-semibold text-ink
			hover:bg-panel" type="submit">
			Submit
			<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
				xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
				stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
				<path d="M7 7h10v10" />
				<path d="M7 17 17 7" />
			</svg>
		</button>
	</div>
</form>

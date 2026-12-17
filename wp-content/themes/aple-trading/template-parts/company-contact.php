<?php
$company_address = '846 1 Lasalle Rd, Bang Na Tai, Bang Na, Bangkok 10260, Thailand';
$maps_url        = 'https://maps.app.goo.gl/DjYCF94iHpySvWHX6';
?>
<address class="grid gap-2 not-italic">
	<a class="w-fit flex items-center gap-3 underline-offset-4 hover:underline" href="<?php echo esc_url( $maps_url ); ?>">
		<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pinned size-5 shrink-0" aria-hidden="true" focusable="false"><path d="M18 8c0 3.613-3.869 7.429-5.393 8.795a1 1 0 0 1-1.214 0C9.87 15.429 6 11.613 6 8a6 6 0 0 1 12 0"/><path d="M4.474 15h-.197a1 1 0 0 0-.969.753l-1.097 4.35a1.5 1.5 0 0 0 1.444 1.898L20.344 22a1.5 1.5 0 0 0 1.446-1.897l-1.098-4.35a1 1 0 0 0-.969-.753h-.197"/><circle cx="12" cy="8" r="2"/></svg>
		<?php echo esc_html( $company_address ); ?>
	</a>
	<a class="w-fit flex items-center gap-3 whitespace-nowrap underline-offset-4 hover:underline" href="tel:+66963982954">
		<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone size-5 shrink-0" aria-hidden="true" focusable="false"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg>
		+66 96 398 2954
	</a>
	<a class="flex w-fit items-start gap-3 underline-offset-4 hover:underline" href="mailto:nini@dongyangls.com">
		<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail size-5 shrink-0" aria-hidden="true" focusable="false"><path d="m22 7-8.991 5.727a1.94 1.94 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
		<span class="min-w-0 wrap-anywhere">Ms. Nini · Thai <span class="block">nini@dongyangls.com</span></span>
	</a>
	<a class="flex w-fit items-start gap-3 underline-offset-4 hover:underline" href="mailto:tspark@dongyangls.com">
		<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail size-5 shrink-0" aria-hidden="true" focusable="false"><path d="m22 7-8.991 5.727a1.94 1.94 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
		<span class="min-w-0 wrap-anywhere">Mr. Park · English and Korean <span class="block">tspark@dongyangls.com</span></span>
	</a>
</address>
<?php if ( ! empty( $args['show_map_link'] ) ) : ?>
	<a class="mt-7 inline-flex min-h-11 items-center gap-3 rounded-full bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-hover" href="<?php echo esc_url( $maps_url ); ?>">
		Open in Google Maps
		<svg class="lucide lucide-arrow-up-right size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
			<path d="M7 7h10v10"/><path d="M7 17 17 7"/>
		</svg>
	</a>
<?php endif; ?>

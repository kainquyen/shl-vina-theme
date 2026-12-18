<?php
$site_info = aple_trading_site_settings();
$maps_url  = esc_url_raw( $site_info['map_url'] );
$contacts  = array(
	array( $site_info['thai_name'], 'Thai', $site_info['thai_phone'], $site_info['thai_email'] ),
	array( $site_info['english_korean_name'], 'English and Korean', $site_info['english_korean_phone'], $site_info['english_korean_email'] ),
);
?>
<address class="grid gap-4 not-italic">
	<?php if ( $site_info['address'] ) : ?>
		<?php if ( $maps_url ) : ?>
			<a class="w-fit flex items-start gap-3 underline-offset-4 hover:underline" href="<?php echo esc_url( $maps_url ); ?>">
		<?php else : ?>
			<span class="w-fit flex items-start gap-3">
		<?php endif; ?>
		<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pinned size-5 shrink-0" aria-hidden="true" focusable="false"><path d="M18 8c0 3.613-3.869 7.429-5.393 8.795a1 1 0 0 1-1.214 0C9.87 15.429 6 11.613 6 8a6 6 0 0 1 12 0"/><path d="M4.474 15h-.197a1 1 0 0 0-.969.753l-1.097 4.35a1.5 1.5 0 0 0 1.444 1.898L20.344 22a1.5 1.5 0 0 0 1.446-1.897l-1.098-4.35a1 1 0 0 0-.969-.753h-.197"/><circle cx="12" cy="8" r="2"/></svg>
		<span class="whitespace-pre-line"><?php echo esc_html( $site_info['address'] ); ?></span>
		<?php if ( $maps_url ) : ?>
			</a>
		<?php else : ?>
			</span>
		<?php endif; ?>
	<?php endif; ?>
	<?php foreach ( $contacts as list( $name, $language, $phone, $email ) ) : ?>
		<?php
		$tel = preg_replace( '/[^0-9+]/', '', (string) $phone );
		$tel = preg_replace( '/^\+660/', '+66', $tel );
		if ( ! $tel && ! is_email( $email ) ) {
			continue;
		}
		?>
		<div class="grid gap-1.5">
			<p class="pl-8 font-semibold"><?php echo esc_html( $name ); ?> <span class="font-normal"><?php echo esc_html( '· ' . $language ); ?></span></p>
			<?php if ( $tel ) : ?>
				<a class="flex w-fit items-center gap-3 underline-offset-4 hover:underline" href="<?php echo esc_url( 'tel:' . $tel ); ?>">
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone size-5 shrink-0" aria-hidden="true" focusable="false"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg>
					<?php echo esc_html( $phone ); ?>
				</a>
			<?php endif; ?>
			<?php if ( is_email( $email ) ) : ?>
				<a class="flex w-fit items-center gap-3 underline-offset-4 hover:underline" href="<?php echo esc_url( 'mailto:' . $email ); ?>">
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail size-5 shrink-0" aria-hidden="true" focusable="false"><path d="m22 7-8.991 5.727a1.94 1.94 0 0 1-2.009 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
					<span class="min-w-0 wrap-anywhere"><?php echo esc_html( $email ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</address>
<?php if ( $maps_url && ! empty( $args['show_map_link'] ) ) : ?>
	<a class="mt-7 inline-flex min-h-11 items-center gap-3 rounded-full bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-hover" href="<?php echo esc_url( $maps_url ); ?>">
		<?php echo esc_html( ( $args['map_label'] ?? '' ) ?: 'Open in Google Maps' ); ?>
		<svg class="lucide lucide-arrow-up-right size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
			<path d="M7 7h10v10"/><path d="M7 17 17 7"/>
		</svg>
	</a>
<?php endif; ?>

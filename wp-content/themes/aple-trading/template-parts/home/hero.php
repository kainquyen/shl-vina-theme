<?php
$content   = $args['content'];
$site_info = aple_trading_site_settings();
$slides    = array();
foreach ( array( 'factory', 'production', 'components' ) as $index => $crop ) {
	$image = (int) ( $content[ 'slide_' . ( $index + 1 ) ] ?? 0 );
	if ( wp_attachment_is_image( $image ) ) {
		$slides[] = array( 'image' => $image, 'crop' => $crop );
	}
}
$has_carousel = count( $slides ) > 1;
?>
<section class="hero splide visible relative isolate grid min-h-[76svh] overflow-hidden bg-deep text-surface md:min-h-[82svh]" aria-labelledby="hero-title"<?php if ( $has_carousel ) : ?> data-hero<?php endif; ?>>
	<?php if ( $slides ) : ?>
		<div class="hero__media splide__track absolute inset-0 -z-[3] [&>.splide__list]:h-full" aria-hidden="true">
			<ul class="splide__list">
				<?php foreach ( $slides as $index => $slide ) : ?>
					<li class="hero__slide splide__slide h-full overflow-hidden hero__slide--<?php echo esc_attr( $slide['crop'] ); ?>">
						<div class="hero__parallax absolute inset-x-0 -inset-y-[8%]" data-hero-parallax>
							<?php echo wp_get_attachment_image( $slide['image'], 'full', false, array(
								'class' => 'hero__image h-full w-full object-cover object-[66%_50%] md:object-[57%_54%]',
								'alt' => '', 'sizes' => '100vw',
								'loading' => 0 === $index ? 'eager' : 'lazy',
								'fetchpriority' => 0 === $index ? 'high' : 'auto',
							) ); ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>
	<div class="hero__shade pointer-events-none absolute inset-0 -z-[2]"></div>
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 relative grid min-w-0 items-center pt-[3.25rem] pb-[5.25rem] md:py-[clamp(4.25rem,9vw,8rem)]" data-hero-content>
		<div class="max-w-[49rem]">
			<p class="text-[0.73rem] leading-[1.45] font-semibold tracking-[0.13em] uppercase flex items-center gap-[0.65rem] text-accent before:w-6 before:border-t"><?php echo esc_html( ( $content['eyebrow'] ?? '' ) ?: $site_info['company_name'] ); ?></p>
			<h1 id="hero-title" class="mt-[0.85rem] font-serif text-[clamp(2.65rem,5.35vw,5.6rem)] leading-[1.025] font-medium tracking-[-0.045em] text-balance max-[376px]:text-[2.35rem]"><?php echo esc_html( ( $content['heading'] ?? '' ) ?: get_bloginfo( 'name' ) ); ?></h1>
			<p class="mt-[1.05rem] mb-7 max-w-[38ch] text-surface"><?php echo esc_html( $content['lead'] ?? '' ); ?></p>
			<div class="flex flex-wrap items-center gap-3">
				<?php if ( ! empty( $content['catalog_label'] ) ) : ?>
				<a class="button button--primary inline-flex min-h-[46px] items-center justify-center gap-[0.85rem] rounded-[100px]
					border px-[1.15rem] py-[0.65rem] text-center text-[0.84rem] leading-[1.35] font-semibold no-underline
					border-accent bg-accent text-ink hover:border-accent-hover hover:bg-accent-hover" href="<?php echo esc_url( $args['catalog_url'] ?: '#categories' ); ?>"><?php echo esc_html( $content['catalog_label'] ); ?>
					<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
						xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
						stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M7 7h10v10" />
						<path d="M7 17 17 7" />
					</svg>
				</a>
				<?php endif; ?>
				<?php if ( ! empty( $content['contact_label'] ) ) : ?>
				<a class="button button--glass inline-flex min-h-[46px] items-center justify-center gap-[0.85rem] rounded-[100px]
					border px-[1.15rem] py-[0.65rem] text-center text-[0.84rem] leading-[1.35] font-semibold no-underline
					border-white/65 bg-deep/50 text-white hover:bg-deep" href="<?php echo esc_url( aple_trading_section_url( 'contact' ) ); ?>"><?php echo esc_html( $content['contact_label'] ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( $has_carousel ) : ?>
		<div class="hero__controls absolute right-4 bottom-12 flex items-center gap-[0.95rem] md:right-6 md:bottom-16 lg:right-10">
			<span class="flex items-center gap-[0.54rem] text-[0.73rem] tracking-[0.08em] tabular-nums" aria-hidden="true"><span data-hero-count>01</span><span class="w-6 border-t"></span><?php echo esc_html( str_pad( (string) count( $slides ), 2, '0', STR_PAD_LEFT ) ); ?></span>
			<button class="splide__toggle inline-flex size-11 shrink-0 items-center justify-center rounded-full border bg-deep/65 hover:bg-deep" type="button" hidden
				data-play-label="Play slideshow"
				data-pause-label="Pause slideshow"
				aria-label="Pause slideshow">
				<svg class="lucide lucide-pause shrink-0 splide__toggle__pause size-4"
					xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
					stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<rect x="14" y="3" width="5" height="18" rx="1" />
					<rect x="5" y="3" width="5" height="18" rx="1" />
				</svg>
				<svg class="lucide lucide-play shrink-0 splide__toggle__play size-4"
					xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
					stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z" />
				</svg>
			</button>
		</div>
		<?php endif; ?>
	</div>
</section>

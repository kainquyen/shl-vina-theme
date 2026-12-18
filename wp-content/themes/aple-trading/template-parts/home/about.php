<?php
$content = $args['content'];
if ( empty( $content['heading'] ) ) {
	return;
}
$image = (int) ( $content['image'] ?? 0 );
?>
<section id="about" class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 py-[clamp(3.5rem,7vw,7rem)]" aria-labelledby="about-title" tabindex="-1">
	<div class="grid gap-[0.8rem] md:grid-cols-[0.95fr_1.05fr]">
		<div class="grid content-center justify-items-start gap-[0.95rem] rounded-card bg-panel p-[clamp(1.75rem,4.5vw,4.7rem)]">
			<p class="text-[0.73rem] leading-[1.45] font-semibold tracking-[0.13em] uppercase text-muted"><?php echo esc_html( $content['eyebrow'] ?? '' ); ?></p>
			<h2 id="about-title" class="font-serif text-[clamp(2.1rem,1.65rem+2.35vw,3.65rem)] leading-[1.08] font-medium tracking-[-0.035em] text-pretty"><?php echo esc_html( $content['heading'] ); ?></h2>
			<p class="max-w-[43ch]"><?php echo esc_html( $content['body'] ?? '' ); ?></p>
			<?php if ( ! empty( $content['contact_label'] ) ) : ?>
			<a class="inline-flex min-h-[46px] items-center justify-center gap-[0.85rem] rounded-[100px] border px-[1.15rem]
				py-[0.65rem] text-center text-[0.84rem] leading-[1.35] font-semibold no-underline mt-[0.35rem]
				hover:bg-panel-hover" href="<?php echo esc_url( aple_trading_section_url( 'contact' ) ); ?>"><?php echo esc_html( $content['contact_label'] ); ?>
				<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
					xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
					stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
					<path d="M7 7h10v10" />
					<path d="M7 17 17 7" />
				</svg>
			</a>
			<?php endif; ?>
		</div>
		<?php if ( $image ) : ?>
		<div class="about-image relative aspect-[4/3] overflow-hidden rounded-card md:aspect-auto md:min-h-[420px]" data-parallax>
			<?php echo wp_get_attachment_image( $image, 'full', false, array(
				'class' => 'parallax-image absolute -top-[12%] h-[124%] w-full object-cover object-[59%_50%]',
				'alt' => '', 'sizes' => '(max-width: 767px) 100vw, 52vw', 'loading' => 'lazy',
			) ); ?>
		</div>
		<?php endif; ?>
	</div>
</section>

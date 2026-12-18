<?php
$content = $args['content'];
$partners = array_filter( (array) ( $content['logos'] ?? array() ), static function ( $partner ) {
	return ! empty( $partner['name'] ) && wp_attachment_is_image( (int) ( $partner['image'] ?? 0 ) );
} );
if ( ! $partners ) {
	return;
}
?>
<section id="partners" class="bg-surface py-[clamp(3.5rem,6vw,6rem)]" aria-labelledby="partners-title" tabindex="-1">
	<div class="mx-auto w-full">
		<div class="flex flex-col items-center justify-center mb-[clamp(1.4rem,3vw,2.4rem)]">
			<h2 id="partners-title" class="text-center font-serif text-section font-medium text-balance mb-2">
				<?php echo esc_html( ( $content['heading'] ?? '' ) ?: 'Our partners' ); ?>
			</h2>
			<p class="mt-[0.6rem] text-muted text-center"><?php echo esc_html( $content['body'] ?? '' ); ?></p>
		</div>
		<div class="splide visible min-w-0 [&:not(.is-initialized)_ul]:grid" aria-labelledby="partners-title" data-partners-carousel>
			<div class="splide__track">
				<ul class="splide__list grid-cols-2 gap-y-3 min-[480px]:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
					<?php foreach ( $partners as $partner ) : ?>
						<li class="splide__slide grid min-w-0 place-items-center">
							<div class="isolate grid aspect-[8/5] w-full max-w-60 place-items-center bg-surface px-2">
								<?php echo wp_get_attachment_image( (int) $partner['image'], 'medium', false, array(
									'class' => 'size-full object-contain mix-blend-multiply',
									'alt' => $partner['name'], 'loading' => 'lazy', 'sizes' => '240px',
								) ); ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

<?php
// Add logos here once their use by APLE Trading Thai has been confirmed.
$partners = array(
	'Artboard-2.jpg'  => 'Ilsung Ltd.',
	'Artboard-3.jpg'  => 'Hansol',
	'Artboard-4.jpg'  => 'KMW',
	'Artboard-5.jpg'  => 'Ace Antenna',
	'Artboard-6.jpg'  => 'SOLUM',
	'Artboard-7.jpg'  => 'SERVEONE',
	'Artboard-8.jpg'  => 'LG',
	'Artboard-9.jpg'  => 'Boeun',
	'Artboard-10.jpg' => 'Samsung Electronics',
	'Artboard-11.jpg' => 'HAEM',
	'Artboard-12.jpg' => 'JEIL-TECH',
);

foreach ( $partners as $file => $name ) {
	if ( '' === trim( $name ) || ! is_file( get_theme_file_path( 'assets/images/partners/' . $file ) ) ) {
		unset( $partners[ $file ] );
	}
}

if ( ! $partners ) {
	return;
}
?>
<section id="partners" class="bg-surface py-[clamp(3.5rem,6vw,6rem)]" aria-labelledby="partners-title" tabindex="-1">
	<div class="mx-auto w-full">
		<div class="flex flex-col items-center justify-center mb-[clamp(1.4rem,3vw,2.4rem)]">
			<h2 id="partners-title" class="text-center font-serif text-section font-medium text-balance mb-2">
				Our partners
			</h2>
			<p class="mt-[0.6rem] text-muted text-center">Our partners are leading brands in their respective industries.</p>
		</div>
		<div class="splide visible min-w-0 [&:not(.is-initialized)_ul]:grid" aria-labelledby="partners-title" data-partners-carousel>
			<div class="splide__track">
				<ul class="splide__list grid-cols-2 gap-y-3 min-[480px]:grid-cols-3 md:grid-cols-4 lg:grid-cols-6">
					<?php foreach ( $partners as $file => $name ) : ?>
						<li class="splide__slide grid min-w-0 place-items-center">
							<div class="isolate grid aspect-[8/5] w-full max-w-60 place-items-center bg-surface px-2">
								<img class="size-full object-contain mix-blend-multiply" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/partners/' . $file ) ); ?>"
									alt="<?php echo esc_attr( $name ); ?>" width="320" height="200" loading="lazy" decoding="async">
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
</section>

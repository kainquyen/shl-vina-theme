<?php
/**
 * Template Name: Services
 * Template Post Type: page
 */

get_header();
the_post();

$contact_url = shl_vina_section_url( 'contact' );
$catalog_url = shl_vina_catalog_url() ?: shl_vina_section_url( 'categories' );
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">
	<section class="border-b border-line bg-footer" aria-labelledby="services-hero-title">
		<div class="mx-auto grid max-w-[1320px] items-center gap-10 px-5 py-[clamp(3rem,6vw,6rem)] sm:px-8 lg:grid-cols-[1fr_1fr] lg:gap-16 lg:px-10">
			<div>
				<p class="mb-5 text-sm font-semibold text-brand"><?php the_title(); ?></p>
				<h1 id="services-hero-title" class="max-w-[15ch] font-serif text-[clamp(2.75rem,5.8vw,5.25rem)] leading-[1.02] font-medium tracking-[-0.045em] text-pretty">Support for the production floor</h1>
				<div class="mt-6 max-w-[48ch] space-y-4 text-base leading-relaxed text-muted sm:text-lg [&_a]:underline">
					<?php if ( post_password_required() || '' !== trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
						<?php the_content(); ?>
					<?php else : ?>
						<p>Choosing a silicone for a new joint or bringing a UV unit onto a line in Thailand? Use this guide to prepare a product, equipment or delivery inquiry for APLE Trading Thai.</p>
					<?php endif; ?>
				</div>
				<a class="mt-7 inline-flex min-h-11 items-center gap-3 rounded-full bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-hover" href="#service-requests">
					Find a service
					<svg class="lucide lucide-arrow-down size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>
					</svg>
				</a>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="m-0!">
					<?php the_post_thumbnail( 'large', array( 'class' => 'aspect-[3/2] w-full rounded-card object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 48vw, 96vw' ) ); ?>
					<?php if ( $caption = get_the_post_thumbnail_caption() ) : ?>
						<figcaption class="mt-2 text-sm text-muted"><?php echo wp_kses_post( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php else : ?>
				<div class="mx-auto grid w-full max-w-[620px] grid-cols-[1.12fr_0.88fr] items-end gap-3 sm:gap-5">
					<figure class="m-0!">
						<img class="aspect-[4/5] w-full rounded-card object-cover"
							src="https://images.unsplash.com/photo-1603114595741-e60bf9486e04?auto=format&amp;fit=crop&amp;w=360&amp;q=80"
							srcset="https://images.unsplash.com/photo-1603114595741-e60bf9486e04?auto=format&amp;fit=crop&amp;w=360&amp;q=80 360w, https://images.unsplash.com/photo-1603114595741-e60bf9486e04?auto=format&amp;fit=crop&amp;w=720&amp;q=80 720w"
							sizes="(min-width: 1320px) 320px, (min-width: 1024px) 25vw, (min-width: 640px) 336px, 53vw" width="720" height="900"
							alt="A technician soldering a wire harness at a workbench" fetchpriority="high">
						<figcaption class="mt-2 text-xs text-muted">Wire harness soldering</figcaption>
					</figure>
					<figure class="m-0!">
						<img class="aspect-[4/5] w-full rounded-card object-cover"
							src="https://images.unsplash.com/photo-1581091226649-bf2f2b7c4a24?auto=format&amp;fit=crop&amp;w=320&amp;q=80"
							srcset="https://images.unsplash.com/photo-1581091226649-bf2f2b7c4a24?auto=format&amp;fit=crop&amp;w=320&amp;q=80 320w, https://images.unsplash.com/photo-1581091226649-bf2f2b7c4a24?auto=format&amp;fit=crop&amp;w=640&amp;q=80 640w"
							sizes="(min-width: 1320px) 250px, (min-width: 1024px) 20vw, (min-width: 640px) 264px, 42vw" width="640" height="800"
							alt="An engineer testing a vehicle speaker">
						<figcaption class="mt-2 text-xs text-muted">Component testing</figcaption>
					</figure>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section id="service-requests" class="mx-auto grid max-w-[1320px] gap-8 px-5 py-[clamp(3.5rem,7vw,7rem)] sm:px-8 md:grid-cols-[0.8fr_1.2fr] md:gap-12 lg:gap-20 lg:px-10" aria-labelledby="requests-title" tabindex="-1">
		<div>
			<h2 id="requests-title" class="max-w-[14ch] font-serif text-section font-medium text-pretty">What are you working on?</h2>
			<p class="mt-4 max-w-[35ch] text-muted">Choose the request closest to yours to see how we can help and what to share with our team.</p>
		</div>
		<div class="border-t border-rule">
			<?php
			$services = array(
				array(
					'title' => 'I need to trial a material',
					'body'  => 'Tell us which surfaces you are joining and how the part is assembled. Include your preferred grade and trial quantity so we can check which samples are available.',
				),
				array(
					'title' => 'I want to compare adhesives',
					'body'  => 'Share the adhesive you use today, the properties you need to keep and your target cost. We review available grades with you so you can weigh application fit alongside price.',
				),
				array(
					'title' => 'I need help installing equipment',
					'body'  => 'For an adhesive inspection machine or UV curing unit, share the model, installation location and a description of the station. Ask which setup support is available for your equipment.',
				),
				array(
					'title' => 'There is a problem with a delivery',
					'body'  => 'Give us the product name, delivery reference and a description or photo of the issue. Include the quantity affected and any batch details so our team can review the delivery and discuss the next step.',
				),
			);
			foreach ( $services as $index => $service ) :
				?>
				<details class="group border-b border-rule" <?php if ( 0 === $index ) : ?>open<?php endif; ?>>
					<summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-5 py-5 text-lg font-semibold hover:text-brand-hover sm:text-xl [&::-webkit-details-marker]:hidden">
						<?php echo esc_html( $service['title'] ); ?>
						<svg class="lucide lucide-chevron-down size-5 shrink-0 text-brand group-open:rotate-180 motion-safe:transition-transform" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="m6 9 6 6 6-6"/>
						</svg>
					</summary>
					<p class="max-w-[62ch] pb-6 pr-5 text-muted"><?php echo esc_html( $service['body'] ); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="bg-deep text-white" aria-labelledby="sourcing-title">
		<div class="mx-auto grid max-w-[1320px] gap-9 px-5 py-[clamp(3rem,5.5vw,5.5rem)] sm:px-8 md:grid-cols-2 md:gap-16 lg:px-10">
			<div>
				<h2 id="sourcing-title" class="font-serif text-[clamp(2rem,3vw,3rem)] leading-tight font-medium">Materials and equipment</h2>
				<p class="mt-4 max-w-[54ch] text-white/85">Browse the catalog by product group, from silicone and industrial adhesives to solder and UV curing equipment. Include the product code in your inquiry if you already have a grade in mind.</p>
				<a class="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-semibold underline underline-offset-4" href="<?php echo esc_url( $catalog_url ); ?>">Explore products
					<svg class="lucide lucide-arrow-right size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
				</a>
			</div>
			<div class="border-t border-white/30 pt-8 md:border-t-0 md:border-l md:pt-0 md:pl-12">
				<h2 class="font-serif text-[clamp(2rem,3vw,3rem)] leading-tight font-medium">Discuss your application</h2>
				<p class="mt-4 max-w-[42ch] text-white/85">A part drawing, a product code or a description of what happens on the line gives our team a place to start.</p>
				<a class="mt-5 inline-flex min-h-11 items-center gap-3 rounded-full bg-accent px-5 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $contact_url ); ?>">Contact our team
					<svg class="lucide lucide-arrow-up-right size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
				</a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>

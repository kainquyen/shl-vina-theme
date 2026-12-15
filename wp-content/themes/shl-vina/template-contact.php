<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 */

get_header();
?>

<main id="main-content" class="contact-screen relative isolate min-h-svh bg-deep text-white" tabindex="-1">
	<picture class="pointer-events-none absolute inset-0 -z-[3]" aria-hidden="true">
		<source media="(max-width: 767px)" srcset="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D" type="image/webp">
		<img class="size-full object-cover object-[60%_center]" src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1600&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
			srcset="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=800&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D 800w,
				https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1600&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D 1600w"
			sizes="100vw" width="1600" height="900" alt="" fetchpriority="high" decoding="async">
	</picture>
	<div class="pointer-events-none absolute inset-0 -z-[2] bg-linear-to-b from-black/55 via-black/60 to-black/85" aria-hidden="true"></div>

	<div class="mx-auto grid min-h-svh w-full max-w-[1440px] grid-rows-[auto_1fr] gap-12 px-4 pt-[clamp(2.5rem,6vw,5.5rem)]
		pb-12 sm:px-6 lg:gap-[clamp(4rem,8vh,7.5rem)] lg:px-10 lg:pb-16" data-hero-content>
		<div>
			<h1 class="text-[clamp(3.125rem,7.5vw,7.5rem)] leading-[0.98] font-medium tracking-[-0.075em] text-balance"><?php the_title(); ?></h1>
			<div class="mt-3 max-w-xl text-sm leading-relaxed sm:text-base">
				<?php get_template_part( 'template-parts/company-contact' ); ?>
			</div>
			<p class="mt-5 max-w-[48ch] text-white/90">For a product inquiry, include the material or equipment model and the production process you have in mind.</p>
		</div>

		<div class="grid items-end lg:grid-cols-[minmax(0,0.86fr)_minmax(0,1.14fr)]">
			<?php get_template_part( 'template-parts/contact-form' ); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>

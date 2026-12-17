<?php
/**
 * Template Name: About APLE Trading Thai
 * Template Post Type: page
 */

get_header();
the_post();

$contact_url = aple_trading_contact_url();
$catalog_url = aple_trading_catalog_url() ?: aple_trading_section_url( 'categories' );
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">
	<div class="mx-auto max-w-[1184px] px-5 sm:px-8 lg:px-12">
		<header class="pt-[clamp(3rem,6vw,6rem)] text-center" aria-labelledby="about-hero-title">
			<p class="mb-4 text-xs font-semibold tracking-[0.13em] text-muted uppercase"><?php the_title(); ?></p>
			<h1 id="about-hero-title" class="mx-auto max-w-[22ch] text-[clamp(2.1rem,5.1vw,4.75rem)] leading-[1.06] font-semibold tracking-[-0.055em] text-balance">
				The materials behind
				<span class="block font-serif font-medium tracking-[-0.045em] text-brand">everyday electronics</span>
			</h1>
			<p class="mx-auto mt-5 max-w-[56ch] text-base leading-relaxed text-muted sm:text-lg">
				APLE Trading Thai brings together materials and equipment for electronics assembly in Thailand. Explore silicones for joints, solder for connections and UV equipment for curing.
			</p>
			<figure class="mx-auto! mt-8! max-w-[984px] sm:mt-10!">
				<div class="relative aspect-[4/3] overflow-hidden rounded-card bg-panel sm:aspect-[2.15/1]" data-parallax>
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'full', array( 'class' => 'parallax-image absolute -top-[10%] left-0 h-[120%] w-full object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1080px) 984px, 96vw' ) ); ?>
					<?php else : ?>
						<img class="parallax-image absolute -top-[10%] left-0 h-[120%] w-full object-cover object-[62%_center]"
							src="https://images.unsplash.com/photo-1581091212991-8891c7d4bd9b?auto=format&amp;fit=crop&amp;w=800&amp;q=80"
							srcset="https://images.unsplash.com/photo-1581091212991-8891c7d4bd9b?auto=format&amp;fit=crop&amp;w=800&amp;q=80 800w, https://images.unsplash.com/photo-1581091212991-8891c7d4bd9b?auto=format&amp;fit=crop&amp;w=1600&amp;q=80 1600w"
							sizes="(min-width: 1080px) 984px, 96vw" width="1600" height="900"
							alt="Engineers working on a factory floor" fetchpriority="high">
					<?php endif; ?>
				</div>
			</figure>
		</header>

		<section class="grid items-center gap-8 py-[clamp(3.5rem,7vw,7rem)] md:grid-cols-2 md:gap-12 lg:gap-20" aria-labelledby="about-intro-title">
			<div class="min-w-0">
				<h2 id="about-intro-title" class="max-w-[19ch] font-serif text-section font-medium text-pretty">Industrial materials for manufacturers in Thailand</h2>
				<div class="mt-5 max-w-[52ch] space-y-4 leading-relaxed text-muted [&_a]:underline">
					<?php if ( post_password_required() || '' !== trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
						<?php the_content(); ?>
					<?php else : ?>
						<p>APLE Trading Thai CO., Ltd. presents an industrial catalog for manufacturing and assembly teams in Thailand. It covers the materials used to join, seal and protect components, along with equipment used on the production line.</p>
						<p>Start with the part you are making. The surfaces it touches, the way it is assembled and the conditions it will face all help narrow down the products worth considering.</p>
					<?php endif; ?>
				</div>
			</div>
			<img class="aspect-[5/4] w-full rounded-card object-cover object-[60%_center] md:aspect-square"
				src="https://images.unsplash.com/photo-1705579609060-e10eda421073?auto=format&amp;fit=crop&amp;w=560&amp;q=80"
				srcset="https://images.unsplash.com/photo-1705579609060-e10eda421073?auto=format&amp;fit=crop&amp;w=560&amp;q=80 560w, https://images.unsplash.com/photo-1705579609060-e10eda421073?auto=format&amp;fit=crop&amp;w=1120&amp;q=80 1120w"
				sizes="(min-width: 1184px) 504px, (min-width: 768px) 46vw, 95vw" width="1120" height="840"
				alt="An engineer working on electronic components at a bench" loading="lazy">
		</section>

		<section class="border-t border-line py-[clamp(3rem,6vw,6rem)]" aria-labelledby="about-materials-title">
			<div class="grid items-end gap-6 md:grid-cols-2 md:gap-12 lg:gap-20">
				<h2 id="about-materials-title" class="max-w-[17ch] font-serif text-section font-medium text-pretty">From a solder joint to a protective resin</h2>
				<p class="max-w-[55ch] text-muted">A circuit board may need solder at a component lead, silicone at a joint and resin around parts that need protection. Our range brings these materials together with auxiliary supplies and UV-LED and IR-LED equipment for production.</p>
			</div>
			<figure class="mt-8! md:mt-12!">
				<div class="grid grid-cols-12 items-start gap-2 sm:gap-4">
					<img class="col-span-8 col-start-1 row-start-1 aspect-[4/3] w-full rounded-card object-cover sm:aspect-[16/9]"
						src="https://images.unsplash.com/photo-1760842543741-876d7837fa0b?auto=format&amp;fit=crop&amp;w=640&amp;q=80"
						srcset="https://images.unsplash.com/photo-1760842543741-876d7837fa0b?auto=format&amp;fit=crop&amp;w=640&amp;q=80 640w, https://images.unsplash.com/photo-1760842543741-876d7837fa0b?auto=format&amp;fit=crop&amp;w=1440&amp;q=80 1440w"
						sizes="(min-width: 1184px) 720px, 65vw" width="1440" height="810"
						alt="Electronic components mounted on a printed circuit board" loading="lazy">
					<img class="z-1 col-span-5 col-start-8 row-start-1 mt-[15%] aspect-[4/5] w-full rounded-card border-4 border-white object-cover md:border-8"
						src="https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?auto=format&amp;fit=crop&amp;w=360&amp;q=80"
						srcset="https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?auto=format&amp;fit=crop&amp;w=360&amp;q=80 360w, https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?auto=format&amp;fit=crop&amp;w=900&amp;q=80 900w"
						sizes="(min-width: 1184px) 445px, 40vw" width="900" height="1125"
						alt="Close-up of connections on a green circuit board" loading="lazy">
				</div>
			</figure>
		</section>

		<section class="grid gap-8 border-t border-line py-[clamp(3rem,6vw,6rem)] md:grid-cols-2 md:gap-12 lg:gap-20" aria-labelledby="about-support-title">
			<div>
				<h2 id="about-support-title" class="max-w-[18ch] font-serif text-section font-medium text-pretty">Finding the right fit for the line</h2>
				<p class="mt-5 max-w-[46ch] text-muted">A material chosen for a lighting assembly may need a fresh trial in a display. When you reach out, a few details help us narrow down what to consider.</p>
				<?php if ( $services_url = aple_trading_template_url( 'template-services.php' ) ) : ?>
					<a class="mt-6 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $services_url ); ?>">See how we can help
						<svg class="lucide lucide-arrow-right shrink-0 inline-block size-4 align-middle"
							xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M5 12h14" />
							<path d="m12 5 7 7-7 7" />
						</svg>
					</a>
				<?php endif; ?>
			</div>
			<dl class="[&>div]:py-5 [&_dt]:text-lg [&_dt]:font-semibold [&_dd]:mt-2 [&_dd]:text-muted">
				<div class="border-b border-line">
					<dt>Materials in contact</dt>
					<dd>The surfaces being joined, sealed or protected, and what they are made of.</dd>
				</div>
				<div class="border-b border-line">
					<dt>Curing process</dt>
					<dd>How the material is cured today, or how you would like it to be.</dd>
				</div>
				<div>
					<dt>Constraints on your line</dt>
					<dd>Anything the material has to work within, such as cycle time or temperature limits.</dd>
				</div>
			</dl>
		</section>

	</div>

	<?php
	// Add logos here once their use by APLE Trading Thai has been confirmed.
	$partners = array();

	foreach ( $partners as $file => $name ) {
		if ( '' === trim( $name ) || ! is_file( get_theme_file_path( 'assets/images/partners/' . $file ) ) ) {
			unset( $partners[ $file ] );
		}
	}
	if ( $partners ) :
		?>
		<section class="bg-white py-[clamp(3.5rem,6vw,6rem)]" aria-labelledby="about-partners-title">
			<div class="mx-auto w-full max-w-[1184px] px-5 sm:px-8 lg:px-12">
				<h2 id="about-partners-title" class="font-serif text-section font-medium">Our partners</h2>
				<ul class="mt-8 flex flex-wrap border-t border-line md:mt-12">
					<?php foreach ( $partners as $file => $name ) : ?>
						<li class="flex grow basis-1/2 flex-col items-center justify-center gap-2 border-b border-line px-3 py-4 sm:basis-1/3 lg:basis-[16%]">
							<img class="h-14 w-28 max-w-full object-contain mix-blend-multiply"
								src="<?php echo esc_url( get_theme_file_uri( 'assets/images/partners/' . $file ) ); ?>"
								alt="" width="320" height="200" loading="lazy" decoding="async">
							<span class="text-center text-sm text-muted"><?php echo esc_html( $name ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<section class="bg-deep py-[clamp(4rem,7vw,7rem)] text-white" aria-labelledby="about-cta-title">
		<div class="mx-auto flex w-full max-w-[1184px] flex-wrap items-end justify-between gap-8 px-5 sm:px-8 lg:px-12">
			<h2 id="about-cta-title" class="max-w-[20ch] font-serif text-section font-medium text-balance">Looking for a material for a specific application?</h2>
			<div class="flex flex-wrap items-center gap-x-7 gap-y-3">
				<?php if ( $contact_url ) : ?>
					<a class="inline-flex min-h-[46px] items-center gap-3 rounded-full bg-accent px-5 py-3 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $contact_url ); ?>">Contact us
						<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
							xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M7 7h10v10" />
							<path d="M7 17 17 7" />
						</svg>
					</a>
				<?php endif; ?>
				<?php if ( $catalog_url ) : ?>
					<a class="inline-flex min-h-[46px] items-center gap-2 text-sm font-semibold underline underline-offset-4" href="<?php echo esc_url( $catalog_url ); ?>">Explore products
						<svg class="lucide lucide-arrow-right shrink-0 inline-block size-4 align-middle"
							xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M5 12h14" />
							<path d="m12 5 7 7-7 7" />
						</svg>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>
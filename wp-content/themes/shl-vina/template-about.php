<?php
/**
 * Template Name: About SHL Vina
 * Template Post Type: page
 */

get_header();
the_post();

$contact_url = shl_vina_contact_url();
$catalog_url = shl_vina_catalog_url() ?: shl_vina_section_url( 'categories' );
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
				Inside a phone, a display or a light fixture, components need to be joined, bonded and protected. SHL Vina supplies the materials and equipment that go into that work.
			</p>
			<figure class="mx-auto! mt-8! max-w-[984px] sm:mt-10!">
				<div class="relative aspect-[4/3] overflow-hidden rounded-card bg-panel sm:aspect-[2.15/1]" data-parallax>
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'full', array( 'class' => 'parallax-image absolute -top-[10%] left-0 h-[120%] w-full object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1080px) 984px, 96vw' ) ); ?>
					<?php else : ?>
						<img class="parallax-image absolute -top-[10%] left-0 h-[120%] w-full object-cover object-[62%_center]"
							src="<?php echo esc_url( get_theme_file_uri( 'assets/images/line.webp' ) ); ?>"
							srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/line-small.webp' ) ); ?> 800w, <?php echo esc_url( get_theme_file_uri( 'assets/images/line.webp' ) ); ?> 1600w"
							sizes="(min-width: 1080px) 984px, 96vw" width="1600" height="900" alt="" fetchpriority="high">
					<?php endif; ?>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<?php if ( $caption = get_the_post_thumbnail_caption() ) : ?>
						<figcaption class="mt-2 text-sm text-muted"><?php echo wp_kses_post( $caption ); ?></figcaption>
					<?php endif; ?>
				<?php else : ?>
					<figcaption class="mt-2 text-xs text-muted">Illustration of an electronics assembly line.</figcaption>
				<?php endif; ?>
			</figure>
		</header>

		<section class="grid items-center gap-8 py-[clamp(3.5rem,7vw,7rem)] md:grid-cols-2 md:gap-12 lg:gap-20" aria-labelledby="about-intro-title">
			<div class="min-w-0">
				<h2 id="about-intro-title" class="max-w-[19ch] font-serif text-section font-medium text-pretty">Korean roots, a home in Vietnam</h2>
				<div class="mt-5 max-w-[52ch] space-y-4 leading-relaxed text-muted [&_a]:underline">
					<?php if ( post_password_required() || '' !== trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
						<?php the_content(); ?>
					<?php else : ?>
						<p>SHL Vina Trading Co., Ltd. began in Vietnam with investment from South Korea. Supplying materials for assembly brought us into close contact with the companies making electronic components and devices here.</p>
						<p>Those relationships shape how we work. When a manufacturer asks about a material, our first question is where and how it will be used.</p>
					<?php endif; ?>
				</div>
				<dl class="mt-7 grid grid-cols-2 gap-3 border-t border-line pt-5">
					<div>
						<dt class="text-sm text-muted">Established</dt>
						<dd class="mt-1 font-serif text-[clamp(1.3rem,2.1vw,2rem)] leading-tight"><time datetime="2016-10-03">3 Oct 2016</time></dd>
					</div>
					<div>
						<dt class="text-sm text-muted">South Korean capital</dt>
						<dd class="mt-1 font-serif text-[clamp(1.3rem,2.1vw,2rem)] leading-tight">100%</dd>
					</div>
				</dl>
			</div>
			<img class="aspect-[5/4] w-full rounded-card object-cover object-[60%_center] md:aspect-square" alt=""
				src="<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer.webp' ) ); ?>"
				srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer-small.webp' ) ); ?> 560w, <?php echo esc_url( get_theme_file_uri( 'assets/images/engineer.webp' ) ); ?> 1120w"
				sizes="(min-width: 768px) 50vw, 95vw" width="1120" height="840" loading="lazy">
		</section>

		<section class="border-t border-line py-[clamp(3rem,6vw,6rem)]" aria-labelledby="about-materials-title">
			<div class="grid items-end gap-6 md:grid-cols-2 md:gap-12 lg:gap-20">
				<h2 id="about-materials-title" class="max-w-[17ch] font-serif text-section font-medium text-pretty">From a solder joint to a protective resin</h2>
				<p class="max-w-[55ch] text-muted">A circuit board may need solder at a component lead, silicone at a joint and resin around parts that need protection. Our range brings these materials together with auxiliary supplies and UV-LED and IR-LED equipment for production.</p>
			</div>
			<figure class="mt-8! md:mt-12!">
				<div class="grid grid-cols-12 items-start gap-2 sm:gap-4">
					<img class="col-span-8 col-start-1 row-start-1 aspect-[4/3] w-full rounded-card object-cover sm:aspect-[16/9]" alt=""
						src="<?php echo esc_url( get_theme_file_uri( 'assets/images/components.webp' ) ); ?>"
						srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/components-small.webp' ) ); ?> 800w, <?php echo esc_url( get_theme_file_uri( 'assets/images/components.webp' ) ); ?> 1600w"
						sizes="(min-width: 1184px) 720px, 65vw" width="1600" height="900" loading="lazy">
					<img class="z-1 col-span-5 col-start-8 row-start-1 mt-[15%] aspect-[4/5] w-full rounded-card border-4 border-white object-cover md:border-8" alt=""
						src="<?php echo esc_url( get_theme_file_uri( 'assets/images/solder.webp' ) ); ?>" width="360" height="450" loading="lazy">
				</div>
			</figure>
		</section>

		<section class="grid gap-8 border-t border-line py-[clamp(3rem,6vw,6rem)] md:grid-cols-2 md:gap-12 lg:gap-20" aria-labelledby="about-support-title">
			<div>
				<h2 id="about-support-title" class="max-w-[18ch] font-serif text-section font-medium text-pretty">Finding the right fit for the line</h2>
				<p class="mt-5 max-w-[46ch] text-muted">A material chosen for a lighting assembly may need a fresh trial in a display. We work with manufacturers on the details of each application, from the first sample to equipment installation.</p>
			</div>
			<dl class="[&>div]:py-5 [&_dt]:text-lg [&_dt]:font-semibold [&_dd]:mt-2 [&_dd]:text-muted">
				<div class="border-b border-line">
					<dt>Product selection</dt>
					<dd>Tell us about the component and its assembly process so we can narrow down the materials to consider.</dd>
				</div>
				<div class="border-b border-line">
					<dt>Samples and testing</dt>
					<dd>When a product needs evaluation, we supply samples and help you test them under your own process conditions.</dd>
				</div>
				<div>
					<dt>Installation support</dt>
					<dd>On request, we help install adhesive inspection machines and UV equipment.</dd>
				</div>
			</dl>
		</section>

	</div>

	<?php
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

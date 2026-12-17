<?php
/**
 * Template Name: About APLE Trading Thai
 * Template Post Type: page
 */

get_header();
the_post();

if ( post_password_required() ) : ?>
	<main id="main-content" class="mx-auto max-w-[1184px] px-5 py-16" tabindex="-1"><?php the_content(); ?></main>
	<?php
	get_footer();
	return;
endif;

$fields    = function_exists( 'get_fields' ) ? ( get_fields() ?: array() ) : array();
$hero      = $fields['about_hero'] ?? array();
$intro     = $fields['about_intro'] ?? array();
$materials = $fields['about_materials'] ?? array();
$support   = $fields['about_support'] ?? array();
$partners  = $fields['about_partners'] ?? array();
$cta       = $fields['about_cta'] ?? array();

$hero_image       = (int) ( $hero['image'] ?? 0 ) ?: get_post_thumbnail_id();
$intro_image      = (int) ( $intro['image'] ?? 0 );
$has_editor_intro = '' !== trim( get_post_field( 'post_content', get_the_ID() ) );
$materials_main   = (int) ( $materials['main_image'] ?? 0 );
$materials_detail = (int) ( $materials['detail_image'] ?? 0 );
$support_items    = array_filter( (array) ( $support['items'] ?? array() ), static fn( $item ) => ! empty( $item['label'] ) );
$partner_logos    = array_filter( (array) ( $partners['logos'] ?? array() ), static fn( $partner ) => ! empty( $partner['name'] ) && wp_attachment_is_image( (int) ( $partner['image'] ?? 0 ) ) );

$services_url = aple_trading_template_url( 'template-services.php' );
$contact_url  = aple_trading_contact_url();
$catalog_url  = aple_trading_catalog_url() ?: aple_trading_section_url( 'categories' );
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">
	<div class="mx-auto max-w-[1184px] px-5 sm:px-8 lg:px-12">
		<header class="pt-[clamp(3rem,6vw,6rem)] text-center" aria-labelledby="about-hero-title">
			<?php if ( ! empty( $hero['heading'] ) ) : ?>
				<p class="mb-4 text-xs font-semibold tracking-[0.13em] text-muted uppercase"><?php the_title(); ?></p>
			<?php endif; ?>
			<h1 id="about-hero-title" class="mx-auto max-w-[22ch] text-[clamp(2.1rem,5.1vw,4.75rem)] leading-[1.06] font-semibold tracking-[-0.055em] text-balance">
				<?php echo esc_html( ( $hero['heading'] ?? '' ) ?: get_the_title() ); ?>
				<?php if ( ! empty( $hero['accent'] ) ) : ?>
					<span class="block font-serif font-medium tracking-[-0.045em] text-brand"><?php echo esc_html( $hero['accent'] ); ?></span>
				<?php endif; ?>
			</h1>
			<?php if ( ! empty( $hero['lead'] ) ) : ?>
				<p class="mx-auto mt-5 max-w-[56ch] text-base leading-relaxed text-muted sm:text-lg"><?php echo esc_html( $hero['lead'] ); ?></p>
			<?php endif; ?>
			<?php if ( $hero_image ) : ?>
				<figure class="mx-auto! mt-8! max-w-[984px] sm:mt-10!">
					<div class="relative aspect-[4/3] overflow-hidden rounded-card bg-panel sm:aspect-[2.15/1]" data-parallax>
						<?php echo wp_get_attachment_image( $hero_image, 'full', false, array(
							'class' => 'parallax-image absolute -top-[10%] left-0 h-[120%] w-full object-cover object-[62%_center]',
							'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1080px) 984px, 96vw',
						) ); ?>
					</div>
				</figure>
			<?php endif; ?>
		</header>

		<?php if ( ! empty( $intro['heading'] ) || $has_editor_intro ) : ?>
			<section class="grid items-center gap-8 py-[clamp(3.5rem,7vw,7rem)] md:grid-cols-2 md:gap-12 lg:gap-20" aria-labelledby="about-intro-title">
				<div class="min-w-0">
					<h2 id="about-intro-title" class="max-w-[19ch] font-serif text-section font-medium text-pretty"><?php echo esc_html( ( $intro['heading'] ?? '' ) ?: 'Company introduction' ); ?></h2>
					<div class="mt-5 max-w-[52ch] space-y-4 leading-relaxed text-muted [&_a]:underline">
						<?php if ( ! empty( $intro['body'] ) ) : ?>
							<?php echo wp_kses_post( $intro['body'] ); ?>
						<?php else : ?>
							<?php the_content(); ?>
						<?php endif; ?>
					</div>
				</div>
				<?php echo wp_get_attachment_image( $intro_image, 'large', false, array(
					'class' => 'aspect-[5/4] w-full rounded-card object-cover object-[60%_center] md:aspect-square',
					'loading' => 'lazy', 'sizes' => '(min-width: 1184px) 504px, (min-width: 768px) 46vw, 95vw',
				) ); ?>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $materials['heading'] ) ) : ?>
			<section class="border-t border-line py-[clamp(3rem,6vw,6rem)]" aria-labelledby="about-materials-title">
				<div class="grid items-end gap-6 md:grid-cols-2 md:gap-12 lg:gap-20">
					<h2 id="about-materials-title" class="max-w-[17ch] font-serif text-section font-medium text-pretty"><?php echo esc_html( $materials['heading'] ); ?></h2>
					<?php if ( ! empty( $materials['body'] ) ) : ?>
						<p class="max-w-[55ch] text-muted"><?php echo esc_html( $materials['body'] ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $materials_main || $materials_detail ) : ?>
					<figure class="mt-8! md:mt-12!">
						<?php if ( $materials_main && $materials_detail ) : ?>
							<div class="grid grid-cols-12 items-start gap-2 sm:gap-4">
								<?php echo wp_get_attachment_image( $materials_main, 'full', false, array(
									'class' => 'col-span-8 col-start-1 row-start-1 aspect-[4/3] w-full rounded-card object-cover sm:aspect-[16/9]',
									'loading' => 'lazy', 'sizes' => '(min-width: 1184px) 720px, 65vw',
								) ); ?>
								<?php echo wp_get_attachment_image( $materials_detail, 'large', false, array(
									'class' => 'z-1 col-span-5 col-start-8 row-start-1 mt-[15%] aspect-[4/5] w-full rounded-card border-4 border-white object-cover md:border-8',
									'loading' => 'lazy', 'sizes' => '(min-width: 1184px) 445px, 40vw',
								) ); ?>
							</div>
						<?php else : ?>
							<?php echo wp_get_attachment_image( $materials_main ?: $materials_detail, 'full', false, array(
								'class' => 'aspect-[4/3] w-full rounded-card object-cover sm:aspect-[16/9]',
								'loading' => 'lazy', 'sizes' => '(min-width: 1184px) 1088px, 95vw',
							) ); ?>
						<?php endif; ?>
					</figure>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<?php if ( ! empty( $support['heading'] ) ) : ?>
			<section class="grid gap-8 border-t border-line py-[clamp(3rem,6vw,6rem)] md:grid-cols-2 md:gap-12 lg:gap-20" aria-labelledby="about-support-title">
				<div>
					<h2 id="about-support-title" class="max-w-[18ch] font-serif text-section font-medium text-pretty"><?php echo esc_html( $support['heading'] ); ?></h2>
					<?php if ( ! empty( $support['body'] ) ) : ?>
						<p class="mt-5 max-w-[46ch] text-muted"><?php echo esc_html( $support['body'] ); ?></p>
					<?php endif; ?>
					<?php if ( $services_url && ! empty( $support['services_label'] ) ) : ?>
						<a class="mt-6 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $services_url ); ?>">
							<?php echo esc_html( $support['services_label'] ); ?>
						<svg class="lucide lucide-arrow-right shrink-0 inline-block size-4 align-middle"
							xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M5 12h14" />
							<path d="m12 5 7 7-7 7" />
						</svg>
						</a>
					<?php endif; ?>
				</div>
				<?php if ( $support_items ) : ?>
					<dl class="[&>div]:py-5 [&_dt]:text-lg [&_dt]:font-semibold [&_dd]:mt-2 [&_dd]:text-muted">
						<?php foreach ( $support_items as $item ) : ?>
							<div class="border-b border-line last:border-b-0">
								<dt><?php echo esc_html( $item['label'] ); ?></dt>
								<dd><?php echo esc_html( $item['description'] ?? '' ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
			</section>
		<?php endif; ?>

	</div>

	<?php if ( $partner_logos ) : ?>
		<section class="bg-white py-[clamp(3.5rem,6vw,6rem)]" aria-labelledby="about-partners-title">
			<div class="mx-auto w-full max-w-[1184px] px-5 sm:px-8 lg:px-12">
				<h2 id="about-partners-title" class="font-serif text-section font-medium"><?php echo esc_html( ( $partners['heading'] ?? '' ) ?: 'Our partners' ); ?></h2>
				<ul class="mt-8 flex flex-wrap border-t border-line md:mt-12">
					<?php foreach ( $partner_logos as $partner ) : ?>
						<li class="flex grow basis-1/2 flex-col items-center justify-center gap-2 border-b border-line px-3 py-4 sm:basis-1/3 lg:basis-[16%]">
							<?php echo wp_get_attachment_image( (int) $partner['image'], 'medium', false, array(
								'class' => 'h-14 w-28 max-w-full object-contain mix-blend-multiply',
								'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '112px',
							) ); ?>
							<span class="text-center text-sm text-muted"><?php echo esc_html( $partner['name'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $cta['heading'] ) ) : ?>
	<section class="bg-deep py-[clamp(4rem,7vw,7rem)] text-white" aria-labelledby="about-cta-title">
		<div class="mx-auto flex w-full max-w-[1184px] flex-wrap items-end justify-between gap-8 px-5 sm:px-8 lg:px-12">
			<h2 id="about-cta-title" class="max-w-[20ch] font-serif text-section font-medium text-balance"><?php echo esc_html( $cta['heading'] ); ?></h2>
			<div class="flex flex-wrap items-center gap-x-7 gap-y-3">
				<?php if ( $contact_url && ! empty( $cta['contact_label'] ) ) : ?>
					<a class="inline-flex min-h-[46px] items-center gap-3 rounded-full bg-accent px-5 py-3 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $contact_url ); ?>">
						<?php echo esc_html( $cta['contact_label'] ); ?>
						<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
							xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M7 7h10v10" />
							<path d="M7 17 17 7" />
						</svg>
					</a>
				<?php endif; ?>
				<?php if ( $catalog_url && ! empty( $cta['catalog_label'] ) ) : ?>
					<a class="inline-flex min-h-[46px] items-center gap-2 text-sm font-semibold underline underline-offset-4" href="<?php echo esc_url( $catalog_url ); ?>">
						<?php echo esc_html( $cta['catalog_label'] ); ?>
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
	<?php endif; ?>
</main>
<?php get_footer(); ?>

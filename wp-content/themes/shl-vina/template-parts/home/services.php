<?php
/*
 * Homepage "Services": lối vào nhanh tới trang Services.
 * Mỗi link trỏ tới id của thẻ tương ứng trong template-services.php
 * (#svc-trial, #svc-compare, #svc-equipment, #svc-delivery).
 */
$services_url = shl_vina_template_url( 'template-services.php' );
$fallback_url = shl_vina_section_url( 'contact' );

$routes = array(
	array(
		'id'    => 'trial',
		'title' => 'I need to trial a material',
		'hint'  => 'Ask about samples for the grade, quantity and process you want to test.',
	),
	array(
		'id'    => 'compare',
		'title' => 'I want to compare adhesives',
		'hint'  => 'Line up available grades against the one you use today.',
	),
	array(
		'id'    => 'equipment',
		'title' => 'I need help installing equipment',
		'hint'  => 'Setup support for adhesive dispensers and UV curing units.',
	),
	array(
		'id'    => 'delivery',
		'title' => 'There is a problem with a delivery',
		'hint'  => 'Send us the details so our team can review it.',
	),
);
?>
<section id="services" class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 py-[clamp(3.5rem,7vw,7rem)]" aria-labelledby="services-title" tabindex="-1">
	<div class="grid gap-8 md:grid-cols-[0.8fr_1.2fr] md:gap-12 lg:gap-20">
		<div class="md:sticky md:top-24 md:self-start">
			<h2 id="services-title" class="max-w-[14ch] font-serif text-section font-medium text-pretty">What are you working on?</h2>
			<p class="mt-4 max-w-[35ch] text-muted">Support from product selection through equipment setup. Pick the request closest to yours.</p>
			<?php if ( $services_url ) : ?>
				<a class="mt-5 inline-flex min-h-11 items-center text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $services_url ); ?>">Explore our services</a>
			<?php endif; ?>
		</div>

		<ul class="m-0 list-none border-t border-rule p-0">
			<?php foreach ( $routes as $route ) : ?>
				<?php $href = $services_url ? $services_url . '#svc-' . $route['id'] : $fallback_url; ?>
				<li class="border-b border-rule">
					<a class="group flex min-h-24 items-center justify-between gap-6 px-3 py-6 no-underline hover:bg-surface
						focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-ink sm:px-4"
						href="<?php echo esc_url( $href ); ?>">
						<span class="min-w-0">
							<span class="block font-serif text-card font-medium text-pretty"><?php echo esc_html( $route['title'] ); ?></span>
							<span class="mt-1.5 block max-w-[46ch] text-muted"><?php echo esc_html( $route['hint'] ); ?></span>
						</span>
						<span class="grid size-11 shrink-0 place-items-center rounded-full border border-rule text-brand group-hover:border-brand group-hover:bg-brand group-hover:text-white" aria-hidden="true">
							<svg class="lucide lucide-arrow-up-right size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
								stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false">
								<path d="M7 7h10v10" />
								<path d="M7 17 17 7" />
							</svg>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
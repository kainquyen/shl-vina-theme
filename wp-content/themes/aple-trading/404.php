<?php
get_header();

$catalog_url = aple_trading_catalog_url() ?: aple_trading_section_url( 'categories' );
?>
<main id="main-content" tabindex="-1" class="grid flex-1 place-items-center px-5 py-[clamp(1.5rem,7svh,4rem)] text-center">
	<div class="w-full max-w-3xl">
		<p class="mb-3 text-xs font-semibold tracking-widest text-muted">(404)</p>
		<h1 class="font-serif text-[clamp(2.5rem,5.2vw,4.6rem)] leading-[1.04] font-medium tracking-[-0.05em] text-balance">
			We couldn’t find that page
		</h1>
		<p class="mx-auto mt-7 max-w-[22ch] font-serif text-[clamp(1.65rem,3vw,2.8rem)] leading-[1.12] tracking-[-0.035em] text-balance sm:mt-9">
			Looking for materials or equipment?
		</p>
		<div class="mt-8 flex flex-wrap items-center justify-center gap-3">
			<a class="inline-flex min-h-12 items-center justify-center rounded-full bg-brand px-6 text-sm font-semibold text-white hover:bg-brand-hover" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to homepage</a>
			<a class="inline-flex min-h-12 items-center justify-center rounded-full border border-edge px-6 text-sm font-semibold hover:bg-panel" href="<?php echo esc_url( $catalog_url ); ?>">Explore products</a>
		</div>
	</div>
</main>
</div>
<?php get_footer(); ?>

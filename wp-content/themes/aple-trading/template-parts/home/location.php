<?php
$content   = $args['content'];
$site_info = aple_trading_site_settings();
$embed_url = wp_parse_url( $site_info['map_embed_url'] );
$show_map  = 'https' === ( $embed_url['scheme'] ?? '' ) && 'www.google.com' === ( $embed_url['host'] ?? '' ) && '/maps/embed' === ( $embed_url['path'] ?? '' );
?>
<section id="services" class="bg-footer text-ink" aria-labelledby="location-title" tabindex="-1">
	<div class="mx-auto grid w-full max-w-[1440px] items-center gap-8 px-4 py-[clamp(3.5rem,7vw,7rem)] md:px-6 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)] lg:gap-12 lg:px-10 xl:gap-20">
		<div class="max-w-[32rem]">
			<h2 id="location-title" class="font-serif text-section font-medium text-balance"><?php echo esc_html( ( $content['heading'] ?? '' ) ?: 'Find us' ); ?></h2>
			<p class="mt-5 mb-3 font-semibold"><?php echo esc_html( $site_info['company_name'] ); ?></p>
			<?php get_template_part( 'template-parts/company-contact', null, array( 'show_map_link' => true, 'map_label' => $content['map_label'] ?? '' ) ); ?>
		</div>
		<?php if ( $show_map ) : ?>
			<div class="overflow-hidden rounded-card border border-line bg-panel">
				<iframe class="block h-[clamp(18rem,34vw,28rem)] w-full border-0"
					src="<?php echo esc_url( $site_info['map_embed_url'] ); ?>"
					title="<?php echo esc_attr( $site_info['company_name'] . ' office on Google Maps' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
			</div>
		<?php endif; ?>
	</div>
</section>

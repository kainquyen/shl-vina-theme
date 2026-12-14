<?php
$catalog_url = $args['catalog_url'] ?? '';

$logos = array(
	'dow-silicone'  => array( 'assets/images/categories/dow.png', 400, 400, 'size-24 sm:size-28' ),
	'henkel'        => array( 'assets/images/categories/henkel.png', 434, 458, 'size-24 sm:size-28' ),
	'loctite'       => array( 'assets/images/categories/loctite-logo.png', 1000, 1000, 'size-28 sm:size-32' ),
	'solder'        => array( 'assets/images/categories/ShenMaologo.jpg', 300, 300, 'size-16 sm:size-20' ),
	'uv-led-curing' => array( 'assets/images/categories/uv led.png', 250, 250, 'size-12 sm:size-14' ),
);
$logos['dow']       = $logos['dow-silicone'];
$logos['uv-curing'] = $logos['uv-led-curing'];

// Mô tả ngắn cho mỗi nhóm. Nếu term có mô tả trong WP admin (Products > Categories) thì ưu tiên mô tả đó.
$descriptions = array(
	'dow-silicone'  => 'Silicone adhesives and sealants',
	'henkel'        => 'Industrial adhesives and gap fillers',
	'loctite'       => 'Adhesives and sealants for assembly',
	'solder'        => 'Solder wire and soldering materials',
	'uv-led-curing' => 'UV LED curing equipment',
);
$descriptions['dow']       = $descriptions['dow-silicone'];
$descriptions['uv-curing'] = $descriptions['uv-led-curing'];

$published = is_object_in_taxonomy( 'shl_products', 'category' ) ? get_posts(
	array(
		'post_type'              => 'shl_products',
		'post_status'            => 'publish',
		'posts_per_page'         => -1,
		'fields'                 => 'ids',
		'orderby'                => 'none',
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
		'suppress_filters'       => false,
	)
) : array();

$terms = $published ? get_terms(
	array(
		'taxonomy'   => 'category',
		'object_ids' => $published,
		'exclude'    => (int) get_option( 'default_category' ),
	)
) : array();

$categories = array();
if ( is_array( $terms ) && $terms ) {
	foreach ( $terms as $term ) {
		$ancestors = get_ancestors( $term->term_id, 'category', 'taxonomy' );
		$root      = $ancestors ? get_term( end( $ancestors ), 'category' ) : $term;
		if ( ! $root instanceof WP_Term || (int) get_option( 'default_category' ) === $root->term_id ) {
			$root = $term;
		}
		$categories[ $root->term_id ] = $root;
	}
	usort( $categories, static function ( $first, $second ) {
		return strnatcasecmp( $first->name, $second->name ) ?: ( $first->term_id <=> $second->term_id );
	} );
}

$items = array();
if ( $categories ) {
	foreach ( $categories as $category ) {
		$link = get_term_link( $category );
		// Products and posts share this taxonomy. Limit the archive to products.
		$link = is_wp_error( $link )
			? shl_vina_section_url( 'featured-products' )
			: add_query_arg( 'post_type', 'shl_products', $link );

		$items[] = array(
			'name' => $category->name,
			'url'  => is_string( $link ) ? $link : '',
			'logo' => $logos[ $category->slug ] ?? null,
			'desc' => wp_strip_all_tags( $category->description ) ?: ( $descriptions[ $category->slug ] ?? '' ),
		);
	}
} else {
	$fallback_categories = array(
		'dow-silicone'  => 'DOW Silicone',
		'henkel'        => 'Henkel',
		'loctite'       => 'LOCTITE',
		'solder'        => 'Solder',
		'uv-led-curing' => 'UV LED Curing',
	);

	foreach ( $fallback_categories as $slug => $name ) {
		$items[] = array(
			'name' => $name,
			'url'  => '#contact',
			'logo' => $logos[ $slug ],
			'desc' => $descriptions[ $slug ] ?? '',
		);
	}
}
?>
<section id="categories" class="pt-[clamp(3.5rem,6vw,6rem)]" aria-labelledby="categories-title" tabindex="-1">
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10">
		<div class="mb-6 flex flex-wrap items-end justify-between gap-x-8 gap-y-3 sm:mb-8">
			<h2 id="categories-title" class="font-serif text-[clamp(2.1rem,4vw,3.5rem)] leading-none font-medium tracking-[-0.045em]">
				Product categories
			</h2>

			<?php if ( $catalog_url ) : ?>
				<a class="group inline-flex min-h-11 items-center gap-2.5 text-sm font-medium underline underline-offset-4
					focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ink"
					href="<?php echo esc_url( $catalog_url ); ?>">
					View full catalog
					<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
						xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
						stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M7 7h10v10" />
						<path d="M7 17 17 7" />
					</svg>
				</a>
			<?php endif; ?>
		</div>

		<ul class="m-0 grid list-none grid-cols-2 border-s border-t border-rule p-0 sm:grid-cols-3 lg:grid-cols-5">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$logo = $item['logo'];
				$url  = esc_url( $item['url'] );
				?>
				<li class="min-w-0 border-e border-b border-rule">
					<a class="group relative flex h-full min-h-44 flex-col px-4 pt-4 pb-4 no-underline
						[&[href]]:hover:bg-surface focus-visible:z-10 focus-visible:bg-surface focus-visible:outline-2
						focus-visible:-outline-offset-2 focus-visible:outline-ink sm:min-h-56 sm:px-5 sm:pb-5"
						<?php if ( $url ) : ?>href="<?php echo $url; // Already escaped above. ?>"<?php endif; ?>>
						<?php if ( $logo ) : ?>
							<div class="flex min-h-24 flex-1 items-center justify-center overflow-hidden sm:min-h-28">
								<img class="<?php echo esc_attr( $logo[3] ); ?> max-w-full object-contain mix-blend-multiply"
									src="<?php echo esc_url( get_theme_file_uri( $logo[0] ) ); ?>" alt=""
									width="<?php echo (int) $logo[1]; ?>" height="<?php echo (int) $logo[2]; ?>" loading="lazy" decoding="async">
							</div>

							<span class="flex min-w-0 flex-col gap-1 pt-3 pr-8">
								<span class="text-base leading-snug font-medium wrap-anywhere sm:text-lg"><?php echo esc_html( $item['name'] ); ?></span>
								<?php if ( $item['desc'] ) : ?>
									<span class="line-clamp-2 text-sm leading-snug text-muted"><?php echo esc_html( $item['desc'] ); ?></span>
								<?php endif; ?>
							</span>
						<?php else : ?>
							<span class="m-auto min-w-0 max-w-full px-1 text-center text-base leading-snug font-medium wrap-anywhere sm:text-lg">
								<?php echo esc_html( $item['name'] ); ?>
							</span>
						<?php endif; ?>

						<?php if ( $url ) : ?>
							<svg class="lucide lucide-arrow-up-right shrink-0 size-4 absolute right-4 bottom-4 motion-safe:transition-transform motion-safe:group-hover:translate-x-0.5 motion-safe:group-hover:-translate-y-0.5 sm:right-5 sm:bottom-5"
								xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
								stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
								<path d="M7 7h10v10" />
								<path d="M7 17 17 7" />
							</svg>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
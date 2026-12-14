<?php
/**
 * Template Name: Products Catalog
 * Template Post Type: page
 */

get_header();

$page_title = get_the_title();

// Số sản phẩm hiện trước ở mỗi nhóm. Nhóm dài hơn (+2) sẽ có nút "Show all".
// 12 chia hết cho 2, 3 và 4 cột nên hàng cuối của phần thu gọn luôn đầy.
$initial_visible = 12;

$contact_url = shl_vina_contact_url();

$products = post_type_exists( 'shl_products' ) ? get_posts(
	array(
		'post_type'        => 'shl_products',
		'post_status'      => 'publish',
		'posts_per_page'   => -1,
		'orderby'          => array( 'title' => 'ASC', 'ID' => 'ASC' ),
		'suppress_filters' => false,
	)
) : array();

// Logo theo slug category (dùng lại ảnh của section categories ở homepage).
$logos = array(
	'dow-silicone'  => array( 'dow.png', 400, 400 ),
	'henkel'        => array( 'henkel.png', 434, 458 ),
	'loctite'       => array( 'loctite-logo.png', 1000, 1000 ),
	'solder'        => array( 'ShenMaologo.jpg', 300, 300 ),
	'uv-led-curing' => array( 'uv led.png', 250, 250 ),
);
$logos['dow']       = $logos['dow-silicone'];
$logos['uv-curing'] = $logos['uv-led-curing'];

$categories       = array();
$other_products   = array();
$default_category = (int) get_option( 'default_category' );
$uses_categories  = is_object_in_taxonomy( 'shl_products', 'category' );

foreach ( $products as $product ) {
	$terms       = $uses_categories ? get_the_terms( $product, 'category' ) : false;
	$categorized = false;

	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		if ( $default_category === $term->term_id ) {
			continue;
		}

		if ( ! isset( $categories[ $term->term_id ] ) ) {
			$categories[ $term->term_id ] = array(
				'id'          => 'category-' . $term->slug,
				'slug'        => $term->slug,
				'name'        => $term->name,
				'description' => trim( wp_strip_all_tags( $term->description ) ),
				'products'    => array(),
			);
		}

		$categories[ $term->term_id ]['products'][] = $product;
		$categorized = true;
	}

	if ( ! $categorized ) {
		$other_products[] = $product;
	}
}

usort( $categories, static function ( $first, $second ) {
	return strnatcasecmp( $first['name'], $second['name'] ) ?: strcmp( $first['id'], $second['id'] );
} );

if ( $other_products ) {
	$categories[] = array(
		'id'          => 'other-products',
		'slug'        => '',
		'name'        => 'Other products',
		'description' => '',
		'products'    => $other_products,
	);
}
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">
	<div class="relative isolate border-b border-line bg-deep bg-cover bg-position-[48%_center] text-white before:pointer-events-none before:absolute before:inset-0 before:-z-10 before:bg-black/65 md:before:bg-transparent md:before:bg-linear-to-r md:before:from-black/85 md:before:via-black/60 md:before:to-black/20"
		style="background-image: url('https://images.unsplash.com/photo-1716191299980-a6e8827ba10b?auto=format&amp;fit=crop&amp;w=1920&amp;q=80');">
		<div class="mx-auto grid min-h-[clamp(17rem,29vw,28rem)] max-w-[1440px] items-center px-4 py-10 sm:px-6 lg:px-10">
			<div>
				<h1 class="font-serif text-[clamp(3rem,7vw,6rem)] leading-none font-medium tracking-[-0.05em]"><?php echo esc_html( $page_title ); ?></h1>
				<p class="mt-4 max-w-[36ch] text-base leading-relaxed sm:mt-5 sm:text-lg">Browse materials and equipment for electronics manufacturing and assembly.</p>
			</div>
		</div>
	</div>

	<?php if ( $categories ) : ?>
		<!-- flex ở mobile (để thanh chip dính được suốt trang), grid 2 cột từ lg -->
		<div class="mx-auto flex max-w-[1440px] flex-col gap-6 px-4 pb-10 sm:px-6 md:pb-14 lg:grid lg:grid-cols-[15rem_minmax(0,1fr)] lg:gap-12 lg:px-10 lg:pt-14 xl:gap-16" data-catalog data-limit="<?php echo (int) $initial_visible; ?>">

			<aside class="sticky top-[calc(var(--site-header-height,0px)+var(--site-toolbar-offset,0px))] z-20 -mx-4 border-b border-line bg-white px-4 py-3 sm:-mx-6 sm:px-6 lg:top-[calc(var(--site-header-height,0px)+var(--site-toolbar-offset,0px)+1.5rem)] lg:z-auto lg:mx-0 lg:self-start lg:border-b-0 lg:bg-transparent lg:p-0">
				<div role="search" class="relative lg:mb-6">
					<label class="sr-only" for="catalog-search">Search products</label>
					<svg class="lucide lucide-search pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-muted" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
					</svg>
					<input id="catalog-search" type="search" data-search autocomplete="off" placeholder="Search products"
						class="min-h-11 w-full rounded-full border border-line bg-white py-2 pr-4 pl-11 text-sm placeholder:text-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
				</div>
				<p class="sr-only" role="status" data-status></p>

				<nav class="mt-3 lg:mt-0" aria-labelledby="catalog-index-title">
					<h2 id="catalog-index-title" class="sr-only text-sm font-semibold lg:not-sr-only lg:mb-3 lg:block">Product categories</h2>
					<ul class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 [scrollbar-width:none] sm:-mx-6 sm:px-6 lg:mx-0 lg:grid lg:gap-0 lg:overflow-visible lg:border-t lg:border-line lg:p-0">
						<?php foreach ( $categories as $category ) : ?>
							<li class="shrink-0 lg:border-b lg:border-line">
								<a class="inline-flex min-h-10 items-center whitespace-nowrap rounded-full border border-line px-4 text-sm hover:border-brand aria-[current=true]:border-brand aria-[current=true]:bg-brand aria-[current=true]:text-white lg:flex lg:min-h-11 lg:justify-between lg:gap-4 lg:rounded-none lg:border-0 lg:px-1 lg:py-2.5 lg:underline-offset-4 lg:hover:text-brand lg:hover:underline lg:aria-[current=true]:bg-transparent lg:aria-[current=true]:font-semibold lg:aria-[current=true]:text-brand"
									href="#<?php echo esc_attr( $category['id'] ); ?>" data-nav-link data-target="<?php echo esc_attr( $category['id'] ); ?>">
									<span><?php echo esc_html( $category['name'] ); ?></span>
									<span class="hidden text-xs tabular-nums text-muted lg:inline" aria-hidden="true" data-nav-count><?php echo esc_html( number_format_i18n( count( $category['products'] ) ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			</aside>

			<div class="min-w-0 space-y-12 md:space-y-16">
				<?php foreach ( $categories as $category ) : ?>
					<?php
					$count = count( $category['products'] );
					$logo  = $logos[ $category['slug'] ] ?? null;
					?>
					<section id="<?php echo esc_attr( $category['id'] ); ?>" data-section data-name="<?php echo esc_attr( $category['name'] ); ?>"
						class="scroll-mt-[calc(var(--site-header-height,0px)+var(--site-toolbar-offset,0px)+8.5rem)] lg:scroll-mt-[calc(var(--site-header-height,0px)+var(--site-toolbar-offset,0px)+1.5rem)]"
						tabindex="-1" aria-labelledby="<?php echo esc_attr( $category['id'] . '-title' ); ?>">

						<div class="mb-5 flex items-center gap-4 border-b border-line pb-4 sm:mb-6 sm:gap-5">
							<?php if ( $logo ) : ?>
								<span class="grid size-14 shrink-0 place-items-center rounded-card border border-line bg-white sm:size-16" aria-hidden="true">
									<img class="size-10 object-contain mix-blend-multiply sm:size-12"
										src="<?php echo esc_url( get_theme_file_uri( 'assets/images/categories/' . $logo[0] ) ); ?>" alt=""
										width="<?php echo (int) $logo[1]; ?>" height="<?php echo (int) $logo[2]; ?>" loading="lazy" decoding="async">
								</span>
							<?php endif; ?>
							<div class="min-w-0">
								<h2 id="<?php echo esc_attr( $category['id'] . '-title' ); ?>" class="font-serif text-[clamp(1.9rem,3vw,3rem)] leading-tight font-medium tracking-[-0.035em]"><?php echo esc_html( $category['name'] ); ?></h2>
								<p class="mt-1 text-sm text-muted" data-count><?php echo esc_html( number_format_i18n( $count ) . ( 1 === $count ? ' product' : ' products' ) ); ?></p>
								<?php if ( $category['description'] ) : ?>
									<p class="mt-2 max-w-[56ch] text-sm leading-relaxed text-muted"><?php echo esc_html( $category['description'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>

						<ul id="<?php echo esc_attr( $category['id'] . '-grid' ); ?>" class="grid grid-cols-2 gap-x-3 gap-y-5 sm:grid-cols-3 sm:gap-x-5 sm:gap-y-7 xl:grid-cols-4">
							<?php foreach ( $category['products'] as $product ) : ?>
								<?php $product_title = get_the_title( $product ); ?>
								<li class="min-w-0" data-card data-name="<?php echo esc_attr( $product_title ); ?>">
									<a class="group/catalog-card flex h-full flex-col rounded-card focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand" href="<?php echo esc_url( get_permalink( $product ) ); ?>">
										<div class="grid aspect-square place-items-center overflow-hidden rounded-card border border-line bg-soft p-3 motion-safe:transition-colors group-hover/catalog-card:border-brand sm:p-4">
											<?php if ( has_post_thumbnail( $product ) ) : ?>
												<?php
												echo get_the_post_thumbnail(
													$product,
													'medium_large',
													array(
														'class'    => 'size-full min-h-0 object-contain mix-blend-multiply',
														'alt'      => '',
														'decoding' => 'async',
														'sizes'    => '(min-width: 1440px) 218px, (min-width: 1280px) 18vw, (min-width: 1024px) 23vw, (min-width: 640px) 31vw, 46vw',
													)
												);
												?>
											<?php else : ?>
												<span class="text-center text-xs text-muted">Image unavailable</span>
											<?php endif; ?>
										</div>
										<div class="flex flex-1 items-start justify-between gap-2 border-b border-line py-3 motion-safe:transition-colors group-hover/catalog-card:border-brand">
											<h3 class="text-sm leading-snug font-semibold wrap-anywhere underline-offset-4 group-hover/catalog-card:underline sm:text-base"><?php echo esc_html( $product_title ); ?></h3>
											<svg class="lucide lucide-arrow-up-right mt-0.5 size-4 shrink-0 text-muted group-hover/catalog-card:text-brand motion-safe:transition-transform motion-safe:group-hover/catalog-card:translate-x-0.5 motion-safe:group-hover/catalog-card:-translate-y-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
												<path d="M7 7h10v10"/><path d="M7 17 17 7"/>
											</svg>
										</div>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>

						<?php if ( $count > $initial_visible + 2 ) : ?>
							<!-- Ẩn mặc định; JS bật lên và thu gọn lưới. Không có JS thì vẫn thấy đủ sản phẩm. -->
							<div class="mt-6 text-center" data-more hidden>
								<button type="button" class="group inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border border-brand px-5 text-sm font-semibold text-brand hover:bg-brand hover:text-white" data-toggle aria-expanded="false" aria-controls="<?php echo esc_attr( $category['id'] . '-grid' ); ?>">
									<span data-toggle-label>Show all <?php echo esc_html( number_format_i18n( $count ) ); ?></span>
									<svg class="lucide lucide-chevron-down size-4 motion-safe:transition-transform group-aria-expanded:rotate-180" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
										<path d="m6 9 6 6 6-6"/>
									</svg>
								</button>
							</div>
						<?php endif; ?>
					</section>
				<?php endforeach; ?>

				<div class="rounded-card bg-soft px-6 py-14 text-center" data-empty hidden>
					<p class="font-serif text-2xl font-medium">No products match your search</p>
					<p class="mx-auto mt-2 max-w-[40ch] text-sm text-muted">Check the spelling or try a shorter product code.</p>
					<button type="button" class="mt-5 inline-flex min-h-11 cursor-pointer items-center rounded-full border border-brand px-5 text-sm font-semibold text-brand hover:bg-brand hover:text-white" data-clear>Clear search</button>
				</div>
			</div>
		</div>
	<?php else : ?>
		<p class="mx-auto max-w-[1440px] px-4 py-16 text-muted sm:px-6 lg:px-10">No products are available yet.</p>
	<?php endif; ?>

	<?php if ( $contact_url ) : ?>
		<section class="bg-deep py-[clamp(3.5rem,6vw,5.5rem)] text-white" aria-labelledby="catalog-cta-title">
			<div class="mx-auto flex max-w-[1440px] flex-wrap items-end justify-between gap-8 px-4 sm:px-6 lg:px-10">
				<div>
					<h2 id="catalog-cta-title" class="max-w-[20ch] font-serif text-section font-medium text-balance">Can’t find the grade you need?</h2>
					<p class="mt-4 max-w-[48ch] text-white/85">Tell us the product code, or what you are assembling, bonding or coating, and our team will help you find a match.</p>
				</div>
				<a class="inline-flex min-h-[46px] items-center gap-3 rounded-full bg-accent px-5 py-3 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $contact_url ); ?>">Contact our team
					<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M7 7h10v10" />
						<path d="M7 17 17 7" />
					</svg>
				</a>
			</div>
		</section>
	<?php endif; ?>
</main>

<script>
// Tìm kiếm, thu gọn nhóm dài và đánh dấu nhóm đang xem. Toàn bộ sản phẩm đã có sẵn trong HTML,
// nên không cần gọi server. Có thể chuyển sang file JS của theme khi hoàn thiện.
( () => {
	const root = document.querySelector( '[data-catalog]' );
	if ( ! root ) return;

	const limit = parseInt( root.dataset.limit, 10 ) || 12;
	const input = root.querySelector( '[data-search]' );
	const status = root.querySelector( '[data-status]' );
	const empty = root.querySelector( '[data-empty]' );
	const clear = root.querySelector( '[data-clear]' );
	const links = [ ...root.querySelectorAll( '[data-nav-link]' ) ];
	const mobile = window.matchMedia( '(max-width: 1023px)' );

	// Bỏ dấu, ký tự đặc biệt và khoảng trắng để "loctite 243" khớp "LOCTITE 243", "dowsil7091" khớp "DOWSIL™ 7091".
	const norm = ( s ) => s.toLowerCase().normalize( 'NFKD' ).replace( /[^a-z0-9]+/g, '' );

	const sections = [ ...root.querySelectorAll( '[data-section]' ) ].map( ( el ) => {
		const link = root.querySelector( '[data-nav-link][data-target="' + el.id + '"]' );
		return {
			el,
			id: el.id,
			key: norm( el.dataset.name ),
			cards: [ ...el.querySelectorAll( '[data-card]' ) ].map( ( card ) => ( { el: card, key: norm( card.dataset.name ) } ) ),
			count: el.querySelector( '[data-count]' ),
			more: el.querySelector( '[data-more]' ),
			toggle: el.querySelector( '[data-toggle]' ),
			label: el.querySelector( '[data-toggle-label]' ),
			navItem: link ? link.closest( 'li' ) : null,
			navCount: link ? link.querySelector( '[data-nav-count]' ) : null,
			expanded: false,
		};
	} );

	const plural = ( n, one, many ) => n + ' ' + ( 1 === n ? one : many );

	const render = () => {
		const q = norm( input ? input.value : '' );
		const searching = '' !== q;
		let total = 0;

		sections.forEach( ( s ) => {
			// Gõ tên nhóm (ví dụ "loctite") thì hiện cả nhóm.
			const nameMatch = searching && s.key.includes( q );
			const collapsible = s.cards.length > limit + 2;
			const collapsed = ! searching && collapsible && ! s.expanded;
			let matched = 0;
			let shown = 0;

			s.cards.forEach( ( c ) => {
				const match = ! searching || nameMatch || c.key.includes( q );
				if ( match ) matched++;
				const visible = match && ( ! collapsed || shown < limit );
				c.el.hidden = ! visible;
				if ( visible ) shown++;
			} );

			s.el.hidden = searching && 0 === matched;
			if ( s.navItem ) s.navItem.hidden = searching && 0 === matched;
			if ( s.count ) s.count.textContent = plural( matched, 'product', 'products' );
			if ( s.navCount ) s.navCount.textContent = matched;

			if ( s.more ) {
				s.more.hidden = searching || ! collapsible;
				s.toggle.setAttribute( 'aria-expanded', String( s.expanded ) );
				s.label.textContent = s.expanded ? 'Show fewer' : 'Show all ' + s.cards.length;
			}
			total += matched;
		} );

		if ( empty ) empty.hidden = ! searching || total > 0;
		if ( status ) status.textContent = searching ? plural( total, 'product found', 'products found' ) : '';
	};

	sections.forEach( ( s ) => {
		if ( ! s.toggle ) return;
		s.toggle.addEventListener( 'click', () => {
			s.expanded = ! s.expanded;
			render();
			if ( ! s.expanded ) s.el.scrollIntoView( { block: 'start' } ); // về đầu nhóm sau khi thu gọn
		} );
	} );

	if ( input ) {
		input.addEventListener( 'input', render );
		input.addEventListener( 'keydown', ( e ) => {
			if ( 'Escape' === e.key && input.value ) {
				input.value = '';
				render();
			}
		} );
	}

	if ( clear ) {
		clear.addEventListener( 'click', () => {
			input.value = '';
			render();
			input.focus();
		} );
	}

	// Đánh dấu nhóm đang xem ở sidebar / thanh chip.
	const setActive = ( id ) => {
		links.forEach( ( a ) => {
			if ( a.dataset.target === id ) {
				a.setAttribute( 'aria-current', 'true' );
				if ( mobile.matches ) {
					const list = a.closest( 'ul' );
					list.scrollLeft += a.getBoundingClientRect().left - list.getBoundingClientRect().left - ( list.clientWidth - a.offsetWidth ) / 2;
				}
			} else {
				a.removeAttribute( 'aria-current' );
			}
		} );
	};

	links.forEach( ( a ) => a.addEventListener( 'click', () => setActive( a.dataset.target ) ) );

	if ( 'IntersectionObserver' in window ) {
		const seen = new Set();
		const observer = new IntersectionObserver( ( entries ) => {
			entries.forEach( ( e ) => ( e.isIntersecting ? seen.add( e.target.id ) : seen.delete( e.target.id ) ) );
			const current = sections.find( ( s ) => ! s.el.hidden && seen.has( s.id ) );
			if ( current ) setActive( current.id );
		}, { rootMargin: '-20% 0px -65% 0px' } );
		sections.forEach( ( s ) => observer.observe( s.el ) );
	}

	if ( sections.length ) setActive( sections[ 0 ].id );
	render();
} )();
</script>
<?php get_footer(); ?>

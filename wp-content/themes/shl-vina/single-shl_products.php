<?php
/**
 * Single product template (custom post type: shl_products).
 *
 * WordPress tự chọn file này cho mọi sản phẩm nhờ tên file: single-{post_type}.php.
 * Tin tức (post thường) vẫn dùng single.php.
 *
 * $use_demo = true  -> hiển thị sản phẩm mẫu (mở sản phẩm nào cũng thấy bản mẫu).
 *                      Đổi $demo_variant để xem 2 kiểu nội dung: 'dowsil' (bảng thông số) / 'loctite' (đoạn văn + bullet).
 * $use_demo = false -> đọc dữ liệu thật. Cần ACF (Advanced Custom Fields) với các field:
 *   short_description      Text Area
 *   technical_documents    Repeater  -> label (Text), file (File, Return Format: File Array)
 *   specifications         Repeater  -> property (Text), value (Text)
 *   specifications_note    Text Area (tuỳ chọn)
 *   Phần "Overview" lấy từ trình soạn thảo mặc định của bài (the_content).
 *   Category lấy từ taxonomy 'category' có sẵn.
 */

get_header();
the_post();

$use_demo     = true;
$demo_variant = 'dowsil';

$contact_url = shl_vina_contact_url();
$catalog_url = shl_vina_catalog_url() ?: shl_vina_section_url( 'categories' );

$default_spec_note = 'These values are typical properties and are not intended for use in preparing specifications.';

$icon = static function ( string $paths, string $class = 'size-4' ): string {
	return '<svg class="' . esc_attr( $class ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
};

$icon_file     = '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>';
$icon_download = '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>';
$icon_chevron  = '<path d="m9 18 6-6-6-6"/>';
$icon_arrow_ur = '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>';
$icon_arrow_r  = '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>';

$theme_image = static function ( string $file ): string {
	return get_theme_file_uri( 'assets/images/products/' . $file );
};

/* ------------------------------------------------------------------
 * DỮ LIỆU
 * ----------------------------------------------------------------*/

if ( $use_demo ) {
	$variants = array(
		'dowsil'  => array(
			'title'      => 'DOWSIL™ 7091 Adhesive Sealant (GREY) (300mL/CRT)',
			'summary'    => 'High performance, neutral cure silicone adhesive/sealant.',
			'category'   => array( 'name' => 'Dow Silicone', 'slug' => 'dow-silicone' ),
			'image'      => 'dow-corning-7091-gray-310ml_431x431.jpg',
			'docs'       => array(
				array( 'label' => 'LDC7091 Grey MSDS', 'url' => '#', 'size' => '184 KB' ),
				array( 'label' => 'LDC7091_MSDS', 'url' => '#', 'size' => '176 KB' ),
				array( 'label' => 'LDC7091_Technical Data Sheet', 'url' => '#', 'size' => '312 KB' ),
				array( 'label' => '다우케미칼 인상공문(LDC7091)', 'url' => '#', 'size' => '96 KB' ),
			),
			'overview'   => '',
			'specs'      => array(
				array( 'Adhesion to', 'Glass, Aluminum, Plastic, Steel, Ceramic' ),
				array( 'Color', 'Black, White, Grey' ),
				array( 'Cure Type', 'Alkoxy Cure' ),
				array( 'Durometer – Shore A', '37 Shore A' ),
				array( 'Elongation', '680 %' ),
				array( 'Number of Parts', 'One' ),
				array( 'Processing', '1 part' ),
				array( 'Product Technology', 'RTV Adhesives and Sealants' ),
				array( 'Resistance to', 'High Temperature (up to 350°F/177°C)' ),
				array( 'Service Temperature High', '180 °C' ),
				array( 'Service Temperature Low', '-55 °C' ),
				array( 'Shelf Life', '360 Days' ),
				array( 'Specific Gravity @ 25C', '1.4' ),
				array( 'Tear Strength', '86 ppi' ),
				array( 'Temperature Stable', 'High, Low' ),
				array( 'Tensile Strength', '363 psi' ),
			),
			'spec_note'  => '',
		),
		'loctite' => array(
			'title'      => 'LOCTITE 263',
			'summary'    => 'Dual cure, acrylic dimethacrylate ester fluorescent threadlocker designed for the permanent locking and sealing of threaded fasteners.',
			'category'   => array( 'name' => 'Threadlockers', 'slug' => 'threadlockers' ),
			'image'      => 'LOCTITE-263-44068_1307415.jpg',
			'docs'       => array(
				array( 'label' => '263-EN', 'url' => '#', 'size' => '241 KB' ),
			),
			'overview'   => '<p>LOCTITE® 263 is a red, dual cure, acrylic dimethacrylate ester fluorescent threadlocker designed for the permanent locking and sealing of threaded fasteners. It cures between close fitting metal surfaces and prevents loosening and leakage from shock and vibration. It works on active metals (e.g. brass, copper) and passive substrates such as stainless steel and plated surfaces.</p>
<ul>
	<li>Designed for the permanent locking and sealing of threaded fasteners</li>
	<li>Prevents loosening and leakage from shock and vibration</li>
	<li>Particularly suited for heavy duty applications such as studs into motor housings where high strength is required</li>
	<li>Provides robust curing performance</li>
	<li>Offers high temperature performance and oil tolerance</li>
</ul>',
			'specs'      => array(),
			'spec_note'  => '',
		),
	);

	$data = $variants[ $demo_variant ] ?? reset( $variants );

	$product = array(
		'title'     => $data['title'],
		'summary'   => $data['summary'],
		'category'  => $data['category'],
		'image_url' => $theme_image( $data['image'] ),
		'thumb'     => '',
		'docs'      => $data['docs'],
		'overview'  => $data['overview'],
		'specs'     => $data['specs'],
		'spec_note' => $data['spec_note'],
	);

	$related_label = $data['category']['name'];
	$related       = array(
		array( 'title' => 'DOWSIL™ 3-1953 Conformal Coating', 'image_url' => $theme_image( 'unnamed.jpg' ), 'thumb' => '', 'url' => '#' ),
		array( 'title' => 'DOWSIL™ 3140 RTV Coating', 'image_url' => $theme_image( 'unnamed-1.jpg' ), 'thumb' => '', 'url' => '#' ),
		array( 'title' => 'LOCTITE 5452', 'image_url' => $theme_image( 'Loctite_5452_1265769_thread_sealant_50ml_tube.jpg' ), 'thumb' => '', 'url' => '#' ),
		array( 'title' => 'LOCTITE 404', 'image_url' => $theme_image( 'Loctite_404_135355_adhesive_9g_NA.jpg' ), 'thumb' => '', 'url' => '#' ),
	);
} else {
	// Đọc field ACF an toàn: trả về null nếu plugin chưa bật.
	$field = static function ( string $name ) {
		return function_exists( 'get_field' ) ? get_field( $name ) : null;
	};

	$terms = get_the_terms( get_the_ID(), 'category' );
	$terms = is_array( $terms ) ? wp_list_filter( $terms, array( 'term_id' => (int) get_option( 'default_category' ) ), 'NOT' ) : array();
	$term  = reset( $terms );

	$docs = array();
	$rows = $field( 'technical_documents' );
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$file = $row['file'] ?? null;
		if ( ! is_array( $file ) || empty( $file['url'] ) ) {
			continue;
		}
		$docs[] = array(
			'label' => ! empty( $row['label'] ) ? $row['label'] : ( $file['title'] ?? $file['filename'] ?? 'Document' ),
			'url'   => $file['url'],
			'size'  => ! empty( $file['filesize'] ) ? size_format( (int) $file['filesize'] ) : '',
		);
	}

	$specs = array();
	$rows  = $field( 'specifications' );
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		if ( ! empty( $row['property'] ) ) {
			$specs[] = array( $row['property'], $row['value'] ?? '' );
		}
	}

	$summary = $field( 'short_description' );
	if ( ! $summary && has_excerpt() ) {
		$summary = get_the_excerpt();
	}

	ob_start();
	the_content();
	$overview = trim( ob_get_clean() );

	$product = array(
		'title'     => get_the_title(),
		'summary'   => (string) $summary,
		'category'  => $term ? array( 'name' => $term->name, 'slug' => $term->slug ) : null,
		'image_url' => '',
		'thumb'     => get_the_post_thumbnail(
			null,
			'large',
			array(
				'class'         => 'size-full min-h-0 object-contain mix-blend-multiply',
				'alt'           => get_the_title(),
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		),
		'docs'      => $docs,
		'overview'  => $overview,
		'specs'     => $specs,
		'spec_note' => (string) $field( 'specifications_note' ),
	);

	// Sản phẩm liên quan: cùng category, ngẫu nhiên. Không có thì ẩn khối này.
	$related       = array();
	$related_label = $term ? $term->name : '';
	if ( $term ) {
		$related_posts = get_posts(
			array(
				'post_type'           => 'shl_products',
				'post_status'         => 'publish',
				'posts_per_page'      => 4,
				'post__not_in'        => array( get_the_ID() ),
				'orderby'             => 'rand',
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
				'tax_query'           => array(
					array(
						'taxonomy' => 'category',
						'field'    => 'term_id',
						'terms'    => array( $term->term_id ),
					),
				),
			)
		);

		// Không đặt tên biến là $post để tránh ghi đè $post toàn cục.
		foreach ( $related_posts as $related_post ) {
			$related[] = array(
				'title'     => get_the_title( $related_post ),
				'image_url' => '',
				'thumb'     => get_the_post_thumbnail( $related_post, 'medium_large', array( 'class' => 'size-full min-h-0 object-contain mix-blend-multiply', 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ),
				'url'       => get_permalink( $related_post ),
			);
		}
	}
}

$category_url = ( $product['category'] && $catalog_url ) ? $catalog_url . '#category-' . $product['category']['slug'] : '';
$spec_note    = $product['spec_note'] ?: $default_spec_note;
$request_url  = $contact_url ? add_query_arg( array( 'topic' => 'product', 'product' => $product['title'] ), $contact_url ) : '';

$prose_classes = 'text-lg leading-relaxed
	[&>*:first-child]:mt-0
	[&_p]:mt-5
	[&_h2]:mt-10 [&_h2]:font-serif [&_h2]:text-2xl [&_h2]:leading-tight [&_h2]:font-medium
	[&_h3]:mt-8 [&_h3]:text-xl [&_h3]:font-semibold
	[&_ul]:mt-5 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:mt-5 [&_ol]:list-decimal [&_ol]:pl-6 [&_li]:mt-2 [&_li]:pl-1
	[&_a]:text-brand [&_a]:underline [&_a]:underline-offset-4 [&_a:hover]:text-brand-hover
	[&_strong]:font-semibold
	[&_table]:mt-6 [&_table]:block [&_table]:w-full [&_table]:overflow-x-auto [&_table]:text-left [&_table]:text-base
	[&_th]:border-b [&_th]:border-line [&_th]:py-3 [&_th]:pr-6 [&_th]:font-semibold
	[&_td]:border-b [&_td]:border-line [&_td]:py-3 [&_td]:pr-6';
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">
	<article aria-labelledby="product-title">
		<div class="mx-auto max-w-[1440px] px-4 pt-6 pb-[clamp(2.5rem,5vw,4.5rem)] sm:px-6 lg:px-10">

			<nav aria-label="Breadcrumb">
				<ol class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-muted">
					<li class="inline-flex items-center">
						<?php if ( $catalog_url ) : ?>
							<a class="inline-flex min-h-11 items-center underline-offset-4 hover:text-brand hover:underline" href="<?php echo esc_url( $catalog_url ); ?>">Products</a>
						<?php else : ?>
							Products
						<?php endif; ?>
					</li>
					<?php if ( $product['category'] ) : ?>
						<li class="inline-flex items-center gap-2">
							<?php echo $icon( $icon_chevron, 'size-4 shrink-0' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php if ( $category_url ) : ?>
								<a class="inline-flex min-h-11 items-center underline-offset-4 hover:text-brand hover:underline" href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $product['category']['name'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $product['category']['name'] ); ?>
							<?php endif; ?>
						</li>
					<?php endif; ?>
					<li class="inline-flex min-w-0 items-center gap-2" aria-current="page">
						<?php echo $icon( $icon_chevron, 'size-4 shrink-0' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="max-w-[32ch] truncate text-ink"><?php echo esc_html( $product['title'] ); ?></span>
					</li>
				</ol>
			</nav>

			<!-- HERO: ảnh sản phẩm (dính khi cuộn trên desktop) | thông tin + tài liệu + liên hệ -->
			<div class="mt-4 grid items-start gap-10 lg:grid-cols-2 lg:gap-16">
				<div class="grid aspect-square place-items-center overflow-hidden rounded-card border border-line bg-soft p-8 sm:p-12 lg:sticky lg:top-[calc(var(--site-header-height,0px)+var(--site-toolbar-offset,0px)+1.5rem)]">
					<?php if ( ! empty( $product['thumb'] ) ) : ?>
						<?php echo $product['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php elseif ( ! empty( $product['image_url'] ) ) : ?>
						<img class="size-full min-h-0 object-contain mix-blend-multiply" src="<?php echo esc_url( $product['image_url'] ); ?>" alt="<?php echo esc_attr( $product['title'] ); ?>" fetchpriority="high">
					<?php else : ?>
						<span class="text-center text-sm text-muted">Image unavailable</span>
					<?php endif; ?>
				</div>

				<div class="min-w-0">
					<?php if ( $product['category'] ) : ?>
						<?php if ( $category_url ) : ?>
							<a class="inline-flex min-h-8 items-center rounded-full bg-footer px-3 text-sm font-semibold text-brand hover:bg-accent" href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $product['category']['name'] ); ?></a>
						<?php else : ?>
							<span class="inline-flex min-h-8 items-center rounded-full bg-footer px-3 text-sm font-semibold text-brand"><?php echo esc_html( $product['category']['name'] ); ?></span>
						<?php endif; ?>
					<?php endif; ?>

					<h1 id="product-title" class="mt-4 font-serif text-[clamp(2rem,3.6vw,3.25rem)] leading-[1.08] font-medium tracking-[-0.035em] text-pretty wrap-anywhere"><?php echo esc_html( $product['title'] ); ?></h1>

					<?php if ( $product['summary'] ) : ?>
						<p class="mt-4 max-w-[52ch] text-base leading-relaxed text-muted sm:text-lg"><?php echo esc_html( $product['summary'] ); ?></p>
					<?php endif; ?>

					<?php if ( $product['docs'] ) : ?>
						<section class="mt-8" aria-labelledby="documents-title">
							<h2 id="documents-title" class="text-sm font-semibold">Technical documents</h2>
							<ul class="mt-3 border-t border-line">
								<?php foreach ( $product['docs'] as $doc ) : ?>
									<?php
									$ext = strtoupper( pathinfo( (string) wp_parse_url( $doc['url'], PHP_URL_PATH ), PATHINFO_EXTENSION ) ) ?: 'PDF';
									?>
									<li class="border-b border-line">
										<a class="group flex min-h-14 items-center gap-4 py-3 hover:text-brand-hover focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand" href="<?php echo esc_url( $doc['url'] ); ?>" target="_blank" rel="noopener">
											<?php echo $icon( $icon_file, 'size-6 shrink-0 text-brand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span class="min-w-0 flex-1 font-medium wrap-anywhere group-hover:underline underline-offset-4"><?php echo esc_html( $doc['label'] ); ?><span class="sr-only"> (opens in a new tab)</span></span>
											<span class="flex shrink-0 items-center gap-3 text-sm text-muted">
												<span><?php echo esc_html( $ext ); ?></span>
												<?php if ( ! empty( $doc['size'] ) ) : ?>
													<span><?php echo esc_html( $doc['size'] ); ?></span>
												<?php endif; ?>
											</span>
											<?php echo $icon( $icon_download, 'size-4 shrink-0 text-muted group-hover:text-brand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>

					<?php if ( $request_url ) : ?>
						<div class="mt-8 flex flex-wrap items-center gap-x-7 gap-y-3">
							<a class="inline-flex min-h-[46px] items-center gap-3 rounded-full bg-brand px-5 py-3 text-sm font-semibold text-white hover:bg-brand-hover" href="<?php echo esc_url( $request_url ); ?>">
								Contact us about this product
								<?php echo $icon( $icon_arrow_ur ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<!-- <?php if ( $catalog_url ) : ?>
								<a class="inline-flex min-h-11 items-center text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $catalog_url ); ?>">Back to all products</a>
							<?php endif; ?> -->
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<!-- CHI TIẾT: mỗi phần chỉ hiện khi có dữ liệu (đoạn văn, bảng thông số, hoặc cả hai) -->
		<?php if ( $product['overview'] ) : ?>
			<section class="border-t border-line" aria-labelledby="overview-title">
				<div class="mx-auto grid max-w-[1440px] gap-6 px-4 py-[clamp(2.5rem,5vw,4rem)] sm:px-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:gap-12 lg:px-10">
					<h2 id="overview-title" class="font-serif text-[clamp(1.75rem,2.6vw,2.25rem)] leading-tight font-medium">Overview</h2>
					<div class="max-w-[72ch] <?php echo esc_attr( $prose_classes ); ?>">
						<?php echo $use_demo ? wp_kses_post( $product['overview'] ) : $product['overview']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $product['specs'] ) : ?>
			<section class="border-t border-line" aria-labelledby="specs-title">
				<div class="mx-auto grid max-w-[1440px] gap-6 px-4 py-[clamp(2.5rem,5vw,4rem)] sm:px-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:gap-12 lg:px-10">
					<h2 id="specs-title" class="font-serif text-[clamp(1.75rem,2.6vw,2.25rem)] leading-tight font-medium">Specifications</h2>
					<div>
						<p class="mb-6 max-w-[64ch] text-sm text-muted"><?php echo esc_html( $spec_note ); ?></p>
						<dl class="border-t border-line lg:columns-2 lg:gap-x-16">
							<?php foreach ( $product['specs'] as $spec ) : ?>
								<div class="flex break-inside-avoid items-baseline justify-between gap-6 border-b border-line py-3">
									<dt class="min-w-0 text-sm text-muted"><?php echo esc_html( $spec[0] ); ?></dt>
									<dd class="min-w-0 text-right font-medium wrap-anywhere"><?php echo esc_html( $spec[1] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $request_url ) : ?>
			<div class="border-t border-line">
				<div class="mx-auto max-w-[1440px] px-4 py-[clamp(2.5rem,5vw,4rem)] sm:px-6 lg:px-10">
					<aside class="flex flex-wrap items-center justify-between gap-6 rounded-card bg-panel p-6 sm:p-8" aria-labelledby="product-cta-title">
						<div>
							<h2 id="product-cta-title" class="font-serif text-2xl leading-tight font-medium text-pretty">Need samples or technical support?</h2>
							<p class="mt-2 max-w-[52ch] text-muted">Tell us about your application and our team will help you choose the right grade.</p>
						</div>
						<a class="inline-flex min-h-[46px] items-center gap-3 rounded-full bg-brand px-5 py-3 text-sm font-semibold text-white hover:bg-brand-hover" href="<?php echo esc_url( $request_url ); ?>">
							Contact our team
							<?php echo $icon( $icon_arrow_ur ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</aside>
				</div>
			</div>
		<?php endif; ?>
	</article>

	<?php if ( ! empty( $related ) ) : ?>
		<!-- SẢN PHẨM LIÊN QUAN: cùng kiểu thẻ với trang catalog -->
		<section class="border-t border-line bg-footer py-[clamp(3rem,6vw,5.5rem)]" aria-labelledby="related-title">
			<div class="mx-auto max-w-[1440px] px-4 sm:px-6 lg:px-10">
				<div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
					<h2 id="related-title" class="font-serif text-section font-medium text-pretty">Related products</h2>
					<?php if ( $category_url && $related_label ) : ?>
						<a class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $category_url ); ?>">
							View all <?php echo esc_html( $related_label ); ?>
							<?php echo $icon( $icon_arrow_r ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>

				<ul class="mt-8 grid grid-cols-2 gap-x-3 gap-y-6 sm:grid-cols-3 sm:gap-x-5 lg:grid-cols-4">
					<?php foreach ( $related as $item ) : ?>
						<li class="min-w-0">
							<a class="group/catalog-card flex h-full flex-col rounded-card focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand" href="<?php echo esc_url( $item['url'] ); ?>">
								<div class="grid aspect-square place-items-center overflow-hidden rounded-card border border-line bg-white p-3 motion-safe:transition-colors group-hover/catalog-card:border-brand sm:p-4">
									<?php if ( ! empty( $item['thumb'] ) ) : ?>
										<?php echo $item['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php elseif ( ! empty( $item['image_url'] ) ) : ?>
										<img class="size-full min-h-0 object-contain mix-blend-multiply" src="<?php echo esc_url( $item['image_url'] ); ?>" alt="" loading="lazy">
									<?php else : ?>
										<span class="text-center text-xs text-muted">Image unavailable</span>
									<?php endif; ?>
								</div>
								<div class="flex flex-1 items-start justify-between gap-2 border-b border-line py-3 motion-safe:transition-colors group-hover/catalog-card:border-brand">
									<h3 class="text-sm leading-snug font-semibold wrap-anywhere underline-offset-4 group-hover/catalog-card:underline sm:text-base"><?php echo esc_html( $item['title'] ); ?></h3>
									<?php echo $icon( $icon_arrow_ur, 'mt-0.5 size-4 shrink-0 text-muted group-hover/catalog-card:text-brand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
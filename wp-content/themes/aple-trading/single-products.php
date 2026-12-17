<?php
/**
 * Single product template (custom post type: shl_products).
 *
 *
 * $use_demo = true  -> hiển thị sản phẩm mẫu (mở sản phẩm nào cũng thấy bản mẫu).
 *                      Đổi $demo_variant để xem các dạng dữ liệu:
 *                      'dowsil' (danh sách thuộc tính), 'loctite' (đoạn văn + bullet),
 *                      'solder' (bảng ma trận), 'adhesive' (nhiều bảng + văn bản).
 * $use_demo = false -> đọc dữ liệu thật. Cần ACF Pro (Flexible Content, Repeater) với các field:
 *
 *   short_description     Text Area
 *   product_gallery       Gallery (Return Format: Image Array) -> ảnh bổ sung; ảnh đại diện luôn đứng đầu
 *   technical_documents   Repeater -> label (Text), file (File, Return Format: File Array)
 *   spec_sections         Flexible Content, gồm 3 layout:
 *     key_value  (Property list): title (Text), note (Text Area), rows (Repeater: property, value)
 *     table      (Data table)   : title (Text), note (Text Area), data (Text Area, dán từ Excel),
 *                                 header_row (True/False), first_column_header (True/False)
 *     text       (Text / images): title (Text), content (WYSIWYG)
 *
 *   Field cũ `specifications` (Repeater property/value) + `specifications_note` vẫn được đọc
 *   nếu `spec_sections` đang trống, nên sản phẩm đã nhập theo cấu hình cũ không bị mất.
 *   Phần "Overview" lấy từ trình soạn thảo mặc định của bài (the_content).
 *   Category lấy từ taxonomy 'category' có sẵn.
 *
 * Cú pháp trong ô "data" của layout table:
 *   - Mỗi dòng là một hàng, các ô cách nhau bằng phím Tab (dán trực tiếp từ Excel / Google Sheets).
 *   - Muốn xuống dòng trong một ô, viết " // " giữa hai phần.
 */

get_header();
the_post();
$use_demo     = false;
$demo_variant = 'solder';

$contact_url = aple_trading_contact_url();
$catalog_url = aple_trading_catalog_url() ?: aple_trading_section_url( 'categories' );

$icon = static function ( string $paths, string $class = 'size-4' ): string {
	return '<svg class="' . esc_attr( $class ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
};

$icon_file     = '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>';
$icon_download = '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>';
$icon_chevron  = '<path d="m9 18 6-6-6-6"/>';
$icon_chevron_l = '<path d="m15 18-6-6 6-6"/>';
$icon_arrow_ur = '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>';
$icon_arrow_r  = '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>';

$theme_image = static function ( string $file ): string {
	return get_theme_file_uri( 'assets/images/products/' . $file );
};

// Dựng thẻ <img> đã escape cho dữ liệu mẫu (dữ liệu thật dùng wp_get_attachment_image).
$gallery_img_class = 'size-full object-contain mix-blend-multiply';
$make_img          = static function ( string $url, string $alt, array $extra = array() ) use ( $gallery_img_class ): string {
	$attrs = '';
	foreach ( $extra as $name => $value ) {
		$attrs .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	return '<img class="' . esc_attr( $gallery_img_class ) . '" src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . $attrs . '>';
};

// Dán từ Excel: mỗi dòng một hàng, các ô cách nhau bằng Tab. Bỏ qua dòng trống.
$parse_table = static function ( string $raw ): array {
	$rows = array();
	foreach ( preg_split( '/\R/u', trim( $raw ) ) as $line ) {
		if ( '' === trim( $line ) ) {
			continue;
		}
		$rows[] = array_map( 'trim', explode( "\t", $line ) );
	}
	return $rows;
};

// Escape nội dung ô, đổi " // " thành xuống dòng.
$cell = static function ( string $value ): string {
	return nl2br( esc_html( str_replace( ' // ', "\n", $value ) ) );
};

/* ------------------------------------------------------------------
 * DỮ LIỆU
 *
 * Mỗi "section" thông số có dạng:
 *   list : type, title, note, rows = array( array( property, value ), ... )
 *   table: type, title, note, raw (chuỗi Tab), header_row (bool), first_col (bool)
 *   text : type, title, note, html
 * ----------------------------------------------------------------*/

if ( $use_demo ) {
	$variants = array(
		'dowsil'   => array(
			'title'    => 'DOWSIL™ 7091 Adhesive Sealant (GREY) (300mL/CRT)',
			'summary'  => 'High performance, neutral cure silicone adhesive/sealant.',
			'category' => array( 'name' => 'Dow Silicone', 'slug' => 'dow-silicone' ),
			'images'   => array( 'dow-corning-7091-gray-310ml_431x431.jpg', 'unnamed.jpg', 'unnamed-1.jpg', 'packshot-grp-bergquist-gap-filler-tgf-3500lvo-112239-11-2019.jpg' ),
			'docs'     => array(
				array( 'label' => 'LDC7091 Grey MSDS', 'url' => '#', 'size' => '184 KB' ),
				array( 'label' => 'LDC7091_MSDS', 'url' => '#', 'size' => '176 KB' ),
				array( 'label' => 'LDC7091_Technical Data Sheet', 'url' => '#', 'size' => '312 KB' ),
				array( 'label' => '다우케미칼 인상공문(LDC7091)', 'url' => '#', 'size' => '96 KB' ),
			),
			'overview' => '',
			'sections' => array(
				array(
					'type'  => 'list',
					'title' => '',
					'note'  => 'These values are typical properties and are not intended for use in preparing specifications.',
					'rows'  => array(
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
				),
			),
		),
		'loctite'  => array(
			'title'    => 'LOCTITE 263',
			'summary'  => 'Dual cure, acrylic dimethacrylate ester fluorescent threadlocker designed for the permanent locking and sealing of threaded fasteners.',
			'category' => array( 'name' => 'Threadlockers', 'slug' => 'threadlockers' ),
			'images'   => array( 'LOCTITE-263-44068_1307415.jpg', 'Loctite_404_135355_adhesive_9g_NA.jpg', 'Loctite_5452_1265769_thread_sealant_50ml_tube.jpg' ),
			'docs'     => array(
				array( 'label' => '263-EN', 'url' => '#', 'size' => '241 KB' ),
			),
			'overview' => '<p>LOCTITE® 263 is a red, dual cure, acrylic dimethacrylate ester fluorescent threadlocker designed for the permanent locking and sealing of threaded fasteners. It cures between close fitting metal surfaces and prevents loosening and leakage from shock and vibration. It works on active metals (e.g. brass, copper) and passive substrates such as stainless steel and plated surfaces.</p>
<ul>
	<li>Designed for the permanent locking and sealing of threaded fasteners</li>
	<li>Prevents loosening and leakage from shock and vibration</li>
	<li>Particularly suited for heavy duty applications such as studs into motor housings where high strength is required</li>
	<li>Provides robust curing performance</li>
	<li>Offers high temperature performance and oil tolerance</li>
</ul>',
			'sections' => array(),
		),	
		'solder'   => array(
			'title'    => 'Cored Solder Wire',
			'summary'  => 'Cored Solder Wire is specially designed with low residue, chlorine content less than 0.1%, flux content 2.0%+0.5 for Hand/Automatic soldering applications assembly.',
			'category' => array( 'name' => 'Solder', 'slug' => 'solder' ),
			'images'   => array( 'p_170511_06730.jpg' ),
			'docs'     => array(),
			'overview' => '<p>Soldering Wire is available in many alloy composition, Sn60 and Sn63 are the most regular used by users and available type as follows: Lead free; No clean; Water soluble, High/moderate/low active rosin core; Solid (No Rosin) and Stainless steel.</p>',
			'sections' => array(
				array(
					'type'       => 'table',
					'title'      => '',
					'note'       => '',
					'raw'        => "Alloy / FLUX\t70A\t70B\nSn/Pb\tv\tv\nFlux Content (%)\t2±1\t2±1\nHalogens Content (%)\t0.1~0.5\t0.5~1.0\nCharacteristic\tFor Pb process\tFor Pb process",
					'header_row' => true,
					'first_col'  => true,
				),
			),
		),
		'adhesive' => array(
			'title'    => 'Adhesive',
			'summary'  => 'SM-150G and SM-155P are single component epoxy adhesive, specifically designed for the bonding of surface mount devices to PCB in the lead-free process. SM-150G is suitable for glue dot process and SM-155P is suitable for the printing machine process.',
			'category' => array( 'name' => 'SMT Assembly', 'slug' => 'smt-assembly' ),
			'images'   => array(),
			'docs'     => array(),
			'overview' => '',
			'sections' => array(
				array(
					'type'       => 'table',
					'title'      => 'Physical Characteristics and Application',
					'note'       => '',
					'raw'        => "NO.\tItems\tSpecification\n1\tChemical Type\tEpoxy\n2\tComponents\tOne component\n3\tCure Type\tHeat cure\n4\tApplication\tSurface mount adhesive\n5\tSuitable Process\tSM-150G : Glue dot process // SM-155P : Printing machine process\n6\tViscosity (Brookfield / 5.0rpm / 25°C)\tSM-150G: 55,000 ± 10000 cps // SM-155P: 35,000 ± 7000 cps\n7\tThixotropy index\tSM-150G: 6.5 ± 1.0 // SM-155P: 5.0 ± 0.7",
					'header_row' => true,
					'first_col'  => false,
				),
				array(
					'type'       => 'table',
					'title'      => 'Typical Curing Performance',
					'note'       => 'Curing rates depend on the mass of material to be heated and intimate contact with the heat sources. Other curing conditions may also yield satisfied results. Recommended conditions for curing are as follows.',
					'raw'        => "Curing Temperature\t150°C\t125°C\t100°C\nCuring Time\t1.5~2.0 min\t2.0~3.0 min\t9.0~10 min",
					'header_row' => false,
					'first_col'  => true,
				),
				array(
					'type'       => 'table',
					'title'      => 'Performance of Push-off Strength',
					'note'       => '',
					'raw'        => "Push-off Strength\t\tShear Strength (N/mm2)\tShear forces (Kgf)\nChip Size\t(Chip:1206R)\t≥15.0\t≥7.0\n\t(Chip:0805R)\t≥10.0\t≥2.5\n\t(Chip:0603R)\t≥10.0\t≥1.5",
					'header_row' => true,
					'first_col'  => false,
				),
				array(
					'type'  => 'text',
					'title' => 'Packaging',
					'note'  => '',
					'html'  => '<p>SM-150G is syringe based packaging, and the capacities are 10mL, 30mL, and 300ml. SM-155P can be provided with syringe and jar packaging. The capacity is 250mL.</p>',
				),
			),
		),
	);

	$data = $variants[ $demo_variant ] ?? reset( $variants );

	// Ảnh mẫu từ thư mục theme: ảnh đầu là ảnh đại diện, các ảnh sau mô phỏng gallery.
	$images = array();
	foreach ( $data['images'] as $n => $file ) {
		$url      = $theme_image( $file );
		$images[] = array(
			'html'  => $make_img( $url, 0 === $n ? $data['title'] : $data['title'] . ' (' . ( $n + 1 ) . ')', array( 'loading' => 0 === $n ? 'eager' : 'lazy' ) ),
			'thumb' => $make_img( $url, '', array( 'loading' => 'lazy' ) ),
		);
	}

	$product = array(
		'title'     => $data['title'],
		'summary'   => $data['summary'],
		'category'  => $data['category'],
		'images'    => $images,
		'docs'      => $data['docs'],
		'overview'  => $data['overview'],
		'sections'  => $data['sections'],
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

	// Các khối thông số: đọc từ Flexible Content, mỗi layout map sang một "section".
	$sections = array();
	$blocks   = $field( 'spec_sections' );
	foreach ( is_array( $blocks ) ? $blocks : array() as $block ) {
		$layout = $block['acf_fc_layout'] ?? '';
		$base   = array(
			'title' => (string) ( $block['title'] ?? '' ),
			'note'  => (string) ( $block['note'] ?? '' ),
		);

		if ( 'property_list' === $layout ) {
			$list = array();
			foreach ( is_array( $block['rows'] ?? null ) ? $block['rows'] : array() as $row ) {
				if ( ! empty( $row['property'] ) ) {
					$list[] = array( $row['property'], $row['value'] ?? '' );
				}
			}
			if ( $list ) {
				$sections[] = $base + array( 'type' => 'list', 'rows' => $list );
			}
		} elseif ( 'data_table' === $layout && ! empty( $block['data'] ) ) {
			$sections[] = $base + array(
				'type'       => 'table',
				'raw'        => (string) $block['data'],
				'header_row' => ! empty( $block['header_row'] ),
				'first_col'  => ! empty( $block['first_column_header'] ),
			);
		} elseif ( 'text_images' === $layout && ! empty( $block['content'] ) ) {
			$sections[] = $base + array( 'type' => 'text', 'html' => (string) $block['content'] );
		}
	}

	// Tương thích cấu hình cũ: field `specifications` (+ `specifications_note`).
	if ( ! $sections ) {
		$legacy = array();
		$rows   = $field( 'specifications' );
		foreach ( is_array( $rows ) ? $rows : array() as $row ) {
			if ( ! empty( $row['property'] ) ) {
				$legacy[] = array( $row['property'], $row['value'] ?? '' );
			}
		}
		if ( $legacy ) {
			$sections[] = array(
				'type'  => 'list',
				'title' => '',
				'note'  => (string) $field( 'specifications_note' ),
				'rows'  => $legacy,
			);
		}
	}

	$summary = $field( 'short_description' );
	if ( ! $summary && has_excerpt() ) {
		$summary = get_the_excerpt();
	}

	ob_start();
	the_content();
	$overview = trim( ob_get_clean() );

	// Ảnh sản phẩm: ảnh đại diện đứng đầu, tiếp theo là ảnh trong gallery ACF (trùng ID thì bỏ qua).
	$title     = get_the_title();
	$image_ids = array();
	if ( has_post_thumbnail() ) {
		$image_ids[] = (int) get_post_thumbnail_id();
	}
	$gallery = $field( 'product_gallery' );
	foreach ( is_array( $gallery ) ? $gallery : array() as $item ) {
		$image_id = is_array( $item ) ? (int) ( $item['ID'] ?? $item['id'] ?? 0 ) : (int) $item;
		if ( $image_id && ! in_array( $image_id, $image_ids, true ) ) {
			$image_ids[] = $image_id;
		}
	}

	$images = array();
	foreach ( $image_ids as $n => $image_id ) {
		$alt   = trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) );
		$attrs = array(
			'class'   => $gallery_img_class,
			'alt'     => $alt ?: ( 0 === $n ? $title : $title . ' (' . ( $n + 1 ) . ')' ),
			'sizes'   => '(min-width: 1440px) 640px, (min-width: 1024px) 45vw, 92vw',
			'loading' => 0 === $n ? 'eager' : 'lazy',
		);
		if ( 0 === $n ) {
			$attrs['fetchpriority'] = 'high';
		}
		$html = wp_get_attachment_image( $image_id, 'large', false, $attrs );
		if ( '' === $html ) {
			continue;
		}
		$images[] = array(
			'html'  => $html,
			'thumb' => wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'class' => $gallery_img_class, 'alt' => '', 'loading' => 'lazy' ) ),
		);
	}

	$product = array(
		'title'     => get_the_title(),
		'summary'   => (string) $summary,
		'category'  => $term ? array( 'name' => $term->name, 'slug' => $term->slug ) : null,
		'images'    => $images,
		'docs'      => $docs,
		'overview'  => $overview,
		'sections'  => $sections,
	);

	// Sản phẩm liên quan: cùng category, ngẫu nhiên. Không có thì ẩn khối này.
	$related       = array();
	$related_label = $term ? $term->name : '';
	if ( $term ) {
		$related_posts = get_posts(
			array(
				'post_type'           => 'products',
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
$request_url  = $contact_url ? add_query_arg( array( 'topic' => 'product', 'product' => rawurlencode( wp_specialchars_decode( $product['title'], ENT_QUOTES ) ) ), $contact_url ) : '';

$prose_classes = 'text-lg leading-relaxed
	[&>*:first-child]:mt-0
	[&_p]:mt-5
	[&_h2]:mt-10 [&_h2]:font-serif [&_h2]:text-2xl [&_h2]:leading-tight [&_h2]:font-medium
	[&_h3]:mt-8 [&_h3]:text-xl [&_h3]:font-semibold
	[&_ul]:mt-5 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:mt-5 [&_ol]:list-decimal [&_ol]:pl-6 [&_li]:mt-2 [&_li]:pl-1
	[&_a]:text-brand [&_a]:underline [&_a]:underline-offset-4 [&_a:hover]:text-brand-hover
	[&_strong]:font-semibold
	[&_figure]:mt-8 [&_figure]:mb-0 [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded-card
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
				<!-- Thư viện ảnh: ảnh lớn + nút trước/sau + thumbnail + vuốt trên cảm ứng. Không có JS thì vẫn thấy ảnh đầu tiên. -->
				<?php $image_total = count( $product['images'] ); ?>
				<div class="lg:sticky lg:top-[calc(var(--site-header-height,0px)+var(--site-toolbar-offset,0px)+1.5rem)]" data-gallery role="group" aria-roledescription="carousel" aria-label="Product images">
					<div class="relative aspect-square touch-pan-y overflow-hidden rounded-card border border-line bg-soft" data-viewer>
						<?php if ( $image_total ) : ?>
							<?php foreach ( $product['images'] as $i => $image ) : ?>
								<div class="pointer-events-none absolute inset-0 p-8 opacity-0 data-[active=true]:pointer-events-auto data-[active=true]:opacity-100 motion-safe:transition-opacity motion-safe:duration-200 sm:p-12"
									data-slide data-active="<?php echo 0 === $i ? 'true' : 'false'; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' of ' . $image_total ); ?>"<?php echo 0 === $i ? '' : ' aria-hidden="true"'; ?>>
									<?php echo $image['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							<?php endforeach; ?>

							<?php if ( $image_total > 1 ) : ?>
								<!-- Điều khiển: ẩn mặc định, JS bật lên -->
								<div hidden data-controls>
									<button type="button" class="absolute top-1/2 left-3 grid size-11 -translate-y-1/2 cursor-pointer place-items-center rounded-full border border-line bg-white/90 text-ink hover:border-brand hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand" data-prev aria-label="Previous image">
										<?php echo $icon( $icon_chevron_l, 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</button>
									<button type="button" class="absolute top-1/2 right-3 grid size-11 -translate-y-1/2 cursor-pointer place-items-center rounded-full border border-line bg-white/90 text-ink hover:border-brand hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand" data-next aria-label="Next image">
										<?php echo $icon( $icon_chevron, 'size-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</button>
									<p class="absolute bottom-3 left-1/2 -translate-x-1/2 rounded-full bg-white/90 px-3 py-1 text-xs font-medium tabular-nums" data-counter aria-hidden="true">1 / <?php echo (int) $image_total; ?></p>
								</div>
							<?php endif; ?>
						<?php else : ?>
							<div class="grid size-full place-items-center">
								<span class="text-center text-sm text-muted">Image unavailable</span>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( $image_total > 1 ) : ?>
						<div hidden data-thumbs>
							<ul class="mt-3 flex gap-3 overflow-x-auto p-1 [scrollbar-width:thin]">
								<?php foreach ( $product['images'] as $i => $image ) : ?>
									<li class="shrink-0">
										<button type="button" class="block size-16 cursor-pointer overflow-hidden rounded-card border border-line bg-soft p-1.5 hover:border-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand aria-[current=true]:border-brand aria-[current=true]:ring-1 aria-[current=true]:ring-brand sm:size-20"
											data-thumb="<?php echo (int) $i; ?>" aria-label="<?php echo esc_attr( 'Show image ' . ( $i + 1 ) . ' of ' . $image_total ); ?>" aria-current="<?php echo 0 === $i ? 'true' : 'false'; ?>">
											<?php echo $image['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</button>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
						<p class="sr-only" role="status" data-status></p>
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
						<p class="mt-4 text-base leading-relaxed text-muted sm:text-lg"><?php echo nl2br( esc_html( $product['summary'] ) ); ?></p>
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

		<!-- CHI TIẾT: mỗi phần chỉ hiện khi có dữ liệu -->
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

		<?php if ( $product['sections'] ) : ?>
			<section class="border-t border-line" aria-labelledby="specs-title">
				<div class="mx-auto grid max-w-[1440px] gap-6 px-4 py-[clamp(2.5rem,5vw,4rem)] sm:px-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:gap-12 lg:px-10">
					<h2 id="specs-title" class="font-serif text-[clamp(1.75rem,2.6vw,2.25rem)] leading-tight font-medium">Specifications</h2>

					<div class="min-w-0 space-y-12">
						<?php foreach ( $product['sections'] as $index => $section ) : ?>
							<?php
							$title_id = 'spec-' . $index . '-title';
							$has_head = '' !== $section['title'] || '' !== $section['note'];
							?>
							<div>
								<?php if ( '' !== $section['title'] ) : ?>
									<h3 id="<?php echo esc_attr( $title_id ); ?>" class="font-serif text-2xl leading-tight font-medium text-pretty"><?php echo esc_html( $section['title'] ); ?></h3>
								<?php endif; ?>
								<?php if ( '' !== $section['note'] ) : ?>
									<p class="text-sm text-muted <?php echo '' !== $section['title'] ? 'mt-2' : ''; ?>"><?php echo esc_html( $section['note'] ); ?></p>
								<?php endif; ?>

								<div class="<?php echo $has_head ? 'mt-5' : ''; ?>">
									<?php if ( 'list' === $section['type'] ) : ?>
										<!-- Danh sách thuộc tính: 2 cột trên desktop, đọc từ trên xuống từng cột -->
										<dl class="border-t border-line lg:columns-2 lg:gap-x-16">
											<?php foreach ( $section['rows'] as $row ) : ?>
												<div class="flex break-inside-avoid items-baseline justify-between gap-6 border-b border-line py-3">
													<dt class="min-w-0 text-sm text-muted"><?php echo esc_html( $row[0] ); ?></dt>
													<dd class="min-w-0 text-right font-medium wrap-anywhere"><?php echo esc_html( $row[1] ); ?></dd>
												</div>
											<?php endforeach; ?>
										</dl>

									<?php elseif ( 'table' === $section['type'] ) : ?>
										<?php
										$table_rows = $parse_table( $section['raw'] );
										$columns    = $table_rows ? max( array_map( 'count', $table_rows ) ) : 0;
										$head_row   = ( $section['header_row'] && $table_rows ) ? array_shift( $table_rows ) : null;
										?>
										<?php if ( $columns ) : ?>
											<div class="overflow-x-auto rounded-card border border-line">
												<table class="w-full min-w-[28rem] border-collapse text-left text-sm sm:text-base"<?php echo '' !== $section['title'] ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : ''; ?>>
													<?php if ( $head_row ) : ?>
														<thead class="bg-soft">
															<tr>
																<?php foreach ( array_pad( $head_row, $columns, '' ) as $value ) : ?>
																	<th scope="col" class="px-4 py-3 align-bottom font-semibold"><?php echo $cell( $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
																<?php endforeach; ?>
															</tr>
														</thead>
													<?php endif; ?>
													<tbody>
														<?php foreach ( $table_rows as $row_index => $table_row ) : ?>
															<tr class="<?php echo ( $head_row || $row_index > 0 ) ? 'border-t border-line' : ''; ?>">
																<?php foreach ( array_pad( $table_row, $columns, '' ) as $col_index => $value ) : ?>
																	<?php if ( 0 === $col_index && $section['first_col'] ) : ?>
																		<th scope="row" class="bg-soft px-4 py-3 align-top font-semibold"><?php echo $cell( $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
																	<?php else : ?>
																		<td class="px-4 py-3 align-top"><?php echo $cell( $value ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
																	<?php endif; ?>
																<?php endforeach; ?>
															</tr>
														<?php endforeach; ?>
													</tbody>
												</table>
											</div>
										<?php endif; ?>

									<?php else : ?>
										<div class="max-w-[72ch] <?php echo esc_attr( $prose_classes ); ?>">
											<?php echo wp_kses_post( $section['html'] ); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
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
<?php if ( ! empty( $product['images'] ) && count( $product['images'] ) > 1 ) : ?>
<script>
// Thư viện ảnh sản phẩm: bấm thumbnail, nút trước/sau, phím mũi tên hoặc vuốt để đổi ảnh.
( () => {
	const gallery = document.querySelector( '[data-gallery]' );
	if ( ! gallery ) return;

	const viewer = gallery.querySelector( '[data-viewer]' );
	const slides = [ ...gallery.querySelectorAll( '[data-slide]' ) ];
	const thumbs = [ ...gallery.querySelectorAll( '[data-thumb]' ) ];
	const controls = gallery.querySelector( '[data-controls]' );
	const thumbBar = gallery.querySelector( '[data-thumbs]' );
	const counter = gallery.querySelector( '[data-counter]' );
	const status = gallery.querySelector( '[data-status]' );
	if ( slides.length < 2 ) return;

	let current = 0;

	const show = ( index, focusThumb = false ) => {
		current = ( index + slides.length ) % slides.length;

		slides.forEach( ( slide, i ) => {
			const on = i === current;
			slide.dataset.active = String( on );
			if ( on ) {
				slide.removeAttribute( 'aria-hidden' );
			} else {
				slide.setAttribute( 'aria-hidden', 'true' );
			}
		} );
		thumbs.forEach( ( thumb, i ) => thumb.setAttribute( 'aria-current', String( i === current ) ) );
		if ( counter ) counter.textContent = ( current + 1 ) + ' / ' + slides.length;
		if ( status ) status.textContent = 'Image ' + ( current + 1 ) + ' of ' + slides.length;

		// Đưa thumbnail đang chọn vào giữa thanh. Chỉ cuộn ngang trong thanh, không cuộn trang.
		const active = thumbs[ current ];
		if ( active ) {
			const bar = active.closest( 'ul' );
			bar.scrollLeft += active.getBoundingClientRect().left - bar.getBoundingClientRect().left - ( bar.clientWidth - active.offsetWidth ) / 2;
			if ( focusThumb ) active.focus();
		}
	};

	thumbs.forEach( ( thumb, i ) => thumb.addEventListener( 'click', () => show( i ) ) );

	const prev = gallery.querySelector( '[data-prev]' );
	const next = gallery.querySelector( '[data-next]' );
	if ( prev ) prev.addEventListener( 'click', () => show( current - 1 ) );
	if ( next ) next.addEventListener( 'click', () => show( current + 1 ) );

	gallery.addEventListener( 'keydown', ( e ) => {
		const onThumb = e.target.closest( '[data-thumb]' );
		if ( 'ArrowLeft' === e.key ) {
			e.preventDefault();
			show( current - 1, !! onThumb );
		} else if ( 'ArrowRight' === e.key ) {
			e.preventDefault();
			show( current + 1, !! onThumb );
		}
	} );

	// Vuốt ngang trên ảnh lớn (cảm ứng hoặc kéo chuột).
	let startX = null;
	viewer.addEventListener( 'pointerdown', ( e ) => {
		startX = e.clientX;
	} );
	viewer.addEventListener( 'pointerup', ( e ) => {
		if ( null === startX ) return;
		const dx = e.clientX - startX;
		startX = null;
		if ( Math.abs( dx ) > 40 ) show( current + ( dx < 0 ? 1 : -1 ) );
	} );
	viewer.addEventListener( 'pointercancel', () => {
		startX = null;
	} );

	// Chỉ bật điều khiển khi JS chạy được.
	if ( controls ) controls.hidden = false;
	if ( thumbBar ) thumbBar.hidden = false;
	show( 0 );
} )();
</script>
<?php endif; ?>
<?php get_footer(); ?>

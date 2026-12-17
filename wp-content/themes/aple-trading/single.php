<?php
/**
 * Single post template (trang chi tiết bài viết).
 *
 * $use_demo = true  -> hiển thị bài mẫu cố định (để khách xem trước layout, mở bất kỳ bài nào cũng thấy bài mẫu).
 * $use_demo = false -> lấy dữ liệu thật của bài đang xem + bài tương tự từ WordPress.
 *
 * Bài tương tự (chế độ thật): ưu tiên bài cùng tag, nếu chưa đủ 3 thì bù bằng bài mới nhất.
 * Nếu không có bài nào khác thì khối "Related articles" tự ẩn.
 * Nội dung mẫu bên dưới chỉ là placeholder, không đưa lên site thật.
 */

get_header();
the_post();

$use_demo      = false;
$news_page_url = aple_trading_template_url( 'template-news-events.php' );
$contact_url   = aple_trading_contact_url();

$photo = static function ( string $id, int $w ): string {
	return 'https://images.unsplash.com/photo-' . $id . '?auto=format&fit=crop&q=80&w=' . $w;
};

$srcset = static function ( string $id, array $widths ) use ( $photo ): string {
	$parts = array();
	foreach ( $widths as $w ) {
		$parts[] = esc_url( $photo( $id, $w ) ) . ' ' . $w . 'w';
	}
	return implode( ', ', $parts );
};

$fmt = static function ( string $date, string $format ): string {
	return wp_date( $format, strtotime( $date . ' 12:00:00' ) );
};

$icon = static function ( string $paths, string $class = 'size-4' ): string {
	return '<svg class="' . esc_attr( $class ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
};

$icon_arrow_left  = '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>';
$icon_arrow_right = '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>';
$icon_arrow_ur    = '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>';

$hero_image_class = 'aspect-[16/9] w-full rounded-card bg-line object-cover sm:aspect-[2.15/1]';

/* ------------------------------------------------------------------
 * DỮ LIỆU
 * ----------------------------------------------------------------*/

if ( $use_demo ) {
	$article = array(
		'title' => 'New silicone grades open for trial on Thai production lines',
		'lede'  => 'Sample quantities are now available for several silicone grades. See which joints and surfaces they suit, and what to prepare before you request a trial.',
		'date'  => '2026-12-12',
		'image' => '1581091226649-bf2f2b7c4a24',
		'thumb' => '',
		'body'  => '
<p>Choosing a silicone for a new joint usually starts with the part rather than the product. Which surfaces meet, how the part is assembled and what it has to withstand all narrow the list of grades worth testing.</p>

<h2>Start with the joint</h2>
<p>Before you request samples, write down the two surfaces being joined and what they are made of. Plastics, metals and coated boards can behave very differently with the same material, so this detail matters more than any single property on a datasheet.</p>
<figure>
	<img src="' . esc_url( $photo( '1532187863486-abf9dbad1b69', 1200 ) ) . '" alt="Laboratory glassware used to prepare sample material" width="1200" height="800" loading="lazy">
	<figcaption>Preparing sample material for a trial.</figcaption>
</figure>

<h2>What to prepare for a trial request</h2>
<p>A short, complete description saves a round of questions. Our team can check which samples are available as soon as we know:</p>
<ul>
	<li>The surfaces being joined and the materials they are made of</li>
	<li>How the part is assembled and cured</li>
	<li>Your preferred grade, if you already have one in mind</li>
	<li>The trial quantity you need</li>
</ul>

<h2>Compare against what you use today</h2>
<p>If you already use an adhesive or sealant on the line, tell us which one and which properties you need to keep. We review the available grades with you so that application fit is weighed alongside price.</p>

<h2>Next steps</h2>
<p>Send your details through the contact page. A part drawing, a product code or a short description of the station gives our team a place to start.</p>',
	);

	$related = array(
		array(
			'title'   => 'UV LED curing: what changes when you replace a mercury lamp',
			'excerpt' => 'Cure time, heat on the part and lamp life all shift. A short guide to what to check before switching a station over.',
			'date'    => '2026-12-02',
			'image'   => '1518770660439-4636190af475',
			'thumb'   => '',
			'url'     => '#',
		),
		array(
			'title'   => 'How to prepare a trial inquiry that gets a fast answer',
			'excerpt' => 'Surfaces, assembly method, preferred grade and quantity: the four details that let our team check samples straight away.',
			'date'    => '2026-11-20',
			'image'   => '1581092160562-40aa08e78837',
			'thumb'   => '',
			'url'     => '#',
		),
		array(
			'title'   => 'Five details to include when you report a delivery problem',
			'excerpt' => 'Product name, delivery reference, quantity affected, batch details and a photo help us review the delivery and agree the next step.',
			'date'    => '2026-11-12',
			'image'   => '1586528116311-ad8dd3c8310d',
			'thumb'   => '',
			'url'     => '#',
		),
	);
} else {
	ob_start();
	the_content();
	$body = ob_get_clean();

	$article = array(
		'title' => get_the_title(),
		'lede'  => has_excerpt() ? get_the_excerpt() : '',
		'date'  => get_the_date( 'Y-m-d' ),
		'image' => '',
		'thumb' => get_the_post_thumbnail(
			null,
			'full',
			array(
				'class'         => $hero_image_class,
				'alt'           => '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		),
		'body'  => $body,
	);

	$related_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$tag_ids      = wp_get_post_tags( get_the_ID(), array( 'fields' => 'ids' ) );
	if ( $tag_ids ) {
		$related_args['tag__in'] = $tag_ids;
	}
	$related_posts = get_posts( $related_args );

	// Chưa đủ 3 bài cùng tag thì bù bằng bài mới nhất.
	if ( count( $related_posts ) < 3 ) {
		$exclude       = array_merge( array( get_the_ID() ), wp_list_pluck( $related_posts, 'ID' ) );
		$related_posts = array_merge(
			$related_posts,
			get_posts(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3 - count( $related_posts ),
					'post__not_in'        => $exclude,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				)
			)
		);
	}

	$related = array();
	// Không đặt tên biến là $post để tránh ghi đè $post toàn cục.
	foreach ( $related_posts as $related_post ) {
		$related[] = array(
			'title'   => get_the_title( $related_post ),
			'excerpt' => wp_trim_words( get_the_excerpt( $related_post ), 28 ),
			'date'    => get_the_date( 'Y-m-d', $related_post ),
			'image'   => '',
			'thumb'   => get_the_post_thumbnail( $related_post, 'large', array( 'class' => 'aspect-[3/2] w-full rounded-card bg-line object-cover', 'alt' => '', 'loading' => 'lazy' ) ),
			'url'     => get_permalink( $related_post ),
		);
	}
}

$has_image    = ! empty( $article['image'] ) || ! empty( $article['thumb'] );
$reading_time = max( 1, (int) ceil( str_word_count( wp_strip_all_tags( $article['body'] ) ) / 200 ) );
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">
	<article aria-labelledby="post-title">

		<!-- HEADER: ảnh hero gối lên mép dưới của dải màu -->
		<header class="bg-footer">
			<div class="mx-auto max-w-[1184px] px-5 pt-[clamp(2.5rem,5vw,4.5rem)] sm:px-8 lg:px-12 <?php echo $has_image ? 'pb-[clamp(5rem,9vw,8rem)]' : 'pb-[clamp(2.5rem,5vw,4.5rem)]'; ?>">
				<?php if ( $news_page_url ) : ?>
					<a class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand underline-offset-4 hover:text-brand-hover hover:underline" href="<?php echo esc_url( $news_page_url ); ?>">
						<?php echo $icon( $icon_arrow_left ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						News and events
					</a>
				<?php endif; ?>

				<div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-1 text-sm text-muted">
					<time datetime="<?php echo esc_attr( $article['date'] ); ?>"><?php echo esc_html( $fmt( $article['date'], 'j M Y' ) ); ?></time>
					<!-- <span><?php echo esc_html( $reading_time ); ?> min read</span> -->
				</div>

				<h1 id="post-title" class="mt-4 max-w-[22ch] font-serif text-[clamp(2.4rem,5vw,4.5rem)] leading-[1.04] font-medium tracking-[-0.04em] text-pretty"><?php echo esc_html( $article['title'] ); ?></h1>

				<?php if ( ! empty( $article['lede'] ) ) : ?>
					<p class="mt-6 max-w-[56ch] text-base leading-relaxed text-muted sm:text-lg"><?php echo esc_html( $article['lede'] ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<?php if ( $has_image ) : ?>
			<div class="relative mx-auto -mt-[clamp(3rem,6vw,5.5rem)] max-w-[1184px] px-5 sm:px-8 lg:px-12">
				<figure class="m-0!">
					<?php if ( ! empty( $article['thumb'] ) ) : ?>
						<?php echo $article['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<img class="<?php echo esc_attr( $hero_image_class ); ?>"
							src="<?php echo esc_url( $photo( $article['image'], 1400 ) ); ?>"
							srcset="<?php echo $srcset( $article['image'], array( 800, 1200, 1600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"
							sizes="(min-width: 1184px) 1088px, 96vw" width="1600" height="744"
							alt="" fetchpriority="high">
					<?php endif; ?>
				</figure>
			</div>
		<?php endif; ?>

		<!-- NỘI DUNG: cột đọc hẹp -->
		<div class="mx-auto max-w-[1184px] px-5 py-[clamp(3rem,6vw,5rem)] sm:px-8 lg:px-12">
			<div class="mx-auto max-w-[720px]">

				<div class="text-lg leading-relaxed
					[&>*:first-child]:mt-0
					[&_p]:mt-5
					[&_h2]:mt-12 [&_h2]:font-serif [&_h2]:text-[clamp(1.75rem,2.6vw,2.25rem)] [&_h2]:leading-tight [&_h2]:font-medium [&_h2]:text-pretty
					[&_h3]:mt-8 [&_h3]:text-xl [&_h3]:font-semibold
					[&_ul]:mt-5 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:mt-5 [&_ol]:list-decimal [&_ol]:pl-6 [&_li]:mt-2 [&_li]:pl-1
					[&_a]:text-brand [&_a]:underline [&_a]:underline-offset-4 [&_a:hover]:text-brand-hover
					[&_strong]:font-semibold
					[&_blockquote]:mt-8 [&_blockquote]:border-l-2 [&_blockquote]:border-brand [&_blockquote]:pl-6 [&_blockquote]:font-serif [&_blockquote]:text-2xl [&_blockquote]:leading-snug
					[&_figure]:mt-8 [&_figure]:mb-0 [&_img]:h-auto [&_img]:w-full [&_img]:rounded-card
					[&_figcaption]:mt-2 [&_figcaption]:text-sm [&_figcaption]:text-muted">
					<?php echo $use_demo ? wp_kses_post( $article['body'] ) : $article['body']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<div class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6">
					<?php if ( $news_page_url ) : ?>
						<a class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $news_page_url ); ?>">
							<?php echo $icon( $icon_arrow_left ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							All news and events
						</a>
					<?php endif; ?>
					<!-- Ẩn mặc định; JS chỉ bật khi trình duyệt hỗ trợ clipboard. -->
					<div hidden data-copy-wrap>
						<button type="button" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full border border-brand px-5 text-sm font-semibold text-brand hover:bg-brand hover:text-white" data-copy-link>
							<span data-copy-label>Copy link</span>
						</button>
					</div>
				</div>
				<p class="sr-only" role="status" data-copy-status></p>

				<?php if ( $contact_url ) : ?>
					<aside class="mt-10 rounded-card bg-panel p-6 sm:p-8" aria-labelledby="post-cta-title">
						<h2 id="post-cta-title" class="font-serif text-2xl leading-tight font-medium text-pretty">Have a question about this article?</h2>
						<p class="mt-3 max-w-[46ch] text-muted">Send us a part drawing, a product code or a description of your line and our team will point you to a place to start.</p>
						<a class="mt-5 inline-flex min-h-11 items-center gap-3 rounded-full bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-hover" href="<?php echo esc_url( $contact_url ); ?>">
							Contact our team
							<?php echo $icon( $icon_arrow_ur ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</aside>
				<?php endif; ?>
			</div>
		</div>
	</article>

	<?php if ( ! empty( $related ) ) : ?>
		<!-- BÀI VIẾT TƯƠNG TỰ -->
		<section class="border-t border-line bg-footer py-[clamp(3.5rem,7vw,6rem)]" aria-labelledby="related-title">
			<div class="mx-auto max-w-[1320px] px-5 sm:px-8 lg:px-10">
				<div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
					<h2 id="related-title" class="font-serif text-section font-medium text-pretty">Related articles</h2>
					<?php if ( $news_page_url ) : ?>
						<a class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $news_page_url ); ?>">
							View all news and events
							<?php echo $icon( $icon_arrow_right ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>

				<ul class="mt-10 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
					<?php foreach ( $related as $item ) : ?>
						<li>
							<article class="relative flex h-full flex-col has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-brand">
								<?php if ( ! empty( $item['thumb'] ) ) : ?>
									<?php echo $item['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<?php elseif ( ! empty( $item['image'] ) ) : ?>
									<img class="aspect-[3/2] w-full rounded-card bg-line object-cover"
										src="<?php echo esc_url( $photo( $item['image'], 720 ) ); ?>"
										srcset="<?php echo $srcset( $item['image'], array( 480, 720, 1000 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"
										sizes="(min-width: 1320px) 420px, (min-width: 1024px) 31vw, (min-width: 640px) 46vw, 96vw" width="720" height="480"
										alt="" loading="lazy">
								<?php else : ?>
									<div class="aspect-[3/2] w-full rounded-card bg-line" aria-hidden="true"></div>
								<?php endif; ?>
								<time class="mt-5 block text-sm text-muted" datetime="<?php echo esc_attr( $item['date'] ); ?>"><?php echo esc_html( $fmt( $item['date'], 'j M Y' ) ); ?></time>
								<h3 class="mt-3 font-serif text-2xl leading-tight font-medium text-pretty">
									<a class="after:absolute after:inset-0 hover:text-brand-hover" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
								</h3>
								<?php if ( ! empty( $item['excerpt'] ) ) : ?>
									<p class="mt-3 line-clamp-3 text-muted"><?php echo esc_html( $item['excerpt'] ); ?></p>
								<?php endif; ?>
							</article>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>
</main>

<script>
// Nút "Copy link": chỉ hiện khi trình duyệt hỗ trợ clipboard (cần HTTPS hoặc localhost).
( () => {
	const wrap = document.querySelector( '[data-copy-wrap]' );
	const button = document.querySelector( '[data-copy-link]' );
	if ( ! wrap || ! button || ! navigator.clipboard ) return;

	const label = button.querySelector( '[data-copy-label]' );
	const status = document.querySelector( '[data-copy-status]' );
	let timer;

	wrap.hidden = false;
	button.addEventListener( 'click', async () => {
		try {
			await navigator.clipboard.writeText( window.location.href );
			label.textContent = 'Link copied';
			if ( status ) status.textContent = 'Link copied to clipboard';
		} catch ( e ) {
			label.textContent = 'Could not copy';
		}
		clearTimeout( timer );
		timer = setTimeout( () => {
			label.textContent = 'Copy link';
			if ( status ) status.textContent = '';
		}, 2000 );
	} );
} )();
</script>
<?php get_footer(); ?>
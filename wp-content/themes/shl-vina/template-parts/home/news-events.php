<?php
/*
 * Homepage teaser: News & Events.
 *
 * $use_demo = true  -> dùng dữ liệu mẫu bên dưới (chỉ để dựng layout / demo).
 * $use_demo = false -> lấy bài thật từ WordPress. Sự kiện chưa có nguồn dữ liệu nên sẽ không hiện.
 *
 * Section tự thích ứng:
 *   - có tin + có sự kiện  -> 2 cột (bài nổi bật | danh sách sự kiện)
 *   - chỉ có tin           -> bài nổi bật ngang, toàn chiều rộng
 *   - chỉ có sự kiện       -> chỉ danh sách sự kiện
 *   - không có gì          -> không render section
 *
 * LƯU Ý: không đưa dữ liệu mẫu lên site thật. Sự kiện giả có ngày giờ, địa điểm
 * có thể làm khách hiểu nhầm.
 */
$use_demo      = true;
$news_max_age  = '12 months ago'; // chỉ áp dụng khi $use_demo = false. Để '' nếu không muốn lọc theo tuổi bài.
$news_page_url = shl_vina_template_url( 'template-news-events.php' );

$photo = static function ( string $id, int $w ): string {
	return 'https://images.unsplash.com/photo-' . $id . '?auto=format&fit=crop&q=80&w=' . $w;
};

$fmt = static function ( string $date, string $format ): string {
	return wp_date( $format, strtotime( $date . ' 12:00:00' ) );
};

$arrow_icon = '<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 7h10v10" /><path d="M7 17 17 7" /></svg>';

$news   = array();
$events = array();

if ( $use_demo ) {
	$news = array(
		array(
			'title'   => 'New silicone grades open for trial on Thai production lines',
			'excerpt' => 'Sample quantities are now available for several silicone grades. See which joints and surfaces they suit, and what to prepare before you request a trial.',
			'date'    => '2026-12-12',
			'image'   => '1581091226649-bf2f2b7c4a24',
			'url'     => '#',
		),
		array(
			'title' => 'UV LED curing: what changes when you replace a mercury lamp',
			'date'  => '2026-12-02',
			'url'   => '#',
		),
		array(
			'title' => 'How to prepare a trial inquiry that gets a fast answer',
			'date'  => '2026-11-20',
			'url'   => '#',
		),
	);

	$events = array(
		array(
			'title' => 'Silicone and adhesive selection for assembly lines',
			'date'  => '2027-01-22',
			'time'  => '09:00 - 12:00',
			'place' => 'Bangkok',
			'type'  => 'Workshop',
			'url'   => '#',
		),
		array(
			'title' => 'UV LED curing on a running station',
			'date'  => '2027-02-12',
			'time'  => '13:30 - 16:00',
			'place' => 'Rayong',
			'type'  => 'Live demo',
			'url'   => '#',
		),
		array(
			'title' => 'Inspecting adhesive application: what to measure',
			'date'  => '2027-03-05',
			'time'  => '09:30 - 12:00',
			'place' => 'Chonburi',
			'type'  => 'Seminar',
			'url'   => '#',
		),
	);
} else {
	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $news_max_age ) {
		$query_args['date_query'] = array( array( 'after' => $news_max_age ) );
	}

	// Không đặt tên biến là $post để tránh ghi đè $post toàn cục của WordPress.
	foreach ( get_posts( $query_args ) as $news_post ) {
		$news[] = array(
			'title'   => get_the_title( $news_post ),
			'excerpt' => wp_trim_words( get_the_excerpt( $news_post ), 28 ),
			'date'    => get_the_date( 'Y-m-d', $news_post ),
			'thumb'   => get_the_post_thumbnail( $news_post, 'large', array( 'class' => 'aspect-[3/2] w-full rounded-card bg-line object-cover md:aspect-[4/3]', 'alt' => '', 'loading' => 'lazy' ) ),
			'url'     => get_permalink( $news_post ),
		);
	}
	// $events: chưa có nguồn dữ liệu (CPT / meta). Để trống thì khối sự kiện tự ẩn.
}

$featured   = $news[0] ?? null;
$more_news  = array_slice( $news, 1, 2 );
$events     = array_slice( $events, 0, 3 );
$has_news   = null !== $featured;
$has_events = (bool) $events;

if ( ! $has_news && ! $has_events ) {
	return;
}

if ( $has_news && $has_events ) {
	$section_title = 'News and events';
} elseif ( $has_news ) {
	$section_title = 'Latest news';
} else {
	$section_title = 'Upcoming events';
}

$event_heading = $has_news ? 'h4' : 'h3';
?>
<section id="news" class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 pb-[clamp(3.5rem,7vw,7rem)]" aria-labelledby="news-title" tabindex="-1">
	<div class="mb-8 flex flex-wrap items-end justify-between gap-x-8 gap-y-3 lg:mb-12">
		<h2 id="news-title" class="font-serif text-section font-medium text-balance"><?php echo esc_html( $section_title ); ?></h2>
		<?php if ( $news_page_url ) : ?>
			<a class="inline-flex min-h-11 items-center gap-2.5 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $news_page_url ); ?>">
				View all news and events
				<?php echo $arrow_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		<?php endif; ?>
	</div>

	<div class="grid gap-8 <?php echo ( $has_news && $has_events ) ? 'lg:grid-cols-12 lg:gap-12' : ''; ?>">

		<?php if ( $has_news ) : ?>
			<div class="min-w-0 <?php echo $has_events ? 'lg:col-span-7' : ''; ?>">
				<article class="relative has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-8 has-[a:focus-visible]:outline-brand <?php echo $has_events ? '' : 'md:grid md:grid-cols-2 md:items-center md:gap-10 lg:gap-16'; ?>">
					<?php if ( ! empty( $featured['thumb'] ) ) : ?>
						<?php echo $featured['thumb']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php elseif ( ! empty( $featured['image'] ) ) : ?>
						<img class="aspect-[3/2] w-full rounded-card bg-line object-cover md:aspect-[4/3]"
							src="<?php echo esc_url( $photo( $featured['image'], 1000 ) ); ?>"
							srcset="<?php echo esc_url( $photo( $featured['image'], 640 ) ); ?> 640w, <?php echo esc_url( $photo( $featured['image'], 1000 ) ); ?> 1000w, <?php echo esc_url( $photo( $featured['image'], 1400 ) ); ?> 1400w"
							sizes="(min-width: 1440px) 700px, (min-width: 1024px) 56vw, 96vw" width="1000" height="750"
							alt="" loading="lazy">
					<?php else : ?>
						<div class="aspect-[3/2] w-full rounded-card bg-soft md:aspect-[4/3]" aria-hidden="true"></div>
					<?php endif; ?>

					<div class="<?php echo $has_events ? 'mt-6' : 'mt-6 md:mt-0'; ?>">
						<time class="block text-sm text-muted" datetime="<?php echo esc_attr( $featured['date'] ); ?>"><?php echo esc_html( $fmt( $featured['date'], 'j M Y' ) ); ?></time>
						<h3 class="mt-3 max-w-[24ch] font-serif text-[clamp(1.6rem,2.4vw,2.35rem)] leading-[1.1] font-medium text-pretty">
							<a class="after:absolute after:inset-0 hover:text-brand-hover" href="<?php echo esc_url( $featured['url'] ); ?>"><?php echo esc_html( $featured['title'] ); ?></a>
						</h3>
						<?php if ( ! empty( $featured['excerpt'] ) ) : ?>
							<p class="mt-4 max-w-[48ch] text-muted"><?php echo esc_html( $featured['excerpt'] ); ?></p>
						<?php endif; ?>
					</div>
				</article>

				<?php if ( $more_news ) : ?>
					<ul class="mt-8 border-t border-rule">
						<?php foreach ( $more_news as $item ) : ?>
							<li class="border-b border-rule">
								<article class="relative grid gap-1 py-4 sm:grid-cols-[7.5rem_1fr] sm:gap-6 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-brand">
									<time class="text-sm text-muted sm:pt-1" datetime="<?php echo esc_attr( $item['date'] ); ?>"><?php echo esc_html( $fmt( $item['date'], 'j M Y' ) ); ?></time>
									<h3 class="font-serif text-xl leading-snug font-medium text-pretty">
										<a class="after:absolute after:inset-0 hover:text-brand-hover" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
									</h3>
								</article>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $has_events ) : ?>
			<div class="min-w-0 rounded-card bg-panel p-6 sm:p-8 <?php echo $has_news ? 'lg:col-span-5' : ''; ?>">
				<?php if ( $has_news ) : ?>
					<h3 class="font-serif text-card font-medium">Upcoming events</h3>
				<?php endif; ?>
				<ul class="<?php echo $has_news ? 'mt-4' : ''; ?> border-t border-rule">
					<?php foreach ( $events as $event ) : ?>
						<li class="border-b border-rule last:border-b-0">
							<article class="relative grid grid-cols-[3.75rem_1fr] gap-4 py-5 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-brand">
								<time class="block" datetime="<?php echo esc_attr( $event['date'] ); ?>">
									<span class="block font-serif text-4xl leading-none font-medium"><?php echo esc_html( $fmt( $event['date'], 'j' ) ); ?></span>
									<span class="mt-1 block text-sm text-muted"><?php echo esc_html( $fmt( $event['date'], 'M Y' ) ); ?></span>
								</time>
								<div class="min-w-0">
									<p class="text-sm font-semibold text-brand"><?php echo esc_html( $event['type'] ); ?></p>
									<<?php echo $event_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="mt-1 font-semibold leading-snug text-pretty">
										<a class="after:absolute after:inset-0 hover:text-brand-hover" href="<?php echo esc_url( $event['url'] ); ?>"><?php echo esc_html( $event['title'] ); ?></a>
									</<?php echo $event_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
									<p class="mt-1.5 flex flex-wrap gap-x-4 gap-y-0.5 text-sm text-muted">
										<span><?php echo esc_html( $event['place'] ); ?></span>
										<span><?php echo esc_html( $event['time'] ); ?></span>
									</p>
								</div>
							</article>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

	</div>
</section>
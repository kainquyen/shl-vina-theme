<?php
/**
 * Template Name: News & Events
 * Template Post Type: page
 */

get_header();
the_post();

$contact_url = aple_trading_section_url( 'contact' );

$featured_news = get_posts(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'category_name' => 'news',
		'tag'             => 'featured-new',
		'posts_per_page' => 1,
	)
);

/* ------------------------------------------------------------------
 * HELPERS
 * ----------------------------------------------------------------*/

// ID ảnh Unsplash = phần sau "photo-" trong URL.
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

// Định dạng ngày theo timezone của site. Sau này đổi thành get_the_date().
$fmt = static function ( string $date, string $format ): string {
	return wp_date( $format, strtotime( $date . ' 12:00:00' ) );
};

$icon = static function ( string $paths, string $class = 'size-4' ): string {
	return '<svg class="' . esc_attr( $class ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
};

$icon_arrow_right = '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>';
$icon_arrow_down  = '<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>';
$icon_clock       = '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>';
$icon_pin         = '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>';

/* ------------------------------------------------------------------
 * DỮ LIỆU MẪU (placeholder) - thay bằng WP_Query sau.
 *
 * News  -> post thường:  title, excerpt, date, image, url
 * Event -> CPT hoặc post có meta: title, date, time, place, type, url
 * ----------------------------------------------------------------*/

$featured = array(
	'title'   => $featured_news[0]->post_title,
	'excerpt' => $featured_news[0]->post_excerpt,
	'date'    => $featured_news[0]->post_date,
	'image'   => wp_get_attachment_image_url( get_post_thumbnail_id( $featured_news[0]->ID ), 'full' ),
	'url'     => get_permalink( $featured_news[0]->ID ),
);

$events = array(
	array(
		'title' => 'Silicone and adhesive selection for assembly lines',
		'date'  => '2027-01-22',
		'time'  => '09:00 - 12:00',
		'place' => 'Bangkok',
		'type'  => 'Workshop',
		'url'   => '/hello-world',
	),
	array(
		'title' => 'UV LED curing on a running station',
		'date'  => '2027-02-12',
		'time'  => '13:30 - 16:00',
		'place' => 'Rayong',
		'type'  => 'Live demo',
		'url'   => '/hello-world',
	),
	array(
		'title' => 'Inspecting adhesive application: what to measure',
		'date'  => '2027-03-05',
		'time'  => '09:30 - 12:00',
		'place' => 'Chonburi',
		'type'  => 'Seminar',
		'url'   => '/hello-world',
	),
	array(
		'title' => 'Meet the team and test your own samples',
		'date'  => '2027-03-26',
		'time'  => '10:00 - 15:00',
		'place' => 'Bangkok',
		'type'  => 'Open day',
		'url'   => '/hello-world',
	),
);

$events_image = '1540575467063-178a50c2df87';

$news = array(
	array(
		'title'   => 'UV LED curing: what changes when you replace a mercury lamp',
		'excerpt' => 'Cure time, heat on the part and lamp life all shift. A short guide to what to check before switching a station over.',
		'date'    => '2026-12-02',
		'image'   => '1518770660439-4636190af475',
		'url'     => '/hello-world',
	),
	array(
		'title'   => 'How to prepare a trial inquiry that gets a fast answer',
		'excerpt' => 'Surfaces, assembly method, preferred grade and quantity: the four details that let our team check samples straight away.',
		'date'    => '2026-11-20',
		'image'   => '1581092160562-40aa08e78837',
		'url'     => '/hello-world',
	),
	array(
		'title'   => 'Five details to include when you report a delivery problem',
		'excerpt' => 'Product name, delivery reference, quantity affected, batch details and a photo help us review the delivery and agree the next step.',
		'date'    => '2026-11-12',
		'image'   => '1586528116311-ad8dd3c8310d',
		'url'     => '/hello-world',
	),
	array(
		'title'   => 'Comparing adhesive grades: application fit first, then price',
		'excerpt' => 'A practical way to line up the grade you use today against the alternatives without losing the properties your part depends on.',
		'date'    => '2026-10-29',
		'image'   => '1581092918056-0c4c3acd3789',
		'url'     => '/hello-world',
	),
	array(
		'title'   => 'Visiting customers on the line in Rayong and Chonburi',
		'excerpt' => 'What we learned from a week of station visits, and the questions that came up most often on the production floor.',
		'date'    => '2026-10-15',
		'image'   => '1556761175-5973dc0f32e7',
		'url'     => '/hello-world',
	),
	array(
		'title'   => 'Choosing solder for wire harness work',
		'excerpt' => 'Wire gauge, joint type and rework volume all point to different solder choices. Here is how to narrow them down.',
		'date'    => '2026-10-02',
		'image'   => '1603114595741-e60bf9486e04',
		'url'     => '/hello-world',
	),
);
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">

	<!-- HEADER + FEATURED STORY -->
	<section class="border-b border-line bg-footer" aria-labelledby="news-hero-title">
		<div class="mx-auto max-w-[1320px] px-5 py-[clamp(3rem,6vw,6rem)] sm:px-8 lg:px-10">
			<div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between md:gap-12">
				<h1 id="news-hero-title" class="max-w-[14ch] font-serif text-[clamp(2.75rem,5.8vw,5.25rem)] leading-[1.02] font-medium tracking-[-0.045em] text-pretty"><?php the_title(); ?></h1>
				<div class="max-w-[44ch]">
					<div class="space-y-4 text-base leading-relaxed text-muted sm:text-lg [&_a]:underline">
						<?php if ( post_password_required() || '' !== trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
							<?php the_content(); ?>
						<?php else : ?>
							<p>Product updates, practical guides and the workshops and demos we run for production teams in Thailand.</p>
						<?php endif; ?>
					</div>
					<a class="mt-5 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="#upcoming-events">
						See upcoming events
						<?php echo $icon( $icon_arrow_down ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
			</div>

			<article class="group/news-card relative mt-10 grid items-center gap-8 lg:mt-14 lg:grid-cols-12 lg:gap-12 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-8 has-[a:focus-visible]:outline-brand" aria-label="Featured story">
				<div class="isolate overflow-hidden rounded-card bg-line lg:col-span-7">
					<img class="aspect-[3/2] w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover/news-card:scale-105"
						src="<?php echo esc_url($featured['image']); ?>"
						srcset="<?php echo esc_url($featured['image']); ?>"
						sizes="(min-width: 1320px) 740px, (min-width: 1024px) 56vw, 96vw" width="1000" height="667"
						alt="" fetchpriority="high">
				</div>
				<div class="lg:col-span-5">
					<time class="block text-sm text-muted" datetime="<?php echo esc_attr( $featured['date'] ); ?>"><?php echo esc_html( $fmt( $featured['date'], 'j M Y' ) ); ?></time>
					<h2 class="mt-4 font-serif text-[clamp(1.9rem,3vw,2.9rem)] leading-[1.08] font-medium text-pretty">
						<a class="after:absolute after:inset-0 hover:text-brand-hover" href="<?php echo esc_url( $featured['url'] ); ?>"><?php echo esc_html( $featured['title'] ); ?></a>
					</h2>
					<p class="mt-4 max-w-[46ch] text-muted sm:text-lg"><?php echo esc_html( $featured['excerpt'] ); ?></p>
					<span class="mt-6 inline-flex min-h-11 items-center gap-3 rounded-full bg-brand px-5 text-sm font-semibold text-white" aria-hidden="true">
						Read the story
						<?php echo $icon( $icon_arrow_right ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				</div>
			</article>
		</div>
	</section>

	<!-- UPCOMING EVENTS: điểm nhấn, bố cục dẫn bằng ngày tháng -->
	<section id="upcoming-events" class="scroll-mt-20 bg-deep text-white" aria-labelledby="events-title">
		<div class="mx-auto grid max-w-[1320px] gap-10 px-5 py-[clamp(3.5rem,7vw,7rem)] sm:px-8 lg:grid-cols-12 lg:gap-16 lg:px-10">
			<div class="lg:col-span-4 lg:sticky lg:top-24 lg:self-start">
				<h2 id="events-title" class="max-w-[12ch] font-serif text-section font-medium text-pretty">Upcoming events</h2>
				<p class="mt-4 max-w-[36ch] text-white/85">Workshops, demos and open days where you can bring a part, a question or a sample.</p>
				<img class="mt-8 hidden aspect-[4/3] w-full rounded-card bg-white/10 object-cover lg:block"
					src="<?php echo esc_url( $photo( $events_image, 640 ) ); ?>"
					srcset="<?php echo $srcset( $events_image, array( 480, 640, 960 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"
					sizes="(min-width: 1320px) 400px, 30vw" width="640" height="480"
					alt="" loading="lazy">
			</div>

			<ul class="border-t border-white/30 lg:col-span-8">
				<?php foreach ( $events as $event ) : ?>
					<li class="border-b border-white/20">
						<article class="grid gap-4 py-7 sm:grid-cols-[6.5rem_1fr_auto] sm:items-center sm:gap-8">
							<time class="flex items-baseline gap-3 sm:block" datetime="<?php echo esc_attr( $event['date'] ); ?>">
								<span class="block font-serif text-5xl leading-none font-medium"><?php echo esc_html( $fmt( $event['date'], 'j' ) ); ?></span>
								<span class="block text-sm text-white/80 sm:mt-2"><?php echo esc_html( $fmt( $event['date'], 'M Y' ) ); ?></span>
							</time>
							<div>
								<span class="inline-block rounded-full border border-white/40 px-3 py-0.5 text-xs font-semibold"><?php echo esc_html( $event['type'] ); ?></span>
								<h3 class="mt-3 max-w-[30ch] font-serif text-2xl leading-tight font-medium text-pretty"><?php echo esc_html( $event['title'] ); ?></h3>
								<p class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-1 text-sm text-white/85">
									<span class="inline-flex items-center gap-2"><?php echo $icon( $icon_clock ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $event['time'] ); ?></span>
									<span class="inline-flex items-center gap-2"><?php echo $icon( $icon_pin ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $event['place'] ); ?></span>
								</p>
							</div>
							<a class="inline-flex min-h-11 items-center gap-2 justify-self-start rounded-full bg-accent px-5 text-sm font-semibold text-deep hover:bg-white sm:justify-self-end" href="<?php echo esc_url( $event['url'] ); ?>">
								Event details<span class="sr-only">: <?php echo esc_html( $event['title'] ); ?></span>
								<?php echo $icon( $icon_arrow_right ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- LATEST NEWS -->
	<section class="mx-auto max-w-[1320px] px-5 py-[clamp(3.5rem,7vw,7rem)] sm:px-8 lg:px-10" aria-labelledby="news-title">
		<h2 id="news-title" class="font-serif text-section font-medium text-pretty">Latest news</h2>

		<ul class="mt-10 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:mt-14 lg:grid-cols-3">
			<?php foreach ( $news as $item ) : ?>
				<li>
					<article class="group/news-card relative flex h-full flex-col has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-brand">
						<div class="isolate overflow-hidden rounded-card bg-line">
							<img class="aspect-[3/2] w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover/news-card:scale-105"
								src="<?php echo esc_url( $photo( $item['image'], 720 ) ); ?>"
								srcset="<?php echo $srcset( $item['image'], array( 480, 720, 1000 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"
								sizes="(min-width: 1320px) 420px, (min-width: 1024px) 31vw, (min-width: 640px) 46vw, 96vw" width="720" height="480"
								alt="" loading="lazy">
						</div>
						<time class="mt-5 block text-sm text-muted" datetime="<?php echo esc_attr( $item['date'] ); ?>"><?php echo esc_html( $fmt( $item['date'], 'j M Y' ) ); ?></time>
						<h3 class="mt-3 font-serif text-2xl leading-tight font-medium text-pretty">
							<a class="after:absolute after:inset-0 hover:text-brand-hover" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
						</h3>
						<p class="mt-3 line-clamp-3 text-muted"><?php echo esc_html( $item['excerpt'] ); ?></p>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>

		<!-- Phân trang tĩnh. Sau này thay bằng paginate_links() / the_posts_pagination() -->
		<div class="flex items-center justify-center space-x-1 mt-15">
            <button class="rounded-md border border-slate-300 py-2 px-3 text-center text-sm transition-all shadow-sm hover:shadow-lg text-slate-600 hover:text-white hover:bg-slate-800 hover:border-slate-800 focus:text-white focus:bg-slate-800 focus:border-slate-800 active:border-slate-800 active:text-white active:bg-slate-800 disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none ml-2">
                Prev
            </button>
            <button class="min-w-9 rounded-md bg-slate-800 py-2 px-3 border border-transparent text-center text-sm text-white transition-all shadow-md hover:shadow-lg focus:bg-slate-700 focus:shadow-none active:bg-slate-700 hover:bg-slate-700 active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none ml-2">
                1
            </button>
            <button class="min-w-9 rounded-md border border-slate-300 py-2 px-3 text-center text-sm transition-all shadow-sm hover:shadow-lg text-slate-600 hover:text-white hover:bg-slate-800 hover:border-slate-800 focus:text-white focus:bg-slate-800 focus:border-slate-800 active:border-slate-800 active:text-white active:bg-slate-800 disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none ml-2">
                2
            </button>
            <button class="min-w-9 rounded-md border border-slate-300 py-2 px-3 text-center text-sm transition-all shadow-sm hover:shadow-lg text-slate-600 hover:text-white hover:bg-slate-800 hover:border-slate-800 focus:text-white focus:bg-slate-800 focus:border-slate-800 active:border-slate-800 active:text-white active:bg-slate-800 disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none ml-2">
                3
            </button>
            <button class="min-w-9 rounded-md border border-slate-300 py-2 px-3 text-center text-sm transition-all shadow-sm hover:shadow-lg text-slate-600 hover:text-white hover:bg-slate-800 hover:border-slate-800 focus:text-white focus:bg-slate-800 focus:border-slate-800 active:border-slate-800 active:text-white active:bg-slate-800 disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none ml-2">
                Next
            </button>
        </div>
	</section>

	<!-- CLOSING CTA -->
	<section class="border-t border-line bg-footer" aria-labelledby="news-cta-title">
		<div class="mx-auto flex max-w-[1320px] flex-col gap-6 px-5 py-[clamp(2.5rem,5vw,4.5rem)] sm:px-8 md:flex-row md:items-center md:justify-between lg:px-10">
			<h2 id="news-cta-title" class="max-w-[24ch] font-serif text-[clamp(1.75rem,2.6vw,2.5rem)] leading-tight font-medium text-pretty">Have a question about something you read here?</h2>
			<a class="inline-flex min-h-11 items-center gap-3 self-start rounded-full bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-hover md:self-auto" href="<?php echo esc_url( $contact_url ); ?>">
				Contact our team
				<?php echo $icon( '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
	</section>
</main>

<?php get_footer(); ?>

<?php
/**
 * Template Name: News & Events
 * Template Post Type: page
 */

get_header();
the_post();

$contact_url = aple_trading_section_url( 'contact' );
$current_page = isset( $_GET['news_page'] ) && is_string( $_GET['news_page'] ) ? max( 1, (int) $_GET['news_page'] ) : 1;

$featured = get_posts(
	array(
		'category_name'  => 'news',
		'tag'            => 'featured-new',
		'posts_per_page' => 1,
	)
)[0] ?? null;

$news_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'category_name'       => 'news',
	'posts_per_page'      => 3,
	'paged'               => $current_page,
	'orderby'             => array( 'date' => 'DESC', 'ID' => 'DESC' ),
	'ignore_sticky_posts' => true,
	'post__not_in'        => $featured ? array( $featured->ID ) : array(),
);
$news_query = new WP_Query( $news_args );
if ( $current_page > 1 && ! $news_query->posts ) {
	$current_page = $news_args['paged'] = 1;
	$news_query->query( $news_args );
}

$page_url = get_permalink();
$pagination = paginate_links(
	array(
		'base'         => $page_url . '%_%',
		'format'       => ( str_contains( $page_url, '?' ) ? '&' : '?' ) . 'news_page=%#%',
		'current'      => $current_page,
		'total'        => (int) $news_query->max_num_pages,
		'end_size'     => 1,
		'mid_size'     => 2,
		'prev_text'    => 'Previous',
		'next_text'    => 'Next',
		'type'         => 'list',
		'add_fragment' => '#latest-news',
	)
);

$events_query = get_posts(
	array(
		'category_name'  => 'events',
		'posts_per_page' => 4,
	)
);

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


$events = array();
foreach ( $events_query as $event ) {
	$events[] = array(
		'title' => $event->post_title,
		'date'  => get_post_meta( $event->ID, 'date', true ),
		'time'  => get_post_meta( $event->ID, 'time', true ),
		'place' => get_post_meta( $event->ID, 'place', true ),
		'type'  => get_post_meta( $event->ID, 'type', true ),
		'url'   => get_permalink( $event->ID ),
	);
}

$events_image = '1540575467063-178a50c2df87';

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
					<?php if ( $events ) : ?>
						<a class="mt-5 inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="#upcoming-events">
							See upcoming events
							<?php echo $icon( $icon_arrow_down ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $featured ) : ?>
				<article class="group/news-card relative mt-10 grid items-center gap-8 lg:mt-14 lg:grid-cols-12 lg:gap-12 has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-8 has-[a:focus-visible]:outline-brand" aria-label="Featured story">
					<?php if ( has_post_thumbnail( $featured ) ) : ?>
						<div class="isolate overflow-hidden rounded-card bg-line lg:col-span-7">
							<?php echo get_the_post_thumbnail( $featured, 'large', array( 'class' => 'aspect-[3/2] w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover/news-card:scale-105', 'alt' => '', 'fetchpriority' => 'high' ) ); ?>
						</div>
					<?php endif; ?>
					<div class="<?php echo has_post_thumbnail( $featured ) ? 'lg:col-span-5' : 'lg:col-span-12'; ?>">
						<time class="block text-sm text-muted" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $featured ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y', $featured ) ); ?></time>
						<h2 class="mt-4 font-serif text-[clamp(1.9rem,3vw,2.9rem)] leading-[1.08] font-medium text-pretty">
							<a class="after:absolute after:inset-0 hover:text-brand-hover" href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><?php echo esc_html( get_the_title( $featured ) ); ?></a>
						</h2>
						<p class="mt-4 max-w-[46ch] text-muted sm:text-lg"><?php echo esc_html( get_the_excerpt( $featured ) ); ?></p>
						<span class="mt-6 inline-flex min-h-11 items-center gap-3 rounded-full bg-brand px-5 text-sm font-semibold text-white" aria-hidden="true">
							Read the story
							<?php echo $icon( $icon_arrow_right ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</div>
				</article>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( $events ) : ?>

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
	<?php endif; ?>

	<section id="latest-news" class="mx-auto max-w-[1320px] scroll-mt-24 px-5 py-[clamp(3.5rem,7vw,7rem)] sm:px-8 lg:px-10" aria-labelledby="news-title">
		<h2 id="news-title" class="font-serif text-section font-medium text-pretty">Latest news</h2>

		<?php if ( $news_query->posts ) : ?>
			<ul class="mt-10 grid gap-x-6 gap-y-12 sm:grid-cols-2 lg:mt-14 lg:grid-cols-3">
				<?php foreach ( $news_query->posts as $item ) : ?>
					<li>
						<article class="group/news-card relative flex h-full flex-col has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-brand">
							<?php if ( has_post_thumbnail( $item ) ) : ?>
								<div class="isolate mb-5 overflow-hidden rounded-card bg-line">
									<?php echo get_the_post_thumbnail( $item, 'medium_large', array( 'class' => 'aspect-[3/2] w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover/news-card:scale-105', 'alt' => '', 'loading' => 'lazy' ) ); ?>
								</div>
							<?php endif; ?>
							<time class="block text-sm text-muted" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y', $item ) ); ?></time>
							<h3 class="mt-3 font-serif text-2xl leading-tight font-medium text-pretty">
								<a class="after:absolute after:inset-0 hover:text-brand-hover" href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a>
							</h3>
							<p class="mt-3 line-clamp-3 text-muted"><?php echo esc_html( get_the_excerpt( $item ) ); ?></p>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="mt-5 text-muted">No news has been published yet.</p>
		<?php endif; ?>

		<?php if ( $pagination ) : ?>
			<nav class="mt-10 text-sm font-semibold [&_ul]:flex [&_ul]:flex-wrap [&_ul]:items-center [&_ul]:justify-center [&_ul]:gap-2 [&_a]:inline-flex [&_a]:min-h-11 [&_a]:min-w-11 [&_a]:items-center [&_a]:justify-center [&_a]:rounded-full [&_a]:border [&_a]:border-line [&_a]:px-3 [&_a:hover]:bg-panel [&_span]:inline-flex [&_span]:min-w-8 [&_span]:items-center [&_span]:justify-center [&_.current]:min-h-11 [&_.current]:min-w-11 [&_.current]:rounded-full [&_.current]:bg-brand [&_.current]:text-white" aria-label="News pagination">
				<?php echo wp_kses_post( $pagination ); ?>
			</nav>
		<?php endif; ?>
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

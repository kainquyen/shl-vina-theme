<?php
$content   = $args['content'];
$show_demo = ! empty( $content['show_demo'] );
$now       = current_datetime();
$today     = $now->setTime( 0, 0 );
$events    = array();
$news      = array();
$thumbnail = '';

$image_attributes = array(
	'class'   => 'aspect-video w-full object-cover',
	'alt'     => '',
	'loading' => 'lazy',
	'sizes'   => '(min-width: 1440px) 790px, (min-width: 1024px) 56vw, 96vw',
);

if ( $show_demo ) {
	foreach ( (array) ( $content['stories'] ?? array() ) as $item ) {
		$date = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) ( $item['date'] ?? '' ), wp_timezone() );
		if ( empty( $item['title'] ) || ! $date || $date->format( 'Y-m-d' ) !== $item['date'] ) {
			continue;
		}
		$item['date_label'] = wp_date( 'j M Y', $date->getTimestamp() );
		$news[] = $item;
	}
	$thumbnail    = wp_get_attachment_image( (int) ( $content['demo_image'] ?? 0 ), 'large', false, $image_attributes );
	$event_source = (array) ( $content['events'] ?? array() );
} else {
	$news_posts = get_posts( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'category_name'       => 'news',
		'posts_per_page'      => 3,
		'orderby'            => array( 'date' => 'DESC', 'ID' => 'DESC' ),
		'ignore_sticky_posts' => true,
	) );
	foreach ( $news_posts as $post_item ) {
		$news[] = array(
			'title'      => get_the_title( $post_item ),
			'date'       => get_the_date( DATE_W3C, $post_item ),
			'date_label' => get_the_date( 'j M Y', $post_item ),
			'url'        => get_permalink( $post_item ),
		);
	}
	if ( $news_posts ) {
		$news[0]['excerpt'] = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $news_posts[0] ) ), 28 );
		$thumbnail         = get_the_post_thumbnail( $news_posts[0], 'large', $image_attributes );
	}

	$event_posts = get_posts( array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'category_name'  => 'events',
		'posts_per_page' => -1,
		'meta_query'     => array( array(
			'key' => 'date', 'value' => $today->format( 'Ymd' ), 'compare' => '>=', 'type' => 'NUMERIC',
		) ),
	) );
	$event_source = array();
	foreach ( $event_posts as $post_item ) {
		$raw_date = get_post_meta( $post_item->ID, 'date', true );
		$date     = DateTimeImmutable::createFromFormat( '!Ymd', $raw_date, wp_timezone() );
		if ( ! $date || $date->format( 'Ymd' ) !== $raw_date ) {
			continue;
		}
		$time = get_post_meta( $post_item->ID, 'time', true );
		$event_source[] = array(
			'title' => get_the_title( $post_item ),
			'date'  => $date->format( 'Y-m-d' ) . ( preg_match( '/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time ) ? ' ' . $time : '' ),
			'place' => get_post_meta( $post_item->ID, 'place', true ),
			'url'   => get_permalink( $post_item ),
		);
	}
	$event_source = apply_filters( 'aple_trading_home_events', $event_source );
}

$featured  = array_shift( $news );
$more_news = $news;

foreach ( $event_source as $event ) {
	$title     = trim( $event['title'] ?? '' );
	$raw_date  = $event['date'] ?? '';
	$has_time  = strlen( $raw_date ) > 10;
	$format    = $has_time ? 'Y-m-d H:i' : 'Y-m-d';
	$starts_at = DateTimeImmutable::createFromFormat( '!' . $format, $raw_date, wp_timezone() );

	if ( '' === $title || ! $starts_at || $starts_at->format( $format ) !== $raw_date || $starts_at < ( $has_time ? $now : $today ) ) {
		continue;
	}

	$events[] = array(
		'title' => $title,
		'start' => $starts_at,
		'date'  => $starts_at->format( $has_time ? DATE_W3C : 'Y-m-d' ),
		'place' => trim( $event['place'] ?? '' ),
		'url'   => esc_url( $event['url'] ?? '' ),
	);
}

usort( $events, static function ( $first, $second ) {
	return ( $first['start'] <=> $second['start'] ) ?: strnatcasecmp( $first['title'], $second['title'] );
} );
$events = array_slice( $events, 0, 3 );

if ( ! $featured && ! $events ) {
	return;
}

$archive_url  = aple_trading_template_url( 'template-news-events.php' );
$split_layout = $featured && $events;
$has_image    = (bool) $thumbnail;
?>
<section id="news" class="border-y border-line bg-footer text-ink" aria-labelledby="news-title" tabindex="-1">
	<div class="mx-auto w-full max-w-[1440px] px-4 py-[clamp(3.5rem,7vw,7rem)] md:px-6 lg:px-10">
		<div class="mb-8 flex flex-wrap items-end justify-between gap-x-8 gap-y-3 lg:mb-10">
			<div>
				<h2 id="news-title" class="font-serif text-section font-medium text-balance"><?php echo esc_html( ( $content['heading'] ?? '' ) ?: 'News & Events' ); ?></h2>
			</div>
			<?php if ( $archive_url && ! empty( $content['archive_label'] ) ) : ?>
				<a class="inline-flex min-h-11 items-center gap-2.5 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $archive_url ); ?>">
					<?php echo esc_html( $content['archive_label'] ); ?>
					<svg class="lucide lucide-arrow-up-right size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>
				</a>
			<?php endif; ?>
		</div>

		<div class="grid items-start gap-8 <?php echo $split_layout ? 'lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] lg:gap-10 xl:gap-12' : ''; ?>">
			<?php if ( $featured ) : ?>
				<article class="min-w-0 overflow-hidden rounded-card border border-line bg-surface <?php echo $has_image && ! $split_layout ? 'lg:grid lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)] lg:items-center' : ''; ?>">
					<?php if ( $thumbnail ) : ?>
						<?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
					<div class="min-w-0 p-5 sm:p-7">
						<p class="flex flex-wrap items-baseline gap-x-3 gap-y-1 text-sm text-muted">
							<span class="font-semibold text-brand"><?php echo esc_html( ( $content['featured_label'] ?? '' ) ?: 'Featured news' ); ?></span>
							<time datetime="<?php echo esc_attr( $featured['date'] ); ?>"><?php echo esc_html( $featured['date_label'] ); ?></time>
						</p>
						<h3 class="mt-3 max-w-[30ch] font-serif text-[clamp(1.65rem,2.7vw,2.65rem)] leading-tight font-medium wrap-anywhere text-pretty">
							<?php if ( ! empty( $featured['url'] ) ) : ?>
								<a class="rounded-sm underline-offset-4 hover:text-brand-hover hover:underline" href="<?php echo esc_url( $featured['url'] ); ?>"><?php echo esc_html( $featured['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $featured['title'] ); ?>
							<?php endif; ?>
						</h3>
						<?php if ( ! empty( $featured['excerpt'] ) ) : ?>
							<p class="mt-3 max-w-[60ch] text-muted"><?php echo esc_html( $featured['excerpt'] ); ?></p>
						<?php endif; ?>
					</div>
				</article>
			<?php endif; ?>

			<?php if ( $events || $more_news ) : ?>
				<div class="grid min-w-0 gap-8">
					<?php if ( $events ) : ?>
						<div class="rounded-card border border-line bg-panel px-5 pt-5 sm:px-6 sm:pt-6">
							<h3 class="font-serif text-card font-medium"><?php echo esc_html( ( $content['events_label'] ?? '' ) ?: 'Upcoming events' ); ?></h3>
							<ul class="mt-3 divide-y divide-rule border-t border-rule">
								<?php foreach ( $events as $event ) : ?>
									<li class="grid grid-cols-[4.25rem_minmax(0,1fr)] items-start gap-4 py-4">
										<time datetime="<?php echo esc_attr( $event['date'] ); ?>">
											<span class="block font-serif text-3xl leading-none font-medium text-brand"><?php echo esc_html( wp_date( 'j', $event['start']->getTimestamp() ) ); ?></span>
											<span class="mt-1 block text-xs text-muted"><?php echo esc_html( wp_date( 'M Y', $event['start']->getTimestamp() ) ); ?></span>
										</time>
										<div class="min-w-0">
											<h4 class="font-semibold leading-snug wrap-anywhere">
												<?php if ( $event['url'] ) : ?>
													<a class="rounded-sm underline-offset-4 hover:text-brand-hover hover:underline" href="<?php echo esc_url( $event['url'] ); ?>"><?php echo esc_html( $event['title'] ); ?></a>
												<?php else : ?>
													<?php echo esc_html( $event['title'] ); ?>
												<?php endif; ?>
											</h4>
											<?php if ( $event['place'] ) : ?>
												<p class="mt-1 text-sm wrap-anywhere text-muted"><?php echo esc_html( $event['place'] ); ?></p>
											<?php endif; ?>
										</div>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php if ( $more_news ) : ?>
						<div>
							<h3 class="font-serif text-card font-medium"><?php echo esc_html( ( $content['latest_label'] ?? '' ) ?: 'Latest news' ); ?></h3>
							<ul class="mt-3 divide-y divide-line border-y border-line">
								<?php foreach ( $more_news as $item ) : ?>
									<li class="grid grid-cols-[6.25rem_minmax(0,1fr)] items-baseline gap-3 py-4">
										<time class="text-sm text-muted" datetime="<?php echo esc_attr( $item['date'] ); ?>"><?php echo esc_html( $item['date_label'] ); ?></time>
										<h4 class="text-sm leading-snug font-semibold wrap-anywhere sm:text-base">
											<?php if ( ! empty( $item['url'] ) ) : ?>
												<a class="rounded-sm underline-offset-4 hover:text-brand-hover hover:underline" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( $item['title'] ); ?>
											<?php endif; ?>
										</h4>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

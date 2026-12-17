<?php
/**
 * Template Name: Services
 * Template Post Type: page
 */

get_header();
the_post();

$contact_url = aple_trading_section_url( 'contact' );
$catalog_url = aple_trading_catalog_url() ?: aple_trading_section_url( 'categories' );

/* Dán URL trực tiếp của file ảnh vào đây. Với Unsplash, dùng link images.unsplash.com. */
$images = array(
	'solder'    => 'https://images.unsplash.com/photo-1603114595741-e60bf9486e04?auto=format&fit=crop&q=80&w=900', // Hero: ảnh lớn
	'test'      => 'https://images.unsplash.com/photo-1581091226649-bf2f2b7c4a24?auto=format&fit=crop&q=80&w=720', // Hero: ảnh nhỏ
	'lab'       => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&q=80&w=1200', // Thử vật liệu
	'line'      => 'https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&q=80&w=960', // So sánh keo
	'engineer'  => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&q=80&w=960', // Lắp đặt thiết bị
	'warehouse' => 'https://images.unsplash.com/photo-1543499459-d1460946bdc6?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D', // Giao hàng
	'board'     => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=1600', // Nền CTA cuối trang
);

$check_icon = static function ( string $class ): string {
	return '<svg class="mt-0.5 size-4 shrink-0 ' . esc_attr( $class ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"/></svg>';
};

$arrow_icon = '<svg class="lucide lucide-arrow-up-right size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>';

$render_share = static function ( array $items, string $label_class, string $list_class, string $icon_class ) use ( $check_icon ): void {
	echo '<p class="' . esc_attr( $label_class ) . '">Share with us</p>';
	echo '<ul class="' . esc_attr( $list_class ) . '">';
	foreach ( $items as $item ) {
		echo '<li class="flex gap-2">' . $check_icon( $icon_class ) . '<span>' . esc_html( $item ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</ul>';
};

$services = array(
	array(
		'id'      => 'trial',
		'variant' => 'feature',
		'image'   => $images['lab'],
		'title'   => 'I need to trial a material',
		'body'    => 'Tell us which surfaces you are joining and how the part is assembled, so we can check which samples are available.',
		'share'   => array( 'Surfaces you are joining', 'How the part is assembled', 'Preferred grade', 'Trial quantity' ),
		'cta'     => 'Request a trial',
	),
	array(
		'id'      => 'compare',
		'variant' => 'stack',
		'image'   => $images['line'],
		'title'   => 'I want to compare adhesives',
		'body'    => 'We review available grades with you, so you can weigh application fit alongside price.',
		'share'   => array( 'The adhesive you use today', 'Properties you need to keep', 'Your target cost' ),
		'cta'     => 'Compare grades',
	),
	array(
		'id'      => 'equipment',
		'variant' => 'stack',
		'image'   => $images['engineer'],
		'title'   => 'I need help installing equipment',
		'body'    => 'For an adhesive inspection machine or UV curing unit, ask which setup support is available for your equipment.',
		'share'   => array( 'Equipment model', 'Installation location', 'Description of the station' ),
		'cta'     => 'Ask about setup',
	),
	array(
		'id'      => 'delivery',
		'variant' => 'wide',
		'image'   => $images['warehouse'],
		'title'   => 'There is a problem with a delivery',
		'body'    => 'Give us the details so our team can review the delivery and discuss the next step.',
		'share'   => array( 'Product name', 'Delivery reference', 'Description or photo of the issue', 'Quantity affected', 'Batch details' ),
		'cta'     => 'Report a delivery issue',
	),
);
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">

	<!-- HERO -->
	<section class="border-b border-line" aria-labelledby="services-hero-title">
		<div class="mx-auto grid max-w-[1320px] items-center gap-10 px-5 py-[clamp(3rem,6vw,6rem)] sm:px-8 lg:grid-cols-[1fr_1fr] lg:gap-16 lg:px-10">
			<div>
				<p class="mb-5 text-sm font-semibold text-brand"><?php the_title(); ?></p>
				<h1 id="services-hero-title" class="max-w-[15ch] font-serif text-[clamp(2.75rem,5.8vw,5.25rem)] leading-[1.02] font-medium tracking-[-0.045em] text-pretty">Support for the production floor</h1>
				<div class="mt-6 max-w-[48ch] space-y-4 text-base leading-relaxed text-muted sm:text-lg [&_a]:underline">
					<?php if ( post_password_required() || '' !== trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
						<?php the_content(); ?>
					<?php else : ?>
						<p>Choosing a silicone for a new joint or bringing a UV unit onto a line in Thailand? Use this guide to prepare a product, equipment or delivery inquiry for APLE Trading Thai.</p>
					<?php endif; ?>
				</div>
				<div class="mt-8 flex flex-wrap items-center gap-3">
					<a class="inline-flex min-h-11 items-center gap-3 rounded-full bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-hover" href="#service-requests">
						Find a service
						<svg class="lucide lucide-arrow-down size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>
						</svg>
					</a>
					<a class="inline-flex min-h-11 items-center rounded-full border border-brand px-5 text-sm font-semibold text-brand hover:bg-brand hover:text-white" href="<?php echo esc_url( $contact_url ); ?>">Contact our team</a>
				</div>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="m-0!">
					<?php the_post_thumbnail( 'large', array( 'class' => 'aspect-[3/2] w-full rounded-card object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 48vw, 96vw' ) ); ?>
					<?php if ( $caption = get_the_post_thumbnail_caption() ) : ?>
						<figcaption class="mt-2 text-sm text-muted"><?php echo wp_kses_post( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php else : ?>
				<!-- Hai ảnh chồng lớp: ảnh nhỏ có viền cùng màu nền hero để tạo cảm giác "cắt" vào ảnh lớn -->
				<div class="relative mx-auto w-full max-w-[560px] pb-14 sm:pb-16">
					<figure class="relative m-0! w-[76%]">
						<img class="aspect-[4/5] w-full rounded-card bg-line object-cover"
							src="<?php echo esc_url( $images['solder'] ); ?>"
							width="600" height="750"
							alt="A technician soldering a wire harness at a workbench" fetchpriority="high">
					</figure>
					<figure class="absolute right-0 bottom-0 m-0! w-[54%]">
						<img class="aspect-square w-full rounded-card border-[6px] border-footer bg-line object-cover"
							src="<?php echo esc_url( $images['test'] ); ?>"
							width="480" height="480"
							alt="An engineer testing a vehicle speaker">
					</figure>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- SERVICE REQUESTS: bento -->
	<section id="service-requests" class="mx-auto max-w-[1320px] px-5 py-[clamp(3.5rem,7vw,7rem)] sm:px-8 lg:px-10" aria-labelledby="requests-title" tabindex="-1">
		<div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between md:gap-12">
			<h2 id="requests-title" class="max-w-[14ch] font-serif text-section font-medium text-pretty">What are you working on?</h2>
			<p class="max-w-[38ch] text-muted">Choose the request closest to yours to see how we can help and what to share with our team.</p>
		</div>

		<div class="mt-10 grid gap-5 lg:mt-14 lg:grid-cols-12 lg:gap-6">
			<?php
			foreach ( $services as $service ) :
				$card_id     = 'svc-' . $service['id'];
				$title_id    = $card_id . '-title';
				$request_url = add_query_arg( 'topic', $service['id'], $contact_url );

				if ( 'feature' === $service['variant'] ) :
					/* Thẻ nổi bật: nền tối + ảnh phủ, là điểm nhấn của cả trang */
					?>
					<article id="<?php echo esc_attr( $card_id ); ?>" class="relative isolate flex min-h-[30rem] scroll-mt-24 flex-col justify-end overflow-hidden rounded-card bg-black text-white lg:col-span-7" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
						<img class="absolute inset-0 -z-10 size-full object-cover"
							src="<?php echo esc_url( $service['image'] ); ?>"
							width="1000" height="750"
							alt="" loading="lazy">
						<span class="absolute inset-0 -z-10 bg-black/70" aria-hidden="true"></span>
						<div class="p-6 sm:p-10">
							<h3 id="<?php echo esc_attr( $title_id ); ?>" class="max-w-[16ch] font-serif text-[clamp(2rem,3.4vw,3.25rem)] leading-[1.05] font-medium text-pretty"><?php echo esc_html( $service['title'] ); ?></h3>
							<p class="mt-4 max-w-[50ch] text-white/85"><?php echo esc_html( $service['body'] ); ?></p>
							<div class="mt-7 border-t border-white/30 pt-6">
								<?php $render_share( $service['share'], 'text-sm font-semibold', 'mt-3 grid gap-x-8 gap-y-2 text-sm text-white/85 sm:grid-cols-2', 'text-accent' ); ?>
							</div>
							<a class="mt-7 inline-flex min-h-11 items-center gap-3 rounded-full bg-accent px-5 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $request_url ); ?>">
								<?php echo esc_html( $service['cta'] ); ?>
								<?php echo $arrow_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</article>

				<?php elseif ( 'wide' === $service['variant'] ) : ?>
					<article id="<?php echo esc_attr( $card_id ); ?>" class="flex scroll-mt-24 flex-col overflow-hidden rounded-card border border-line bg-white sm:grid sm:grid-cols-[0.85fr_1.15fr] lg:col-span-7" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
						<img class="aspect-[16/10] w-full bg-line object-cover sm:aspect-auto sm:h-full"
							src="<?php echo esc_url( $service['image'] ); ?>"
							width="640" height="640"
							alt="" loading="lazy">
						<div class="flex flex-col p-6 sm:p-8">
							<h3 id="<?php echo esc_attr( $title_id ); ?>" class="font-serif text-2xl leading-tight font-medium text-pretty sm:text-3xl"><?php echo esc_html( $service['title'] ); ?></h3>
							<p class="mt-3 max-w-[46ch] text-muted"><?php echo esc_html( $service['body'] ); ?></p>
							<div class="mt-6">
								<?php $render_share( $service['share'], 'text-sm font-semibold', 'mt-3 grid gap-y-2 text-sm text-muted', 'text-brand' ); ?>
							</div>
							<a class="mt-auto inline-flex min-h-11 items-center gap-2 pt-6 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $request_url ); ?>">
								<?php echo esc_html( $service['cta'] ); ?>
								<?php echo $arrow_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</article>

				<?php else : ?>
					<article id="<?php echo esc_attr( $card_id ); ?>" class="flex scroll-mt-24 flex-col overflow-hidden rounded-card border border-line bg-white lg:col-span-5" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
						<img class="aspect-[16/10] w-full bg-line object-cover"
							src="<?php echo esc_url( $service['image'] ); ?>"
							width="720" height="450"
							alt="" loading="lazy">
						<div class="flex flex-1 flex-col p-6 sm:p-8">
							<h3 id="<?php echo esc_attr( $title_id ); ?>" class="font-serif text-2xl leading-tight font-medium text-pretty sm:text-3xl"><?php echo esc_html( $service['title'] ); ?></h3>
							<p class="mt-3 max-w-[46ch] text-muted"><?php echo esc_html( $service['body'] ); ?></p>
							<div class="mt-6">
								<?php $render_share( $service['share'], 'text-sm font-semibold', 'mt-3 grid gap-y-2 text-sm text-muted', 'text-brand' ); ?>
							</div>
							<a class="mt-auto inline-flex min-h-11 items-center gap-2 pt-6 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $request_url ); ?>">
								<?php echo esc_html( $service['cta'] ); ?>
								<?php echo $arrow_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</article>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- CATALOG + CONTACT: nền tối với ảnh mạch điện làm texture -->
	<section class="relative isolate overflow-hidden bg-black text-white" aria-labelledby="sourcing-title">
		<img class="absolute inset-0 -z-10 size-full object-cover opacity-20"
			src="<?php echo esc_url( $images['board'] ); ?>"
			width="1600" height="900" alt="" aria-hidden="true" loading="lazy">
		<div class="mx-auto grid max-w-[1320px] gap-9 px-5 py-[clamp(3rem,5.5vw,5.5rem)] sm:px-8 md:grid-cols-2 md:gap-16 lg:px-10">
			<div>
				<h2 id="sourcing-title" class="font-serif text-[clamp(2rem,3vw,3rem)] leading-tight font-medium">Materials and equipment</h2>
				<p class="mt-4 max-w-[54ch] text-white/85">Browse the catalog by product group, from silicone and industrial adhesives to solder and UV curing equipment. Include the product code in your inquiry if you already have a grade in mind.</p>
				<a class="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-semibold underline underline-offset-4" href="<?php echo esc_url( $catalog_url ); ?>">Explore products
					<svg class="lucide lucide-arrow-right size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
				</a>
			</div>
			<div class="border-t border-white/30 pt-8 md:border-t-0 md:border-l md:pt-0 md:pl-12">
				<h2 class="font-serif text-[clamp(2rem,3vw,3rem)] leading-tight font-medium">Discuss your application</h2>
				<p class="mt-4 max-w-[42ch] text-white/85">A part drawing, a product code or a description of what happens on the line gives our team a place to start.</p>
				<a class="mt-5 inline-flex min-h-11 items-center gap-3 rounded-full bg-accent px-5 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $contact_url ); ?>">Contact our team
					<?php echo $arrow_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>

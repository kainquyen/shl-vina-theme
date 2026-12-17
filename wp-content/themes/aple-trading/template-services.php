<?php
/**
 * Template Name: Services
 * Template Post Type: page
 */

get_header();
the_post();

if ( post_password_required() ) : ?>
	<main id="main-content" class="mx-auto max-w-[1320px] px-5 py-16" tabindex="-1"><?php the_content(); ?></main>
	<?php
	get_footer();
	return;
endif;

$contact_page_url = aple_trading_contact_url();
$contact_url      = $contact_page_url ? add_query_arg( 'topic', 'services', $contact_page_url ) : aple_trading_section_url( 'contact' );
$catalog_url      = aple_trading_catalog_url() ?: aple_trading_section_url( 'categories' );

$fields   = function_exists( 'get_fields' ) ? ( get_fields() ?: array() ) : array();
$hero     = $fields['services_hero'] ?? array();
$requests = $fields['services_requests'] ?? array();
$closing  = $fields['services_closing'] ?? array();

$hero_main_image   = (int) ( $hero['main_image'] ?? 0 );
$hero_detail_image = (int) ( $hero['detail_image'] ?? 0 );
$has_catalog_cta   = ! empty( $closing['catalog_heading'] );
$has_contact_cta   = ! empty( $closing['contact_heading'] );
$services          = array();

// Fixed positions preserve the existing card proportions, anchors, and Contact topics.
foreach ( array( 'trial' => 'feature', 'compare' => 'stack', 'equipment' => 'stack', 'delivery' => 'wide' ) as $id => $variant ) {
	$card = $fields[ 'services_' . $id ] ?? array();
	if ( ! empty( $card['title'] ) ) {
		$services[] = $card + array( 'id' => $id, 'variant' => $variant );
	}
}

$check_icon = static function ( string $class ): string {
	return '<svg class="mt-0.5 size-4 shrink-0 ' . esc_attr( $class ) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6 9 17l-5-5"/></svg>';
};

$arrow_icon = '<svg class="lucide lucide-arrow-up-right size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 7h10v10"/><path d="M7 17 17 7"/></svg>';

$render_share = static function ( array $items, string $label, string $label_class, string $list_class, string $icon_class ) use ( $check_icon ): void {
	if ( '' !== $label ) {
		echo '<p class="' . esc_attr( $label_class ) . '">' . esc_html( $label ) . '</p>';
	}
	echo '<ul class="' . esc_attr( $list_class ) . '">';
	foreach ( $items as $item ) {
		echo '<li class="flex gap-2">' . $check_icon( $icon_class ) . '<span>' . esc_html( $item ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</ul>';
};

?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">

	<!-- HERO -->
	<section class="border-b border-line" aria-labelledby="services-hero-title">
		<div class="mx-auto grid max-w-[1320px] items-center gap-10 px-5 py-[clamp(3rem,6vw,6rem)] sm:px-8 lg:grid-cols-[1fr_1fr] lg:gap-16 lg:px-10">
			<div>
				<?php if ( ! empty( $hero['heading'] ) ) : ?>
					<p class="mb-5 text-sm font-semibold text-brand"><?php the_title(); ?></p>
				<?php endif; ?>
				<h1 id="services-hero-title" class="max-w-[15ch] font-serif text-[clamp(2.75rem,5.8vw,5.25rem)] leading-[1.02] font-medium tracking-[-0.045em] text-pretty"><?php echo esc_html( ( $hero['heading'] ?? '' ) ?: get_the_title() ); ?></h1>
				<div class="mt-6 max-w-[48ch] space-y-4 text-base leading-relaxed text-muted sm:text-lg [&_a]:underline">
					<?php
					if ( ! empty( $hero['lead'] ) ) {
						echo wp_kses_post( wpautop( esc_html( $hero['lead'] ) ) );
					} else {
						the_content();
					}
					?>
				</div>
				<div class="mt-8 flex flex-wrap items-center gap-3">
					<?php if ( $services && ! empty( $hero['services_label'] ) ) : ?>
					<a class="inline-flex min-h-11 items-center gap-3 rounded-full bg-brand px-5 text-sm font-semibold text-white hover:bg-brand-hover" href="#service-requests">
						<?php echo esc_html( $hero['services_label'] ); ?>
						<svg class="lucide lucide-arrow-down size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>
						</svg>
					</a>
					<?php endif; ?>
					<?php if ( ! empty( $hero['contact_label'] ) ) : ?>
						<a class="inline-flex min-h-11 items-center rounded-full border border-brand px-5 text-sm font-semibold text-brand hover:bg-brand hover:text-white" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $hero['contact_label'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="m-0!">
					<?php the_post_thumbnail( 'large', array( 'class' => 'aspect-[3/2] w-full rounded-card object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 48vw, 96vw' ) ); ?>
					<?php if ( $caption = get_the_post_thumbnail_caption() ) : ?>
						<figcaption class="mt-2 text-sm text-muted"><?php echo wp_kses_post( $caption ); ?></figcaption>
					<?php endif; ?>
				</figure>
			<?php elseif ( $hero_main_image && $hero_detail_image ) : ?>
				<!-- Hai ảnh chồng lớp: ảnh nhỏ có viền cùng màu nền hero để tạo cảm giác "cắt" vào ảnh lớn -->
				<div class="relative mx-auto w-full max-w-[560px] pb-14 sm:pb-16">
					<figure class="relative m-0! w-[76%]">
						<?php echo wp_get_attachment_image( $hero_main_image, 'large', false, array( 'class' => 'aspect-[4/5] w-full rounded-card bg-line object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 36vw, 75vw' ) ); ?>
					</figure>
					<figure class="absolute right-0 bottom-0 m-0! w-[54%]">
						<?php echo wp_get_attachment_image( $hero_detail_image, 'large', false, array( 'class' => 'aspect-square w-full rounded-card border-[6px] border-footer bg-line object-cover', 'sizes' => '(min-width: 1024px) 26vw, 54vw' ) ); ?>
					</figure>
				</div>
			<?php elseif ( $hero_main_image || $hero_detail_image ) : ?>
				<?php echo wp_get_attachment_image( $hero_main_image ?: $hero_detail_image, 'large', false, array( 'class' => 'aspect-[3/2] w-full rounded-card object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 48vw, 96vw' ) ); ?>
			<?php endif; ?>
		</div>
	</section>

	<!-- SERVICE REQUESTS: bento -->
	<?php if ( $services ) : ?>
	<section id="service-requests" class="mx-auto max-w-[1320px] px-5 py-[clamp(3.5rem,7vw,7rem)] sm:px-8 lg:px-10" aria-labelledby="requests-title" tabindex="-1">
		<div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between md:gap-12">
			<h2 id="requests-title" class="max-w-[14ch] font-serif text-section font-medium text-pretty"><?php echo esc_html( ( $requests['heading'] ?? '' ) ?: 'Service requests' ); ?></h2>
			<?php if ( ! empty( $requests['lead'] ) ) : ?>
				<p class="max-w-[38ch] text-muted"><?php echo esc_html( $requests['lead'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="mt-10 grid gap-5 lg:mt-14 lg:grid-cols-12 lg:gap-6">
			<?php
			foreach ( $services as $service ) :
				$card_id     = 'svc-' . $service['id'];
				$title_id    = $card_id . '-title';
				$request_url = $contact_page_url ? add_query_arg( 'topic', $service['id'], $contact_page_url ) : $contact_url;
				$image       = (int) ( $service['image'] ?? 0 );
				$checklist   = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) ( $service['checklist'] ?? '' ) ) ) );
				$share_label = (string) ( $requests['checklist_label'] ?? '' );

				if ( 'feature' === $service['variant'] ) :
					/* Thẻ nổi bật: nền tối + ảnh phủ, là điểm nhấn của cả trang */
					?>
					<article id="<?php echo esc_attr( $card_id ); ?>" class="relative isolate flex min-h-[30rem] scroll-mt-24 flex-col justify-end overflow-hidden rounded-card bg-black text-white lg:col-span-7" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
						<?php echo wp_get_attachment_image( $image, 'large', false, array( 'class' => 'absolute inset-0 -z-10 size-full object-cover', 'alt' => '', 'loading' => 'lazy', 'sizes' => '(min-width: 1024px) 57vw, 96vw' ) ); ?>
						<span class="absolute inset-0 -z-10 bg-black/70" aria-hidden="true"></span>
						<div class="p-6 sm:p-10">
							<h3 id="<?php echo esc_attr( $title_id ); ?>" class="max-w-[16ch] font-serif text-[clamp(2rem,3.4vw,3.25rem)] leading-[1.05] font-medium text-pretty"><?php echo esc_html( $service['title'] ); ?></h3>
							<?php if ( ! empty( $service['body'] ) ) : ?>
								<p class="mt-4 max-w-[50ch] text-white/85"><?php echo esc_html( $service['body'] ); ?></p>
							<?php endif; ?>
							<?php if ( $checklist ) : ?>
							<div class="mt-7 border-t border-white/30 pt-6">
								<?php $render_share( $checklist, $share_label, 'text-sm font-semibold', 'mt-3 grid gap-x-8 gap-y-2 text-sm text-white/85 sm:grid-cols-2', 'text-accent' ); ?>
							</div>
							<?php endif; ?>
							<?php if ( ! empty( $service['cta'] ) ) : ?>
							<a class="mt-7 inline-flex min-h-11 items-center gap-3 rounded-full bg-accent px-5 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $request_url ); ?>">
								<?php echo esc_html( $service['cta'] ); ?>
								<?php echo $arrow_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<?php endif; ?>
						</div>
					</article>

				<?php
				else :
					$wide = 'wide' === $service['variant'];
					$layout_class = $wide ? 'lg:col-span-7' : 'lg:col-span-5';
					if ( $wide && $image ) {
						$layout_class .= ' sm:grid sm:grid-cols-[0.85fr_1.15fr]';
					}
					?>
					<article id="<?php echo esc_attr( $card_id ); ?>" class="flex scroll-mt-24 flex-col overflow-hidden rounded-card border border-line bg-white <?php echo esc_attr( $layout_class ); ?>" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
						<?php
						echo wp_get_attachment_image( $image, 'large', false, array(
							'class' => 'w-full bg-line object-cover' . ( $wide ? ' h-full' : '' ),
							'alt' => '',
							'loading' => 'lazy',
							'sizes' => $wide ? '(min-width: 1024px) 27vw, (min-width: 640px) 45vw, 96vw' : '(min-width: 1024px) 42vw, 96vw',
						) );
						?>
						<div class="flex flex-1 flex-col p-6 sm:p-8">
							<h3 id="<?php echo esc_attr( $title_id ); ?>" class="font-serif text-2xl leading-tight font-medium text-pretty sm:text-3xl"><?php echo esc_html( $service['title'] ); ?></h3>
							<?php if ( ! empty( $service['body'] ) ) : ?>
								<p class="mt-3 max-w-[46ch] text-muted"><?php echo esc_html( $service['body'] ); ?></p>
							<?php endif; ?>
							<?php if ( $checklist ) : ?>
							<div class="mt-6">
								<?php $render_share( $checklist, $share_label, 'text-sm font-semibold', 'mt-3 grid gap-y-2 text-sm text-muted', 'text-brand' ); ?>
							</div>
							<?php endif; ?>
							<?php if ( ! empty( $service['cta'] ) ) : ?>
							<a class="mt-auto inline-flex min-h-11 items-center gap-2 pt-6 text-sm font-semibold text-brand underline underline-offset-4 hover:text-brand-hover" href="<?php echo esc_url( $request_url ); ?>">
								<?php echo esc_html( $service['cta'] ); ?>
								<?php echo $arrow_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- CATALOG + CONTACT: nền tối với ảnh mạch điện làm texture -->
	<?php if ( $has_catalog_cta || $has_contact_cta ) : ?>
	<section class="relative isolate overflow-hidden bg-black text-white" aria-labelledby="<?php echo $has_catalog_cta ? 'sourcing-title' : 'services-contact-title'; ?>">
		<?php echo wp_get_attachment_image( (int) ( $closing['background'] ?? 0 ), 'full', false, array( 'class' => 'absolute inset-0 -z-10 size-full object-cover opacity-20', 'alt' => '', 'aria-hidden' => 'true', 'loading' => 'lazy', 'sizes' => '100vw' ) ); ?>
		<div class="mx-auto grid max-w-[1320px] gap-9 px-5 py-[clamp(3rem,5.5vw,5.5rem)] sm:px-8 md:grid-cols-2 md:gap-16 lg:px-10">
			<?php if ( $has_catalog_cta ) : ?>
			<div>
				<h2 id="sourcing-title" class="font-serif text-[clamp(2rem,3vw,3rem)] leading-tight font-medium"><?php echo esc_html( $closing['catalog_heading'] ); ?></h2>
				<?php if ( ! empty( $closing['catalog_body'] ) ) : ?>
					<p class="mt-4 max-w-[54ch] text-white/85"><?php echo esc_html( $closing['catalog_body'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $closing['catalog_label'] ) ) : ?>
				<a class="mt-4 inline-flex min-h-11 items-center gap-2 text-sm font-semibold underline underline-offset-4" href="<?php echo esc_url( $catalog_url ); ?>"><?php echo esc_html( $closing['catalog_label'] ); ?>
					<svg class="lucide lucide-arrow-right size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
				</a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
			<?php if ( $has_contact_cta ) : ?>
			<div class="<?php echo $has_catalog_cta ? 'border-t border-white/30 pt-8 md:border-t-0 md:border-l md:pt-0 md:pl-12' : ''; ?>">
				<h2 id="services-contact-title" class="font-serif text-[clamp(2rem,3vw,3rem)] leading-tight font-medium"><?php echo esc_html( $closing['contact_heading'] ); ?></h2>
				<?php if ( ! empty( $closing['contact_body'] ) ) : ?>
					<p class="mt-4 max-w-[42ch] text-white/85"><?php echo esc_html( $closing['contact_body'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $closing['contact_label'] ) ) : ?>
				<a class="mt-5 inline-flex min-h-11 items-center gap-3 rounded-full bg-accent px-5 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $contact_url ); ?>"><?php echo esc_html( $closing['contact_label'] ); ?>
					<?php echo $arrow_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>
	</section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>

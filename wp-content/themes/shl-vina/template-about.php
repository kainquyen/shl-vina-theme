<?php
/**
 * Template Name: About SHL Vina
 * Template Post Type: page
 */

get_header();
the_post();

$vi          = 'vi' === strtolower( strtok( get_locale(), '_-' ) );
$partners    = shl_vina_partners();
$contact_url = shl_vina_contact_url();
$catalog_url = shl_vina_catalog_url() ?: shl_vina_section_url( 'categories' );
?>
<main id="main-content" class="bg-white text-ink" tabindex="-1">
	<div class="mx-auto max-w-[1184px] px-5 sm:px-8 lg:px-12">
		<header class="pt-[clamp(3rem,6vw,6rem)] text-center" aria-labelledby="about-hero-title">
			<p class="mb-4 text-xs font-semibold tracking-[0.13em] text-muted uppercase"><?php the_title(); ?></p>
			<h1 id="about-hero-title" class="mx-auto max-w-[22ch] text-[clamp(2.1rem,5.1vw,4.75rem)] leading-[1.06] font-semibold tracking-[-0.055em] text-balance">
				<?php echo $vi ? 'Vật liệu bên trong' : 'The materials behind'; ?>
				<span class="block font-serif font-medium tracking-[-0.045em] text-brand"><?php echo $vi ? 'từng thiết bị điện tử' : 'everyday electronics'; ?></span>
			</h1>
			<p class="mx-auto mt-5 max-w-[56ch] text-base leading-relaxed text-muted sm:text-lg">
				<?php echo $vi ? 'Bên trong mỗi chiếc điện thoại, màn hình hay bộ đèn là những linh kiện cần được hàn, gắn kết và bảo vệ. SHL Vina cung cấp vật liệu và thiết bị cho những công đoạn ấy.' : 'Inside a phone, a display or a light fixture, components need to be joined, bonded and protected. SHL Vina supplies the materials and equipment that go into that work.'; ?>
			</p>
			<figure class="mx-auto! mt-8! max-w-[984px] sm:mt-10!">
				<div class="relative aspect-[4/3] overflow-hidden rounded-card bg-panel sm:aspect-[2.15/1]" data-parallax>
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'full', array( 'class' => 'parallax-image absolute -top-[10%] left-0 h-[120%] w-full object-cover', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1080px) 984px, 96vw' ) ); ?>
					<?php else : ?>
						<img class="parallax-image absolute -top-[10%] left-0 h-[120%] w-full object-cover object-[62%_center]"
							src="<?php echo esc_url( get_theme_file_uri( 'assets/images/line.webp' ) ); ?>"
							srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/line-small.webp' ) ); ?> 800w, <?php echo esc_url( get_theme_file_uri( 'assets/images/line.webp' ) ); ?> 1600w"
							sizes="(min-width: 1080px) 984px, 96vw" width="1600" height="900" alt="" fetchpriority="high">
					<?php endif; ?>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<?php if ( $caption = get_the_post_thumbnail_caption() ) : ?>
						<figcaption class="mt-2 text-sm text-muted"><?php echo wp_kses_post( $caption ); ?></figcaption>
					<?php endif; ?>
				<?php else : ?>
					<figcaption class="mt-2 text-xs text-muted"><?php echo $vi ? 'Minh họa dây chuyền lắp ráp điện tử.' : 'Illustration of an electronics assembly line.'; ?></figcaption>
				<?php endif; ?>
			</figure>
		</header>

		<section class="grid items-center gap-8 py-[clamp(3.5rem,7vw,7rem)] md:grid-cols-2 md:gap-12 lg:gap-20" aria-labelledby="about-intro-title">
			<div class="min-w-0">
				<h2 id="about-intro-title" class="max-w-[19ch] font-serif text-section font-medium text-pretty"><?php echo $vi ? 'Từ Hàn Quốc đến Việt Nam' : 'Korean roots, a home in Vietnam'; ?></h2>
				<div class="mt-5 max-w-[52ch] space-y-4 leading-relaxed text-muted [&_a]:underline">
					<?php if ( post_password_required() || '' !== trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
						<?php the_content(); ?>
					<?php elseif ( $vi ) : ?>
						<p>Công ty TNHH Thương mại SHL Vina bắt đầu hoạt động tại Việt Nam với vốn đầu tư từ Hàn Quốc. Từ những vật liệu dùng trong lắp ráp, công ty từng bước xây dựng quan hệ hợp tác với các nhà sản xuất linh kiện và thiết bị điện tử trong nước.</p>
						<p>Với chúng tôi, hiểu khách hàng bắt đầu từ việc hiểu công đoạn họ đang thực hiện và lý do họ cần một loại vật liệu cụ thể.</p>
					<?php else : ?>
						<p>SHL Vina Trading Co., Ltd. began in Vietnam with investment from South Korea. Supplying materials for assembly brought us into close contact with the companies making electronic components and devices here.</p>
						<p>Those relationships shape how we work. When a manufacturer asks about a material, our first question is where and how it will be used.</p>
					<?php endif; ?>
				</div>
				<dl class="mt-7 grid grid-cols-2 gap-3 border-t border-line pt-5">
					<div>
						<dt class="text-sm text-muted"><?php echo $vi ? 'Ngày thành lập' : 'Established'; ?></dt>
						<dd class="mt-1 font-serif text-[clamp(1.3rem,2.1vw,2rem)] leading-tight"><time datetime="2016-10-03"><?php echo $vi ? '03.10.2016' : '3 Oct 2016'; ?></time></dd>
					</div>
					<div>
						<dt class="text-sm text-muted"><?php echo $vi ? 'Vốn từ Hàn Quốc' : 'South Korean capital'; ?></dt>
						<dd class="mt-1 font-serif text-[clamp(1.3rem,2.1vw,2rem)] leading-tight">100%</dd>
					</div>
				</dl>
			</div>
			<img class="aspect-[5/4] w-full rounded-card object-cover object-[60%_center] md:aspect-square" alt=""
				src="<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer.webp' ) ); ?>"
				srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer-small.webp' ) ); ?> 560w, <?php echo esc_url( get_theme_file_uri( 'assets/images/engineer.webp' ) ); ?> 1120w"
				sizes="(min-width: 768px) 50vw, 95vw" width="1120" height="840" loading="lazy">
		</section>

		<section class="border-t border-line py-[clamp(3rem,6vw,6rem)]" aria-labelledby="about-materials-title">
			<div class="grid items-end gap-6 md:grid-cols-2 md:gap-12 lg:gap-20">
				<h2 id="about-materials-title" class="max-w-[17ch] font-serif text-section font-medium text-pretty"><?php echo $vi ? 'Từ mối hàn đến lớp nhựa bảo vệ' : 'From a solder joint to a protective resin'; ?></h2>
				<p class="max-w-[55ch] text-muted"><?php echo $vi ? 'Một bảng mạch có thể cần vật liệu hàn ở chân linh kiện, silicone ở mối ghép và nhựa resin quanh những phần cần bảo vệ. SHL Vina cung cấp các nhóm vật liệu này, cùng vật tư phụ trợ và thiết bị UV-LED, IR-LED cho dây chuyền sản xuất.' : 'A circuit board may need solder at a component lead, silicone at a joint and resin around parts that need protection. Our range brings these materials together with auxiliary supplies and UV-LED and IR-LED equipment for production.'; ?></p>
			</div>
			<figure class="mt-8! md:mt-12!">
				<div class="grid grid-cols-12 items-start gap-2 sm:gap-4">
					<img class="col-span-8 col-start-1 row-start-1 aspect-[4/3] w-full rounded-card object-cover sm:aspect-[16/9]" alt=""
						src="<?php echo esc_url( get_theme_file_uri( 'assets/images/components.webp' ) ); ?>"
						srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/components-small.webp' ) ); ?> 800w, <?php echo esc_url( get_theme_file_uri( 'assets/images/components.webp' ) ); ?> 1600w"
						sizes="(min-width: 1184px) 720px, 65vw" width="1600" height="900" loading="lazy">
					<img class="z-1 col-span-5 col-start-8 row-start-1 mt-[15%] aspect-[4/5] w-full rounded-card border-4 border-white object-cover md:border-8" alt=""
						src="<?php echo esc_url( get_theme_file_uri( 'assets/images/solder.webp' ) ); ?>" width="360" height="450" loading="lazy">
				</div>
				<figcaption class="mt-2 text-xs text-muted"><?php echo $vi ? 'Linh kiện gia công và mối hàn trên bảng mạch. Ảnh minh họa.' : 'Machined components and a solder joint on a circuit board. Illustrative images.'; ?></figcaption>
			</figure>
		</section>

		<section class="grid gap-8 border-t border-line py-[clamp(3rem,6vw,6rem)] md:grid-cols-2 md:gap-12 lg:gap-20" aria-labelledby="about-support-title">
			<div>
				<h2 id="about-support-title" class="max-w-[18ch] font-serif text-section font-medium text-pretty"><?php echo $vi ? 'Cùng khách hàng tìm vật liệu phù hợp' : 'Finding the right fit for the line'; ?></h2>
				<p class="mt-5 max-w-[46ch] text-muted"><?php echo $vi ? 'Cùng một loại keo có thể phù hợp với vỏ đèn nhưng lại cần thử thêm khi dùng cho màn hình. Từ khâu chọn mẫu đến lắp đặt thiết bị, chúng tôi cùng khách hàng xem xét từng yêu cầu của ứng dụng.' : 'A material chosen for a lighting assembly may need a fresh trial in a display. We work with manufacturers on the details of each application, from the first sample to equipment installation.'; ?></p>
			</div>
			<dl class="divide-y divide-rule border-y border-rule [&>div]:py-5 [&_dt]:text-lg [&_dt]:font-semibold [&_dd]:mt-2 [&_dd]:text-muted">
				<div>
					<dt><?php echo $vi ? 'Chọn vật liệu' : 'Product selection'; ?></dt>
					<dd><?php echo $vi ? 'Trao đổi về linh kiện và công đoạn lắp ráp để thu hẹp danh sách vật liệu cần xem xét.' : 'Tell us about the component and its assembly process so we can narrow down the materials to consider.'; ?></dd>
				</div>
				<div>
					<dt><?php echo $vi ? 'Mẫu và thử nghiệm' : 'Samples and testing'; ?></dt>
					<dd><?php echo $vi ? 'Khi cần đánh giá một sản phẩm, chúng tôi cung cấp mẫu và hỗ trợ thử trong điều kiện sử dụng của bạn.' : 'When a product needs evaluation, we supply samples and help you test them under your own process conditions.'; ?></dd>
				</div>
				<div>
					<dt><?php echo $vi ? 'Hỗ trợ lắp đặt' : 'Installation support'; ?></dt>
					<dd><?php echo $vi ? 'Theo yêu cầu, chúng tôi hỗ trợ lắp đặt máy kiểm tra keo và thiết bị UV.' : 'On request, we help install adhesive inspection machines and UV equipment.'; ?></dd>
				</div>
			</dl>
		</section>

		<section class="rounded-card bg-soft px-6 py-10 text-center sm:px-12 sm:py-14" aria-labelledby="about-community-title">
			<h2 id="about-community-title" class="font-serif text-[clamp(1.9rem,3vw,3rem)] leading-tight font-medium text-balance"><?php echo $vi ? 'Gắn bó lâu dài với Việt Nam' : 'Growing alongside Vietnam'; ?></h2>
			<p class="mx-auto mt-4 max-w-[64ch] text-muted"><?php echo $vi ? 'Việt Nam là nơi chúng tôi gây dựng công ty và cũng là nơi khách hàng của chúng tôi làm ra sản phẩm. Khi phát triển hoạt động kinh doanh, SHL Vina mong muốn góp phần vào sự phát triển bền vững của cộng đồng nơi mình gắn bó.' : 'Vietnam is where we built our business and where our customers make their products. As SHL Vina grows, we want that growth to contribute to the long-term wellbeing of the community we are part of.'; ?></p>
		</section>
	</div>

	<?php if ( $partners ) : ?>
		<section class="bg-white py-[clamp(3.5rem,6vw,6rem)]" aria-labelledby="about-partners-title">
			<div class="mx-auto w-full max-w-[1184px] px-5 sm:px-8 lg:px-12">
				<h2 id="about-partners-title" class="font-serif text-section font-medium"><?php echo $vi ? 'Đối tác của chúng tôi' : 'Our partners'; ?></h2>
				<ul class="mt-8 flex flex-wrap border-t border-line md:mt-12">
					<?php foreach ( $partners as $file => $name ) : ?>
						<li class="flex grow basis-1/2 flex-col items-center justify-center gap-2 border-b border-line px-3 py-4 sm:basis-1/3 lg:basis-[16%]">
							<img class="h-14 w-28 max-w-full object-contain mix-blend-multiply"
								src="<?php echo esc_url( get_theme_file_uri( 'assets/images/partners/' . $file ) ); ?>"
								alt="" width="320" height="200" loading="lazy" decoding="async">
							<span class="text-center text-sm text-muted"><?php echo esc_html( $name ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<section class="bg-deep py-[clamp(4rem,7vw,7rem)] text-white" aria-labelledby="about-cta-title">
		<div class="mx-auto flex w-full max-w-[1184px] flex-wrap items-end justify-between gap-8 px-5 sm:px-8 lg:px-12">
			<h2 id="about-cta-title" class="max-w-[20ch] font-serif text-section font-medium text-balance"><?php echo $vi ? 'Bạn đang tìm vật liệu cho một ứng dụng cụ thể?' : 'Looking for a material for a specific application?'; ?></h2>
			<div class="flex flex-wrap items-center gap-x-7 gap-y-3">
				<?php if ( $contact_url ) : ?>
					<a class="inline-flex min-h-[46px] items-center gap-3 rounded-full bg-accent px-5 py-3 text-sm font-semibold text-deep hover:bg-white" href="<?php echo esc_url( $contact_url ); ?>"><?php echo $vi ? 'Liên hệ tư vấn' : 'Contact us'; ?>
						<svg class="lucide lucide-arrow-up-right shrink-0 inline-block size-4 align-middle"
							xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M7 7h10v10" />
							<path d="M7 17 17 7" />
						</svg>
					</a>
				<?php endif; ?>
				<?php if ( $catalog_url ) : ?>
					<a class="inline-flex min-h-[46px] items-center gap-2 text-sm font-semibold underline underline-offset-4" href="<?php echo esc_url( $catalog_url ); ?>"><?php echo $vi ? 'Khám phá sản phẩm' : 'Explore products'; ?>
						<svg class="lucide lucide-arrow-right shrink-0 inline-block size-4 align-middle"
							xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M5 12h14" />
							<path d="m12 5 7 7-7 7" />
						</svg>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>

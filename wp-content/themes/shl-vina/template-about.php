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
<main id="main-content" tabindex="-1">
	<section class="relative isolate overflow-hidden bg-deep text-white" aria-labelledby="about-hero-title">
		<div class="absolute inset-x-0 top-0 -z-20 h-72 overflow-hidden md:inset-y-0 md:left-[22%] md:h-full" data-parallax>
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', array( 'class' => 'parallax-image absolute -top-[10%] h-[120%] w-full object-cover object-[66%_34%]', 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 768px) 78vw, 100vw' ) ); ?>
			<?php else : ?>
				<img class="parallax-image absolute -top-[10%] h-[120%] w-full object-cover object-[66%_34%]"
					src="<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer.webp' ) ); ?>"
					srcset="<?php echo esc_url( get_theme_file_uri( 'assets/images/engineer-small.webp' ) ); ?> 560w, <?php echo esc_url( get_theme_file_uri( 'assets/images/engineer.webp' ) ); ?> 1120w"
					sizes="(min-width: 768px) 78vw, 100vw" width="1120" height="840" alt="" fetchpriority="high">
			<?php endif; ?>
		</div>
		<div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-72 bg-linear-to-b from-black/65 via-transparent via-45% to-deep md:h-full md:bg-linear-to-r md:from-deep md:from-20% md:via-black/70 md:via-49% md:to-black/10"></div>
		<div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 hidden h-28 bg-linear-to-b from-black/65 to-transparent md:block"></div>
		<div class="mx-auto flex w-full max-w-[1440px] flex-col justify-end px-4 pt-60 pb-20 md:min-h-[clamp(36rem,77svh,54rem)] md:px-6 md:pt-36 md:pb-24 lg:px-10 lg:pb-28">
			<h1 id="about-hero-title" class="max-w-[15ch] font-serif text-[clamp(2.65rem,5.3vw,5.6rem)] leading-[1.02] font-medium tracking-[-0.045em] text-balance">
				<?php echo $vi ? 'Vật tư công nghiệp cho sản xuất điện tử' : 'Industrial materials for electronics manufacturing'; ?>
			</h1>
			<p class="mt-6 max-w-[46ch] leading-relaxed text-white/95">
				<?php echo $vi ? 'SHL Vina cung cấp vật liệu và thiết bị phụ trợ, đồng thời hỗ trợ doanh nghiệp chọn sản phẩm phù hợp cho quy trình sản xuất và lắp ráp.' : 'SHL Vina supplies industrial materials and equipment and helps manufacturers select products for their production and assembly processes.'; ?>
			</p>
		</div>
	</section>

	<section class="relative -mt-6 rounded-t-[1.5rem] bg-[#f7f5ef] py-[clamp(4rem,8vw,8rem)] md:-mt-8 md:rounded-t-[2rem]" aria-labelledby="about-intro-title">
		<div class="mx-auto grid w-full max-w-[1440px] gap-6 px-4 md:grid-cols-[0.85fr_1.15fr] md:gap-16 md:px-6 lg:px-10">
			<h2 id="about-intro-title" class="font-serif text-section font-medium"><?php the_title(); ?></h2>
			<div class="max-w-[58ch] space-y-5 text-[clamp(1.05rem,1.4vw,1.375rem)] leading-relaxed md:pt-9 [&_a]:underline">
				<?php if ( post_password_required() || '' !== trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
					<?php the_content(); ?>
				<?php elseif ( $vi ) : ?>
					<p>Công ty TNHH Thương mại SHL Vina được thành lập ngày 3 tháng 10 năm 2016 với 100% vốn đầu tư từ Hàn Quốc.</p>
					<p>Công ty cung cấp vật liệu silicone, vật liệu hàn và nhựa resin dùng trong sản xuất linh kiện và thiết bị điện tử. Danh mục thiết bị gồm máy UV-LED và IR-LED phục vụ các công đoạn sản xuất.</p>
				<?php else : ?>
					<p>SHL Vina Trading Co., Ltd. was founded on 3 October 2016, entirely with investment from South Korea.</p>
					<p>We supply silicone, soldering materials and resins for the manufacture of electronic components and devices. Our equipment range includes UV-LED and IR-LED systems for the production line.</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="bg-deep py-[clamp(4rem,7.5vw,7.5rem)] text-white" aria-labelledby="about-support-title">
		<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10">
			<h2 id="about-support-title" class="max-w-[22ch] font-serif text-section font-medium text-balance"><?php echo $vi ? 'Hỗ trợ kỹ thuật theo nhu cầu sản xuất' : 'Technical support for your production process'; ?></h2>
			<div class="mt-9 grid gap-8 md:mt-16 md:grid-cols-3 md:gap-10 lg:gap-16">
				<div class="border-t border-white/35 pt-5">
					<h3 class="font-serif text-card font-medium"><?php echo $vi ? 'Tư vấn chọn vật liệu' : 'Product selection'; ?></h3>
					<p class="mt-3 max-w-[39ch] text-white/85"><?php echo $vi ? 'Chúng tôi giúp bạn chọn nhóm vật liệu phù hợp với yêu cầu của từng ứng dụng.' : 'We help you choose a material group that suits the requirements of your application.'; ?></p>
				</div>
				<div class="border-t border-white/35 pt-5">
					<h3 class="font-serif text-card font-medium"><?php echo $vi ? 'Mẫu và thử nghiệm' : 'Samples and testing'; ?></h3>
					<p class="mt-3 max-w-[39ch] text-white/85"><?php echo $vi ? 'Khi cần đánh giá sản phẩm, bạn có thể yêu cầu mẫu và hỗ trợ thử nghiệm trong quy trình của mình.' : 'When you need to evaluate a product, we provide samples and help you test it in your process.'; ?></p>
				</div>
				<div class="border-t border-white/35 pt-5">
					<h3 class="font-serif text-card font-medium"><?php echo $vi ? 'Hỗ trợ lắp đặt' : 'Installation support'; ?></h3>
					<p class="mt-3 max-w-[39ch] text-white/85"><?php echo $vi ? 'Theo yêu cầu, chúng tôi hỗ trợ lắp đặt máy kiểm tra keo và thiết bị UV.' : 'On request, we help install adhesive inspection machines and UV equipment.'; ?></p>
				</div>
			</div>
		</div>
	</section>

	<?php if ( $partners ) : ?>
		<section class="bg-surface py-[clamp(4rem,7.5vw,7.5rem)]" aria-labelledby="about-partners-title">
			<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10">
				<h2 id="about-partners-title" class="font-serif text-section font-medium"><?php echo $vi ? 'Đối tác của chúng tôi' : 'Our partners'; ?></h2>
				<ul class="mt-8 flex flex-wrap border-t border-l border-line md:mt-12">
					<?php foreach ( $partners as $file => $name ) : ?>
						<li class="flex grow basis-1/2 flex-col items-center justify-center gap-3 border-r border-b border-line px-4 py-6 sm:basis-1/3 md:py-9 lg:basis-1/4">
							<img class="h-16 w-32 max-w-full object-contain mix-blend-multiply md:h-20 md:w-40"
								src="<?php echo esc_url( get_theme_file_uri( 'assets/images/partners/' . $file ) ); ?>"
								alt="" width="320" height="200" loading="lazy" decoding="async">
							<span class="text-center text-sm text-muted"><?php echo esc_html( $name ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<section class="bg-panel py-[clamp(4rem,7vw,7rem)]" aria-labelledby="about-cta-title">
		<div class="mx-auto flex w-full max-w-[1440px] flex-wrap items-end justify-between gap-8 px-4 md:px-6 lg:px-10">
			<h2 id="about-cta-title" class="max-w-[20ch] font-serif text-section font-medium text-balance"><?php echo $vi ? 'Bạn đang tìm vật liệu cho một ứng dụng cụ thể?' : 'Looking for a material for a specific application?'; ?></h2>
			<div class="flex flex-wrap items-center gap-x-7 gap-y-3">
				<?php if ( $contact_url ) : ?>
					<a class="inline-flex min-h-[46px] items-center gap-3 rounded-full bg-brand px-5 py-3 text-sm font-semibold text-white hover:bg-brand-hover" href="<?php echo esc_url( $contact_url ); ?>"><?php echo $vi ? 'Liên hệ tư vấn' : 'Contact us'; ?> <span class="arrow arrow--diagonal" aria-hidden="true"></span></a>
				<?php endif; ?>
				<?php if ( $catalog_url ) : ?>
					<a class="inline-flex min-h-[46px] items-center gap-2 text-sm font-semibold underline underline-offset-4" href="<?php echo esc_url( $catalog_url ); ?>"><?php echo $vi ? 'Khám phá sản phẩm' : 'Explore products'; ?> <span class="arrow" aria-hidden="true"></span></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>

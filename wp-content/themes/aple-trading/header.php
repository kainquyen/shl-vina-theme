<!doctype html>
<html class="motion-reduce:scroll-auto!" <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<?php
$body_layout = is_404() ? 'bg-white' : 'bg-page';
$header_menu = wp_get_nav_menu_object( 'Header Menu' );
?>
<body <?php body_class( 'font-sans text-body text-ink ' . $body_layout ); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text skip-link" href="#main-content">Skip to content</a>
<?php if ( is_404() ) : ?>
	<div class="flex min-h-[calc(100dvh-var(--wp-admin--admin-bar--height,0px))] flex-col">
<?php endif; ?>
<header class="sticky top-0 z-10 border-b border-line bg-surface transition-colors motion-reduce:transition-none in-[.error404]:border-transparent in-[.error404]:bg-white"
	data-site-header<?php if ( is_front_page() || is_page_template( 'template-contact.php' ) ) : ?> data-overlay-header<?php endif; ?>>
	<div class="mx-auto w-full max-w-[1440px] px-4 md:px-6 lg:px-10 grid min-h-16 grid-cols-[1fr_auto]
		max-[901px]:grid-rows-[minmax(64px,auto)] items-center gap-x-2 min-[901px]:min-h-[76px] min-[901px]:gap-x-8
		min-[901px]:grid-cols-[auto_minmax(0,1fr)]">
		<a class="inline-flex max-w-full justify-self-start" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img class="h-13 w-auto max-w-full object-contain min-[901px]:h-16" data-header-logo
				src="<?php echo esc_url( get_theme_file_uri( 'assets/images/main logo.png' ) ); ?>"
				alt="APLE Trading Thai CO., Ltd. — Homepage" width="1668" height="943" decoding="async">
		</a>
		<button type="button" class="group inline-flex size-11 shrink-0 items-center justify-center rounded-full border col-start-2 row-start-1 self-center min-[901px]:hidden" aria-controls="primary-navigation" aria-expanded="false" data-menu-toggle hidden>
			<span class="screen-reader-text">Main menu</span>
			<svg class="lucide lucide-menu shrink-0 size-5 group-aria-expanded:hidden"
				xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
				stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
				<path d="M4 5h16" />
				<path d="M4 12h16" />
				<path d="M4 19h16" />
			</svg>
			<svg class="lucide lucide-x shrink-0 hidden size-5 group-aria-expanded:block"
				xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
				stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
				<path d="M18 6 6 18" />
				<path d="m6 6 12 12" />
			</svg>
		</button>
		<nav id="primary-navigation" class="site-navigation col-span-full min-w-0 pt-[0.45rem] pb-3 min-[901px]:col-span-1 min-[901px]:py-0 [&>ul]:grid
			min-[901px]:[&>ul]:flex min-[901px]:[&>ul]:flex-wrap min-[901px]:[&>ul]:items-center min-[901px]:[&>ul]:justify-end min-[901px]:[&>ul]:gap-x-[clamp(1rem,2.4vw,2.1rem)] [&>ul]:gap-y-1
			[&_li]:relative [&_a]:block [&_a]:min-w-0 [&_a]:py-[0.6rem] [&_a]:text-[0.9rem] [&_a]:font-semibold [&_a]:wrap-anywhere [&_a]:no-underline
			[&_a:hover]:underline [&_a:hover]:underline-offset-[5px] min-[901px]:[&_a]:py-[0.45rem]" aria-label="Primary Menu">
			<?php if ( $header_menu || has_nav_menu( 'primary' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'menu'           => $header_menu ? $header_menu->term_id : 0,
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => false,
					)
				);
				?>
			<?php else : ?>
				<ul>
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'categories' ) ); ?>">Products</a></li>
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'about' ) ); ?>">About</a></li>
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'services' ) ); ?>">Services</a></li>
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'news-events' ) ); ?>">News & Events</a></li>
					<li><a href="<?php echo esc_url( aple_trading_section_url( 'contact' ) ); ?>">Contact</a></li>
				</ul>
			<?php endif; ?>
		</nav>
		<template data-submenu-control>
			<button type="button" class="group inline-flex size-9 shrink-0 items-center justify-center rounded-full hover:bg-current/10" data-submenu-toggle aria-expanded="false">
				<svg class="size-4 group-aria-expanded:rotate-180" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>
			</button>
		</template>
		<!-- <button type="button" class="inline-flex min-h-11 min-w-11 items-center justify-center gap-2 justify-self-end
			rounded-full border px-3 text-[0.78rem] font-semibold whitespace-nowrap hover:bg-panel
			max-[901px]:col-start-2 max-[901px]:row-start-1 min-[901px]:min-h-[46px] min-[901px]:px-[1.15rem] min-[901px]:text-[0.84rem]"
			aria-haspopup="dialog" aria-controls="product-search-dialog" data-product-search-open hidden>
			<span class="max-[360px]:sr-only">Search</span>
			<svg class="lucide lucide-search shrink-0 size-4"
				xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
				stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
				<path d="m21 21-4.34-4.34" />
				<circle cx="11" cy="11" r="8" />
			</svg>
		</button> -->
	</div>
</header>

<?php get_template_part( 'template-parts/product-search' ); ?>

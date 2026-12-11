<?php get_header(); ?>

<main id="main-content" class="mx-auto w-full max-w-[1440px] px-4 py-8 md:px-6 lg:px-10
	[&_article+article]:mt-8 [&_a]:text-brand [&_a]:underline
	[&_h1]:font-serif [&_h1]:text-[clamp(2.35rem,4vw,4rem)] [&_h1]:leading-[1.1] [&_h1]:font-medium
	[&_h2]:font-serif [&_h2]:text-section [&_h2]:font-medium [&_h2]:text-balance
	[&_h3]:font-serif [&_h3]:text-card [&_h3]:font-medium" tabindex="-1">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php if ( is_singular() ) : ?>
					<?php the_title( '<h1>', '</h1>' ); ?>
				<?php else : ?>
					<?php the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
				<?php endif; ?>

				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
			</article>
		<?php endwhile; ?>

		<?php the_posts_navigation(); ?>
	<?php else : ?>
		<p>No content found.</p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>

<?php get_header(); ?>

<main id="primary" class="site-container site-content">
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
		<p><?php esc_html_e( 'No content found.', 'shl-vina' ); ?></p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>

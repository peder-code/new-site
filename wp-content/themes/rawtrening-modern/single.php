<?php
/**
 * Single post template.
 *
 * @package RawtreningModern
 */

get_header();
?>
<main id="main-content" class="site-main section">
	<div class="container content-layout">
		<div>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'article-single' ); ?>>
					<header class="entry-header">
						<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
						<h1><?php the_title(); ?></h1>
					</header>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="article-image"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<div class="entry-content"><?php the_content(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>
		<aside>
			<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
				<?php dynamic_sidebar( 'blog-sidebar' ); ?>
			<?php endif; ?>
		</aside>
	</div>
</main>
<?php
get_footer();

<?php
/**
 * Archive template.
 *
 * @package RawtreningModern
 */

get_header();
?>
<main id="main-content" class="site-main section">
	<div class="container">
		<header class="page-header">
			<h1><?php the_archive_title(); ?></h1>
			<?php the_archive_description( '<p class="lead">', '</p>' ); ?>
		</header>
		<div class="post-grid">
			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'template-parts/content/content', 'post-card' ); ?>
				<?php endwhile; ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			<?php endif; ?>
		</div>
		<?php the_posts_pagination(); ?>
	</div>
</main>
<?php
get_footer();

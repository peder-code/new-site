<?php
/**
 * Fallback template.
 *
 * @package RawtreningModern
 */

get_header();
?>
<main id="main-content" class="site-main container section">
	<?php if ( have_posts() ) : ?>
		<header class="page-header">
			<h1><?php single_post_title(); ?></h1>
		</header>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content/content', get_post_type() );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();

<?php
/**
 * Page template.
 *
 * @package RawtreningModern
 */

get_header();
?>
<main id="main-content" class="site-main section">
	<div class="container narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class( 'page-content' ); ?>>
				<header class="entry-header">
					<h1><?php the_title(); ?></h1>
				</header>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();

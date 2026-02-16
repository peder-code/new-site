<?php
/**
 * Generic content fallback.
 *
 * @package RawtreningModern
 */
?>
<article <?php post_class( 'card' ); ?>>
	<div class="card-body">
		<h2 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<?php the_excerpt(); ?>
	</div>
</article>

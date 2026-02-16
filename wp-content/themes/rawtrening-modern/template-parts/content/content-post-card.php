<?php
/**
 * Post card.
 *
 * @package RawtreningModern
 */
?>
<article <?php post_class( 'card' ); ?>>
	<a href="<?php the_permalink(); ?>" class="card-media" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'rawtrening-card' ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/placeholder.svg' ); ?>" alt="" loading="lazy">
		<?php endif; ?>
	</a>
	<div class="card-body">
		<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
		<h2 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
		<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Les mer', 'rawtrening-modern' ); ?></a>
	</div>
</article>

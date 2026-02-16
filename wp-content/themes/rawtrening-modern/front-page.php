<?php
/**
 * Front page template.
 *
 * @package RawtreningModern
 */

get_header();
$hero_title    = get_post_meta( get_the_ID(), 'hero_title', true );
$hero_subtitle = get_post_meta( get_the_ID(), 'hero_subtitle', true );
?>
<main id="main-content" class="site-main">
	<section class="hero section">
		<div class="container hero-grid">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Trening · Helse · Longevity', 'rawtrening-modern' ); ?></p>
				<h1><?php echo esc_html( $hero_title ? $hero_title : get_bloginfo( 'name' ) ); ?></h1>
				<p class="lead"><?php echo esc_html( $hero_subtitle ? $hero_subtitle : get_bloginfo( 'description' ) ); ?></p>
				<div class="button-row">
					<a class="button" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>"><?php esc_html_e( 'Book konsultasjon', 'rawtrening-modern' ); ?></a>
					<a class="button button-ghost" href="<?php echo esc_url( home_url( '/tjenester/' ) ); ?>"><?php esc_html_e( 'Se tjenester', 'rawtrening-modern' ); ?></a>
				</div>
			</div>
			<div class="hero-media">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/placeholder.svg' ); ?>" alt="" loading="eager">
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="container narrow">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="section-head">
				<h2><?php esc_html_e( 'Siste artikler', 'rawtrening-modern' ); ?></h2>
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Se alle', 'rawtrening-modern' ); ?></a>
			</div>
			<div class="post-grid">
				<?php
				$recent = new WP_Query(
					array(
						'post_type'      => 'post',
						'posts_per_page' => 3,
					)
				);
				if ( $recent->have_posts() ) :
					while ( $recent->have_posts() ) :
						$recent->the_post();
						get_template_part( 'template-parts/content/content', 'post-card' );
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();

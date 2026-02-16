<?php
/**
 * Header template.
 *
 * @package RawtreningModern
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Hopp til innhold', 'rawtrening-modern' ); ?></a>
<header class="site-header" id="site-header">
	<div class="container header-inner">
		<div class="brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-text"><?php bloginfo( 'name' ); ?></a>
			<?php endif; ?>
		</div>
		<button class="nav-toggle" aria-expanded="false" aria-controls="primary-menu">
			<span><?php esc_html_e( 'Meny', 'rawtrening-modern' ); ?></span>
		</button>
		<nav class="main-nav" aria-label="<?php esc_attr_e( 'Hovednavigasjon', 'rawtrening-modern' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'menu',
					'fallback_cb'    => 'wp_page_menu',
				)
			);
			?>
		</nav>
		<a class="button button-small" href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>"><?php esc_html_e( 'Book time', 'rawtrening-modern' ); ?></a>
	</div>
</header>

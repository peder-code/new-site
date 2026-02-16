<?php
/**
 * Footer template.
 *
 * @package RawtreningModern
 */
?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div>
			<h2 class="footer-title"><?php bloginfo( 'name' ); ?></h2>
			<p><?php bloginfo( 'description' ); ?></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Navigasjon', 'rawtrening-modern' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
		<div>
			<h3><?php esc_html_e( 'Kontakt', 'rawtrening-modern' ); ?></h3>
			<p><?php echo esc_html( get_theme_mod( 'rawtrening_address', 'Legg inn adresse i Tilpasser.' ) ); ?></p>
			<p><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', get_theme_mod( 'rawtrening_phone', '' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'rawtrening_phone', 'Legg inn telefon' ) ); ?></a></p>
			<p><a href="mailto:<?php echo esc_attr( get_theme_mod( 'rawtrening_email', '' ) ); ?>"><?php echo esc_html( get_theme_mod( 'rawtrening_email', 'Legg inn e-post' ) ); ?></a></p>
		</div>
	</div>
	<div class="container footer-bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Alle rettigheter reservert.', 'rawtrening-modern' ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

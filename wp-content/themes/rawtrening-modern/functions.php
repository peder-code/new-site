<?php
/**
 * Theme setup and helpers.
 *
 * @package RawtreningModern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const RAWTRENING_MODERN_VERSION = '1.0.0';

function rawtrening_modern_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'script', 'style', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'height' => 64, 'width' => 260, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/main.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	register_nav_menus(
		array(
			'primary' => __( 'Hovedmeny', 'rawtrening-modern' ),
			'footer'  => __( 'Bunnmeny', 'rawtrening-modern' ),
		)
	);

	add_image_size( 'rawtrening-card', 720, 520, true );
}
add_action( 'after_setup_theme', 'rawtrening_modern_setup' );

function rawtrening_modern_scripts() {
	wp_enqueue_style( 'rawtrening-modern-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'rawtrening-modern-main', get_template_directory_uri() . '/assets/css/main.css', array(), RAWTRENING_MODERN_VERSION );
	wp_enqueue_script( 'rawtrening-modern-main', get_template_directory_uri() . '/assets/js/main.js', array(), RAWTRENING_MODERN_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'rawtrening_modern_scripts' );

function rawtrening_modern_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'rawtrening_modern_excerpt_more' );

function rawtrening_modern_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'is-front-page';
	}
	return $classes;
}
add_filter( 'body_class', 'rawtrening_modern_body_classes' );

function rawtrening_modern_meta_description() {
	if ( is_singular() ) {
		$excerpt = wp_strip_all_tags( get_the_excerpt(), true );
		if ( $excerpt ) {
			echo '<meta name="description" content="' . esc_attr( wp_trim_words( $excerpt, 26 ) ) . '">';
		}
	} elseif ( is_front_page() ) {
		echo '<meta name="description" content="Raw Trening tilbyr personlig trening, helseoppfølging og longevity-fokusert coaching i et moderne, trygt miljø.">';
	}
}
add_action( 'wp_head', 'rawtrening_modern_meta_description', 1 );

function rawtrening_modern_schema_json_ld() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'HealthClub',
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
		'telephone'=> get_theme_mod( 'rawtrening_phone', '' ),
		'email'    => get_theme_mod( 'rawtrening_email', '' ),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>';
}
add_action( 'wp_head', 'rawtrening_modern_schema_json_ld', 20 );

function rawtrening_modern_register_sidebars() {
	register_sidebar(
		array(
			'name'          => __( 'Blogg Sidebar', 'rawtrening-modern' ),
			'id'            => 'blog-sidebar',
			'description'   => __( 'Widgets i sidekolonnen for blogg.', 'rawtrening-modern' ),
			'before_widget' => '<section class="widget">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'rawtrening_modern_register_sidebars' );

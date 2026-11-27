<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function pureaura_setup() {
	$locale = determine_locale();
	load_theme_textdomain( 'pureaura', get_template_directory() . '/languages' );
	load_textdomain( 'pureaura', get_template_directory() . '/languages/pureaura-' . $locale . '.mo', $locale );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary navigation', 'pureaura' ),
		)
	);

	add_image_size( 'pureaura-thumb', 480, 480, true );
}
add_action( 'after_setup_theme', 'pureaura_setup' );

function pureaura_assets() {
	$version = wp_get_theme()->get( 'Version' );

	wp_dequeue_script( 'comment-reply' );
	wp_enqueue_style( 'pureaura-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_script(
		'pureaura-main',
		get_template_directory_uri() . '/assets/main.js',
		array(),
		$version,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'pureaura_assets' );

function pureaura_nav_link_attributes( $atts, $item, $args ) {
	if ( 'primary' === $args->theme_location && in_array( 'menu-item-has-children', $item->classes, true ) ) {
		$atts['aria-haspopup'] = 'true';
		$atts['aria-expanded'] = 'false';
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'pureaura_nav_link_attributes', 10, 3 );

function pureaura_remove_emoji_script() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	add_filter( 'emoji_svg_url', '__return_empty_string' );
}
add_action( 'init', 'pureaura_remove_emoji_script' );

function pureaura_local_avatar( $avatar ) {
	return '<span class="comment-avatar" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" focusable="false"><circle cx="12" cy="8" r="3.5"></circle><path d="M5 20c0-4 3-6 7-6s7 2 7 6"></path></svg></span>';
}
add_filter( 'pre_get_avatar', 'pureaura_local_avatar' );

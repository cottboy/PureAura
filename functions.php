<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/theme-options.php';
require_once get_template_directory() . '/inc/comments.php';

function pureaura_setup() {
	load_theme_textdomain( 'pureaura', get_template_directory() . '/languages' );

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
			'primary' => esc_html__( '主导航', 'pureaura' ),
		)
	);

	add_image_size( 'pureaura-thumb', 480, 480, true );
}
add_action( 'after_setup_theme', 'pureaura_setup' );

function pureaura_assets() {
	$version = wp_get_theme()->get( 'Version' );

	// 回复输入框靠 WordPress 自带的脚本搬到被回复的评论下面，没有它点了回复只会跳到底部输入框
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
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

	// 代码复制按钮的文字先在这里翻译好再交给脚本，脚本里不写死文字
	wp_localize_script(
		'pureaura-main',
		'pureauraCodeCopy',
		array(
			'label'  => esc_html__( '复制代码', 'pureaura' ),
			'copied' => esc_html__( '已复制', 'pureaura' ),
			'failed' => esc_html__( '复制失败，请手动复制', 'pureaura' ),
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

function pureaura_nav_caret( $title, $item, $args, $depth ) {
	if ( 'primary' !== ( $args->theme_location ?? '' ) || ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $title;
	}

	return $title . '<span class="nav-caret" aria-hidden="true"></span>';
}
add_filter( 'nav_menu_item_title', 'pureaura_nav_caret', 10, 4 );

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

/**
 * 返回文章列表卡片里显示的简介文字。
 *
 * 这里不按固定字数硬剪：作者写了摘要就整段交出来，没写摘要就从正文开头取一段足够长的文字。
 * 页面上实际显示到第几个字，由样式按这一列有多宽来决定，最多显示两行，超出的部分自然收住。
 *
 * @return string
 */
function pureaura_get_post_list_excerpt() {
	$post_id = get_the_ID();
	if ( ! $post_id ) {
		return '';
	}

	$manual_excerpt = (string) get_post_field( 'post_excerpt', $post_id );
	$text           = '' !== trim( $manual_excerpt ) ? wp_strip_all_tags( $manual_excerpt ) : '';

	if ( '' === trim( $text ) ) {
		$content = (string) get_post_field( 'post_content', $post_id );
		$text    = wp_strip_all_tags( strip_shortcodes( $content ) );
	}

	$text = trim( (string) preg_replace( '/\s+/u', ' ', $text ) );

	// 后面只是多备一些字，免得整篇文章都塞进列表页；真正显示多长，到页面上按实际宽度排两行来决定
	return mb_substr( $text, 0, 600, 'UTF-8' );
}

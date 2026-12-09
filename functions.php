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

/**
 * 文章内分页：和列表底部的分页排成同一个样子——上一页、页码、省略号、下一页。
 *
 * 系统自带的文章分页要么只有一排数字、要么只有上一页下一页，两样没法同时有，页数一多就全挤在一排；
 * 所以这里按列表分页的标记自己拼一遍（只显示第一页、最后一页和当前页前后各一页，中间用省略号连着），
 * 链接地址按系统 _wp_link_page() 里同样的规则拼（普通地址加 page 参数、漂亮地址在路径末尾加页码，预览时带上预览参数）。
 *
 * 本模板没走主循环，分页用的当前页和总页数还没算好，拼之前先按当前文章重新算一遍，正文里嵌了别的文章列表时也不会被它带偏。
 *
 * @param string $aria_label 分页区域的说明文字，由调用的模板按文章页还是独立页分别传入。
 * @return string 没有分页时返回空字符串。
 */
function pureaura_post_pagination_links( $aria_label ) {
	setup_postdata( get_post() );

	global $page, $numpages, $multipage;

	if ( ! $multipage || (int) $numpages < 2 ) {
		return '';
	}

	$total   = (int) $numpages;
	$current = max( 1, min( (int) $page, $total ) );

	// 第几页的链接地址：跟系统 _wp_link_page() 同一条规则，只是这里要地址不要它返回的链接开头
	global $wp_rewrite;
	$post     = get_post();
	$page_url = function ( $number ) use ( $post, $wp_rewrite ) {
		if ( 1 === $number ) {
			$url = get_permalink( $post );
		} elseif ( ! get_option( 'permalink_structure' ) || in_array( $post->post_status, array( 'draft', 'pending' ), true ) ) {
			$url = add_query_arg( 'page', $number, get_permalink( $post ) );
		} elseif ( 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === $post->ID ) {
			$url = trailingslashit( get_permalink( $post ) ) . user_trailingslashit( $wp_rewrite->pagination_base . '/' . $number, 'single_paged' );
		} else {
			$url = trailingslashit( get_permalink( $post ) ) . user_trailingslashit( $number, 'single_paged' );
		}

		if ( is_preview() ) {
			$query_args = array();
			if ( 'draft' !== $post->post_status && isset( $_GET['preview_id'], $_GET['preview_nonce'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- 和系统 _wp_link_page() 同样只读取来拼预览地址
				$query_args['preview_id']    = sanitize_text_field( wp_unslash( $_GET['preview_id'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$query_args['preview_nonce'] = sanitize_text_field( wp_unslash( $_GET['preview_nonce'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			}
			$url = get_preview_post_link( $post, $query_args, $url );
		}

		return $url;
	};

	// 要显示的页码：第一页、最后一页、当前页前后各一页，和列表底部的分页同一种取法
	$visible = array( 1, $total );
	for ( $i = $current - 1; $i <= $current + 1; $i++ ) {
		if ( $i >= 1 && $i <= $total ) {
			$visible[] = $i;
		}
	}
	$visible = array_values( array_unique( $visible ) );
	sort( $visible );

	$links = '';
	if ( $current > 1 ) {
		$links .= '<a class="page-numbers" href="' . esc_url( $page_url( $current - 1 ) ) . '">' . esc_html__( '上一页', 'pureaura' ) . '</a>';
	}

	$previous = 0;
	foreach ( $visible as $number ) {
		if ( $previous && $number > $previous + 1 ) {
			$links .= '<span class="page-numbers dots">&hellip;</span>';
		}
		if ( $number === $current ) {
			$links .= '<span class="page-numbers current" aria-current="page">' . $number . '</span>';
		} else {
			$links .= '<a class="page-numbers" href="' . esc_url( $page_url( $number ) ) . '">' . $number . '</a>';
		}
		$previous = $number;
	}

	if ( $current < $total ) {
		$links .= '<a class="page-numbers" href="' . esc_url( $page_url( $current + 1 ) ) . '">' . esc_html__( '下一页', 'pureaura' ) . '</a>';
	}

	return '<nav class="post-page-links" aria-label="' . esc_attr( $aria_label ) . '">' . $links . '</nav>';
}

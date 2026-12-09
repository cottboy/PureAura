<?php

get_header();
?>

<article id="post-<?php echo esc_attr( get_the_ID() ); ?>" <?php post_class( 'post page' ); ?>>
	<header class="post-header">
		<h1 class="post-title"><?php echo esc_html( get_the_title() ); ?></h1>
	</header>

	<div class="post-content entry-content">
		<?php the_content(); ?>
		<?php
		// 页面内分页和列表底部的分页排成同一个样子（上一页、页码省略、下一页），拼法在 functions.php 里
		echo pureaura_post_pagination_links( esc_html__( '页面章节', 'pureaura' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已把链接和文字都转义好
		?>
	</div>

	<?php comments_template(); ?>
</article>

<?php
get_footer();

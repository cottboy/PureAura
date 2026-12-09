<?php

get_header();
?>

<article id="post-<?php echo esc_attr( get_the_ID() ); ?>" <?php post_class( 'post' ); ?>>
	<header class="post-header">
		<h1 class="post-title"><?php echo esc_html( get_the_title() ); ?></h1>

		<p class="post-meta post-header__meta">
			<?php
			// 直接从这篇文章身上取作者，不依赖当前作者：本模板没有走主循环，当前作者可能是空的，取不到作者名和头像
			$author_id     = (int) get_post_field( 'post_author', get_the_ID() );
			$author_name   = $author_id ? get_the_author_meta( 'display_name', $author_id ) : '';
			$author_avatar = $author_id ? get_avatar( $author_id, 32 ) : '';
			if ( $author_id && $author_name ) :
				?>
				<a class="post-author" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
					<?php if ( $author_avatar ) : ?>
						<span class="post-author-avatar" aria-hidden="true"><?php echo $author_avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已生成安全的头像图片 ?></span>
					<?php endif; ?>
					<?php echo esc_html( $author_name ); ?>
				</a>
			<?php else : ?>
				<span class="post-author"><?php esc_html_e( '未知作者', 'pureaura' ); ?></span>
			<?php endif; ?>

			<?php
			$categories = get_the_category();
			if ( $categories ) :
				?>
				<span aria-hidden="true">·</span>
				<span class="post-categories">
					<?php foreach ( $categories as $category ) : ?>
						<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
							<?php echo esc_html( $category->name ); ?>
						</a>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>

			<span aria-hidden="true">·</span>
			<time datetime="<?php echo esc_attr( get_the_time( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_time( 'Y.m.d' ) ); ?></time>

			<?php
			// 和评论的编辑入口走同一套 WordPress 权限判断：没权限的人这里什么都不输出
			edit_post_link(
				esc_html__( '编辑', 'pureaura' ),
				'<span aria-hidden="true">·</span><span class="edit-link">',
				'</span>',
				get_the_ID()
			);
			?>
		</p>
	</header>

	<div class="post-content entry-content">
		<?php the_content(); ?>
		<?php
		// 本模板没走主循环，分页用的当前页和总页数还没算好，调之前先按当前文章重新算一遍，正文里嵌了别的文章列表时也不会被它带偏
		setup_postdata( get_post() );
		wp_link_pages(
			array(
				'before'    => '<nav class="post-page-links" aria-label="' . esc_attr__( '文章分页', 'pureaura' ) . '">',
				'after'     => '</nav>',
				'pagelink'  => esc_html__( '第 % 页', 'pureaura' ),
			)
		);
		?>
	</div>

	<?php comments_template(); ?>
</article>

<?php
get_footer();

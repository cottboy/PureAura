<?php

get_header();
?>

<div class="site-container list-container">
	<header class="archive-header">
		<h2 class="archive-header__title"><?php esc_html_e( '搜索结果', 'pureaura' ); ?></h2>
		<p class="archive-header__description">
			<?php
			printf(
				esc_html__( '“%s”的搜索结果。', 'pureaura' ),
				esc_html( get_search_query() )
			);
			?>
		</p>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php echo esc_attr( get_the_ID() ); ?>" <?php post_class( 'post-list-item' ); ?>>
					<a class="post-list-link" href="<?php echo esc_url( get_permalink() ); ?>">
						<div class="post-list-thumb">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php
								the_post_thumbnail(
									'pureaura-thumb',
									array(
										'alt'      => get_the_title(),
										'loading'  => 'lazy',
										'decoding' => 'async',
									)
								);
								?>
							<?php else : ?>
								<div class="post-placeholder" aria-hidden="true"><?php echo esc_html( mb_substr( get_the_title(), 0, 1, 'UTF-8' ) ); ?></div>
							<?php endif; ?>
						</div>

						<div class="post-list-content">
							<h2 class="post-list-title"><?php echo esc_html( get_the_title() ); ?></h2>
							<p class="post-list-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 36, '' ) ); ?></p>
							<div class="post-list-meta">
								<?php
								// 取当前文章的作者，头像和名字都跟着这篇文章走，不跟着搜索词走
								$author_id     = (int) get_the_author_meta( 'ID' );
								$author_name   = $author_id ? get_the_author_meta( 'display_name', $author_id ) : '';
								$author_avatar = $author_id ? get_avatar( $author_id, 32 ) : '';
								if ( $author_id && $author_name ) :
									?>
									<span class="post-author">
										<?php if ( $author_avatar ) : ?>
											<span class="post-author-avatar" aria-hidden="true"><?php echo $author_avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已生成安全的头像图片 ?></span>
										<?php endif; ?>
										<span class="post-list-author-name"><?php echo esc_html( $author_name ); ?></span>
									</span>
								<?php else : ?>
									<span class="post-author"><?php esc_html_e( '未知作者', 'pureaura' ); ?></span>
								<?php endif; ?>
								<time class="post-meta" datetime="<?php echo esc_attr( get_the_time( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_time( 'Y.m.d' ) ); ?>
								</time>
							</div>
						</div>
					</a>
				</article>
			<?php endwhile; ?>
		</div>

		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'end_size'  => 1,
				'prev_text' => esc_html__( '上一页', 'pureaura' ),
				'next_text' => esc_html__( '下一页', 'pureaura' ),
			)
		);
		?>
	<?php else : ?>
		<p class="empty-state"><?php esc_html_e( '没有找到匹配的文章。', 'pureaura' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();

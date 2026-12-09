<?php
/**
 * 文章列表卡片：首页、各个归档和搜索结果页共用同一份，只写这一处，以后改卡片不用改两遍。
 *
 * 调用前当前文章已经由循环取好，这里只负责把这一张卡片画出来。
 *
 * @package PureAura
 */

$post_url = get_permalink();
?>
<article id="post-<?php echo esc_attr( get_the_ID() ); ?>" <?php post_class( 'post-list-item' ); ?>>
	<?php
	// 一张卡片只能放一个大链接，作者也要能点，所以图片和标题进文章、作者进作者页，链接不能套在一起
	?>
	<div class="post-list-link">
		<a class="post-list-thumb-link" href="<?php echo esc_url( $post_url ); ?>" aria-hidden="true" tabindex="-1">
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
		</a>

		<div class="post-list-content">
			<div class="post-list-text">
				<h2 class="post-list-title"><a href="<?php echo esc_url( $post_url ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h2>
				<p class="post-list-excerpt"><?php echo esc_html( pureaura_get_post_list_excerpt() ); ?></p>
			</div>
			<div class="post-list-meta">
				<time class="post-meta" datetime="<?php echo esc_attr( get_the_time( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_the_time( 'Y.m.d' ) ); ?>
				</time>
				<?php
				// 取当前文章的作者，名字和头像都跟着这篇文章走，不跟着网址参数或搜索词走
				$author_id     = (int) get_the_author_meta( 'ID' );
				$author_name   = $author_id ? get_the_author_meta( 'display_name', $author_id ) : '';
				$author_avatar = $author_id ? get_avatar( $author_id, 32 ) : '';
				if ( $author_id && $author_name ) :
					?>
					<a class="post-author" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
						<span class="post-list-author-name"><?php echo esc_html( $author_name ); ?></span>
						<?php if ( $author_avatar ) : ?>
							<span class="post-author-avatar" aria-hidden="true"><?php echo $author_avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已生成安全的头像图片 ?></span>
						<?php endif; ?>
					</a>
				<?php else : ?>
					<span class="post-author"><?php esc_html_e( '未知作者', 'pureaura' ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</div>
</article>

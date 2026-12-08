<?php
/**
 * 评论列表的输出方式。
 *
 * @package PureAura
 */

/**
 * 输出一条评论。
 *
 * 左边是头像，右边从上到下依次是名称、内容和时间加回复。
 * 子回复由 WordPress 自动套在本条下面，这里只管输出当前这一条。
 *
 * @param WP_Comment $comment 当前评论。
 * @param array      $args    wp_list_comments 传入的参数。
 * @param int        $depth   当前是第几层回复。
 */
function pureaura_render_comment( $comment, $args, $depth ) {
	// 让 WordPress 自带的评论函数知道现在处理的是哪条评论
	$GLOBALS['comment'] = $comment;

	// 引用和追踪引用没有头像和回复按钮，简单显示来源和引用内容
	if ( in_array( $comment->comment_type, array( 'pingback', 'trackback' ), true ) ) {
		?>
		<li id="comment-<?php echo esc_attr( $comment->comment_ID ); ?>" <?php comment_class( '', $comment ); ?>>
			<div class="comment-body comment-ping">
				<span><?php esc_html_e( '引用：', 'pureaura' ); ?></span>
				<?php echo get_comment_author_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已转义名称和链接 ?>
				<div class="comment-content">
					<?php comment_text(); ?>
				</div>
			</div>
		<?php
		return;
	}

	$avatar_size = isset( $args['avatar_size'] ) ? (int) $args['avatar_size'] : 48;
	$time        = sprintf( '%s %s', get_comment_date( 'Y-m-d', $comment ), get_comment_time( 'H:i', false, $comment ) );
	?>
	<li id="comment-<?php echo esc_attr( $comment->comment_ID ); ?>" <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent', $comment ); ?>>
		<article id="div-comment-<?php echo esc_attr( $comment->comment_ID ); ?>" class="comment-body">
			<div class="comment-avatar">
				<?php echo get_avatar( $comment, $avatar_size ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已生成安全的头像图片 ?>
			</div>
			<div class="comment-main">
				<div class="comment-author">
					<?php echo get_comment_author_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已转义名称和链接 ?>
				</div>

				<?php if ( '0' === (string) $comment->comment_approved ) : ?>
					<p class="comment-awaiting-moderation"><?php esc_html_e( '你的评论正在等待审核。', 'pureaura' ); ?></p>
				<?php endif; ?>

				<div class="comment-content">
					<?php comment_text(); ?>
				</div>

				<div class="comment-actions">
					<a class="comment-time" href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
						<time datetime="<?php echo esc_attr( get_comment_time( 'c', false, $comment ) ); ?>"><?php echo esc_html( $time ); ?></time>
					</a>
					<?php edit_comment_link( esc_html__( '编辑', 'pureaura' ), '<span class="edit-link">', '</span>' ); ?>
					<?php
					comment_reply_link(
						array_merge(
							(array) $args,
							array(
								'add_below'   => 'div-comment',
								'depth'       => $depth,
								'max_depth'   => isset( $args['max_depth'] ) ? (int) $args['max_depth'] : 0,
								'before'      => '',
								'after'       => '',
								'reply_text'  => esc_html__( '回复', 'pureaura' ),
							)
						)
					);
					?>
				</div>
			</div>
		</article>
	<?php
}

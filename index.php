<?php

get_header();
?>

<?php if ( is_home() ) : ?>
	<section class="site-container site-intro" aria-labelledby="site-intro-title">
		<h1 id="site-intro-title" class="site-intro__title"><?php echo esc_html( pureaura_get_intro_title() ); ?></h1>
		<?php if ( pureaura_get_intro_description() ) : ?>
			<p class="site-intro__description"><?php echo esc_html( pureaura_get_intro_description() ); ?></p>
		<?php endif; ?>
	</section>
<?php endif; ?>

<div class="site-container list-container">
	<?php if ( is_archive() ) : ?>
		<header class="archive-header">
			<h2 class="archive-header__title">
				<?php if ( is_category() ) : ?>
					<?php echo esc_html( sprintf( __( '分类：%s', 'pureaura' ), single_cat_title( '', false ) ) ); ?>
				<?php elseif ( is_tag() ) : ?>
					<?php echo esc_html( sprintf( __( '标签：%s', 'pureaura' ), single_tag_title( '', false ) ) ); ?>
				<?php elseif ( is_author() ) : ?>
					<?php
					// 头像放在“作者：”后面的名字左边，头像和名字都从被看的这位作者身上取，取不到名字时再用页面上现成的名字
					$archive_author_id     = (int) get_queried_object_id();
					$archive_author_name   = $archive_author_id ? (string) get_the_author_meta( 'display_name', $archive_author_id ) : '';
					$archive_author_avatar = $archive_author_id ? get_avatar( $archive_author_id, 48 ) : '';
					if ( '' === $archive_author_name ) {
						$archive_author_name = (string) get_the_author();
					}
					?>
					<span class="archive-header__author">
						<span><?php esc_html_e( '作者：', 'pureaura' ); ?></span>
						<?php if ( $archive_author_avatar ) : ?>
							<span class="archive-header__author-avatar" aria-hidden="true"><?php echo $archive_author_avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已生成安全的头像图片 ?></span>
						<?php endif; ?>
						<span><?php echo esc_html( $archive_author_name ); ?></span>
					</span>
				<?php elseif ( is_date() ) : ?>
					<?php echo esc_html( sprintf( __( '归档：%s', 'pureaura' ), get_the_date( 'F Y' ) ) ); ?>
				<?php elseif ( is_post_type_archive() ) : ?>
					<?php echo esc_html( post_type_archive_title( '', false ) ); ?>
				<?php endif; ?>
			</h2>
			<?php
			$archive_description = get_the_archive_description();
			if ( $archive_description ) :
				?>
				<div class="archive-header__description"><?php echo wp_kses_post( $archive_description ); ?></div>
			<?php endif; ?>
		</header>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<?php get_template_part( 'template-parts/post-list-item' ); ?>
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
		<p class="empty-state">
			<?php
			if ( is_home() ) {
				esc_html_e( '还没有发布文章。', 'pureaura' );
			} else {
				esc_html_e( '这个归档里没有找到文章。', 'pureaura' );
			}
			?>
		</p>
	<?php endif; ?>
</div>

<?php
get_footer();

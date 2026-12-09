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
		<p class="empty-state"><?php esc_html_e( '没有找到匹配的文章。', 'pureaura' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();

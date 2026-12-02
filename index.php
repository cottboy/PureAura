<?php

get_header();
?>

<section class="site-container site-intro" aria-labelledby="site-intro-title">
	<h1 id="site-intro-title" class="site-intro__title"><?php echo esc_html( pureaura_get_intro_title() ); ?></h1>
	<?php if ( pureaura_get_intro_description() ) : ?>
		<p class="site-intro__description"><?php echo esc_html( pureaura_get_intro_description() ); ?></p>
	<?php endif; ?>
</section>

<div class="site-container">
	<?php if ( is_archive() ) : ?>
		<header class="archive-header">
			<h2 class="archive-header__title">
				<?php if ( is_category() ) : ?>
					<?php echo esc_html( sprintf( __( '分类：%s', 'pureaura' ), single_cat_title( '', false ) ) ); ?>
				<?php elseif ( is_tag() ) : ?>
					<?php echo esc_html( sprintf( __( '标签：%s', 'pureaura' ), single_tag_title( '', false ) ) ); ?>
				<?php elseif ( is_author() ) : ?>
					<?php echo esc_html( sprintf( __( '作者：%s', 'pureaura' ), get_the_author() ) ); ?>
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
							<time class="post-meta" datetime="<?php echo esc_attr( get_the_time( DATE_W3C ) ); ?>">
								<?php echo esc_html( get_the_time( 'Y.m.d' ) ); ?>
							</time>
							<h2 class="post-list-title"><?php echo esc_html( get_the_title() ); ?></h2>
							<p class="post-list-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 36, '' ) ); ?></p>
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

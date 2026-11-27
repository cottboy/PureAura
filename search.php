<?php

get_header();
?>

<section class="site-container site-intro" aria-labelledby="site-intro-title">
	<h1 id="site-intro-title" class="site-intro__title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
	<?php if ( get_bloginfo( 'description' ) ) : ?>
		<p class="site-intro__description"><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
	<?php endif; ?>
</section>

<div class="site-container">
	<header class="archive-header">
		<h2 class="archive-header__title"><?php esc_html_e( 'Search results', 'pureaura' ); ?></h2>
		<p class="archive-header__description">
			<?php
			printf(
				esc_html__( 'Search results for “%s”.', 'pureaura' ),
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
				'prev_text' => esc_html__( 'Previous', 'pureaura' ),
				'next_text' => esc_html__( 'Next', 'pureaura' ),
			)
		);
		?>
	<?php else : ?>
		<p class="empty-state"><?php esc_html_e( 'No posts matched your search.', 'pureaura' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();

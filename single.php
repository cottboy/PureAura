<?php

get_header();
?>

<article id="post-<?php echo esc_attr( get_the_ID() ); ?>" <?php post_class( 'post' ); ?>>
	<header class="post-header">
		<?php
		$categories = get_the_category();
		if ( $categories ) :
			?>
			<div class="post-categories">
				<?php foreach ( $categories as $category ) : ?>
					<a class="category-link" href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
						<?php echo esc_html( $category->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<p class="post-meta post-header__meta">
			<time datetime="<?php echo esc_attr( get_the_time( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_time( 'Y.m.d' ) ); ?></time>
			<span aria-hidden="true"> · </span>
			<?php if ( get_the_author_meta( 'ID' ) ) : ?>
				<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php echo esc_html( get_the_author() ); ?></a>
			<?php else : ?>
				<?php esc_html_e( 'Unknown author', 'pureaura' ); ?>
			<?php endif; ?>
		</p>

		<h1 class="post-title"><?php echo esc_html( get_the_title() ); ?></h1>
	</header>

	<div class="post-content entry-content">
		<?php
		ob_start();
		the_content();
		$post_content = ob_get_clean();
		echo wp_kses_post( $post_content );
		?>
		<?php
		wp_link_pages(
			array(
				'before'    => '<nav class="post-page-links" aria-label="' . esc_attr__( 'Post pages', 'pureaura' ) . '">',
				'after'     => '</nav>',
				'pagelink'  => esc_html__( 'Page %d', 'pureaura' ),
			)
		);
		?>
	</div>

	<nav class="post-navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'pureaura' ); ?>">
		<?php
		$previous_post = get_previous_post();
		if ( $previous_post ) :
			?>
			<a class="post-navigation__link" href="<?php echo esc_url( get_permalink( $previous_post ) ); ?>" rel="prev">
				<span class="screen-reader-text"><?php esc_html_e( 'Previous post', 'pureaura' ); ?></span>
				<span><?php echo esc_html( get_the_title( $previous_post ) ); ?></span>
			</a>
		<?php endif; ?>

		<?php
		$next_post = get_next_post();
		if ( $next_post ) :
			?>
			<a class="post-navigation__link" href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" rel="next">
				<span class="screen-reader-text"><?php esc_html_e( 'Next post', 'pureaura' ); ?></span>
				<span><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
			</a>
		<?php endif; ?>
	</nav>

	<?php comments_template(); ?>
</article>

<?php
get_footer();

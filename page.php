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
		wp_link_pages(
			array(
				'before'   => '<nav class="post-page-links" aria-label="' . esc_attr__( '页面章节', 'pureaura' ) . '">',
				'after'    => '</nav>',
				'pagelink' => esc_html__( '第 %d 页', 'pureaura' ),
			)
		);
		?>
	</div>

	<?php comments_template(); ?>
</article>

<?php
get_footer();

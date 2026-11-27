<?php

get_header();
?>

<article id="post-<?php echo esc_attr( get_the_ID() ); ?>" <?php post_class( 'post page' ); ?>>
	<header class="post-header">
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
				'before'   => '<nav class="post-page-links" aria-label="' . esc_attr__( 'Page sections', 'pureaura' ) . '">',
				'after'    => '</nav>',
				'pagelink' => esc_html__( 'Page %d', 'pureaura' ),
			)
		);
		?>
	</div>

	<?php comments_template(); ?>
</article>

<?php
get_footer();

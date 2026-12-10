<?php

get_header();
?>

<?php if ( is_home() ) : ?>
	<?php
	// 介绍区三样东西（标题、说明、图片）各自能不能显示由后台勾选决定，图片还要额外选了图、图还在媒体库里；三样其实显示的都没有时整块介绍区不出现，直接显示下面的文章列表
	$intro_description  = pureaura_get_intro_description();
	$show_intro_title   = (bool) pureaura_get_option( 'intro_show_title' );
	$show_intro_desc    = (bool) pureaura_get_option( 'intro_show_description' ) && '' !== $intro_description;
	$intro_image_id     = (int) pureaura_get_option( 'intro_image_id' );
	$show_intro_image   = (bool) pureaura_get_option( 'intro_show_image' ) && $intro_image_id && wp_attachment_is_image( $intro_image_id );
	$show_intro         = $show_intro_title || $show_intro_desc || $show_intro_image;
	$intro_layout       = 'image-right' === pureaura_get_option( 'intro_layout' ) ? 'image-right' : 'image-left';
	// 后台滑块的图片大小是百分比（0%~100%，桌面端和手机端分开存）：桌面端拿去算图片列的宽度（50% 时两边一样宽），手机端拿去算图片占整行的宽度
	$intro_image_size        = max( 0, min( 100, (int) pureaura_get_option( 'intro_image_size' ) ) );
	$intro_image_size_mobile = max( 0, min( 100, (int) pureaura_get_option( 'intro_image_size_mobile' ) ) );
	?>
	<?php if ( $show_intro ) : ?>
	<section class="site-container site-intro<?php echo $show_intro_image ? ' site-intro--with-image site-intro--' . esc_attr( $intro_layout ) . ( 100 === $intro_image_size ? ' site-intro--image-full' : '' ) : ''; ?>"<?php echo $show_intro_image ? ' style="--intro-image-size: ' . esc_attr( $intro_image_size ) . '; --intro-image-size-mobile: ' . esc_attr( $intro_image_size_mobile ) . '"' : ''; ?><?php echo $show_intro_title ? ' aria-labelledby="site-intro-title"' : ''; ?>>
		<?php if ( $show_intro_image ) : ?>
			<div class="site-intro__media">
				<?php echo wp_get_attachment_image( $intro_image_id, 'large', false, array( 'class' => 'site-intro__image' ) ); ?>
			</div>
		<?php endif; ?>
		<?php if ( $show_intro_title || $show_intro_desc ) : ?>
		<div class="site-intro__text">
			<?php if ( $show_intro_title ) : ?>
				<h1 id="site-intro-title" class="site-intro__title"><?php echo esc_html( pureaura_get_intro_title() ); ?></h1>
			<?php endif; ?>
			<?php if ( $show_intro_desc ) : ?>
				<p class="site-intro__description"><?php echo esc_html( $intro_description ); ?></p>
			<?php endif; ?>
		</div>
		<?php endif; ?>
	</section>
	<?php endif; ?>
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
					<span class="archive-header__author"><span><?php esc_html_e( '作者：', 'pureaura' ); ?></span><span class="archive-header__author-info"><?php if ( $archive_author_avatar ) : ?><span class="archive-header__author-avatar" aria-hidden="true"><?php echo $archive_author_avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 函数内部已生成安全的头像图片 ?></span><?php endif; ?><span class="archive-header__author-name"><?php echo esc_html( $archive_author_name ); ?></span></span></span>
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

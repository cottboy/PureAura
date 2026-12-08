<?php

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php echo esc_attr( get_bloginfo( 'charset' ) ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( '跳到正文', 'pureaura' ); ?></a>

<div class="page-sheet">

<header class="site-header">
	<div class="site-container site-header__inner">
		<?php
		$logo_image_id = (int) pureaura_get_option( 'logo_image_id' );
		$use_image     = 'image' === pureaura_get_option( 'logo_mode' ) && $logo_image_id && wp_attachment_is_image( $logo_image_id );
		?>
		<a class="site-title<?php echo $use_image ? ' site-title--image' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			if ( $use_image ) {
				echo wp_get_attachment_image(
					$logo_image_id,
					'medium',
					false,
					array(
						'class'    => 'site-logo__image',
						'alt'      => get_bloginfo( 'name' ),
						'loading'  => 'eager',
						'decoding' => 'async',
					)
				);
			} else {
				echo esc_html( get_bloginfo( 'name' ) );
			}
			?>
		</a>

		<div class="site-header__end">
			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
				<span class="screen-reader-text"><?php esc_html_e( '菜单', 'pureaura' ); ?></span>
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true" focusable="false">
					<path class="nav-toggle__line" d="M4 7h16"></path>
					<path class="nav-toggle__line" d="M4 12h16"></path>
					<path class="nav-toggle__line" d="M4 17h16"></path>
				</svg>
			</button>

			<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( '主导航', 'pureaura' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'menu_class'     => 'nav-menu',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 0,
					)
				);
				?>
			</nav>

			<button class="search-toggle" type="button" aria-expanded="false" aria-controls="site-search" aria-label="<?php esc_attr_e( '搜索', 'pureaura' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true" focusable="false">
					<circle cx="11" cy="11" r="7"></circle>
					<path d="m20 20-3.6-3.6"></path>
				</svg>
			</button>
		</div>
	</div>
</header>

<main id="main-content" class="site-main">

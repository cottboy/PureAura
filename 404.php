<?php

get_header();
?>

<section class="site-container not-found">
	<h1><?php esc_html_e( '你访问的页面不存在。', 'pureaura' ); ?></h1>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '返回首页', 'pureaura' ); ?></a>
</section>

<?php
get_footer();

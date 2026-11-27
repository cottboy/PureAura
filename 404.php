<?php

get_header();
?>

<section class="site-container not-found">
	<h1><?php esc_html_e( 'The page you are looking for could not be found.', 'pureaura' ); ?></h1>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return to the homepage', 'pureaura' ); ?></a>
</section>

<?php
get_footer();

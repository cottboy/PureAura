	</main>

	<footer class="site-footer">
		<div class="site-container site-footer__inner">
			<p class="site-copyright"><?php echo esc_html( pureaura_get_footer_text() ); ?></p>

			<a class="rss-link" href="<?php echo esc_url( get_feed_link() ); ?>" aria-label="<?php esc_attr_e( 'RSS 订阅', 'pureaura' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true" focusable="false">
					<path d="M4 11a9 9 0 0 1 9 9"></path>
					<path d="M4 4a16 16 0 0 1 16 16"></path>
					<circle cx="5" cy="19" r="1.4" fill="currentColor" stroke="none"></circle>
				</svg>
			</a>
		</div>
	</footer>

	<button class="back-to-top" type="button" aria-label="<?php esc_attr_e( '回到顶部', 'pureaura' ); ?>">
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
			<path d="m6 10 6-6 6 6"></path>
			<path d="M12 4v16"></path>
		</svg>
	</button>

	<div class="site-search" id="site-search" role="dialog" aria-modal="true" aria-labelledby="site-search-title" aria-hidden="true">
		<div class="site-search__inner">
			<h2 class="screen-reader-text" id="site-search-title"><?php esc_html_e( '搜索', 'pureaura' ); ?></h2>
			<form class="site-search__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="site-search-input"><?php esc_html_e( '搜索文章', 'pureaura' ); ?></label>
				<div class="site-search__field">
					<input class="site-search__input" id="site-search-input" type="search" name="s" placeholder="<?php esc_attr_e( '搜索文章…', 'pureaura' ); ?>" autocomplete="off">
					<button class="site-search__clear" type="button" aria-label="<?php esc_attr_e( '清空搜索', 'pureaura' ); ?>" hidden>
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false">
							<path d="m6 6 12 12"></path>
							<path d="m18 6-12 12"></path>
						</svg>
					</button>
				</div>
				<button class="site-search__submit" type="submit"><?php esc_html_e( '搜索', 'pureaura' ); ?></button>
			</form>
		</div>
	</div>

	<?php wp_footer(); ?>
</body>
</html>

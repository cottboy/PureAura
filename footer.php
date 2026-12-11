	</main>

	</div>

	<?php if ( pureaura_get_option( 'show_wave' ) ) : ?>
	<!-- 底部海浪定死在屏幕底边垫在纸层下面：平时被纸层盖住，滑到页面末尾时随纸层上滑慢慢露出来；往上拖过头弹性拉动时只拉纸层，波浪贴底不动，下面空位留出露波浪的距离 -->
	<div class="wave-layer" aria-hidden="true">
		<svg class="wave-layer__svg" viewBox="0 0 1440 320" preserveAspectRatio="none" focusable="false">
			<path class="wave-layer__crest" d="M0 64C120 36 240 36 360 64C480 92 600 92 720 64C840 36 960 36 1080 64C1200 92 1320 92 1440 64"></path>
			<path class="wave-layer__crest wave-layer__crest--soft" d="M0 96C120 68 240 68 360 96C480 124 600 124 720 96C840 68 960 68 1080 96C1200 124 1320 124 1440 96"></path>
			<path class="wave-layer__back" d="M0 128C120 88 240 88 360 128C480 168 600 168 720 128C840 88 960 88 1080 128C1200 168 1320 168 1440 128L1440 320L0 320Z"></path>
			<path class="wave-layer__mid" d="M0 180C120 140 240 140 360 180C480 220 600 220 720 180C840 140 960 140 1080 180C1200 220 1320 220 1440 180L1440 320L0 320Z"></path>
			<path class="wave-layer__front" d="M0 238C120 202 240 202 360 238C480 274 600 274 720 238C840 202 960 202 1080 238C1200 274 1320 274 1440 238L1440 320L0 320Z"></path>
		</svg>
		<span class="wave-layer__word"><?php echo esc_html( pureaura_get_wave_text() ); ?><span class="wave-layer__baseline"></span></span>
	</div>
	<div class="wave-spacer" aria-hidden="true"></div>
	<?php endif; ?>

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
				</div>
				<button class="site-search__submit" type="submit"><?php esc_html_e( '搜索', 'pureaura' ); ?></button>
			</form>
		</div>
	</div>

	<?php wp_footer(); ?>
</body>
</html>

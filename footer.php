	</main>

	<footer class="site-footer">
		<div class="site-container site-footer__inner">
			<p class="site-copyright">
				<?php
				printf(
					esc_html__( '© %1$s %2$s', 'pureaura' ),
					esc_html( wp_date( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>

			<a class="rss-link" href="<?php echo esc_url( get_feed_link() ); ?>" aria-label="<?php esc_attr_e( 'RSS feed', 'pureaura' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true" focusable="false">
					<path d="M4 11a9 9 0 0 1 9 9"></path>
					<path d="M4 4a16 16 0 0 1 16 16"></path>
					<circle cx="5" cy="19" r="1.4" fill="currentColor" stroke="none"></circle>
				</svg>
			</a>
		</div>
	</footer>

	<button class="back-to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'pureaura' ); ?>" hidden>
		<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
			<path d="m6 10 6-6 6 6"></path>
			<path d="M12 4v16"></path>
		</svg>
	</button>

	<?php wp_footer(); ?>
</body>
</html>

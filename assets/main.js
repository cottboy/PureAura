(() => {
	const header = document.querySelector('.site-header');
	const backToTop = document.querySelector('.back-to-top');
	const progress = document.querySelector('.reading-progress');
	const content = document.querySelector('.post-content');
	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	const updateScroll = () => {
		const scrollTop = window.scrollY;
		header?.classList.toggle('is-glass', scrollTop > 40);

		if (backToTop) {
			backToTop.hidden = scrollTop <= 800;
			if (!backToTop.hidden) requestAnimationFrame(() => backToTop.classList.add('is-visible'));
			else backToTop.classList.remove('is-visible');
		}

		if (progress && content) {
			const start = content.offsetTop;
			const distance = Math.max(content.offsetHeight - window.innerHeight, 1);
			const value = Math.min(100, Math.max(0, ((scrollTop - start) / distance) * 100));
			progress.style.setProperty('--reading-progress', `${value}%`);
		}
	};

	backToTop?.addEventListener('click', () => {
		window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
	});

	window.addEventListener('scroll', updateScroll, { passive: true });
	window.addEventListener('resize', updateScroll);
	updateScroll();
})();

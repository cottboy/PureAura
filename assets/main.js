(() => {
	const header = document.querySelector('.site-header');
	const backToTop = document.querySelector('.back-to-top');
	const progress = document.querySelector('.reading-progress');
	const content = document.querySelector('.post-content');
	const nav = document.querySelector('.site-nav');
	const mobileMenu = window.matchMedia('(max-width: 719px)');
	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const closeMenus = (except = null) => {
		nav?.querySelectorAll('.is-open').forEach((item) => {
			if (item === except) return;
			item.classList.remove('is-open');
			item.querySelector(':scope > a')?.setAttribute('aria-expanded', 'false');
		});
	};
	nav?.addEventListener('click', (event) => {
		const link = event.target.closest('.menu-item-has-children > a');
		if (!link || !mobileMenu.matches) return;
		event.preventDefault();
		const item = link.parentElement;
		const open = item.classList.toggle('is-open');
		link.setAttribute('aria-expanded', String(open));
		closeMenus(open ? item : null);
	});
	const updateMenuState = (event) => {
		if (mobileMenu.matches) return;
		const item = event.target.closest('.menu-item-has-children');
		if (!item) return;
		const open = event.type === 'focusin' || item.contains(event.relatedTarget);
		item.classList.toggle('is-open', open);
		item.querySelector(':scope > a')?.setAttribute('aria-expanded', String(open));
	};
	nav?.addEventListener('focusin', updateMenuState);
	nav?.addEventListener('focusout', updateMenuState);
	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') closeMenus();
	});
	mobileMenu.addEventListener('change', () => closeMenus());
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

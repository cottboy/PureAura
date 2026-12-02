(() => {
	const header = document.querySelector('.site-header');
	const backToTop = document.querySelector('.back-to-top');
	const nav = document.querySelector('.site-nav');
	const searchToggle = document.querySelector('.search-toggle');
	const searchOverlay = document.querySelector('.site-search');
	const searchInput = document.querySelector('.site-search__input');
	const searchClose = document.querySelector('.site-search__close');
	const mobileMenu = window.matchMedia('(max-width: 719px)');
	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	const syncHeaderMenu = () => {
		header?.classList.toggle('is-menu-open', !!nav?.querySelector('.is-open'));
	};

	const closeMenus = (except = null) => {
		nav?.querySelectorAll('.is-open').forEach((item) => {
			if (except && (item === except || item.contains(except))) return;
			item.classList.remove('is-open');
			item.querySelector(':scope > a')?.setAttribute('aria-expanded', 'false');
		});
		syncHeaderMenu();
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
		syncHeaderMenu();
	};
	nav?.addEventListener('focusin', updateMenuState);
	nav?.addEventListener('focusout', updateMenuState);

	document.addEventListener('click', (event) => {
		if (!nav || nav.contains(event.target)) return;
		closeMenus();
	});

	const isSearchOpen = () => !!searchOverlay?.classList.contains('is-open');
	let lastFocus = null;

	const openSearch = () => {
		if (!searchOverlay) return;
		lastFocus = document.activeElement;
		closeMenus();
		searchOverlay.classList.add('is-open');
		searchOverlay.setAttribute('aria-hidden', 'false');
		searchToggle?.setAttribute('aria-expanded', 'true');
		document.body.classList.add('is-search-open');
		window.setTimeout(() => {
			if (isSearchOpen()) searchInput?.focus();
		}, 60);
	};

	const closeSearch = () => {
		if (!searchOverlay) return;
		searchOverlay.classList.remove('is-open');
		searchOverlay.setAttribute('aria-hidden', 'true');
		searchToggle?.setAttribute('aria-expanded', 'false');
		document.body.classList.remove('is-search-open');
		if (lastFocus instanceof HTMLElement) lastFocus.focus();
	};

	searchToggle?.addEventListener('click', openSearch);
	searchClose?.addEventListener('click', closeSearch);
	searchOverlay?.addEventListener('click', (event) => {
		if (event.target === searchOverlay) closeSearch();
	});

	const searchFocusables = () => [searchClose, searchInput, searchOverlay?.querySelector('.site-search__submit')].filter(Boolean);

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			if (isSearchOpen()) closeSearch();
			else closeMenus();
			return;
		}

		if (event.key === 'Tab' && isSearchOpen()) {
			const focusables = searchFocusables();
			if (!focusables.length) return;
			const first = focusables[0];
			const last = focusables[focusables.length - 1];
			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			} else if (!searchOverlay.contains(document.activeElement)) {
				event.preventDefault();
				first.focus();
			}
		}
	});

	mobileMenu.addEventListener('change', () => closeMenus());

	const updateScroll = () => {
		const scrollTop = window.scrollY;
		header?.classList.toggle('is-glass', scrollTop > 40);
		if (backToTop) {
			backToTop.classList.toggle('is-visible', scrollTop > 80);
		}
	};
	backToTop?.addEventListener('click', () => {
		window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
	});
	window.addEventListener('scroll', updateScroll, { passive: true });
	window.addEventListener('resize', updateScroll);
	updateScroll();
})();

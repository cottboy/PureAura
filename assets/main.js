(() => {
	const header = document.querySelector('.site-header');
	const backToTop = document.querySelector('.back-to-top');
	const nav = document.querySelector('.site-nav');
	const navToggle = document.querySelector('.nav-toggle');
	const searchToggle = document.querySelector('.search-toggle');
	const searchOverlay = document.querySelector('.site-search');
	const searchInput = document.querySelector('.site-search__input');
	const searchClose = document.querySelector('.site-search__close');
	const mobileMenu = window.matchMedia('(max-width: 719px)');
	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	const setNavOpen = (open) => {
		header?.classList.toggle('is-nav-open', open);
		navToggle?.setAttribute('aria-expanded', String(open));
	};

	const closeMenus = (except = null) => {
		nav?.querySelectorAll('.is-open').forEach((item) => {
			if (except && (item === except || item.contains(except))) return;
			item.classList.remove('is-open');
			item.querySelector(':scope > a')?.setAttribute('aria-expanded', 'false');
		});
	};

	navToggle?.addEventListener('click', () => {
		const open = !header?.classList.contains('is-nav-open');
		setNavOpen(open);
		if (open) closeMenus();
	});

	nav?.addEventListener('click', (event) => {
		const link = event.target.closest('.menu-item-has-children > a');
		if (!link || !mobileMenu.matches) return;
		event.preventDefault();
		const item = link.parentElement;
		const open = item.classList.toggle('is-open');
		link.setAttribute('aria-expanded', String(open));
		// 收起某一项时只收它下面的层级，上级保持展开
		closeMenus(item);
	});

	// 三级及更深的面板默认向右展开，右侧空间不够时给父项加上 opens-left 翻到左边
	const placeFlyout = (item) => {
		if (mobileMenu.matches || !item) return;
		const sub = item.querySelector(':scope > .sub-menu');
		const panel = item.closest('.sub-menu');
		if (!sub || !panel) return;
		// 右侧至少要有“10px 间隙 + 面板宽度 + 8px 余量”才向右展开，并排除滚动条宽度
		const space = document.documentElement.clientWidth - panel.getBoundingClientRect().right;
		item.classList.toggle('opens-left', space < sub.offsetWidth + 18);
	};

	const updateMenuState = (event) => {
		if (mobileMenu.matches) return;
		const item = event.target.closest('.menu-item-has-children');
		if (!item) return;
		const open = event.type === 'focusin' || item.contains(event.relatedTarget);
		item.classList.toggle('is-open', open);
		item.querySelector(':scope > a')?.setAttribute('aria-expanded', String(open));
		if (open) placeFlyout(item);
	};
	nav?.addEventListener('focusin', updateMenuState);
	nav?.addEventListener('focusout', updateMenuState);
	nav?.addEventListener('pointerover', (event) => {
		placeFlyout(event.target.closest('.menu-item-has-children'));
	});

	document.addEventListener('click', (event) => {
		if (nav?.contains(event.target) || navToggle?.contains(event.target)) return;
		closeMenus();
		setNavOpen(false);
	});

	const isSearchOpen = () => !!searchOverlay?.classList.contains('is-open');
	let lastFocus = null;

	const openSearch = () => {
		if (!searchOverlay) return;
		lastFocus = document.activeElement;
		closeMenus();
		setNavOpen(false);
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
		// 顶栏是 sticky，直接聚焦会让浏览器把页面滚回顶部，必须禁止滚动
		if (lastFocus instanceof HTMLElement) lastFocus.focus({ preventScroll: true });
	};

	searchToggle?.addEventListener('click', openSearch);
	searchClose?.addEventListener('click', closeSearch);
	searchOverlay?.addEventListener('click', (event) => {
		if (event.target === searchOverlay) closeSearch();
	});

	const searchFocusables = () => [searchClose, searchInput, searchOverlay?.querySelector('.site-search__submit')].filter(Boolean);

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			if (isSearchOpen()) {
				closeSearch();
				return;
			}
			closeMenus();
			if (header?.classList.contains('is-nav-open')) {
				setNavOpen(false);
				navToggle?.focus();
			}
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

	mobileMenu.addEventListener('change', () => {
		closeMenus();
		setNavOpen(false);
		nav?.querySelectorAll('.opens-left').forEach((item) => item.classList.remove('opens-left'));
	});

	const updateScroll = () => {
		const scrollTop = window.scrollY;
		header?.classList.toggle('is-scrolled', scrollTop > 40);
		if (backToTop) {
			backToTop.classList.toggle('is-visible', scrollTop > 40);
		}
	};
	backToTop?.addEventListener('click', () => {
		window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
	});
	window.addEventListener('scroll', updateScroll, { passive: true });
	window.addEventListener('resize', updateScroll);
	updateScroll();
})();

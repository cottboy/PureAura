(() => {
	const header = document.querySelector('.site-header');
	const pageSheet = document.querySelector('.page-sheet');
	const backToTop = document.querySelector('.back-to-top');
	const nav = document.querySelector('.site-nav');
	const navToggle = document.querySelector('.nav-toggle');
	const searchToggle = document.querySelector('.search-toggle');
	const searchOverlay = document.querySelector('.site-search');
	const searchInput = document.querySelector('.site-search__input');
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
		// 右侧至少要有“5px 间隙 + 面板宽度 + 8px 余量”才向右展开，并排除滚动条宽度
		const space = document.documentElement.clientWidth - panel.getBoundingClientRect().right;
		item.classList.toggle('opens-left', space < sub.offsetWidth + 13);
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
		// 淡入刚开始时层还未被浏览器视为可见，等一帧后再聚焦输入框
		window.setTimeout(() => {
			if (isSearchOpen()) searchInput?.focus({ preventScroll: true });
		}, 60);
	};

	const closeSearch = () => {
		if (!searchOverlay) return;
		searchOverlay.classList.remove('is-open');
		searchOverlay.setAttribute('aria-hidden', 'true');
		searchToggle?.setAttribute('aria-expanded', 'false');
		// 顶栏是 sticky，直接聚焦会让浏览器把页面滚回顶部，必须禁止滚动
		if (lastFocus instanceof HTMLElement) lastFocus.focus({ preventScroll: true });
	};

	searchToggle?.addEventListener('click', openSearch);
	// 点到搜索框和提交按钮之外的任何位置都关闭搜索层
	searchOverlay?.addEventListener('click', (event) => {
		if (!event.target.closest('.site-search__form')) closeSearch();
	});

	const searchFocusables = () =>
		[searchInput, searchOverlay?.querySelector('.site-search__submit')].filter(Boolean);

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
			// 纸层下边进入屏幕、开始露出海浪后，按钮跟着纸层下边往上抬，始终停在纸层下边的上方，不压住海浪
			const sheetBottom = pageSheet?.getBoundingClientRect().bottom;
			const lift = sheetBottom === undefined ? 0 : Math.max(0, window.innerHeight - sheetBottom);
			backToTop.style.setProperty('--back-to-top-lift', `${lift}px`);
		}
	};
	backToTop?.addEventListener('click', () => {
		window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
	});
	window.addEventListener('scroll', updateScroll, { passive: true });
	window.addEventListener('resize', updateScroll);
	updateScroll();

	// 给每段代码右上角加两个方块叠在一起的复制图标按钮；图标的说明文字从主题翻译里来，没有翻译就不加按钮
	const codeCopyText = window.pureauraCodeCopy;
	if (codeCopyText?.label && codeCopyText?.copied) {
		// 画图标：复制是两个叠在一起的方块，成功是打勾，只用页面自己画的线条，不从外面拿图片
		const createCopyIcon = (className, shapes) => {
			const svgNS = 'http://www.w3.org/2000/svg';
			const svg = document.createElementNS(svgNS, 'svg');
			svg.setAttribute('class', className);
			svg.setAttribute('viewBox', '0 0 24 24');
			svg.setAttribute('fill', 'none');
			svg.setAttribute('stroke', 'currentColor');
			svg.setAttribute('stroke-width', '1.6');
			svg.setAttribute('stroke-linecap', 'round');
			svg.setAttribute('stroke-linejoin', 'round');
			svg.setAttribute('aria-hidden', 'true');
			svg.setAttribute('focusable', 'false');
			shapes.forEach(({ tag, attrs }) => {
				const shape = document.createElementNS(svgNS, tag);
				Object.entries(attrs).forEach(([key, value]) => shape.setAttribute(key, value));
				svg.appendChild(shape);
			});
			return svg;
		};

		const copyIconShapes = [
			{ tag: 'rect', attrs: { x: '9', y: '9', width: '13', height: '13', rx: '2' } },
			{ tag: 'path', attrs: { d: 'M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1' } },
		];
		const checkIconShapes = [
			{ tag: 'path', attrs: { d: 'M20 6 9 17l-5-5' } },
		];
		// 不安全的网址用不了剪贴板接口时，临时造一个文本框选中代码再复制，复制完就删掉
		const copyWithFallback = (text) => {
			const textarea = document.createElement('textarea');
			textarea.value = text;
			textarea.setAttribute('readonly', '');
			// 固定在屏幕外并透明，不让页面跳动；文本框只用来选中文字，内容不拼进页面
			textarea.style.position = 'fixed';
			textarea.style.top = '0';
			textarea.style.left = '0';
			textarea.style.opacity = '0';
			document.body.appendChild(textarea);
			textarea.select();
			textarea.setSelectionRange(0, text.length);
			let copied = false;
			try {
				copied = document.execCommand('copy');
			} catch {
				copied = false;
			}
			textarea.remove();
			return copied;
		};

		const copyCode = async (text) => {
			if (window.isSecureContext && navigator.clipboard?.writeText) {
				try {
					await navigator.clipboard.writeText(text);
					return true;
				} catch {
					// 剪贴板接口不让用的话走下面的兜底办法，不直接失败
				}
			}
			return copyWithFallback(text);
		};

		document.querySelectorAll('.post-content pre').forEach((pre) => {
			// 诗句不是代码，不加按钮；空代码块也没什么可复制的，跳过
			if (pre.classList.contains('wp-block-verse') || !pre.textContent.trim()) return;

			const wrap = document.createElement('div');
			wrap.className = 'post-code';

			const button = document.createElement('button');
			button.type = 'button';
			button.className = 'post-code__copy';
			button.append(
				createCopyIcon('post-code__copy-icon--copy', copyIconShapes),
				createCopyIcon('post-code__copy-icon--check', checkIconShapes)
			);
			// 图标旁边没有文字，说明文字放在按钮标签和鼠标悬停提示里
			button.setAttribute('aria-label', codeCopyText.label);
			button.title = codeCopyText.label;

			let resetTimer = null;
			button.addEventListener('click', async () => {
				window.clearTimeout(resetTimer);
				// 只复制代码块里现成的文字，不改动页面上的任何内容
				const copied = await copyCode(pre.textContent);
				const resultLabel = copied ? codeCopyText.copied : (codeCopyText.failed || codeCopyText.label);
				button.setAttribute('aria-label', resultLabel);
				button.title = resultLabel;
				button.classList.toggle('is-copied', copied);
				resetTimer = window.setTimeout(() => {
					button.setAttribute('aria-label', codeCopyText.label);
					button.title = codeCopyText.label;
					button.classList.remove('is-copied');
				}, copied ? 2000 : 3000);
			});

			pre.before(wrap);
			wrap.append(pre, button);
		});
	}
})();

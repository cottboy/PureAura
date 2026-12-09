(() => {
	const header = document.querySelector('.site-header');
	const pageSheet = document.querySelector('.page-sheet');
	const backToTop = document.querySelector('.back-to-top');
	const waveWord = document.querySelector('.wave-layer__word');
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

	// 波浪大字按这行字实际的下探深度贴住波浪层底边：不同字符往下探多少不一样（数字的圆弧、字母的尾巴、中文都不同），固定往下放多少都会让另一种字悬空或被裁，所以先量出这行字最低处离字下边多少，再把位置算准。量不到时保持样式表里原来的抬高位置，字仍然完整露出只是悬着
	const placeWaveWord = () => {
		if (!waveWord) return;
		const style = getComputedStyle(waveWord);
		const fontSize = parseFloat(style.fontSize);
		if (!fontSize) return;

		const canvas = document.createElement('canvas').getContext('2d');
		if (!canvas) return;
		canvas.font = `${style.fontWeight} ${style.fontSize} ${style.fontFamily}`;
		const metrics = canvas.measureText(waveWord.textContent || '');
		if (typeof metrics.actualBoundingBoxDescent !== 'number' || typeof metrics.fontBoundingBoxAscent !== 'number') return;

		// 字下边（行盒底边）到基线的距离：行高和字体本身的上下留白一起决定
		const lineHeight = parseFloat(style.lineHeight) || fontSize;
		const halfLeading = (lineHeight - (metrics.fontBoundingBoxAscent + metrics.fontBoundingBoxDescent)) / 2;
		const baselineFromBottom = halfLeading + metrics.fontBoundingBoxDescent;
		// 目标：这行字实际的最低处距波浪层底边只留一个零头（字号的 1%），不悬空也不被裁
		const margin = fontSize * 0.01;
		waveWord.style.bottom = `${margin - baselineFromBottom + metrics.actualBoundingBoxDescent}px`;
	};
	placeWaveWord();
	window.addEventListener('resize', placeWaveWord);
	window.addEventListener('scroll', updateScroll, { passive: true });
	window.addEventListener('resize', updateScroll);
	updateScroll();

	// 给每段代码右上角加两个方块叠在一起的复制图标按钮，按钮放进代码块开头靠右浮着占掉一个角，代码碰到就绕行；图标的说明文字从主题翻译里来，没有翻译就不加按钮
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
			svg.setAttribute('stroke-width', '2.2');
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
			// 诗句和预格式化文字不是代码（一个是给人读的诗句、一个是原样保留空格换行的普通文字），不加按钮；空代码块也没什么可复制的，跳过
			if (pre.classList.contains('wp-block-verse') || pre.classList.contains('wp-block-preformatted') || !pre.textContent.trim()) return;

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

			// 按钮放进代码块开头，靠样式浮到右上角占一个角，后面的代码碰到它自然绕行
			pre.prepend(button);
		});
	}

	// 折叠内容展开和收起时慢慢变高：原生的开关是瞬间跳动的，脚本拦下来先量好打开后的真实高度，再把高度慢慢变过去；收起反过来，动画放完才真正关上。标题里的小链接不拦，键盘按回车和空格同样走这个点击。没有脚本或不爱看动画时就按原生方式直接开关
	if (!reducedMotion) {
		document.querySelectorAll('.post-content details').forEach((item) => {
			const summary = item.querySelector(':scope > summary');
			if (!summary) return;

			summary.addEventListener('click', (event) => {
				if (event.target.closest('a') || item.dataset.animating) return;
				event.preventDefault();

				const opening = !item.open;
				// 标题本身的高度加它下边的空隙，就是动画的起点高度
				const summaryHeight = summary.offsetHeight + parseFloat(getComputedStyle(summary).marginBottom || '0');
				item.dataset.animating = 'true';

				const cleanup = () => {
					item.style.height = '';
					item.style.overflow = '';
					delete item.dataset.animating;
					item.classList.remove('is-closing');
					if (!opening) item.open = false;
				};

				if (opening) {
					// 先打开拿到完整高度（这时先不给它加 overflow，否则里面的段落下边距会被算进高度、动画放完会跳一下），同一帧里再压回起点慢慢放大，不会闪一下
					item.open = true;
					const targetHeight = item.offsetHeight;
					item.style.overflow = 'hidden';
					item.style.height = `${summaryHeight}px`;
					const animation = item.animate(
						[
							{ height: `${summaryHeight}px` },
							{ height: `${targetHeight}px` },
						],
						{ duration: 320, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
					);
					animation.finished.then(cleanup, cleanup);
				} else {
					// 收起先量好当前真实高度、把箭头转回去，高度收到标题处再真正关上
					const startHeight = item.offsetHeight;
					item.classList.add('is-closing');
					item.style.overflow = 'hidden';
					item.style.height = `${startHeight}px`;
					const animation = item.animate(
						[
							{ height: `${startHeight}px` },
							{ height: `${summaryHeight}px` },
						],
						{ duration: 280, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' }
					);
					animation.finished.then(cleanup, cleanup);
				}
			});
		});
	}

	// 文章里的下拉选择换成主题自己的菜单：系统那个灰白弹窗的样式改不了，干脆不用它。
	// 原生下拉藏起来只管存值（表单提交和选中的值照常），露出来的是按钮加选项列表，面板样子和站内菜单同一套；
	// 点选项就把值写回原生下拉并告诉表单一声「改过了」，键盘上下键、回车、Esc 都管用。没开脚本时还是原生下拉。
	const enhancedSelects = [];

	document.querySelectorAll('.post-content select').forEach((select) => {
		// 多选和本来就展开成好几行的下拉不换，保持系统自带的用法
		if (select.multiple || select.size > 1) return;

		// 包着它的字段名先留下来当按钮的读屏名，不然只念当前选项，听不出这是哪个字段
		const fieldLabel = select.closest('label')?.textContent.replace(/\s+/g, ' ').trim() || select.getAttribute('aria-label') || '';

		const wrap = document.createElement('div');
		wrap.className = 'post-select';

		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'post-select__button';
		button.setAttribute('aria-haspopup', 'listbox');
		button.setAttribute('aria-expanded', 'false');
		button.disabled = select.disabled;
		if (fieldLabel) button.setAttribute('aria-label', fieldLabel);

		const label = document.createElement('span');
		label.className = 'post-select__label';
		button.appendChild(label);

		const list = document.createElement('ul');
		list.className = 'post-select__list';
		list.setAttribute('role', 'listbox');
		list.hidden = true;

		const optionItems = [...select.options].map((option, index) => {
			const item = document.createElement('li');
			item.className = 'post-select__option' + (option.disabled ? ' is-disabled' : '');
			item.setAttribute('role', 'option');
			item.tabIndex = -1;
			item.textContent = option.textContent;
			item.dataset.index = String(index);
			list.appendChild(item);
			return item;
		});

		select.classList.add('post-select__native');
		select.before(wrap);
		wrap.append(select, button, list);

		const sync = () => {
			const selected = select.options[select.selectedIndex];
			label.textContent = selected ? selected.textContent : '';
			optionItems.forEach((item, index) => {
				const isSelected = index === select.selectedIndex;
				item.classList.toggle('is-selected', isSelected);
				item.setAttribute('aria-selected', String(isSelected));
			});
		};

		const setActive = (item) => {
			optionItems.forEach((entry) => entry.classList.toggle('is-active', entry === item));
		};

		const close = () => {
			list.hidden = true;
			button.setAttribute('aria-expanded', 'false');
		};

		const open = () => {
			if (!optionItems.length || select.disabled) return;
			enhancedSelects.forEach((entry) => entry.close());
			list.hidden = false;
			button.setAttribute('aria-expanded', 'true');
			setActive(optionItems[select.selectedIndex] || optionItems.find((item) => !item.classList.contains('is-disabled')));
		};

		const choose = (index) => {
			select.selectedIndex = index;
			sync();
			select.dispatchEvent(new Event('change', { bubbles: true }));
			close();
			button.focus();
		};

		button.addEventListener('click', (event) => {
			event.preventDefault();
			event.stopPropagation();
			if (list.hidden) {
				open();
			} else {
				close();
			}
		});

		button.addEventListener('keydown', (event) => {
			if (event.key === 'Escape' && !list.hidden) {
				close();
				return;
			}
			if (event.key !== 'ArrowDown' && event.key !== 'ArrowUp') return;
			event.preventDefault();
			open();
			(optionItems[select.selectedIndex] || optionItems[0])?.focus({ preventScroll: true });
		});

		list.addEventListener('click', (event) => {
			const item = event.target.closest('.post-select__option');
			if (!item || item.classList.contains('is-disabled')) return;
			choose(Number(item.dataset.index));
		});

		optionItems.forEach((item) => {
			item.addEventListener('mouseenter', () => setActive(item));
			item.addEventListener('focus', () => setActive(item));
		});

		list.addEventListener('keydown', (event) => {
			const enabled = optionItems.filter((item) => !item.classList.contains('is-disabled'));
			const currentIndex = enabled.indexOf(document.activeElement);
			if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
				event.preventDefault();
				const step = event.key === 'ArrowDown' ? 1 : -1;
				const next = enabled[(currentIndex + step + enabled.length) % enabled.length];
				next?.focus({ preventScroll: true });
			} else if (event.key === 'Enter' || event.key === ' ') {
				event.preventDefault();
				const item = enabled[currentIndex];
				if (item) choose(Number(item.dataset.index));
			} else if (event.key === 'Escape') {
				event.preventDefault();
				close();
				button.focus();
			} else if (event.key === 'Tab') {
				close();
			}
		});

		// 表单被重置时原生下拉的值会回去，按钮上的字跟着回去
		select.closest('form')?.addEventListener('reset', () => window.setTimeout(sync, 0));

		enhancedSelects.push({ wrap, close });
		sync();
	});

	if (enhancedSelects.length) {
		document.addEventListener('click', (event) => {
			if (!event.target.closest('.post-select')) {
				enhancedSelects.forEach((entry) => entry.close());
			}
		});
	}
})();

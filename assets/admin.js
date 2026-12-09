(() => {
	const form = document.getElementById('pureaura-settings-form');
	if (!form || !window.wp || !window.wp.media) return;

	// 每个选图控件各管各的：站点标识图片和主页图片是两个独立的选图框，互不干扰
	form.querySelectorAll('.pureaura-media-picker').forEach((picker) => {
		const input = picker.querySelector('.pureaura-media-id');
		const preview = picker.querySelector('.pureaura-media-preview');
		const selectButton = picker.querySelector('.pureaura-media-select');
		const removeButton = picker.querySelector('.pureaura-media-remove');
		if (!input || !preview || !selectButton) return;

		const setPreview = (url) => {
			preview.textContent = '';
			if (!url) {
				preview.classList.remove('has-image');
				return;
			}
			const image = document.createElement('img');
			image.className = 'pureaura-media-preview__image';
			image.src = url;
			image.alt = '';
			preview.appendChild(image);
			preview.classList.add('has-image');
		};

		let frame = null;
		selectButton.addEventListener('click', () => {
			if (!frame) {
				frame = window.wp.media({
					title: selectButton.dataset.title,
					button: { text: selectButton.dataset.button },
					library: { type: 'image' },
					multiple: false,
				});
				frame.on('select', () => {
					const attachment = frame.state().get('selection').first().toJSON();
					input.value = String(attachment.id);
					const sizes = attachment.sizes || {};
					setPreview(sizes.medium ? sizes.medium.url : attachment.url);
				});
			}
			frame.open();
		});

		removeButton?.addEventListener('click', () => {
			input.value = '0';
			setPreview('');
		});
	});

	// 图片大小滑块（桌面端、手机端各一个）：拖动时旁边立刻显示百分比，存的时候还是滑块的值
	form.querySelectorAll('input[type="range"]').forEach((sizeInput) => {
		const sizeValue = document.getElementById(`${sizeInput.id}-value`);
		if (!sizeValue) return;
		sizeInput.addEventListener('input', () => {
			sizeValue.textContent = `${sizeInput.value}%`;
		});
	});
})();

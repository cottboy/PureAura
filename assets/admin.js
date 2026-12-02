(() => {
	const form = document.getElementById('pureaura-settings-form');
	if (!form || !window.wp || !window.wp.media) return;

	const input = form.querySelector('.pureaura-media-id');
	const preview = form.querySelector('.pureaura-logo-preview');
	const selectButton = form.querySelector('.pureaura-media-select');
	const removeButton = form.querySelector('.pureaura-media-remove');
	if (!input || !preview || !selectButton) return;

	const setPreview = (url) => {
		preview.textContent = '';
		if (!url) {
			preview.classList.remove('has-image');
			return;
		}
		const image = document.createElement('img');
		image.className = 'pureaura-logo-preview__image';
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
})();

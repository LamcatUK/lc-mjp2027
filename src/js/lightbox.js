/**
 * Lightbox for [data-lightbox] > [data-lightbox-item] anchors. One shared
 * native <dialog>, built on first use. Arrow keys and Escape work; focus
 * returns to the thumbnail that opened it.
 */
export function initLightboxes() {
	const groups = document.querySelectorAll('[data-lightbox]');
	if (!groups.length) return;

	let dialog;
	let img;
	let items = [];
	let index = 0;
	let opener = null;

	const build = () => {
		dialog = document.createElement('dialog');
		dialog.className = 'lightbox';
		dialog.setAttribute('aria-label', 'Image viewer');
		dialog.innerHTML = `
			<div class="lightbox__stage"><img class="lightbox__img" alt=""></div>
			<button type="button" class="lightbox__btn lightbox__close" aria-label="Close"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
			<button type="button" class="lightbox__btn lightbox__prev" aria-label="Previous"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 5-7 7 7 7"/></svg></button>
			<button type="button" class="lightbox__btn lightbox__next" aria-label="Next"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 5 7 7-7 7"/></svg></button>`;
		document.body.appendChild(dialog);
		img = dialog.querySelector('.lightbox__img');
		dialog.querySelector('.lightbox__close').addEventListener('click', () => dialog.close());
		dialog.querySelector('.lightbox__prev').addEventListener('click', () => show(index - 1));
		dialog.querySelector('.lightbox__next').addEventListener('click', () => show(index + 1));
		dialog.addEventListener('click', (e) => { if (e.target === dialog || e.target.classList.contains('lightbox__stage')) dialog.close(); });
		dialog.addEventListener('keydown', (e) => {
			if (e.key === 'ArrowLeft') show(index - 1);
			if (e.key === 'ArrowRight') show(index + 1);
		});
		dialog.addEventListener('close', () => opener && opener.focus());
	};

	const show = (i) => {
		index = (i + items.length) % items.length;
		img.src = items[index].href;
		img.alt = items[index].dataset.alt || '';
	};

	groups.forEach((group) => {
		const list = Array.from(group.querySelectorAll('[data-lightbox-item]'));
		list.forEach((a, i) => a.addEventListener('click', (e) => {
			e.preventDefault();
			if (!dialog) build();
			items = list;
			opener = a;
			show(i);
			dialog.showModal();
		}));
	});
}

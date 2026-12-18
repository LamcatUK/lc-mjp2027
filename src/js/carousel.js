/**
 * Scroll-snap carousel — Project Carousel and Testimonials. Markup contract:
 * [data-carousel] > [data-carousel-track] (scrolls) with slide children, plus
 * optional [data-carousel-prev]/[data-carousel-next] buttons and a
 * [data-carousel-dots] container (when the root has data-dots). Autoplays
 * every data-interval ms, pausing on hover/focus and never under
 * prefers-reduced-motion. Wraps back to the start at the end.
 */
export function initCarousels() {
	const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	document.querySelectorAll('[data-carousel]').forEach((root) => {
		const track = root.querySelector('[data-carousel-track]');
		const slides = track ? Array.from(track.children) : [];
		if (slides.length < 2) return;

		let index = 0;
		let timer = null;
		let paused = false;

		const go = (i, smooth = true) => {
			index = (i + slides.length) % slides.length;
			track.scrollTo({ left: slides[index].offsetLeft - track.offsetLeft, behavior: smooth && !reduce ? 'smooth' : 'auto' });
			markDots();
		};

		const dotsBox = root.hasAttribute('data-dots') ? root.querySelector('[data-carousel-dots]') : null;
		const dots = [];
		if (dotsBox) {
			slides.forEach((_, i) => {
				const dot = document.createElement('button');
				dot.type = 'button';
				dot.className = 'carousel__dot';
				dot.setAttribute('aria-label', `Slide ${i + 1}`);
				dot.addEventListener('click', () => go(i));
				dotsBox.appendChild(dot);
				dots.push(dot);
			});
		}
		const markDots = () => dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === index)));
		markDots();

		// Keep index in step when the visitor swipes/scrolls the track themselves.
		let settle;
		track.addEventListener('scroll', () => {
			clearTimeout(settle);
			settle = setTimeout(() => {
				const left = track.scrollLeft + track.offsetLeft;
				let nearest = 0;
				slides.forEach((slide, i) => {
					if (Math.abs(slide.offsetLeft - left) < Math.abs(slides[nearest].offsetLeft - left)) nearest = i;
				});
				index = nearest;
				markDots();
			}, 80);
		}, { passive: true });

		root.querySelector('[data-carousel-prev]')?.addEventListener('click', () => go(index - 1));
		root.querySelector('[data-carousel-next]')?.addEventListener('click', () => go(index + 1));

		const interval = parseInt(root.dataset.interval, 10);
		let userPaused = false;
		const start = () => {
			if (reduce || !interval || timer) return;
			timer = setInterval(() => !paused && !userPaused && go(index + 1), interval);
		};

		// Autoplaying content needs a way to stop it that isn't hovering.
		if (interval && !reduce) {
			const host = root.querySelector('[data-carousel-dots]') || root.querySelector('.carousel__controls');
			if (host) {
				const toggle = document.createElement('button');
				toggle.type = 'button';
				toggle.className = 'carousel__toggle';
				toggle.setAttribute('aria-label', 'Pause automatic scrolling');
				toggle.setAttribute('aria-pressed', 'false');
				const icons = {
					pause: '<svg class="icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5h3v14H7zM14 5h3v14h-3z"/></svg>',
					play: '<svg class="icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>',
				};
				toggle.innerHTML = icons.pause;
				toggle.addEventListener('click', () => {
					userPaused = !userPaused;
					toggle.setAttribute('aria-pressed', String(userPaused));
					toggle.setAttribute('aria-label', userPaused ? 'Resume automatic scrolling' : 'Pause automatic scrolling');
					toggle.innerHTML = userPaused ? icons.play : icons.pause;
				});
				host.appendChild(toggle);
			}
		}
		const stop = () => { paused = true; };
		const resume = () => { paused = false; };
		root.addEventListener('mouseenter', stop);
		root.addEventListener('mouseleave', resume);
		root.addEventListener('focusin', stop);
		root.addEventListener('focusout', resume);
		start();
	});
}

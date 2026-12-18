/**
 * Entrance fade for [data-reveal] elements, matching the old site's AOS "fade":
 * 600ms ease-out, once, starting when the element is 120px into the viewport.
 *
 * Content is only hidden once this script has run, so it stays visible without
 * JavaScript, and nothing is hidden for visitors who prefer reduced motion.
 */
export function initScrollAnimate() {
	const elements = document.querySelectorAll('[data-reveal]');
	if (!elements.length || !('IntersectionObserver' in window)) return;
	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

	const observer = new IntersectionObserver(
		(entries) => {
			entries.forEach((entry) => {
				// Anything already scrolled past is revealed too, e.g. after jumping to an anchor.
				if (!entry.isIntersecting && entry.boundingClientRect.top > 0) return;
				entry.target.classList.add('is-revealed');
				observer.unobserve(entry.target);
			});
		},
		{ rootMargin: '0px 0px -120px 0px' }
	);

	document.documentElement.classList.add('has-reveal');
	elements.forEach((element) => observer.observe(element));
}

/**
 * Header state classes for the transparent-until-scrolled home header:
 * .is-scrolled once the page has moved, .is-menu-open while the mobile menu
 * is showing (so the open menu is never transparent over the hero).
 */
export function initHeaderScroll() {
	const header = document.getElementById('masthead');
	if (!header) return;

	const update = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
	update();
	window.addEventListener('scroll', update, { passive: true });

	const menu = header.querySelector('.navbar-collapse');
	if (menu) {
		new MutationObserver(() => header.classList.toggle('is-menu-open', menu.classList.contains('is-open'))).observe(menu, {
			attributes: true,
			attributeFilter: ['class'],
		});
	}
}

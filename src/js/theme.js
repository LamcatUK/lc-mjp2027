import { initNavToggle } from './nav-toggle';
import { initNavDropdowns } from './nav-dropdown';
import { initDialogs } from './dialog';
import { initShareButtons } from './share';
import { initHeaderScroll } from './header-scroll';
import { initCarousels } from './carousel';
import { initLightboxes } from './lightbox';
import { initProjectFilter } from './project-filter';
import { initTracking } from './tracking';
import { initScrollAnimate } from './scroll-animate';
import { initLenis } from './lenis-init';
import { initLazyTrustindex } from './lazy-trustindex';

document.addEventListener('DOMContentLoaded', () => {
	initNavToggle();
	initHeaderScroll();
	initNavDropdowns();
	initDialogs();
	initShareButtons();
	initCarousels();
	initLightboxes();
	initProjectFilter();
	initTracking();
	initScrollAnimate();
	initLenis();
	initLazyTrustindex();
});

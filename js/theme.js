/*!
 * lc-mjp2027 v1.0.0 (https://github.com/LamcatUK/lc-mjp2027)
 * Copyright 2026 LamcatUK
 * Licensed under GPL-3.0
 */
(function () {
	'use strict';

	/**
	 * Mobile nav toggle. Wires any button with aria-controls pointing at a
	 * .navbar-collapse to show/hide it and keep aria-expanded in sync — this is
	 * the entire replacement for Bootstrap's Collapse component for this use case.
	 */
	function initNavToggle() {
	  document.querySelectorAll('.navbar-toggler[aria-controls]').forEach(toggler => {
	    const target = document.getElementById(toggler.getAttribute('aria-controls'));
	    if (!target) return;
	    toggler.addEventListener('click', () => {
	      const isOpen = target.classList.toggle('is-open');
	      toggler.setAttribute('aria-expanded', String(isOpen));
	    });

	    // Close after choosing a link — expected mobile nav behaviour.
	    target.querySelectorAll('a').forEach(link => {
	      link.addEventListener('click', () => {
	        target.classList.remove('is-open');
	        toggler.setAttribute('aria-expanded', 'false');
	      });
	    });
	  });
	}

	/**
	 * Click-to-open nav dropdowns. Each dropdown-toggle button shows/hides its
	 * linked .dropdown-menu and keeps aria-expanded in sync. Clicking elsewhere,
	 * or pressing Escape, closes whatever is open — this is the entire
	 * replacement for hover-based submenus.
	 */
	function initNavDropdowns() {
	  const toggles = document.querySelectorAll('.dropdown-toggle[aria-controls]');
	  function close(toggle) {
	    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
	    if (!menu) return;
	    menu.classList.remove('is-open');
	    toggle.setAttribute('aria-expanded', 'false');
	  }
	  function closeAllExcept(except) {
	    toggles.forEach(toggle => {
	      if (toggle !== except) close(toggle);
	    });
	  }
	  toggles.forEach(toggle => {
	    const menu = document.getElementById(toggle.getAttribute('aria-controls'));
	    if (!menu) return;
	    toggle.addEventListener('click', event => {
	      event.stopPropagation();
	      const isOpen = menu.classList.toggle('is-open');
	      toggle.setAttribute('aria-expanded', String(isOpen));
	      closeAllExcept(toggle);
	      // Focus the toggle on open, as the old site's Bootstrap dropdown did — with the
	      // focus ring below this gives the same visible state.
	      if (isOpen) toggle.focus();
	    });
	  });
	  document.addEventListener('click', event => {
	    if (event.target.closest('.dropdown-menu')) return;
	    closeAllExcept();
	  });
	  document.addEventListener('keydown', event => {
	    if (event.key !== 'Escape') return;
	    const openToggle = Array.from(toggles).find(toggle => toggle.getAttribute('aria-expanded') === 'true');
	    closeAllExcept();
	    if (openToggle) openToggle.focus();
	  });
	}

	/**
	 * Native <dialog> wiring — replaces Bootstrap's Modal component entirely.
	 * showModal()/close() do the heavy lifting (focus trap, Escape-to-close,
	 * ::backdrop); this just connects trigger/close buttons to a target dialog.
	 *
	 * Markup:
	 *   <button data-dialog-target="my-dialog">Open</button>
	 *   <dialog id="my-dialog">
	 *     <button data-dialog-close>Close</button>
	 *     ...
	 *   </dialog>
	 *
	 * A dialog containing <iframe data-src="..."> (click-to-play video embeds)
	 * only loads the iframe when the dialog opens — nothing is fetched or
	 * tracked until asked for — and unloads it again on close, so background
	 * playback stops the moment the modal closes.
	 */
	function initDialogs() {
	  document.querySelectorAll('[data-dialog-target]').forEach(trigger => {
	    const dialog = document.getElementById(trigger.getAttribute('data-dialog-target'));
	    if (!(dialog instanceof HTMLDialogElement)) return;
	    trigger.addEventListener('click', () => {
	      dialog.querySelectorAll('iframe[data-src]').forEach(frame => {
	        if (!frame.getAttribute('src')) frame.setAttribute('src', frame.getAttribute('data-src'));
	      });
	      dialog.showModal();
	    });
	    dialog.querySelectorAll('[data-dialog-close]').forEach(closeBtn => {
	      closeBtn.addEventListener('click', () => dialog.close());
	    });

	    // Click on the backdrop (the dialog element itself, outside its content) closes it.
	    dialog.addEventListener('click', event => {
	      if (event.target === dialog) dialog.close();
	    });

	    // Unload lazy iframes on close — removes the video from the page so
	    // playback (and tracking) stops, ready to load fresh next open.
	    dialog.addEventListener('close', () => {
	      dialog.querySelectorAll('iframe[data-src]').forEach(frame => {
	        frame.removeAttribute('src');
	      });
	    });
	  });
	}

	/**
	 * Share buttons ([data-share]) — the icon-only share control on single posts.
	 *
	 * Uses the Web Share API where the browser offers it (mobile), otherwise
	 * copies the article URL to the clipboard with a brief "Copied" confirmation.
	 * No share-provider links are rendered: nothing to style per network, no
	 * third-party endpoints, and it degrades to a plain copy on desktop.
	 */
	function initShareButtons() {
	  const buttons = document.querySelectorAll('[data-share]');
	  buttons.forEach(button => {
	    button.addEventListener('click', async () => {
	      const url = button.getAttribute('data-share-url') || window.location.href;
	      const title = button.getAttribute('data-share-title') || document.title;
	      if (navigator.share) {
	        try {
	          await navigator.share({
	            title,
	            url
	          });
	        } catch (err) {
	          // User dismissed the sheet — not an error.
	        }
	        return;
	      }
	      let copied = false;
	      if (navigator.clipboard) {
	        try {
	          await navigator.clipboard.writeText(url);
	          copied = true;
	        } catch (err) {
	          copied = false;
	        }
	      }
	      if (!copied) {
	        const input = document.createElement('textarea');
	        input.value = url;
	        input.setAttribute('readonly', '');
	        input.style.position = 'absolute';
	        input.style.left = '-9999px';
	        document.body.appendChild(input);
	        input.select();
	        try {
	          copied = document.execCommand('copy');
	        } catch (err) {
	          copied = false;
	        }
	        document.body.removeChild(input);
	      }
	      if (!copied) {
	        return;
	      }
	      const originalLabel = button.getAttribute('aria-label');
	      button.classList.add('is-copied');
	      button.setAttribute('aria-label', 'Link copied to clipboard');
	      window.setTimeout(() => {
	        button.classList.remove('is-copied');
	        if (originalLabel) {
	          button.setAttribute('aria-label', originalLabel);
	        }
	      }, 2000);
	    });
	  });
	}

	/**
	 * Header state classes for the transparent-until-scrolled home header:
	 * .is-scrolled once the page has moved, .is-menu-open while the mobile menu
	 * is showing (so the open menu is never transparent over the hero).
	 */
	function initHeaderScroll() {
	  const header = document.getElementById('masthead');
	  if (!header) return;
	  const update = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
	  update();
	  window.addEventListener('scroll', update, {
	    passive: true
	  });
	  const menu = header.querySelector('.navbar-collapse');
	  if (menu) {
	    new MutationObserver(() => header.classList.toggle('is-menu-open', menu.classList.contains('is-open'))).observe(menu, {
	      attributes: true,
	      attributeFilter: ['class']
	    });
	  }
	}

	/**
	 * Scroll-snap carousel — Project Carousel and Testimonials. Markup contract:
	 * [data-carousel] > [data-carousel-track] (scrolls) with slide children, plus
	 * optional [data-carousel-prev]/[data-carousel-next] buttons and a
	 * [data-carousel-dots] container (when the root has data-dots). Autoplays
	 * every data-interval ms, pausing on hover/focus and never under
	 * prefers-reduced-motion. Wraps back to the start at the end.
	 */
	function initCarousels() {
	  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	  document.querySelectorAll('[data-carousel]').forEach(root => {
	    const track = root.querySelector('[data-carousel-track]');
	    const slides = track ? Array.from(track.children) : [];
	    if (slides.length < 2) return;
	    let index = 0;
	    let timer = null;
	    let paused = false;
	    const go = (i, smooth = true) => {
	      index = (i + slides.length) % slides.length;
	      track.scrollTo({
	        left: slides[index].offsetLeft - track.offsetLeft,
	        behavior: smooth && !reduce ? 'smooth' : 'auto'
	      });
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
	    }, {
	      passive: true
	    });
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
	          play: '<svg class="icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>'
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
	    const stop = () => {
	      paused = true;
	    };
	    const resume = () => {
	      paused = false;
	    };
	    root.addEventListener('mouseenter', stop);
	    root.addEventListener('mouseleave', resume);
	    root.addEventListener('focusin', stop);
	    root.addEventListener('focusout', resume);
	    start();
	  });
	}

	/**
	 * Lightbox for [data-lightbox] > [data-lightbox-item] anchors. One shared
	 * native <dialog>, built on first use. Arrow keys and Escape work; focus
	 * returns to the thumbnail that opened it.
	 */
	function initLightboxes() {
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
	    dialog.addEventListener('click', e => {
	      if (e.target === dialog || e.target.classList.contains('lightbox__stage')) dialog.close();
	    });
	    dialog.addEventListener('keydown', e => {
	      if (e.key === 'ArrowLeft') show(index - 1);
	      if (e.key === 'ArrowRight') show(index + 1);
	    });
	    dialog.addEventListener('close', () => opener && opener.focus());
	  };
	  const show = i => {
	    index = (i + items.length) % items.length;
	    img.src = items[index].href;
	    img.alt = items[index].dataset.alt || '';
	  };
	  groups.forEach(group => {
	    const list = Array.from(group.querySelectorAll('[data-lightbox-item]'));
	    list.forEach((a, i) => a.addEventListener('click', e => {
	      e.preventDefault();
	      if (!dialog) build();
	      items = list;
	      opener = a;
	      show(i);
	      dialog.showModal();
	    }));
	  });
	}

	/**
	 * Project Index work-type filter. Hides grid items whose data-work-type
	 * doesn't include the chosen slug; honours a ?work_type=slug query param on load.
	 */
	function initProjectFilter() {
	  document.querySelectorAll('[data-project-index]').forEach(root => {
	    const select = root.querySelector('[data-project-filter]');
	    if (!select) return;
	    const items = Array.from(root.querySelectorAll('[data-work-type]'));
	    const apply = value => {
	      items.forEach(item => {
	        const types = (item.dataset.workType || '').split(' ');
	        item.hidden = !!value && !types.includes(value);
	      });
	    };
	    select.addEventListener('change', () => apply(select.value));
	    const initial = new URLSearchParams(window.location.search).get('work_type') || '';
	    if (initial && Array.from(select.options).some(o => o.value === initial)) {
	      select.value = initial;
	      apply(initial);
	    }
	  });
	}

	/**
	 * Contact event tracking: phone clicks, email clicks and Contact Form 7
	 * submissions. Sends GA4 events via gtag() and mirrors them to the dataLayer
	 * for GTM. Ported unchanged in behaviour from the legacy lc-tracking.js
	 * (only the header selector differs).
	 */
	function initTracking() {
	  function track(name, params) {
	    params = params || {};
	    params.page_path = window.location.pathname;
	    if (typeof window.gtag === 'function') {
	      window.gtag('event', name, params);
	    }
	    window.dataLayer = window.dataLayer || [];
	    window.dataLayer.push(Object.assign({
	      event: name
	    }, params));
	  }
	  function linkLocation(el) {
	    if (el.closest('header, nav, #masthead')) return 'header';
	    if (el.closest('footer')) return 'footer';
	    return 'content';
	  }
	  document.addEventListener('click', e => {
	    const a = e.target.closest ? e.target.closest('a[href]') : null;
	    if (!a) return;
	    const href = a.getAttribute('href') || '';
	    const params = {
	      link_url: href,
	      link_text: a.textContent.trim().slice(0, 60),
	      link_location: linkLocation(a)
	    };
	    if (/^tel:/i.test(href)) {
	      track('click_phone', params);
	    } else if (/^mailto:/i.test(href)) {
	      track('click_email', params);
	    }
	  });

	  // Fires only after CF7 reports the mail was sent successfully.
	  document.addEventListener('wpcf7mailsent', e => {
	    track('generate_lead', {
	      form_id: e.detail && e.detail.contactFormId,
	      form_name: e.detail && e.detail.unitTag,
	      method: 'contact_form'
	    });
	  });
	}

	/**
	 * Entrance fade for [data-reveal] elements, matching the old site's AOS "fade":
	 * 600ms ease-out, once, starting when the element is 120px into the viewport.
	 *
	 * Content is only hidden once this script has run, so it stays visible without
	 * JavaScript, and nothing is hidden for visitors who prefer reduced motion.
	 */
	function initScrollAnimate() {
	  const elements = document.querySelectorAll('[data-reveal]');
	  if (!elements.length || !('IntersectionObserver' in window)) return;
	  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	  const observer = new IntersectionObserver(entries => {
	    entries.forEach(entry => {
	      // Anything already scrolled past is revealed too, e.g. after jumping to an anchor.
	      if (!entry.isIntersecting && entry.boundingClientRect.top > 0) return;
	      entry.target.classList.add('is-revealed');
	      observer.unobserve(entry.target);
	    });
	  }, {
	    rootMargin: '0px 0px -120px 0px'
	  });
	  document.documentElement.classList.add('has-reveal');
	  elements.forEach(element => observer.observe(element));
	}

	/**
	 * Smooth scroll via Lenis, synced with GSAP ScrollTrigger through a single
	 * gsap-ticker-driven loop — this sync is the whole point: Lenis on its own
	 * rAF loop leaves ScrollTrigger reading native scroll positions that no
	 * longer match what's on screen, desyncing every scroll-driven trigger on
	 * the page. Self-guarding: no-ops if the Lenis global isn't present;
	 * reduced-motion visitors get native scrolling instead of a hijacked one.
	 */
	function initLenis() {
	  if (typeof window.Lenis === 'undefined') return;
	  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	  const lenis = new window.Lenis({
	    lerp: 0.1,
	    // Leave the wheel alone over open dialogs (lightbox, menus).
	    prevent: node => node.tagName === 'DIALOG'
	  });
	  if (typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined') {
	    try {
	      window.gsap.registerPlugin(window.ScrollTrigger);
	      lenis.on('scroll', window.ScrollTrigger.update);
	      window.gsap.ticker.add(time => {
	        lenis.raf(time * 1000);
	      });
	      window.gsap.ticker.lagSmoothing(0);
	      return;
	    } catch (error) {
	      // Fall through to a standalone rAF loop below.
	    }
	  }
	  function raf(time) {
	    lenis.raf(time);
	    requestAnimationFrame(raf);
	  }
	  requestAnimationFrame(raf);
	}

	/**
	 * Loads the Trustindex reviews loader (held back by
	 * lc_mjp2027_lazy_trustindex_loader() in inc/enqueue.php) once a widget
	 * is near the viewport, or on first user interaction as a fallback.
	 */
	function initLazyTrustindex() {
	  const held = document.querySelector('script[data-lc-src]');
	  if (!held) {
	    return;
	  }
	  let done = false;
	  const load = () => {
	    if (done) {
	      return;
	    }
	    done = true;
	    const s = document.createElement('script');
	    s.src = held.dataset.lcSrc;
	    s.async = true;
	    document.head.appendChild(s);
	  };
	  const widget = document.querySelector('[data-src*="cdn.trustindex.io/loader.js"], .ti-widget');
	  const target = widget && (widget.parentElement || widget);
	  if (target && 'IntersectionObserver' in window) {
	    const io = new IntersectionObserver(entries => {
	      if (entries.some(e => e.isIntersecting)) {
	        io.disconnect();
	        load();
	      }
	    }, {
	      rootMargin: '400px 0px'
	    });
	    io.observe(target);
	  } else {
	    load();
	  }
	}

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

})();
//# sourceMappingURL=theme.js.map

import Module from '../core/Module.js';
import { qs, hasGsap, prefersReducedMotion } from '../core/utils.js';

/**
 * Lenis smooth scrolling + ScrollTrigger sync + in-page anchors.
 * Bootstrap overlays (offcanvas, modal) pause Lenis while they are open.
 */
export default class SmoothScroll extends Module {
  init() {
    this.locks = 0;
    this.enableLenis();
    this.bindOverlays();
    this.bindAnchors();
  }

  ready() {
    if (window.ScrollTrigger) window.ScrollTrigger.refresh();
    if (location.hash.length > 1) {
      const target = document.getElementById(decodeURIComponent(location.hash.slice(1)));
      if (target) setTimeout(() => this.scrollTo(target), 50);
    }
  }

  enableLenis() {
    const { Lenis } = window;
    if (!this.app.config.smoothScroll || prefersReducedMotion() || typeof Lenis === 'undefined') return;

    const lenis = new Lenis({
      duration: 1.1,
      easing: (t) => Math.min(1, 1.001 - 2 ** (-10 * t)),
      smoothWheel: true,
    });
    this.app.lenis = lenis;

    if (hasGsap()) {
      window.gsap.registerPlugin(window.ScrollTrigger);
      lenis.on('scroll', window.ScrollTrigger.update);
      window.gsap.ticker.add((time) => lenis.raf(time * 1000));
      window.gsap.ticker.lagSmoothing(0);
    } else {
      const raf = (time) => { lenis.raf(time); requestAnimationFrame(raf); };
      requestAnimationFrame(raf);
    }
  }

  /** Pause Lenis while a Bootstrap offcanvas / modal is open. */
  bindOverlays() {
    ['offcanvas', 'modal'].forEach((type) => {
      document.addEventListener(`show.bs.${type}`, () => this.lock());
      document.addEventListener(`hidden.bs.${type}`, () => this.unlock());
    });
  }

  lock() {
    this.locks += 1;
    if (this.app.lenis) this.app.lenis.stop();
  }

  unlock() {
    this.locks = Math.max(0, this.locks - 1);
    if (this.locks === 0 && this.app.lenis) this.app.lenis.start();
  }

  /** Smooth anchors for links that point to the current page. */
  bindAnchors() {
    document.addEventListener('click', (event) => {
      const link = event.target.closest('a[href*="#"]');
      if (!link || link.hasAttribute('data-bs-toggle') || event.defaultPrevented) return;

      let url;
      try {
        url = new URL(link.href, location.href);
      } catch (e) {
        return;
      }
      if (url.origin !== location.origin || url.pathname !== location.pathname || url.hash.length < 2) return;

      const target = document.getElementById(decodeURIComponent(url.hash.slice(1)));
      if (!target) return;

      event.preventDefault();
      const open = link.closest('.offcanvas.show');
      if (open && window.bootstrap) window.bootstrap.Offcanvas.getInstance(open)?.hide();

      this.scrollTo(target);
      history.pushState(null, '', url.hash);
    });
  }

  /**
   * @param {Element|number} target Element or Y position.
   * @param {{offset?: number}} [options]
   */
  scrollTo(target, options = {}) {
    const header = qs('#masthead');
    const offset = options.offset ?? -((header ? header.offsetHeight : 0) + 16);
    if (this.app.lenis) {
      this.app.lenis.scrollTo(target, { offset, duration: 1.2 });
      return;
    }
    const top = typeof target === 'number'
      ? target
      : target.getBoundingClientRect().top + window.scrollY + offset;
    window.scrollTo({ top, behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
  }
}

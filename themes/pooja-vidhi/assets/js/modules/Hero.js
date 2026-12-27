import Module from '../core/Module.js';
import { qs, prefersReducedMotion } from '../core/utils.js';

/** Pause / play button + reduced-motion handling for the Bootstrap carousel. */
export default class Hero extends Module {
  init() {
    this.el = qs('#heroCarousel');
    if (!this.el || !window.bootstrap) return;

    this.carousel = window.bootstrap.Carousel.getOrCreateInstance(this.el);
    this.button = qs('[data-hero-toggle]');
    this.paused = false;

    if (prefersReducedMotion()) this.setPaused(true);

    this.button?.addEventListener('click', () => this.setPaused(!this.paused));

    // Bootstrap resumes cycling on mouseleave: keep a manual pause.
    ['mouseleave', 'focusout', 'touchend'].forEach((type) => {
      this.el.addEventListener(type, () => { if (this.paused) this.carousel.pause(); });
    });
  }

  /** @param {boolean} paused */
  setPaused(paused) {
    this.paused = paused;
    if (paused) this.carousel.pause();
    else this.carousel.cycle();

    if (this.button) {
      const i18n = this.app.config.i18n || {};
      this.button.classList.toggle('is-paused', paused);
      this.button.setAttribute('aria-label', paused ? (i18n.play || 'Play slideshow') : (i18n.pause || 'Pause slideshow'));
    }
  }
}

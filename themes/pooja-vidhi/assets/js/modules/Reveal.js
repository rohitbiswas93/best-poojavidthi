import Module from '../core/Module.js';
import { qsa, motionOK } from '../core/utils.js';

/**
 * GSAP scroll reveals: any element with [data-reveal="up|left|right|fade"]
 * fades in when it enters the viewport (batched, so siblings stagger).
 * Elements with [data-intro] animate once on load.
 */
export default class Reveal extends Module {
  init() {
    this.enabled = motionOK();
    if (!this.enabled) {
      document.documentElement.classList.add('pv-no-motion');
      return;
    }
    const { gsap } = window;
    gsap.registerPlugin(window.ScrollTrigger);

    this.items = qsa('[data-reveal]');
    this.intro = qsa('[data-intro]');

    // Hide before the preloader disappears so nothing flashes.
    this.items.forEach((el) => {
      const dir = el.dataset.reveal;
      gsap.set(el, { opacity: 0, x: dir === 'left' ? -40 : dir === 'right' ? 40 : 0, y: dir === 'up' || !dir ? 36 : 0 });
    });
    gsap.set(this.intro, { opacity: 0, y: 24 });
  }

  ready() {
    if (!this.enabled) return;
    const { gsap, ScrollTrigger } = window;

    gsap.to(this.intro, { opacity: 1, y: 0, duration: 0.8, stagger: 0.12, ease: 'power3.out', clearProps: 'transform' });

    ScrollTrigger.batch(this.items, {
      start: 'top 90%',
      once: true,
      onEnter: (batch) => gsap.to(batch, {
        opacity: 1, x: 0, y: 0, duration: 0.8, stagger: 0.1, ease: 'power3.out', overwrite: true, clearProps: 'transform',
      }),
    });
  }
}

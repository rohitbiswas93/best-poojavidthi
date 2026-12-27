import Module from '../core/Module.js';
import { qsa, prefersReducedMotion } from '../core/utils.js';

/**
 * Count-up numbers: <span data-count="1200" data-suffix="+">0</span>.
 * Starts when the number scrolls into view; shows the final value instantly
 * for visitors who prefer reduced motion.
 */
export default class Counters extends Module {
  init() {
    this.items = qsa('[data-count]');
    if (!this.items.length) return;

    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
      this.items.forEach((el) => this.set(el, this.target(el)));
      return;
    }
    this.items.forEach((el) => this.set(el, 0));
    this.observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        this.observer.unobserve(entry.target);
        this.run(entry.target);
      });
    }, { threshold: 0.4 });
    this.items.forEach((el) => this.observer.observe(el));
  }

  target(el) {
    const value = parseFloat(el.dataset.count);
    return Number.isFinite(value) ? value : 0;
  }

  set(el, value) {
    el.textContent = `${Math.round(value).toLocaleString()}${el.dataset.suffix || ''}`;
  }

  run(el) {
    const end = this.target(el);
    const duration = 1600;
    const start = performance.now();
    const step = (now) => {
      const t = Math.min(1, (now - start) / duration);
      this.set(el, end * (1 - (1 - t) ** 3));
      if (t < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  }
}

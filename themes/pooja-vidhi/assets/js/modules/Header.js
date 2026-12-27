import Module from '../core/Module.js';
import { qs, rafThrottle } from '../core/utils.js';

/** Sticky header state, reading progress bar and back-to-top button. */
export default class Header extends Module {
  init() {
    this.header = qs('#masthead');
    this.bar = qs('#pv-progress-bar');
    this.toTop = qs('#back-to-top');

    this.update = rafThrottle(() => this.render());
    window.addEventListener('scroll', this.update, { passive: true });
    window.addEventListener('resize', this.update, { passive: true });
    this.toTop?.addEventListener('click', () => this.app.scrollTo(0, { offset: 0 }));
    this.render();
  }

  render() {
    const y = window.scrollY;
    this.header?.classList.toggle('is-scrolled', y > 40);
    this.toTop?.classList.toggle('is-visible', y > 600);

    if (this.bar) {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      this.bar.style.transform = `scaleX(${max > 0 ? Math.min(1, y / max) : 0})`;
    }
  }
}

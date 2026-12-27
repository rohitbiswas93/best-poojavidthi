import Module from '../core/Module.js';
import { rafThrottle } from '../core/utils.js';

/**
 * Scrollbar colour that travels from the "start" to the "end" colour (both chosen
 * in the admin) as the visitor reads down the page. Only writes one CSS variable
 * (--pv-sb-mix, 0-100); the thumb gradient itself lives in dark.css.
 */
export default class Scrollbar extends Module {
  init() {
    if (!this.app.config.scrollbarFx) return;
    this.root = document.documentElement;
    this.update = rafThrottle(() => this.render());
    window.addEventListener('scroll', this.update, { passive: true });
    window.addEventListener('resize', this.update, { passive: true });
    this.render();
  }

  render() {
    const max = this.root.scrollHeight - window.innerHeight;
    const progress = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
    this.root.style.setProperty('--pv-sb-mix', `${Math.round(progress * 100)}%`);
  }
}

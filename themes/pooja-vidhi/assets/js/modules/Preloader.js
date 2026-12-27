import Module from '../core/Module.js';
import { qs, motionOK, wait } from '../core/utils.js';

/** Splash screen shown once per browser session. */
export default class Preloader extends Module {
  init() {
    this.el = qs('#preloader');
    this.skip = document.documentElement.classList.contains('pv-skip-preloader');
    if (this.el && this.skip) {
      this.el.remove();
      this.el = null;
    }
  }

  /** @returns {Promise<void>} */
  async hide() {
    if (!this.el) return;
    try {
      sessionStorage.setItem('pvPreloaded', '1');
    } catch (e) { /* storage blocked: ignore */ }

    await wait(450); // minimum display time
    if (motionOK()) {
      await new Promise((resolve) => {
        window.gsap.to(this.el, { opacity: 0, duration: 0.6, ease: 'power2.out', onComplete: resolve });
      });
    }
    this.el.remove();
    this.el = null;
  }
}

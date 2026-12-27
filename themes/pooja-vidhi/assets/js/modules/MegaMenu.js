import Module from '../core/Module.js';
import { qsa, isDesktop, motionOK, DESKTOP_QUERY } from '../core/utils.js';

/**
 * Desktop hover/focus behaviour of dropdowns and mega panels.
 * (On mobile the same markup is a Bootstrap Collapse accordion.)
 */
export default class MegaMenu extends Module {
  init() {
    this.items = qsa('#primary-menu li.has-mega, #primary-menu li.has-dropdown, #primary-menu .sub-menu li.menu-item-has-children');
    this.timers = new WeakMap();

    this.items.forEach((li) => {
      li.addEventListener('mouseenter', () => this.open(li, 80));
      li.addEventListener('mouseleave', () => this.close(li, 180));
      li.addEventListener('focusin', () => this.open(li, 0));
      li.addEventListener('focusout', (event) => {
        if (!li.contains(event.relatedTarget)) this.close(li, 0);
      });
    });

    document.addEventListener('keydown', (event) => {
      if (event.key !== 'Escape') return;
      const openItem = this.items.find((li) => li.classList.contains('is-open'));
      if (openItem) {
        this.closeAll();
        openItem.querySelector(':scope > a')?.focus();
      }
    });
    document.addEventListener('click', (event) => {
      if (!event.target.closest('#primary-menu')) this.closeAll();
    });
    window.matchMedia(DESKTOP_QUERY).addEventListener('change', () => this.closeAll());
  }

  /** @param {HTMLElement} li @param {number} delay */
  open(li, delay) {
    if (!isDesktop()) return;
    clearTimeout(this.timers.get(li));
    this.timers.set(li, setTimeout(() => {
      // Close siblings at the same level.
      this.items.forEach((other) => {
        if (other !== li && other.parentElement === li.parentElement) this.close(other, 0);
      });
      if (li.classList.contains('is-open')) return;
      li.classList.add('is-open');
      li.querySelector(':scope > a')?.setAttribute('aria-expanded', 'true');
      this.animate(li);
    }, delay));
  }

  /** @param {HTMLElement} li @param {number} delay */
  close(li, delay) {
    clearTimeout(this.timers.get(li));
    this.timers.set(li, setTimeout(() => {
      li.classList.remove('is-open');
      li.querySelector(':scope > a')?.setAttribute('aria-expanded', 'false');
    }, delay));
  }

  closeAll() {
    this.items.forEach((li) => this.close(li, 0));
  }

  animate(li) {
    if (!motionOK()) return;
    const parts = li.querySelectorAll(':scope > .mega-panel .mega-col, :scope > .mega-panel .mega-featured');
    if (parts.length) {
      window.gsap.fromTo(parts, { y: 14, opacity: 0 }, {
        y: 0, opacity: 1, duration: 0.35, stagger: 0.05, ease: 'power2.out', overwrite: true, clearProps: 'transform,opacity',
      });
    }
  }
}

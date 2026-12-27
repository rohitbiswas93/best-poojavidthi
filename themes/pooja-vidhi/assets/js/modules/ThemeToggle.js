import Module from '../core/Module.js';
import { qsa, motionOK, prefersReducedMotion } from '../core/utils.js';

const STORAGE_KEY = 'pvTheme';

/**
 * Dark / light mode.
 *
 * The first paint is handled by a tiny inline script in <head> (so there is no
 * flash). This module owns the toggle buttons ([data-theme-toggle]), remembers the
 * visitor's choice in localStorage and, until they choose, follows the device
 * setting when the admin default is "system".
 */
export default class ThemeToggle extends Module {
  init() {
    this.root = document.documentElement;
    this.buttons = qsa('[data-theme-toggle]');
    this.media = window.matchMedia('(prefers-color-scheme: dark)');

    this.buttons.forEach((button) => button.addEventListener('click', (event) => this.toggle(event)));

    // Follow the OS only while the visitor has not picked a theme themselves.
    this.media.addEventListener?.('change', (event) => {
      if (this.saved() === null && this.app.config.themeDefault === 'system') {
        this.apply(event.matches ? 'dark' : 'light');
      }
    });

    // Keep several open tabs in sync.
    window.addEventListener('storage', (event) => {
      if (event.key === STORAGE_KEY && (event.newValue === 'light' || event.newValue === 'dark')) {
        this.apply(event.newValue);
      }
    });

    this.sync();
  }

  /** @returns {'light'|'dark'} */
  current() {
    return this.root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  }

  /** @returns {'light'|'dark'|null} */
  saved() {
    try {
      const value = localStorage.getItem(STORAGE_KEY);
      return value === 'light' || value === 'dark' ? value : null;
    } catch (e) {
      return null;
    }
  }

  toggle(event) {
    const next = this.current() === 'dark' ? 'light' : 'dark';
    try {
      localStorage.setItem(STORAGE_KEY, next);
    } catch (e) { /* private mode: the choice just lasts for this page view */ }

    // Circular reveal from the clicked button where the browser supports it.
    if (document.startViewTransition && motionOK() && !prefersReducedMotion() && event?.currentTarget) {
      const rect = event.currentTarget.getBoundingClientRect();
      const x = rect.left + rect.width / 2;
      const y = rect.top + rect.height / 2;
      const radius = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
      this.root.style.setProperty('--pv-vt-x', `${x}px`);
      this.root.style.setProperty('--pv-vt-y', `${y}px`);
      this.root.style.setProperty('--pv-vt-r', `${radius}px`);
      this.root.classList.add('pv-theme-switching');
      const transition = document.startViewTransition(() => this.apply(next));
      transition.finished.finally(() => this.root.classList.remove('pv-theme-switching'));
      return;
    }
    this.apply(next);
  }

  /** @param {'light'|'dark'} theme */
  apply(theme) {
    this.root.setAttribute('data-theme', theme);
    this.root.setAttribute('data-bs-theme', theme);
    this.root.style.colorScheme = theme;
    this.sync();
    this.app.emit('theme', { theme });
  }

  /** Update every toggle's state + accessible label. */
  sync() {
    const dark = this.current() === 'dark';
    const i18n = this.app.config.i18n || {};
    this.buttons.forEach((button) => {
      button.setAttribute('aria-pressed', dark ? 'true' : 'false');
      button.setAttribute('aria-label', dark ? (i18n.switchLight || 'Switch to light mode') : (i18n.switchDark || 'Switch to dark mode'));
      button.setAttribute('title', button.getAttribute('aria-label'));
    });
  }
}

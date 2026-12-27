import { wait } from './utils.js';

/**
 * Application container: owns the module registry, the Lenis instance and the
 * boot sequence. Exposed as `window.PoojaVidhi` so a child theme can extend it:
 *
 *   PoojaVidhi.register('banner', class extends PoojaVidhi.Module { init() {} });
 *   // or replace a built-in module by re-using its name.
 */
export default class App {
  /** @param {object} config Data printed by PHP (window.pvData). */
  constructor(config = {}) {
    this.config = config;
    this.registry = new Map();
    this.instances = new Map();
    this.lenis = null;
    this.isReady = false;
  }

  /**
   * Register (or replace) a module class.
   * @param {string} name
   * @param {typeof import('./Module.js').default} ModuleClass
   * @returns {App}
   */
  register(name, ModuleClass) {
    this.registry.set(name, ModuleClass);
    return this;
  }

  /** @param {string} name @returns {import('./Module.js').default|undefined} */
  get(name) {
    return this.instances.get(name);
  }

  /** Dispatch a `pv:*` DOM event. */
  emit(name, detail = {}) {
    document.dispatchEvent(new CustomEvent(`pv:${name}`, { detail }));
  }

  /** Scroll helper that works with or without Lenis. */
  scrollTo(target, options = {}) {
    const smooth = this.get('smoothScroll');
    if (smooth) smooth.scrollTo(target, options);
    else window.scrollTo({ top: typeof target === 'number' ? target : 0 });
  }

  /** Resolves on window load (or after a safety timeout). */
  loaded() {
    const load = document.readyState === 'complete'
      ? Promise.resolve()
      : new Promise((resolve) => window.addEventListener('load', resolve, { once: true }));
    return Promise.race([load, wait(5000)]);
  }

  /** Boot sequence: init modules -> wait for load -> hide preloader -> ready modules. */
  async boot() {
    this.emit('before-boot', { app: this });

    this.registry.forEach((ModuleClass, name) => {
      try {
        const instance = new ModuleClass(this);
        this.instances.set(name, instance);
        instance.init();
      } catch (error) {
        console.error(`[PoojaVidhi] "${name}" failed to init`, error); // eslint-disable-line no-console
      }
    });

    await this.loaded();

    const preloader = this.get('preloader');
    if (preloader) await preloader.hide();

    this.isReady = true;
    document.documentElement.classList.add('pv-ready');
    this.instances.forEach((instance, name) => {
      try {
        instance.ready();
      } catch (error) {
        console.error(`[PoojaVidhi] "${name}" failed in ready()`, error); // eslint-disable-line no-console
      }
    });
    this.emit('ready', { app: this });
  }
}

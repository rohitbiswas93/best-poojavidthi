/**
 * Base class of every feature. This is the one and only pattern used across
 * the front end:
 *
 *   class MyFeature extends Module {
 *     init()  { ...bind DOM, add listeners (runs immediately)... }
 *     ready() { ...start animations (runs after the preloader)... }
 *   }
 *
 * Register it with `PoojaVidhi.register('myFeature', MyFeature)`.
 */
export default class Module {
  /** @param {import('./App.js').default} app */
  constructor(app) {
    this.app = app;
  }

  /** Bind DOM + listeners. Called as soon as the DOM is ready. */
  init() {}

  /** Start visual work. Called once the preloader is gone. */
  ready() {}

  /** Optional clean-up. */
  destroy() {}
}

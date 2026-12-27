/**
 * Child theme front-end example (native ES module, no jQuery).
 * `PoojaVidhi` is created by the parent theme; register your own module or
 * replace a built-in one by re-using its name (e.g. 'particles').
 */
const app = window.PoojaVidhi;

if (app) {
  app.register('childExample', class extends app.Module {
    init() {
      document.documentElement.classList.add('has-child-theme');
    }

    ready() {
      // Runs after the preloader has finished.
    }
  });
}

// You can also listen for lifecycle events:
// document.addEventListener('pv:ready', () => { ... });

/**
 * Pooja Vidhi front-end entry point (native ES module, no jQuery, no build step).
 *
 * Child themes: enqueue a module script that depends on `pv-main`, then
 *   PoojaVidhi.register('myModule', class extends PoojaVidhi.Module { init() {} });
 * Re-using a built-in name (e.g. 'particles') replaces that module.
 */
import App from './core/App.js';
import Module from './core/Module.js';
import Preloader from './modules/Preloader.js';
import SmoothScroll from './modules/SmoothScroll.js';
import Header from './modules/Header.js';
import MegaMenu from './modules/MegaMenu.js';
import Hero from './modules/Hero.js';
import Reveal from './modules/Reveal.js';
import AudioPlayer from './modules/AudioPlayer.js';
import Particles from './modules/Particles.js';
import SearchModal from './modules/SearchModal.js';
import ThemeToggle from './modules/ThemeToggle.js';
import Scrollbar from './modules/Scrollbar.js';
import Counters from './modules/Counters.js';
import Filters from './modules/Filters.js';
import Lightbox from './modules/Lightbox.js';

const app = new App(window.pvData || {});
app.Module = Module;

app
  .register('preloader', Preloader)
  .register('smoothScroll', SmoothScroll)
  .register('header', Header)
  .register('megaMenu', MegaMenu)
  .register('hero', Hero)
  .register('reveal', Reveal)
  .register('audio', AudioPlayer)
  .register('particles', Particles)
  .register('searchModal', SearchModal)
  .register('themeToggle', ThemeToggle)
  .register('scrollbar', Scrollbar)
  .register('counters', Counters)
  .register('filters', Filters)
  .register('lightbox', Lightbox);

window.PoojaVidhi = app;

// Module scripts run before DOMContentLoaded, so child modules can register first.
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => app.boot(), { once: true });
} else {
  app.boot();
}

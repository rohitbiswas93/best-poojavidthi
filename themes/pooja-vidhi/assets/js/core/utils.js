/**
 * Small DOM / environment helpers shared by every module.
 * Pure functions only: no side effects, no globals written.
 */

/** @param {string} selector @param {ParentNode} [ctx] @returns {Element|null} */
export const qs = (selector, ctx = document) => ctx.querySelector(selector);

/** @param {string} selector @param {ParentNode} [ctx] @returns {Element[]} */
export const qsa = (selector, ctx = document) => Array.from(ctx.querySelectorAll(selector));

/** Desktop breakpoint = Bootstrap "lg". */
export const DESKTOP_QUERY = '(min-width: 992px)';

export const isDesktop = () => window.matchMedia(DESKTOP_QUERY).matches;
export const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
export const hasGsap = () => typeof window.gsap !== 'undefined' && typeof window.ScrollTrigger !== 'undefined';

/** True when animations are allowed and GSAP is available. */
export const motionOK = () => hasGsap() && !prefersReducedMotion();

/** Promise-based delay. @param {number} ms */
export const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

/** Run `fn` at most once per animation frame. @param {Function} fn */
export const rafThrottle = (fn) => {
  let queued = false;
  return (...args) => {
    if (queued) return;
    queued = true;
    requestAnimationFrame(() => {
      queued = false;
      fn(...args);
    });
  };
};

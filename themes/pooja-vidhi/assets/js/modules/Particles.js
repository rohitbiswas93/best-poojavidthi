import Module from '../core/Module.js';
import { qs, prefersReducedMotion } from '../core/utils.js';

/** Soft golden dust drifting upward on a fixed canvas. */
export default class Particles extends Module {
  init() {
    this.canvas = qs('#pv-particles');
    if (!this.canvas || document.body.classList.contains('no-particles') || prefersReducedMotion()) {
      this.canvas?.remove();
      return;
    }
    this.ctx = this.canvas.getContext('2d');
    if (!this.ctx) {
      this.canvas.remove();
      return;
    }
    this.dots = [];
    this.running = false;
    this.resize();
    window.addEventListener('resize', () => this.resize(), { passive: true });
    document.addEventListener('visibilitychange', () => (document.hidden ? this.stop() : this.start()));
  }

  ready() {
    if (this.ctx) this.start();
  }

  resize() {
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    this.w = window.innerWidth;
    this.h = window.innerHeight;
    this.canvas.width = this.w * dpr;
    this.canvas.height = this.h * dpr;
    this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const count = Math.round(Math.min(60, this.w / 28));
    this.dots = Array.from({ length: count }, () => this.dot(true));
  }

  dot(randomY = false) {
    return {
      x: Math.random() * this.w,
      y: randomY ? Math.random() * this.h : this.h + 10,
      r: 0.8 + Math.random() * 2,
      speed: 0.15 + Math.random() * 0.4,
      drift: (Math.random() - 0.5) * 0.3,
      alpha: 0.15 + Math.random() * 0.35,
    };
  }

  start() {
    if (this.running) return;
    this.running = true;
    const tick = () => {
      if (!this.running) return;
      this.ctx.clearRect(0, 0, this.w, this.h);
      this.dots.forEach((d, i) => {
        d.y -= d.speed;
        d.x += d.drift;
        if (d.y < -10) this.dots[i] = this.dot();
        this.ctx.beginPath();
        this.ctx.fillStyle = `rgba(212,175,55,${d.alpha})`;
        this.ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
        this.ctx.fill();
      });
      requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  }

  stop() {
    this.running = false;
  }
}

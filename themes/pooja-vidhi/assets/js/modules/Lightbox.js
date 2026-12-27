import Module from '../core/Module.js';
import { qs, qsa } from '../core/utils.js';

/**
 * Image lightbox built on the Bootstrap modal (no extra library).
 * Any link/button with [data-lightbox] opens it; items that share the same
 * data-lightbox value ("gallery") form a set you can browse with the
 * arrow buttons or the keyboard. Hidden (filtered) items are skipped.
 */
export default class Lightbox extends Module {
  init() {
    this.triggers = qsa('[data-lightbox]');
    if (!this.triggers.length || !window.bootstrap) return;

    this.build();
    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-lightbox]');
      if (!trigger) return;
      event.preventDefault();
      this.open(trigger);
    });
    document.addEventListener('keydown', (event) => {
      if (!this.el?.classList.contains('show')) return;
      if (event.key === 'ArrowRight') this.step(1);
      if (event.key === 'ArrowLeft') this.step(-1);
    });
  }

  build() {
    const wrap = document.createElement('div');
    wrap.className = 'modal fade pv-lightbox';
    wrap.tabIndex = -1;
    wrap.setAttribute('aria-hidden', 'true');
    wrap.setAttribute('aria-label', 'Image viewer');
    wrap.innerHTML = `
      <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
          <button type="button" class="pv-lightbox__close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
          <button type="button" class="pv-lightbox__nav pv-lightbox__nav--prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
          <figure class="pv-lightbox__figure">
            <img alt="" class="pv-lightbox__img">
            <figcaption class="pv-lightbox__caption"></figcaption>
          </figure>
          <button type="button" class="pv-lightbox__nav pv-lightbox__nav--next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
      </div>`;
    document.body.appendChild(wrap);
    this.el = wrap;
    this.img = qs('.pv-lightbox__img', wrap);
    this.caption = qs('.pv-lightbox__caption', wrap);
    this.modal = new window.bootstrap.Modal(wrap);
    qs('.pv-lightbox__nav--prev', wrap).addEventListener('click', () => this.step(-1));
    qs('.pv-lightbox__nav--next', wrap).addEventListener('click', () => this.step(1));
  }

  /** @param {Element} trigger */
  open(trigger) {
    const set = trigger.dataset.lightbox;
    this.set = this.triggers.filter((el) => el.dataset.lightbox === set && !el.closest('[hidden]'));
    this.index = Math.max(0, this.set.indexOf(trigger));
    this.show();
    this.modal.show();
  }

  show() {
    const item = this.set[this.index];
    if (!item) return;
    this.img.src = item.dataset.src || item.getAttribute('href') || '';
    this.img.alt = item.dataset.caption || '';
    this.caption.textContent = item.dataset.caption || '';
    this.el.classList.toggle('is-single', this.set.length < 2);
  }

  step(direction) {
    if (this.set.length < 2) return;
    this.index = (this.index + direction + this.set.length) % this.set.length;
    this.show();
  }
}

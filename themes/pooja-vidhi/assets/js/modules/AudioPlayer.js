import Module from '../core/Module.js';
import { qs, qsa } from '../core/utils.js';

/** One shared <audio>; any button with [data-audio="url"] toggles playback. */
export default class AudioPlayer extends Module {
  init() {
    this.buttons = qsa('[data-audio]');
    if (!this.buttons.length) return;

    this.audio = new Audio();
    this.audio.preload = 'none';
    this.current = null;
    this.audio.addEventListener('ended', () => this.reset());
    this.audio.addEventListener('error', () => this.reset());

    this.buttons.forEach((button) => button.addEventListener('click', () => this.toggle(button)));
  }

  /** @param {HTMLElement} button */
  toggle(button) {
    if (this.current === button) {
      this.audio.pause();
      this.reset();
      return;
    }
    this.reset();
    this.audio.src = button.dataset.audio;
    this.audio.play().then(() => {
      this.current = button;
      this.mark(button, true);
    }).catch(() => this.reset());
  }

  reset() {
    if (this.current) this.mark(this.current, false);
    this.current = null;
  }

  /** @param {HTMLElement} button @param {boolean} playing */
  mark(button, playing) {
    const i18n = this.app.config.i18n || {};
    button.classList.toggle('is-playing', playing);
    button.setAttribute('aria-pressed', String(playing));
    const label = qs('.audio-btn__label', button);
    if (label) label.textContent = playing ? (i18n.stopAudio || 'Stop audio') : (i18n.playAudio || 'Play audio');
  }
}

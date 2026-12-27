/**
 * Admin UI for the core-meta fields (tabs, repeaters, media pickers).
 * Vanilla JS, event delegation, no jQuery: works for fields added later by
 * WordPress (e.g. new menu items on the Menus screen).
 */
(() => {
  'use strict';

  const t = window.pvAdmin || {};

  /** Tabs ----------------------------------------------------------- */
  class Tabs {
    /** @param {HTMLElement} button */
    static activate(button) {
      const root = button.closest('[data-pv-tabs]');
      if (!root) return;
      const slug = button.dataset.pvTab;
      root.querySelectorAll('[data-pv-tab]').forEach((b) => {
        const on = b === button;
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-selected', String(on));
      });
      root.querySelectorAll('[data-pv-panel]').forEach((p) => {
        p.classList.toggle('is-active', p.dataset.pvPanel === slug);
      });
    }
  }

  /** Repeaters ------------------------------------------------------ */
  class Repeater {
    /** @param {HTMLElement} button */
    static add(button) {
      const root = button.closest('[data-pv-repeater]');
      const rows = root.querySelector('[data-pv-rows]');
      const tpl = root.querySelector('[data-pv-template]');
      const max = parseInt(root.dataset.max, 10) || 50;
      if (!rows || !tpl || rows.children.length >= max) return;

      const next = parseInt(root.dataset.next || String(rows.children.length), 10);
      root.dataset.next = String(next + 1);

      const row = tpl.content.firstElementChild.cloneNode(true);
      row.querySelectorAll('*').forEach((el) => {
        ['name', 'id', 'for'].forEach((attr) => {
          if (el.hasAttribute(attr)) el.setAttribute(attr, el.getAttribute(attr).split('__INDEX__').join(String(next)));
        });
      });
      rows.appendChild(row);
      row.querySelector('input:not([type=hidden]), textarea, select')?.focus();
    }

    /** @param {HTMLElement} button @param {'remove'|'up'|'down'} action */
    static act(button, action) {
      const row = button.closest('[data-pv-row]');
      if (!row) return;
      if (action === 'remove') row.remove();
      if (action === 'up' && row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
      if (action === 'down' && row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row);
    }
  }

  /** Media library --------------------------------------------------- */
  class Media {
    /**
     * @param {{title: string, type?: string}} options
     * @param {(attachment: object) => void} onSelect
     */
    static open(options, onSelect) {
      if (!window.wp || !window.wp.media) return;
      const frame = window.wp.media({
        title: options.title,
        multiple: false,
        library: options.type ? { type: options.type } : {},
        button: { text: t.use || 'Use this' },
      });
      frame.on('select', () => onSelect(frame.state().get('selection').first().toJSON()));
      frame.open();
    }

    /** @param {HTMLElement} button */
    static pickFile(button) {
      const input = button.closest('.pv-media')?.querySelector('[data-pv-media-input]');
      if (!input) return;
      Media.open({ title: t.chooseFile || 'Choose a file' }, (att) => { input.value = att.url; });
    }

    /** @param {HTMLElement} button */
    static pickImage(button) {
      const box = button.closest('[data-pv-attachment]');
      if (!box) return;
      Media.open({ title: t.chooseImage || 'Choose an image', type: 'image' }, (att) => {
        box.querySelector('[data-pv-attachment-input]').value = att.id;
        const preview = box.querySelector('[data-pv-attachment-preview]');
        preview.src = (att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url);
        preview.hidden = false;
      });
    }

    /** @param {HTMLElement} button */
    static clearImage(button) {
      const box = button.closest('[data-pv-attachment]');
      if (!box) return;
      box.querySelector('[data-pv-attachment-input]').value = '';
      const preview = box.querySelector('[data-pv-attachment-preview]');
      preview.hidden = true;
      preview.removeAttribute('src');
    }
  }

  /** Single delegated click handler -------------------------------- */
  document.addEventListener('click', (event) => {
    const target = event.target.closest('button, a');
    if (!target) return;

    const map = [
      ['[data-pv-tab]', () => Tabs.activate(target)],
      ['[data-pv-add]', () => Repeater.add(target)],
      ['[data-pv-remove]', () => Repeater.act(target, 'remove')],
      ['[data-pv-up]', () => Repeater.act(target, 'up')],
      ['[data-pv-down]', () => Repeater.act(target, 'down')],
      ['[data-pv-media-select]', () => Media.pickFile(target)],
      ['[data-pv-attachment-select]', () => Media.pickImage(target)],
      ['[data-pv-attachment-clear]', () => Media.clearImage(target)],
    ];
    const hit = map.find(([selector]) => target.matches(selector));
    if (hit) {
      event.preventDefault();
      hit[1]();
    }
  });
})();

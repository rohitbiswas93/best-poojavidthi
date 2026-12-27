import Module from '../core/Module.js';
import { qs, qsa } from '../core/utils.js';

/**
 * Generic filter + live search, used by the Temples, Gallery and FAQ pages.
 *
 *   <div data-filter-group>
 *     <button data-filter="all" class="is-active">All</button>
 *     <button data-filter="north">North</button>
 *     <input type="search" data-filter-search>
 *     <div data-filter-item data-cat="north" data-text="searchable text">...</div>
 *     <p data-filter-empty hidden>Nothing found</p>
 *   </div>
 *
 * Items can belong to several categories: data-cat="north south".
 */
export default class Filters extends Module {
  init() {
    qsa('[data-filter-group]').forEach((group) => this.bind(group));
  }

  bind(group) {
    const buttons = qsa('[data-filter]', group);
    const items = qsa('[data-filter-item]', group);
    const search = qs('[data-filter-search]', group);
    const empty = qs('[data-filter-empty]', group);
    const counter = qs('[data-filter-count]', group);
    let category = 'all';
    let query = '';

    const apply = () => {
      let shown = 0;
      items.forEach((item) => {
        const cats = (item.dataset.cat || '').toLowerCase().split(/\s+/);
        const text = (item.dataset.text || item.textContent || '').toLowerCase();
        const match = (category === 'all' || cats.includes(category)) && (!query || text.includes(query));
        item.hidden = !match;
        item.classList.toggle('is-filtered-out', !match);
        if (match) shown += 1;
      });
      if (empty) empty.hidden = shown > 0;
      if (counter) counter.textContent = String(shown);
      this.app.emit('filtered', { group, shown });
      window.ScrollTrigger?.refresh();
    };

    buttons.forEach((button) => button.addEventListener('click', () => {
      category = (button.dataset.filter || 'all').toLowerCase();
      buttons.forEach((b) => {
        const active = b === button;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      apply();
    }));

    search?.addEventListener('input', () => {
      query = search.value.trim().toLowerCase();
      apply();
    });
  }
}

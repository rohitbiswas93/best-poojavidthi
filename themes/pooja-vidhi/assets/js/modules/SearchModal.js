import Module from '../core/Module.js';
import { qs } from '../core/utils.js';

/** Focus the search field when the Bootstrap search modal opens. */
export default class SearchModal extends Module {
  init() {
    const modal = qs('#searchModal');
    modal?.addEventListener('shown.bs.modal', () => qs('input[type="search"]', modal)?.focus());
  }
}

/**
 * Select2 for the multi-select fields (badges, best day).
 *
 * Looks for <select multiple data-pv-select2> and turns it into a searchable,
 * tag-style dropdown. Attributes read from the element:
 *  - data-tags         1 = editors may type their own values (press Enter or comma)
 *  - data-limit        maximum number of values (0 = unlimited)
 *  - data-placeholder  placeholder text
 *
 * Select2 is bundled in assets/vendor/select2 (no CDN) and needs jQuery, which
 * WordPress already loads in the admin.
 */
(function ($) {
  'use strict';

  /**
   * Initialise every not-yet-initialised pv select inside a container.
   *
   * @param {Document|Element} context Container to search in.
   * @return {void}
   */
  function init(context) {
    $(context).find('select[data-pv-select2]').each(function () {
      var $select = $(this);
      if ($select.hasClass('select2-hidden-accessible')) {
        return;
      }
      var limit = parseInt($select.attr('data-limit'), 10) || 0;
      $select.select2({
        width: '100%',
        tags: $select.attr('data-tags') === '1',
        tokenSeparators: [','],
        placeholder: $select.attr('data-placeholder') || '',
        allowClear: true,
        closeOnSelect: false,
        maximumSelectionLength: limit,
        /**
         * Create a new value from typed text (trimmed, max 40 characters).
         *
         * @param {{term: string}} params Search term.
         * @return {{id: string, text: string}|null} New option, or null for empty text.
         */
        createTag: function (params) {
          var term = $.trim(params.term).slice(0, 40);
          return term === '' ? null : { id: term, text: term };
        }
      });
    });
  }

  $(function () {
    init(document);
    // Fields inside tabs that were hidden on load, and rows added by repeaters.
    $(document).on('click', '[data-pv-tab], [data-pv-add]', function () {
      window.setTimeout(function () {
        init(document);
      }, 30);
    });
  });
})(jQuery);

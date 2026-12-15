const root = document.getElementById('jlms-admin-certificates');

if (root) {
  const tables = ['jlms-certificates-list', 'jlms-unissued-list']
    .map((id) => root.querySelector('#' + id))
    .filter(Boolean);

  function nameColumnLists() {
    return tables.map((table) => {
      // Joomla inserts each native control immediately before its own table.
      // Keep native event handlers and change only the generated identifier.
      const dropdown = table.previousElementSibling;
      const list = dropdown?.querySelector('ul[id="columnList"], ul[id="' + table.id + '-column-list"]');
      const toggle = dropdown?.querySelector('button[data-bs-toggle="dropdown"]');
      if (!list || !toggle) {
        return false;
      }
      list.id = table.id + '-column-list';
      toggle.setAttribute('aria-controls', list.id);
      return true;
    }).every(Boolean);
  }

  if (!nameColumnLists() && typeof MutationObserver !== 'undefined') {
    // Defer safely when the Joomla asset sets up controls after this module.
    const observer = new MutationObserver(() => {
      if (nameColumnLists()) {
        observer.disconnect();
      }
    });
    observer.observe(root, { childList: true, subtree: true });
  }
}

/** Use the native table's existing translated column help for its row controls. */
function linkRowHelp(subform, row) {
  const headers = subform.querySelector('thead > tr')?.cells;

  if (!headers || !row?.classList.contains('subform-repeatable-group')) {
    return;
  }

  for (const cell of row.cells) {
    const tooltip = headers[cell.cellIndex]?.querySelector('[role="tooltip"][id]');

    if (!tooltip || document.getElementById(tooltip.id) !== tooltip) {
      continue;
    }

    for (const field of cell.querySelectorAll('input[id][aria-describedby], select[id][aria-describedby]')) {
      const current = field.getAttribute('aria-describedby').trim().split(/\s+/);
      const rewritten = current.map(id => (
        !document.getElementById(id) && (id === `${field.id}-desc` || id === `${field.name}-desc`)
          ? tooltip.id : id
      ));

      if (rewritten.some((id, index) => id !== current[index])) {
        field.setAttribute('aria-describedby', [...new Set(rewritten)].join(' '));
      }
    }
  }
}

for (const subform of document.querySelectorAll('joomla-field-subform.jlms-repeatable-help')) {
  for (const row of subform.querySelectorAll('tbody.subform-repeatable-container > tr')) {
    linkRowHelp(subform, row);
  }

  // Joomla fires after attaching the row and fixing its cloned attributes.
  subform.addEventListener('subform-row-add', event => {
    if (event.target === subform) {
      linkRowHelp(subform, event.detail?.row);
    }
  });
}

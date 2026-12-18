const defaultLabel = 'Remove item';

for (const region of document.querySelectorAll('[data-jlms-remove-filter]')) {
  const localized = region.dataset.jlmsRemoveFilter;
  if (!localized || localized === defaultLabel) {
    continue;
  }

  for (const widget of region.querySelectorAll('joomla-field-fancy-select')) {
    const localize = () => {
      for (const button of widget.querySelectorAll('button[data-button]')) {
        for (const attribute of ['aria-label', 'title']) {
          const label = button.getAttribute(attribute);
          if (label === defaultLabel || label?.startsWith(defaultLabel + ':')) {
            button.setAttribute(attribute, localized + label.slice(defaultLabel.length));
          }
        }
        // Keep Joomla's searchable widget and its click/keyboard handlers.
        // Adjust its fallback text too, without replacing the button.
        if (button.childNodes.length === 1 && button.firstChild.nodeType === Node.TEXT_NODE
          && button.textContent.trim() === defaultLabel) {
          button.firstChild.textContent = localized;
        }
      }
    };
    localize();
    // Choices rebuilds selected items after changing a filter.
    new MutationObserver(localize).observe(widget, { childList: true, subtree: true });
  }
}

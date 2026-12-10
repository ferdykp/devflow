// Project menus close predictably without affecting document/version details.
document.querySelectorAll('[data-project-menu], [data-task-menu]').forEach((menu) => {
  const panel = menu.querySelector('[data-project-menu-panel], [data-task-menu-panel]');
  const fitPanel = () => {
    if (!menu.open || !panel) return;
    const bounds = menu.getBoundingClientRect();
    const below = window.innerHeight - bounds.bottom - 24;
    const above = bounds.top - 80;
    const openAbove = below < 220 && above > below;
    panel.style.top = openAbove ? 'auto' : '100%';
    panel.style.bottom = openAbove ? 'calc(100% + 8px)' : 'auto';
    panel.style.maxHeight = `${Math.max(80, openAbove ? above : below)}px`;
  };
  menu.addEventListener('toggle', fitPanel);
  window.addEventListener('resize', fitPanel);
  document.addEventListener('click', (event) => {
    if (menu.open && !menu.contains(event.target) && !event.target.closest('dialog')) menu.open = false;
  });
  menu.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.open) {
      menu.open = false;
      menu.querySelector('summary')?.focus();
      event.stopPropagation();
    }
  });
});

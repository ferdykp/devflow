const createDialogs = [...document.querySelectorAll('[data-create-dialog]')];
const openCreateDialog = (type) => {
  const dialog = createDialogs.find((candidate) => candidate.dataset.createType === type);
  if (!dialog) return false;
  if (!dialog.open) dialog.showModal();
  return true;
};
document.querySelectorAll('[data-create-open]').forEach((button) => {
  button.addEventListener('click', (event) => {
    const dialog = createDialogs.find((candidate) => candidate.dataset.createType === button.dataset.createOpen);
    if (openCreateDialog(button.dataset.createOpen)) event.preventDefault();

    if (dialog && button.dataset.eventStart) {
      const form = dialog.querySelector('form');
      const startField = form?.elements.namedItem('starts_at');
      const endField = form?.elements.namedItem('ends_at');
      const [datePart, timePart] = button.dataset.eventStart.split('T');
      const [year, month, day] = datePart.split('-').map(Number);
      const [hour, minute] = timePart.split(':').map(Number);
      const end = new Date(Date.UTC(year, month - 1, day, hour, minute + 60));
      const pad = (value) => String(value).padStart(2, '0');

      if (startField) startField.value = button.dataset.eventStart;
      if (endField) {
        endField.value = `${end.getUTCFullYear()}-${pad(end.getUTCMonth() + 1)}-${pad(end.getUTCDate())}T${pad(end.getUTCHours())}:${pad(end.getUTCMinutes())}`;
      }
    }

    if (!button.dataset.routineTemplate) return;
    const form = createDialogs.find((dialog) => dialog.dataset.createType === 'routine')?.querySelector('form');
    if (!form) return;
    try {
      const template = JSON.parse(button.dataset.routineTemplate);
      for (const [name, value] of Object.entries({ title: template.title, frequency: template.frequency, target_per_week: template.target, estimated_minutes: template.minutes, minimum_action: template.minimum, normal_action: template.normal, extended_action: template.extended })) {
        const field = form.elements.namedItem(name);
        if (field) field.value = value;
      }
      form.querySelectorAll('input[name="days_of_week[]"]').forEach((field) => {
        field.checked = template.days.includes(Number(field.value));
      });
    } catch (error) {
      console.error('DevFlow routine template could not be loaded:', error);
    }
  });
});
createDialogs.forEach((dialog) => {
  dialog.querySelector('[data-create-close]')?.addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
  if (dialog.hasAttribute('data-create-errors')) dialog.showModal();
});
window.addEventListener('pageshow', (event) => {
  if (event.persisted) createDialogs.forEach((dialog) => { if (dialog.open) dialog.close(); });
});
const createType = new URLSearchParams(window.location.search).get('quick_add') || new URLSearchParams(window.location.search).get('create');
if (createType) openCreateDialog(createType);

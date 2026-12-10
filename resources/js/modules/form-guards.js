// Keep the native submission intact while preventing accidental repeat clicks.
document.querySelectorAll('[data-busy-form]').forEach((form) => {
  let submitting = false;
  form.addEventListener('submit', (event) => {
    if (form.matches('[data-async-form]')) return;
    if (event.defaultPrevented) return;
    if (submitting) {
      event.preventDefault();
      return;
    }
    submitting = true;
    form.setAttribute('aria-busy', 'true');
    const button = event.submitter || form.querySelector('[data-busy-label]');
    if (button) {
      button.dataset.idleLabel = button.textContent;
      button.textContent = button.dataset.busyLabel || 'Menyimpan…';
      button.setAttribute('aria-disabled', 'true');
      button.classList.add('opacity-60', 'cursor-wait');
    }
  });
  window.addEventListener('pageshow', () => {
    submitting = false;
    form.removeAttribute('aria-busy');
    form.querySelectorAll('[data-idle-label]').forEach((button) => {
      button.textContent = button.dataset.idleLabel;
      button.removeAttribute('aria-disabled');
      button.classList.remove('opacity-60', 'cursor-wait');
    });
  });
});

// Unselected drafts stay available to review but never block a valid submission.
document.querySelectorAll('[data-task-draft]').forEach((draft) => {
  const choice = draft.querySelector('input[type="checkbox"]');
  const fields = draft.querySelector('[data-draft-fields]');
  if (!choice || !fields) return;
  const update = () => { fields.disabled = !choice.checked; };
  choice.addEventListener('change', update);
  update();
});

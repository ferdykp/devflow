const confirmDialog = document.createElement('dialog');
confirmDialog.className = 'fixed inset-0 m-auto max-h-[calc(100dvh-32px)] w-[min(520px,calc(100vw-32px))] max-w-[calc(100vw-32px)] overflow-y-auto overscroll-contain rounded-2xl border border-hairline bg-surface p-6 shadow-xl';
confirmDialog.setAttribute('data-confirm-dialog', '');
confirmDialog.setAttribute('aria-labelledby', 'confirmation-title');
confirmDialog.setAttribute('aria-describedby', 'confirmation-message');
confirmDialog.innerHTML = '<h2 id="confirmation-title" class="text-lg font-semibold">Konfirmasi tindakan</h2><p id="confirmation-message" data-dialog-message class="mt-2 text-sm leading-6 text-subtle [overflow-wrap:anywhere]"></p><div class="mt-6 flex flex-wrap justify-end gap-2"><button type="button" data-dialog-cancel class="min-h-11 rounded-lg border border-hairline px-4 py-2 text-sm">Batal</button><button type="button" data-dialog-confirm class="min-h-11 rounded-lg bg-brand px-4 py-2 text-sm font-semibold text-on-brand">Ya, lanjutkan</button></div>';
const confirmationForms = [...document.querySelectorAll('form')].filter((form) => {
  return form.hasAttribute('data-confirm');
});
let pendingConfirmation = null;
let previousOverflow = '';
const closeConfirmation = (confirmed) => {
  if (!pendingConfirmation) return;
  const { resolve, submitter } = pendingConfirmation;
  pendingConfirmation = null;
  document.body.style.overflow = previousOverflow;
  if (!confirmed) submitter?.focus({ preventScroll: true });
  resolve(confirmed);
};
const requestConfirmation = (message, { label = 'Ya, lanjutkan', danger = false, trigger = null } = {}) => new Promise((resolve) => {
  if (confirmDialog.open || pendingConfirmation) {
    resolve(false);
    return;
  }
  pendingConfirmation = { resolve, submitter: trigger };
  confirmDialog.querySelector('[data-dialog-message]').textContent = message;
  const confirmButton = confirmDialog.querySelector('[data-dialog-confirm]');
  confirmButton.textContent = label;
  confirmButton.classList.toggle('bg-red-700', danger);
  confirmButton.classList.toggle('hover:bg-red-800', danger);
  confirmButton.classList.toggle('bg-brand', !danger);
  confirmButton.classList.toggle('hover:bg-brand-hover', !danger);
  previousOverflow = document.body.style.overflow;
  document.body.style.overflow = 'hidden';
  document.body.append(confirmDialog);
  confirmDialog.showModal();
  confirmDialog.querySelector('[data-dialog-cancel]').focus();
});
const confirmedForms = new WeakSet();
const getSubmitterLabel = (submitter) => submitter?.getAttribute('aria-label')?.trim()
  || submitter?.value?.trim()
  || submitter?.textContent?.trim()
  || 'Simpan';
confirmationForms.forEach((form) => {
  form.addEventListener('submit', async (event) => {
    if (confirmedForms.has(form)) return;
    event.preventDefault();
    const submitter = event.submitter;
    const label = getSubmitterLabel(submitter);
    const actionName = label.replace(/\s+/g, ' ');
    const danger = /hapus|delete|cabut|keluarkan|putuskan|batalkan/i.test(actionName)
      || (form.querySelector('input[name="_method"]')?.value || '').toUpperCase() === 'DELETE';
    const message = form.dataset.confirm
      || `Lanjutkan tindakan “${actionName}”? Perubahan akan diproses setelah dikonfirmasi.`;
    const confirmed = await requestConfirmation(message, {
      label: danger ? 'Ya, lanjutkan' : actionName,
      danger,
      trigger: submitter,
    });
    if (!confirmed) return;
    confirmedForms.add(form);
    try {
      if (submitter && form.contains(submitter)) form.requestSubmit(submitter);
      else form.requestSubmit();
    } finally {
      confirmedForms.delete(form);
    }
  });
});
confirmDialog.querySelector('[data-dialog-cancel]').addEventListener('click', () => {
  confirmDialog.close();
  closeConfirmation(false);
});
confirmDialog.addEventListener('close', () => closeConfirmation(false));
confirmDialog.querySelector('[data-dialog-confirm]').addEventListener('click', () => {
  if (!pendingConfirmation) return;
  const resolve = pendingConfirmation.resolve;
  pendingConfirmation = null;
  document.body.style.overflow = previousOverflow;
  confirmDialog.close();
  resolve(true);
});
window.addEventListener('pageshow', (event) => {
  if (event.persisted && pendingConfirmation) {
    confirmDialog.close();
    closeConfirmation(false);
  }
});

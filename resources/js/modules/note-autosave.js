document.querySelectorAll('[data-note-autosave]').forEach((form) => {
 let timer;
 let saving = false;
 let dirty = false;
 const status = form.querySelector('[data-note-save-status]');
 const retryButton = form.querySelector('[data-note-save-retry]');
 const recoveryPanel = form.querySelector('[data-note-recovery]');
 const recoveryKey = `devflow:personal-note-draft:${form.dataset.noteOwner}:${form.dataset.noteId}`;
 const saveLocalDraft = () => {
   try {
     const fields = [...form.querySelectorAll('[data-note-field]')].map((field) => ({
       name: field.name,
       type: field.type,
       value: field.value,
       checked: field instanceof HTMLInputElement && field.type === 'checkbox' ? field.checked : null,
     }));
     sessionStorage.setItem(recoveryKey, JSON.stringify({ savedAt: Date.now(), fields }));
     if (recoveryPanel) recoveryPanel.hidden = false;
     return true;
   } catch (error) {
     console.warn('DevFlow note recovery draft could not be stored in this tab:', error);
     return false;
   }
 };
 const clearLocalDraft = () => {
   try {
     sessionStorage.removeItem(recoveryKey);
   } catch (error) {
     console.warn('DevFlow note recovery draft could not be cleared:', error);
   }
   if (recoveryPanel) recoveryPanel.hidden = true;
 };
 try {
   if (sessionStorage.getItem(recoveryKey) && recoveryPanel) recoveryPanel.hidden = false;
 } catch (error) {
   console.warn('DevFlow note recovery draft could not be read:', error);
 }
 const save = async () => {
   if (saving || !dirty) return;
   saving = true;
   dirty = false;
   if (retryButton) retryButton.disabled = true;
   if (status) status.textContent = 'Menyimpan…';
   try {
     const response = await fetch(form.action, {
       method: 'POST', credentials: 'same-origin', body: new FormData(form),
       headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
     });
     if (!response.ok) throw new Error(`HTTP ${response.status}`);
     if (response.redirected && new URL(response.url).pathname !== window.location.pathname) {
       throw new Error('Sesi login berakhir; simpan ulang setelah masuk kembali.');
     }
     if (status) status.textContent = `Tersimpan ${new Intl.DateTimeFormat('id', { hour: '2-digit', minute: '2-digit' }).format(new Date())}`;
     if (dirty) timer = window.setTimeout(save, 0);
     else clearLocalDraft();
   } catch (error) {
     dirty = true;
     const draftSaved = saveLocalDraft();
     if (status) status.textContent = draftSaved
       ? 'Belum tersimpan. Draf disimpan untuk pemulihan pada tab ini; periksa koneksi lalu coba lagi.'
       : 'Belum tersimpan. Teks tetap di form; periksa koneksi lalu coba lagi.';
     if (retryButton) retryButton.disabled = false;
     console.error('DevFlow note autosave failed:', error);
   } finally {
     saving = false;
   }
 };
 form.querySelectorAll('[data-note-field]').forEach((field) => {
   const scheduleSave = () => {
     dirty = true;
     if (status) status.textContent = 'Perubahan belum disimpan…';
     window.clearTimeout(timer);
     timer = window.setTimeout(save, 800);
   };
   field.addEventListener('input', scheduleSave);
   field.addEventListener('change', scheduleSave);
 });
 retryButton?.addEventListener('click', async () => {
   window.clearTimeout(timer);
   dirty = true;
   save();
 });
 form.querySelector('[data-note-recovery-restore]')?.addEventListener('click', () => {
   try {
     const draft = JSON.parse(sessionStorage.getItem(recoveryKey) || '{}');
     if (!Array.isArray(draft.fields)) throw new Error('Invalid recovery draft.');
     draft.fields.forEach((savedField) => {
       const field = [...form.querySelectorAll('[data-note-field]')].find((candidate) => candidate.name === savedField.name && candidate.type === savedField.type);
       if (!field) return;
       field.value = savedField.value;
       if (field instanceof HTMLInputElement && field.type === 'checkbox' && savedField.checked !== null) field.checked = savedField.checked;
     });
     recoveryPanel.hidden = true;
     dirty = true;
     if (status) status.textContent = 'Draf dipulihkan. Menyimpan perubahan…';
     window.clearTimeout(timer);
     timer = window.setTimeout(save, 800);
   } catch (error) {
     if (status) status.textContent = 'Draf pemulihan tidak dapat dibaca. Isi form masih aman.';
     console.error('DevFlow note recovery draft could not be restored:', error);
   }
 });
 form.querySelector('[data-note-recovery-discard]')?.addEventListener('click', clearLocalDraft);
});

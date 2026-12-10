import { fadeAndRemove, showAsyncActionError } from './toast';

document.addEventListener('submit', async (event) => {
  const form = event.target.closest('form[data-async-form]');
  if (!form || form.dataset.asyncSubmitting === 'true') return;
  event.preventDefault();
  const formData = new FormData(form);
  form.dataset.asyncSubmitting = 'true';
  const submitters = [...form.querySelectorAll('button[type="submit"], button:not([type]), select, input[type="submit"]')];
  submitters.forEach((button) => { button.disabled = true; });
  try {
    const response = await fetch(form.action, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: formData,
    });
    const payload = await response.json().catch(() => null);
    if (!response.ok) {
      const validationMessage = payload?.errors ? Object.values(payload.errors).flat()[0] : null;
      throw new Error(validationMessage || payload?.message || 'Perubahan gagal disimpan. Coba lagi.');
    }
    const action = form.dataset.asyncAction;
    if (action === 'task-status') {
      const card = form.closest('[data-task-card]');
      const status = payload?.task?.status || formData.get('status');
      if (card && status) {
        if (typeof window.dfUpdateTaskCardStatus === 'function') window.dfUpdateTaskCardStatus(card, status);
        else {
          card.dataset.taskStatus = status;
          card.querySelectorAll('[data-task-completion-action]').forEach((item) => {
            item.hidden = (item.dataset.taskCompletionAction === 'complete') === (status === 'done');
          });
        }
      }
    } else if (action === 'checklist') {
      const done = Boolean(payload?.done ?? formData.get('done') === '1');
      const doneField = form.querySelector('input[name="done"]');
      if (doneField) doneField.value = done ? '0' : '1';
      const checkbox = form.querySelector('[role="checkbox"]');
      checkbox?.setAttribute('aria-checked', String(done));
      const icon = checkbox?.querySelector('i');
      if (icon) icon.className = done ? 'fa-solid fa-square-check' : 'fa-regular fa-square';
      const label = form.querySelector('span');
      label?.classList.add('text-subtle');
      label?.classList.toggle('line-through', done);
    } else if (action === 'my-day-complete') {
      const taskId = form.dataset.myDayTaskId;
      const taskForms = [...document.querySelectorAll('[data-my-day-task-id]')].filter((item) => item.dataset.myDayTaskId === taskId);
      const taskArticles = [...new Set(taskForms.map((item) => item.closest('[data-my-day-row], article')).filter(Boolean))];
      const wasPriority = taskForms.some((item) => item.closest('[data-priority-task]'));
      taskArticles.forEach(fadeAndRemove);
      const completedCount = document.querySelector('[data-my-day-completed-count]');
      const remainingCount = document.querySelector('[data-my-day-remaining-count]');
      if (completedCount) completedCount.textContent = String(Number(completedCount.textContent) + 1);
      if (remainingCount) remainingCount.textContent = String(Math.max(0, Number(remainingCount.textContent) - 1));
      if (wasPriority) {
        const priorityCount = document.querySelector('[data-my-day-priority-count]');
        if (priorityCount) priorityCount.textContent = String(Math.max(0, Number(priorityCount.textContent) - 1));
      }
    } else if (action === 'simple-task-complete') {
      fadeAndRemove(form.closest('li'));
    } else if (action === 'calendar-complete') {
      const eventCard = form.closest('[data-calendar-event-id]');
      if (eventCard) {
        const statusBadge = [...eventCard.querySelectorAll('span')].find((badge) => ['Direncanakan', 'Selesai'].includes(badge.textContent.trim()));
        if (statusBadge) {
          statusBadge.textContent = 'Selesai';
          statusBadge.className = 'rounded-full bg-emerald-50 dark:bg-success-soft px-2 py-0.5 text-[11px] text-emerald-700 dark:text-success';
        }
        eventCard.removeAttribute('draggable');
        eventCard.removeAttribute('data-calendar-event-id');
        eventCard.querySelector('[data-calendar-duration-adjust]')?.parentElement?.remove();
        eventCard.querySelector('details')?.remove();
        form.remove();
        eventCard.classList.remove('cursor-grab', 'active:cursor-grabbing');
      } else {
        fadeAndRemove(form.closest('article'));
      }
    } else if (action === 'routine-checkin') {
      const badge = document.createElement('span');
      const completed = payload?.status !== 'skipped';
      badge.className = completed
        ? 'rounded-full bg-emerald-50 dark:bg-success-soft px-2 py-1 text-[10px] font-semibold text-emerald-700 dark:text-success'
        : 'rounded-full bg-sunken px-2 py-1 text-[10px] font-semibold text-subtle';
      badge.textContent = completed ? 'Selesai' : 'Dilewati';
      form.replaceWith(badge);
    } else if (action === 'notification-dismiss') {
      const row = form.closest('[data-notification-row]');
      if (row?.dataset.unread === 'true') {
        const count = document.querySelector('[data-unread-count]');
        if (count) count.textContent = String(Math.max(0, Number(count.textContent) - 1));
      }
      fadeAndRemove(row);
    } else if (action === 'notification-read-all') {
      document.querySelectorAll('[data-notification-row]').forEach((row) => {
        row.classList.remove('bg-brand-soft');
        row.dataset.unread = 'false';
        row.querySelector('[aria-label="Belum dibaca"]')?.remove();
      });
      const count = document.querySelector('[data-unread-count]');
      if (count) count.textContent = '0';
      form.remove();
    } else if (action === 'personal-note') {
      const note = payload?.note;
      const row = form.closest('[data-personal-note]');
      if (note && row) {
        row.dataset.pinned = String(note.is_pinned);
        row.dataset.archived = String(note.archived);
        if (form.dataset.noteAction === 'archive') {
          fadeAndRemove(row);
        } else {
          const pinField = form.querySelector('input[name="is_pinned"]');
          if (pinField) pinField.value = note.is_pinned ? '0' : '1';
          const pinButton = form.querySelector('button');
          if (pinButton) pinButton.textContent = note.is_pinned ? 'Lepas pin' : 'Sematkan';
          let badge = row.querySelector('[data-note-pin-badge]');
          if (note.is_pinned && !badge) {
            badge = document.createElement('span');
            badge.dataset.notePinBadge = '';
            badge.className = 'rounded-full bg-amber-50 dark:bg-warning-soft px-2.5 py-1 text-[11px] text-amber-700 dark:text-warning';
            badge.textContent = 'Disematkan';
            row.querySelector('h2')?.parentElement?.appendChild(badge);
          } else if (!note.is_pinned) {
            badge?.remove();
          }
        }
      }
    }
  } catch (error) {
    showAsyncActionError(error?.message || 'Perubahan gagal disimpan. Coba lagi.');
  } finally {
    if (form.isConnected) {
      delete form.dataset.asyncSubmitting;
      submitters.forEach((button) => { button.disabled = false; });
    }
  }
});

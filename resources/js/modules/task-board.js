import { initializeToast } from './toast';

const taskRoot = document.querySelector('[data-tasks-root]');
if (taskRoot) {
 const composer = taskRoot.querySelector('#new-task-panel');
 const opener = taskRoot.querySelector('[data-task-form-toggle]');
 const toggle = (open) => {
   if (!composer) return;
   composer.hidden = !open;
   opener?.setAttribute('aria-expanded', String(open));
   if (open) composer.querySelector('input[name="title"]')?.focus();
   else opener?.focus();
 };
 opener?.addEventListener('click', () => toggle(composer?.hidden));
 taskRoot.querySelector('[data-task-form-cancel]')?.addEventListener('click', () => toggle(false));
 let dragged = null;
 let dragOrigin = null;
 let moving = false;
 const moveTaskCard = (card, destination, before = null, keepDragging = false) => {
   const previousPositions = new Map([...taskRoot.querySelectorAll('[data-task-card]')].map((item) => [item, item.getBoundingClientRect()]));
   const emptyState = destination.querySelector('[data-task-column-empty]');
   if (before) destination.insertBefore(card, before);
   else if (emptyState) destination.insertBefore(card, emptyState);
   else destination.appendChild(card);
   if (!keepDragging) card.classList.remove('is-dragging');
   if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
   taskRoot.querySelectorAll('[data-task-card]').forEach((item) => {
     const previous = previousPositions.get(item);
     if (!previous) return;
     const current = item.getBoundingClientRect();
     const deltaX = previous.left - current.left;
     const deltaY = previous.top - current.top;
     if (Math.abs(deltaX) < 1 && Math.abs(deltaY) < 1) return;
     item.animate([
       { transform: `translate(${deltaX}px, ${deltaY}px)` },
       { transform: 'translate(0, 0)' },
     ], { duration: 280, easing: 'cubic-bezier(0.22, 0.61, 0.36, 1)' });
   });
 };
 const refreshTaskColumn = (column) => {
   if (!column) return;
   const count = column.querySelector('[data-task-column-count]');
   const taskCount = column.querySelectorAll('[data-task-card]').length;
   if (count) count.textContent = String(taskCount);
   const emptyState = column.querySelector('[data-task-column-empty]');
   if (emptyState) emptyState.hidden = taskCount > 0;
 };
 const updateTaskCardStatus = (card, status) => {
   const statusLabels = {
     backlog: 'Backlog',
     todo: 'Akan dikerjakan',
     in_progress: 'Sedang dikerjakan',
     in_review: 'Ditinjau',
     blocked: 'Terhambat',
     done: 'Selesai',
   };
   card.dataset.taskStatus = status;
   const statusSelect = card.querySelector('[data-task-status]');
   if (statusSelect) statusSelect.value = status;
   const statusTitle = card.querySelector('[data-task-status-title]');
   if (statusTitle) {
     const isDone = status === 'done';
     statusTitle.classList.toggle('text-subtle', isDone);
     statusTitle.classList.toggle('line-through', isDone);
     statusTitle.classList.toggle('text-ink', !isDone);
   }
   const statusBadge = card.querySelector('[data-task-status-label]');
   if (statusBadge) {
     statusBadge.textContent = statusLabels[status] || status;
     statusBadge.hidden = !['backlog', 'in_review', 'blocked'].includes(status);
   }
   const overdueBadge = card.querySelector('[data-task-overdue]');
   if (overdueBadge) overdueBadge.hidden = status === 'done';
   card.querySelectorAll('[data-task-completion-action]').forEach((action) => {
     action.hidden = (action.dataset.taskCompletionAction === 'complete') === (status === 'done');
   });
 };
 window.dfUpdateTaskCardStatus = (card, status) => {
   const columnByStatus = { backlog: 'todo', todo: 'todo', in_progress: 'in_progress', in_review: 'in_progress', blocked: 'in_progress', done: 'done' };
   const destination = taskRoot.querySelector(`[data-task-dropzone][data-task-column="${columnByStatus[status] || ''}"]`);
   const source = card.closest('[data-task-dropzone]');
   if (destination && source !== destination) {
     moveTaskCard(card, destination);
     refreshTaskColumn(source);
     refreshTaskColumn(destination);
     persistTaskOrder(card, destination).catch((error) => {
       console.error('DevFlow task order save failed:', error);
       showMoveError('Status tersimpan, tetapi urutan kartu gagal disimpan. ' + (error?.message || 'Coba lagi.'));
     });
   }
   updateTaskCardStatus(card, status);
   if (!taskMatchesCurrentStatusFilter(status)) {
     const column = card.closest('[data-task-dropzone]');
     card.remove();
     refreshTaskColumn(column);
   }
 };
 const taskMatchesCurrentStatusFilter = (status) => {
   const filter = taskRoot.dataset.taskStatusFilter || '';
   return filter === '' || filter === 'all' || (filter === 'open' ? status !== 'done' : filter === status);
 };
 const persistTaskOrder = async (card, column, status = null) => {
   const response = await fetch(taskRoot.dataset.taskReorderUrl, {
     method: 'POST', credentials: 'same-origin', redirect: 'error',
     headers: {
       'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
       'X-Requested-With': 'XMLHttpRequest',
       'Accept': 'application/json',
       'Content-Type': 'application/json',
     },
     body: JSON.stringify({
       active_task_id: Number(card.dataset.taskId),
       column: column.dataset.taskColumn,
       status,
       task_ids: [...column.querySelectorAll('[data-task-card]')].map((item) => Number(item.dataset.taskId)),
     }),
   });
   const payload = await response.json().catch(() => null);
   if (!response.ok || !payload?.message) throw new Error(payload?.message || `HTTP ${response.status}`);
   return payload;
 };
 const restoreTaskOrder = (column, taskIds) => {
   const cards = new Map([...column.querySelectorAll('[data-task-card]')].map((card) => [Number(card.dataset.taskId), card]));
   taskIds.forEach((taskId) => {
     const card = cards.get(taskId);
     if (card) moveTaskCard(card, column);
   });
   refreshTaskColumn(column);
 };
 const showMoveError = (message) => {
   const stack = document.querySelector('[data-toast-stack]');
   if (!stack) return;
   stack.querySelector('[data-task-move-error]')?.remove();
   const template = document.querySelector('[data-error-toast-template]');
   if (!template) return;
   const toast = template.content.firstElementChild.cloneNode(true);
   toast.dataset.taskMoveError = '';
   toast.querySelector('[data-error-message]').textContent = message;
   stack.appendChild(toast);
   initializeToast(toast);
 };
 taskRoot.querySelectorAll('[data-task-card]').forEach((card) => {
   card.addEventListener('dragstart', (event) => {
     if (moving) { event.preventDefault(); return; }
     if (dragged && dragged !== card) { event.preventDefault(); return; }
     if (event.target.closest('button, a, input, select, textarea, form')) { event.preventDefault(); return; }
     dragged = card;
     const originColumn = card.closest('[data-task-dropzone]');
     dragOrigin = {
       column: originColumn,
       next: card.nextSibling,
       status: card.dataset.taskStatus,
       order: [...originColumn.querySelectorAll('[data-task-card]')].map((item) => Number(item.dataset.taskId)),
     };
     event.dataTransfer.effectAllowed = 'move';
     event.dataTransfer.setData('text/plain', card.dataset.taskId || '');
     card.classList.add('is-dragging');
   });
   card.addEventListener('dragend', () => {
     if (dragOrigin && !moving) {
       moveTaskCard(card, dragOrigin.column, dragOrigin.next?.parentNode === dragOrigin.column ? dragOrigin.next : null);
       refreshTaskColumn(dragOrigin.column);
     }
     card.classList.remove('is-dragging');
     if (!moving) { dragged = null; dragOrigin = null; }
     taskRoot.querySelectorAll('[data-task-dropzone]').forEach(zone => zone.classList.remove('is-over'));
   });
 });
 taskRoot.querySelectorAll('[data-task-dropzone]').forEach((zone) => {
   zone.addEventListener('dragover', (event) => {
     if (!dragged || moving) return;
     event.preventDefault();
     event.dataTransfer.dropEffect = 'move';
     zone.classList.add('is-over');
     if (event.clientY < 72) window.scrollBy(0, -18);
     else if (event.clientY > window.innerHeight - 72) window.scrollBy(0, 18);
     const targetCard = event.target.closest('[data-task-card]');
     if (targetCard && targetCard !== dragged && targetCard.parentElement === zone) {
       const bounds = targetCard.getBoundingClientRect();
       moveTaskCard(dragged, zone, event.clientY < bounds.top + bounds.height / 2 ? targetCard : targetCard.nextSibling, true);
     } else if (event.target === zone || event.target.closest('[data-task-column-empty]')) {
       moveTaskCard(dragged, zone, null, true);
     }
   });
   zone.addEventListener('dragleave', (event) => {
     if (!zone.contains(event.relatedTarget)) zone.classList.remove('is-over');
   });
   zone.addEventListener('drop', async (event) => {
     event.preventDefault();
     event.stopPropagation();
     zone.classList.remove('is-over');
     if (!dragged || moving) return;
     const card = dragged;
     dragged = null;
     const status = zone.dataset.taskDropzone;
     const origin = dragOrigin;
     dragOrigin = null;
     if (!status || !origin?.column) return;
     const sourceZone = origin.column;
     const sameColumn = sourceZone === zone;
     const currentOrder = [...zone.querySelectorAll('[data-task-card]')].map((item) => Number(item.dataset.taskId));
     if (sameColumn && origin.order?.join(',') === currentOrder.join(',')) { card.classList.remove('is-dragging'); return; }
     moving = true;
     if (card.parentElement !== zone) moveTaskCard(card, zone);
     else card.classList.remove('is-dragging');
     refreshTaskColumn(sourceZone);
     refreshTaskColumn(zone);
     try {
       await persistTaskOrder(card, zone, sameColumn ? null : status);
       if (!sameColumn) updateTaskCardStatus(card, status);
       if (!taskMatchesCurrentStatusFilter(card.dataset.taskStatus)) {
         card.remove();
         refreshTaskColumn(zone);
       }
     } catch (error) {
       moveTaskCard(card, sourceZone, origin.next?.parentNode === sourceZone ? origin.next : null);
       if (!sameColumn) updateTaskCardStatus(card, origin.status);
       refreshTaskColumn(sourceZone);
       refreshTaskColumn(zone);
       console.error('DevFlow task move failed:', error);
       showMoveError('Urutan tugas gagal disimpan. ' + (error?.message || 'Coba lagi.'));
     } finally {
       moving = false;
     }
   });
 });
 taskRoot.querySelectorAll('[data-task-move]').forEach((button) => {
   button.addEventListener('click', async () => {
     const card = button.closest('[data-task-card]');
     const column = card?.closest('[data-task-dropzone]');
     if (!card || !column || moving) return;
     const cards = [...column.querySelectorAll('[data-task-card]')];
     const index = cards.indexOf(card);
     const neighbor = cards[index + (button.dataset.taskMove === 'up' ? -1 : 1)];
     if (!neighbor) return;
     const previousOrder = cards.map((item) => Number(item.dataset.taskId));
     const nextCard = button.dataset.taskMove === 'up' ? neighbor : neighbor.nextElementSibling;
     moveTaskCard(card, column, nextCard?.matches('[data-task-card]') ? nextCard : null);
     moving = true;
     try {
       await persistTaskOrder(card, column);
     } catch (error) {
       restoreTaskOrder(column, previousOrder);
       showMoveError('Urutan tugas gagal disimpan. ' + (error?.message || 'Coba lagi.'));
     } finally {
       moving = false;
     }
   });
 });
}

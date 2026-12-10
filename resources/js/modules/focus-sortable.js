document.querySelectorAll('[data-focus-sortable]').forEach((list) => {
 const feedback = list.parentElement.querySelector('[data-focus-order-feedback]');
 let dragged = null;
 const refreshRanks = () => list.querySelectorAll('[data-focus-task]').forEach((item, index) => {
   const rank = item.querySelector('[data-focus-rank]');
   if (rank) rank.textContent = `P${index + 1}`;
 });
 const persistOrder = async (previousOrder) => {
   refreshRanks();
   if (feedback) feedback.textContent = 'Menyimpan urutan…';
   try {
     const response = await fetch(list.dataset.focusReorderUrl, {
       method: 'POST', credentials: 'same-origin',
       headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json' },
       body: JSON.stringify({ task_ids: [...list.querySelectorAll('[data-focus-task]')].map((item) => Number(item.dataset.focusTask)) }),
     });
     const result = await response.json().catch(() => null);
     if (!response.ok || !result?.message) throw new Error(result?.message || `HTTP ${response.status}`);
     if (feedback) feedback.textContent = 'Urutan tersimpan.';
   } catch (error) {
     const items = new Map([...list.querySelectorAll('[data-focus-task]')].map((item) => [item.dataset.focusTask, item]));
     previousOrder.forEach((id) => { const item = items.get(id); if (item) list.appendChild(item); });
     refreshRanks();
     if (feedback) feedback.textContent = `Urutan gagal disimpan. ${error?.message || 'Coba lagi.'}`;
   }
 };
 list.querySelectorAll('[data-focus-task]').forEach((item) => {
   item.addEventListener('dragstart', (event) => {
     dragged = item;
     event.dataTransfer.effectAllowed = 'move';
     item.classList.add('is-dragging');
   });
   item.addEventListener('dragend', () => { dragged = null; item.classList.remove('is-dragging'); });
   item.addEventListener('dragover', (event) => { if (dragged && dragged !== item) event.preventDefault(); });
   item.addEventListener('drop', (event) => {
     if (!dragged || dragged === item) return;
     event.preventDefault();
     const before = [...list.querySelectorAll('[data-focus-task]')].map((entry) => entry.dataset.focusTask);
     const bounds = item.getBoundingClientRect();
     list.insertBefore(dragged, event.clientY < bounds.top + bounds.height / 2 ? item : item.nextSibling);
     persistOrder(before);
   });
   item.querySelectorAll('[data-focus-move]').forEach((button) => button.addEventListener('click', () => {
     const before = [...list.querySelectorAll('[data-focus-task]')].map((entry) => entry.dataset.focusTask);
     const sibling = button.dataset.focusMove === 'up' ? item.previousElementSibling : item.nextElementSibling;
     if (!sibling) return;
     if (button.dataset.focusMove === 'up') list.insertBefore(item, sibling);
     else list.insertBefore(sibling, item);
     persistOrder(before);
   }));
 });
});

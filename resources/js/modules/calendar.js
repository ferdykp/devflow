const calendarRoot = document.querySelector('[data-calendar-root]');
if (calendarRoot) {
 const feedback = document.createElement('p');
 feedback.className = 'sr-only';
 feedback.setAttribute('aria-live', 'polite');
 calendarRoot.prepend(feedback);
 let calendarTask = null;
 let calendarEvent = null;
 const setCalendarFeedback = (message, failed = false) => {
   feedback.className = `rounded-xl border px-4 py-3 text-sm ${failed ? 'border-red-200 dark:border-danger-edge bg-red-50 dark:bg-danger-soft text-red-700 dark:text-danger' : 'border-brand-edge bg-brand-soft text-accent'}`;
   feedback.textContent = message;
   feedback.classList.remove('sr-only');
 };
 const wallMinutes = (value) => {
   const [date, time] = value.split('T');
   const [year, month, day] = date.split('-').map(Number);
   const [hour, minute] = time.split(':').map(Number);
   return Date.UTC(year, month - 1, day, hour, minute) / 60000;
 };
 const wallDateTime = (minutes) => {
   const date = new Date(minutes * 60000);
   return `${date.getUTCFullYear()}-${String(date.getUTCMonth() + 1).padStart(2, '0')}-${String(date.getUTCDate()).padStart(2, '0')}T${String(date.getUTCHours()).padStart(2, '0')}:${String(date.getUTCMinutes()).padStart(2, '0')}`;
 };
 const saveEventTime = async (eventCard, startsAt, endsAt) => {
   const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
   if (!csrf || wallMinutes(endsAt) <= wallMinutes(startsAt)) throw new Error('Waktu selesai harus setelah waktu mulai.');
   const recurring = eventCard.dataset.calendarEventRecurring === 'true';
   const payload = { starts_at: startsAt, ends_at: endsAt, timezone: eventCard.dataset.calendarEventTimezone };
   const url = recurring ? eventCard.dataset.calendarEventRescheduleUrl : eventCard.dataset.calendarEventUpdateUrl;
   const body = recurring
     ? { ...payload, original_start: eventCard.dataset.calendarEventOriginalStart }
     : { ...payload, title: eventCard.dataset.calendarEventTitle, description: eventCard.dataset.calendarEventDescription || null };
   const response = await fetch(url, {
     method: 'PATCH', credentials: 'same-origin',
     headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json' },
     body: JSON.stringify(body),
   });
   const result = await response.json().catch(() => null);
   if (!response.ok || !result?.event) throw new Error(result?.message || `HTTP ${response.status}`);
   eventCard.dataset.calendarEventStart = startsAt;
   eventCard.dataset.calendarEventEnd = endsAt;
   const timeLabel = eventCard.querySelector('h4')?.parentElement?.parentElement?.nextElementSibling;
   if (timeLabel) {
     const startLabel = startsAt.split('T')[1];
     const endLabel = endsAt.split('T')[1];
     timeLabel.textContent = `${startLabel}–${endLabel}${eventCard.dataset.calendarEventTimezone ? ` · ${eventCard.dataset.calendarEventTimezone}` : ''}`;
   }
   return true;
 };
 calendarRoot.querySelectorAll('[data-calendar-event-id]').forEach((eventCard) => {
   eventCard.addEventListener('dragstart', (event) => {
     if (event.target.closest('button, a, input, select, textarea, form, summary')) { event.preventDefault(); return; }
     calendarEvent = eventCard;
     event.dataTransfer.effectAllowed = 'move';
     event.dataTransfer.setData('text/plain', eventCard.dataset.calendarEventId || '');
     eventCard.classList.add('opacity-50');
   });
   eventCard.addEventListener('dragend', () => {
     eventCard.classList.remove('opacity-50');
     calendarEvent = null;
     calendarRoot.querySelectorAll('[data-calendar-drop-date]').forEach((zone) => zone.classList.remove('is-over'));
   });
 });
 calendarRoot.querySelectorAll('[data-calendar-duration-adjust]').forEach((button) => {
   button.addEventListener('click', async () => {
     const eventCard = button.closest('[data-calendar-event-id]');
     if (!eventCard) return;
     const startsAt = eventCard.dataset.calendarEventStart;
     const nextEnd = wallDateTime(wallMinutes(eventCard.dataset.calendarEventEnd) + Number(button.dataset.calendarDurationAdjust));
     if (wallMinutes(nextEnd) - wallMinutes(startsAt) < 15) { setCalendarFeedback('Durasi agenda minimum 15 menit.', true); return; }
     try {
       setCalendarFeedback('Menyimpan durasi agenda…');
       const saved = await saveEventTime(eventCard, startsAt, nextEnd);
       if (!saved) setCalendarFeedback('Perubahan agenda dibatalkan.');
     } catch (error) {
       setCalendarFeedback(`Durasi gagal diperbarui. ${error?.message || 'Coba lagi.'}`, true);
     }
   });
 });
 calendarRoot.querySelectorAll('[data-calendar-task-id]').forEach((task) => {
   task.addEventListener('dragstart', (event) => {
     calendarTask = task;
     event.dataTransfer.effectAllowed = 'copy';
     event.dataTransfer.setData('text/plain', task.dataset.calendarTaskId || '');
     task.classList.add('opacity-50');
   });
   task.addEventListener('dragend', () => {
     task.classList.remove('opacity-50');
     calendarTask = null;
     calendarRoot.querySelectorAll('[data-calendar-drop-date]').forEach((zone) => zone.classList.remove('is-over'));
   });
 });
 calendarRoot.querySelectorAll('[data-calendar-drop-date]').forEach((zone) => {
   zone.addEventListener('dragover', (event) => {
     if (!calendarTask && !calendarEvent) return;
     event.preventDefault();
     event.dataTransfer.dropEffect = calendarEvent ? 'move' : 'copy';
     zone.classList.add('is-over');
   });
   zone.addEventListener('dragleave', (event) => {
     if (!zone.contains(event.relatedTarget)) zone.classList.remove('is-over');
   });
   zone.addEventListener('drop', async (event) => {
     if (!calendarTask && !calendarEvent) return;
     event.preventDefault();
     event.stopPropagation();
     zone.classList.remove('is-over');
     if (calendarEvent) {
       const eventCard = calendarEvent;
       const previousParent = eventCard.parentElement;
       const previousNext = eventCard.nextSibling;
       const date = zone.dataset.calendarDropDate;
       const hour = Number(zone.dataset.calendarDropHour || 9);
       const startsAt = `${date}T${String(hour).padStart(2, '0')}:00`;
       const duration = wallMinutes(eventCard.dataset.calendarEventEnd) - wallMinutes(eventCard.dataset.calendarEventStart);
       const endsAt = wallDateTime(wallMinutes(startsAt) + Math.max(15, duration));
       calendarEvent = null;
       try {
         setCalendarFeedback(`Memindahkan “${eventCard.dataset.calendarEventTitle}”…`);
         zone.appendChild(eventCard);
         const saved = await saveEventTime(eventCard, startsAt, endsAt);
         if (!saved) setCalendarFeedback('Perubahan agenda dibatalkan.');
       } catch (error) {
         if (previousParent) previousParent.insertBefore(eventCard, previousNext?.parentNode === previousParent ? previousNext : null);
         console.error('DevFlow calendar move failed:', error);
         setCalendarFeedback(`Agenda gagal dipindahkan. ${error?.message || 'Coba lagi.'}`, true);
       }
       return;
     }
     const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
     const taskId = calendarTask.dataset.calendarTaskId;
     const title = calendarTask.dataset.calendarTaskTitle;
     const date = zone.dataset.calendarDropDate;
     let hour = Number(zone.dataset.calendarDropHour || 9);
     if (!csrf || !taskId || !date || !title) {
       setCalendarFeedback('Jadwal gagal disimpan. Muat ulang halaman lalu coba lagi.', true);
       return;
     }
     const startsAt = `${date}T${String(hour).padStart(2, '0')}:00`;
     const [year, month, day] = date.split('-').map(Number);
     const endDate = new Date(Date.UTC(year, month - 1, day, hour + 1));
     const endDateString = `${endDate.getUTCFullYear()}-${String(endDate.getUTCMonth() + 1).padStart(2, '0')}-${String(endDate.getUTCDate()).padStart(2, '0')}`;
     const endsAt = `${endDateString}T${String(endDate.getUTCHours()).padStart(2, '0')}:${String(endDate.getUTCMinutes()).padStart(2, '0')}`;
     setCalendarFeedback(`Menjadwalkan “${title}”…`);
     try {
       const response = await fetch(calendarRoot.dataset.calendarStoreUrl, {
         method: 'POST', credentials: 'same-origin',
         headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json' },
         body: JSON.stringify({ title, task_id: Number(taskId), starts_at: startsAt, ends_at: endsAt, timezone: calendarRoot.dataset.calendarTimezone }),
       });
       const payload = await response.json().catch(() => null);
       if (!response.ok || !payload?.event?.html) throw new Error(payload?.message || `HTTP ${response.status}`);
       const eventTemplate = document.createElement('template');
       eventTemplate.innerHTML = payload.event.html.trim();
       const eventCard = eventTemplate.content.firstElementChild;
       if (eventCard) {
         eventCard.addEventListener('dragstart', (dragEvent) => {
           if (dragEvent.target.closest('button, a, input, select, textarea, form, summary')) { dragEvent.preventDefault(); return; }
           calendarEvent = eventCard;
           dragEvent.dataTransfer.effectAllowed = 'move';
           dragEvent.dataTransfer.setData('text/plain', eventCard.dataset.calendarEventId || '');
           eventCard.classList.add('opacity-50');
         });
         eventCard.addEventListener('dragend', () => {
           eventCard.classList.remove('opacity-50');
           calendarEvent = null;
           calendarRoot.querySelectorAll('[data-calendar-drop-date]').forEach((dropZone) => dropZone.classList.remove('is-over'));
         });
         zone.appendChild(eventCard);
       }
       const unscheduledRow = calendarTask.closest('li');
       unscheduledRow?.remove();
       const unscheduledCount = calendarRoot.querySelector('[data-calendar-unscheduled-count]');
       if (unscheduledCount) unscheduledCount.textContent = String(Math.max(0, Number(unscheduledCount.textContent) - 1));
       calendarTask = null;
       setCalendarFeedback(`“${title}” dijadwalkan.`);
     } catch (error) {
       console.error('DevFlow calendar scheduling failed:', error);
       setCalendarFeedback(`Tugas gagal dijadwalkan. ${error?.message || 'Coba lagi.'}`, true);
     }
   });
 });
}

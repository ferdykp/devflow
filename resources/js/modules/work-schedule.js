const workScheduleForm = document.querySelector('[data-work-schedule-preview]');
if (workScheduleForm) {
 const previewText = workScheduleForm.querySelector('[data-work-preview-text]');
 const previewDays = workScheduleForm.querySelector('[data-work-preview-days]');
 const labels = new Map([...workScheduleForm.querySelectorAll('input[name="working_days[]"]')].map((input) => [input.value, input.parentElement.textContent.trim()]));
 const updateWorkPreview = () => {
   const start = workScheduleForm.querySelector('[name="workday_start"]')?.value || '09:00';
   const end = workScheduleForm.querySelector('[name="workday_end"]')?.value || '17:00';
   const selected = [...workScheduleForm.querySelectorAll('input[name="working_days[]"]:checked')].map((input) => input.value);
   if (previewText) previewText.textContent = `${selected.map((day) => labels.get(day)).join(', ') || 'Belum memilih hari'} · ${start}–${end}`;
   if (previewDays) previewDays.innerHTML = [...workScheduleForm.querySelectorAll('input[name="working_days[]"]')].map((input) => `<span class="grid size-7 place-items-center rounded-md text-[10px] ${input.checked ? 'bg-brand text-on-brand' : 'bg-surface text-subtle'}">${labels.get(input.value)}</span>`).join('');
 };
 workScheduleForm.addEventListener('input', updateWorkPreview);
 workScheduleForm.addEventListener('change', updateWorkPreview);
 updateWorkPreview();
}

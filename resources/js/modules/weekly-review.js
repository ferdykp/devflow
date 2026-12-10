document.querySelectorAll('[data-weekly-select-all]').forEach((button) => {
 const checkboxes = [...button.closest('section')?.querySelectorAll('[data-weekly-task]') || []];
 button.addEventListener('click', () => {
   const shouldSelect = checkboxes.some((checkbox) => !checkbox.checked);
   checkboxes.forEach((checkbox) => { checkbox.checked = shouldSelect; });
   button.textContent = shouldSelect ? 'Batalkan pilihan' : 'Pilih semua';
 });
});

const developmentContextBuilder = document.querySelector('[data-context-builder]');
if (developmentContextBuilder) {
  const sectionsElement = developmentContextBuilder.querySelector('[data-context-sections]');
  const preview = developmentContextBuilder.querySelector('[data-context-preview]');
  const format = developmentContextBuilder.querySelector('[data-context-format]');
  const status = developmentContextBuilder.querySelector('[data-context-status]');
  const copyButton = developmentContextBuilder.querySelector('[data-context-copy]');
  let contextSections = [];
  try {
    contextSections = JSON.parse(sectionsElement?.textContent || '[]');
  } catch (error) {
    if (status) status.textContent = 'Preview konteks gagal dimuat. Muat ulang halaman untuk mencoba kembali.';
    console.error('DevFlow development context could not be parsed:', error);
  }
  const selectedSections = () => {
    const selectedKeys = new Set([...developmentContextBuilder.querySelectorAll('[data-context-section]:checked')].map((input) => input.value));
    return contextSections.filter((section) => selectedKeys.has(section.key));
  };
  const renderPreview = () => {
    if (!preview) return;
    const selected = selectedSections();
    const content = selected.map((section) => `## ${section.label} · ${section.source}\n${section.content}`).join('\n\n');
    const taskContent = contextSections.find((section) => section.key === 'task')?.content || 'Tugas tidak tersedia.';
    const introduction = {
      developer: `Konteks tugas: ${taskContent}`,
      assistant: 'Gunakan hanya konteks di bawah. Jangan mengklaim telah melihat file lokal, staged changes, atau keadaan repository yang tidak disediakan. Jangan memperluas scope; tanyakan bila bukti tidak cukup.',
      team: 'Konteks untuk menyelaraskan pekerjaan dan membahas langkah berikutnya bersama tim.',
    }[format?.value || 'developer'];
    preview.value = `${introduction}\n\n${content || 'Pilih setidaknya satu sumber konteks.'}`;
    if (copyButton) copyButton.disabled = selected.length === 0;
    if (status && selected.length === 0) status.textContent = 'Pilih setidaknya satu sumber untuk membuat preview.';
    else if (status) status.textContent = `${selected.length} sumber dipilih. Periksa isi sebelum menyalin.`;
  };
  developmentContextBuilder.querySelectorAll('[data-context-section]').forEach((input) => input.addEventListener('change', renderPreview));
  format?.addEventListener('change', renderPreview);
  copyButton?.addEventListener('click', async () => {
    if (!preview || !status || copyButton.disabled) return;
    try {
      await navigator.clipboard.writeText(preview.value);
      status.textContent = 'Konteks disalin ke clipboard.';
    } catch (error) {
      preview.focus();
      preview.select();
      status.textContent = 'Clipboard tidak tersedia. Preview dipilih agar dapat disalin manual.';
    }
  });
  renderPreview();
}

// Progressive enhancement: native forms still work without JavaScript.
const dfThemeKey = 'devflow.theme';
function dfSyncThemeToggle() {
    const isDark = document.documentElement.dataset.theme === 'dark';
    document.querySelector('meta[name="theme-color"]')?.setAttribute('content', isDark ? '#1b181c' : '#f6f1ea');
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-label', isDark ? 'Aktifkan tema terang' : 'Aktifkan tema gelap');
        button.setAttribute('aria-pressed', String(isDark));
        const label = button.querySelector('[data-theme-label]');
        if (label) label.textContent = isDark ? 'Tema terang' : 'Tema gelap';
        const icon = button.querySelector('[data-theme-icon]');
        icon?.classList.toggle('fa-moon', !isDark);
        icon?.classList.toggle('fa-sun', isDark);
    });
}
dfSyncThemeToggle();
const relativeTimeElements = [...document.querySelectorAll('[data-relative-timestamp]')];
if (relativeTimeElements.length && typeof Intl.RelativeTimeFormat === 'function') {
  const relativeTimeFormatter = new Intl.RelativeTimeFormat(document.documentElement.lang || 'id', { numeric: 'auto' });
  const updateRelativeTimes = () => {
    const nowInSeconds = Math.floor(Date.now() / 1000);
    relativeTimeElements.forEach((element) => {
      const timestamp = Number(element.dataset.relativeTimestamp);
      if (!Number.isFinite(timestamp)) return;

      const elapsedSeconds = Math.max(0, nowInSeconds - timestamp);
      const [value, unit] = elapsedSeconds < 60
        ? [elapsedSeconds, 'second']
        : elapsedSeconds < 3600
          ? [Math.floor(elapsedSeconds / 60), 'minute']
          : elapsedSeconds < 86400
            ? [Math.floor(elapsedSeconds / 3600), 'hour']
            : elapsedSeconds < 604800
              ? [Math.floor(elapsedSeconds / 86400), 'day']
              : elapsedSeconds < 2629800
                ? [Math.floor(elapsedSeconds / 604800), 'week']
                : elapsedSeconds < 31557600
                  ? [Math.floor(elapsedSeconds / 2629800), 'month']
                  : [Math.floor(elapsedSeconds / 31557600), 'year'];

      element.textContent = relativeTimeFormatter.format(-value, unit);
    });
  };

  updateRelativeTimes();
  window.setInterval(updateRelativeTimes, 1000);
}
const githubActivitySection = document.querySelector('[data-github-channel]');
if (githubActivitySection && window.Echo) {
  window.Echo.private(githubActivitySection.dataset.githubChannel)
    .listen('.github.activity.updated', () => window.location.reload());
}
document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = theme;
        try { localStorage.setItem(dfThemeKey, theme); } catch {}
        dfSyncThemeToggle();
    });
});

document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    button.addEventListener('click', () => {
        const field = document.getElementById(button.getAttribute('aria-controls'));
        if (!field) return;
        const reveal = field.type === 'password';
        field.type = reveal ? 'text' : 'password';
        button.setAttribute('aria-label', reveal ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('title', reveal ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('aria-pressed', String(reveal));
        const icon = button.querySelector('[data-password-icon]');
        icon?.classList.toggle('fa-eye', !reveal);
        icon?.classList.toggle('fa-eye-slash', reveal);
    });
});
const password = document.querySelector('#password');
const confirmation = document.querySelector('#password_confirmation');
const matchHint = document.querySelector('[data-password-match]');
function updateMatch() {
    if (!matchHint || !password || !confirmation) return;
    if (!confirmation.value) { confirmation.setCustomValidity(''); matchHint.textContent = 'Ulangi kata sandi untuk konfirmasi.'; matchHint.className = 'mt-1.5 text-xs text-zinc-500'; return; }
    const matches = password.value === confirmation.value;
    matchHint.textContent = matches ? 'Kata sandi sudah cocok.' : 'Kata sandi belum cocok.';
    matchHint.className = 'mt-1.5 text-xs ' + (matches ? 'text-green-700' : 'text-red-600');
    confirmation.setCustomValidity(matches ? '' : 'Kata sandi harus sama.');
}
password?.addEventListener('input', updateMatch);
confirmation?.addEventListener('input', updateMatch);
document.querySelectorAll('[data-markdown-editor]').forEach((editor) => {
  const input = editor.querySelector('[data-markdown-input]');
  const preview = editor.querySelector('[data-markdown-preview]');
  const previewButton = editor.querySelector('[data-markdown-action="preview"]');
  const previewLabel = editor.querySelector('[data-preview-label]');
  if (!input || !preview || !previewButton) return;

  const escapeHtml = (value) => value.replace(/[&<>"']/g, (character) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
  })[character]);
  const inlineMarkdown = (value) => {
    const tokens = [];
    const tokenise = (html) => `\u0000${tokens.push(html) - 1}\u0000`;
    let html = escapeHtml(value);
    html = html.replace(/`([^`]+)`/g, (_match, code) => tokenise(`<code>${code}</code>`));
    html = html.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+|mailto:[^\s)]+)\)/g, (_match, label, href) => tokenise(`<a href="${href}" target="_blank" rel="noopener noreferrer">${label}</a>`));
    html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>').replace(/~~(.+?)~~/g, '<del>$1</del>').replace(/\*(.+?)\*/g, '<em>$1</em>');
    return html.replace(/\u0000(\d+)\u0000/g, (_match, index) => tokens[Number(index)]);
  };
  const renderPreview = () => {
    const lines = input.value.replace(/\r/g, '').split('\n');
    const output = [];
    let paragraph = [];
    let listType = null;
    let codeLines = null;
    let quoteLines = [];
    const flushParagraph = () => {
      if (paragraph.length) output.push(`<p>${paragraph.map(inlineMarkdown).join('<br>')}</p>`);
      paragraph = [];
    };
    const closeList = () => {
      if (listType) output.push(`</${listType}>`);
      listType = null;
    };
    const flushQuote = () => {
      if (quoteLines.length) output.push(`<blockquote><p>${quoteLines.map(inlineMarkdown).join('<br>')}</p></blockquote>`);
      quoteLines = [];
    };

    lines.forEach((line, index) => {
      if (line.trim().startsWith('```')) {
        flushParagraph(); closeList(); flushQuote();
        if (codeLines === null) codeLines = [];
        else { output.push(`<pre><code>${escapeHtml(codeLines.join('\n'))}</code></pre>`); codeLines = null; }
        return;
      }
      if (codeLines !== null) { codeLines.push(line); return; }
      if (/^\s*\|?\s*:?-{3,}/.test(line) && lines[index - 1]?.includes('|')) return;
      if (line.includes('|') && lines[index + 1]?.match(/^\s*\|?\s*:?-{3,}/)) {
        flushParagraph(); closeList(); flushQuote();
        const cells = line.split('|').filter((cell, cellIndex, all) => !(cellIndex === 0 && !cell.trim()) && !(cellIndex === all.length - 1 && !cell.trim()));
        const rows = [cells];
        let rowIndex = index + 2;
        while (rowIndex < lines.length && lines[rowIndex].includes('|')) {
          rows.push(lines[rowIndex].split('|').filter((cell, cellIndex, all) => !(cellIndex === 0 && !cell.trim()) && !(cellIndex === all.length - 1 && !cell.trim())));
          rowIndex++;
        }
        output.push(`<table><thead><tr>${rows[0].map((cell) => `<th>${inlineMarkdown(cell.trim())}</th>`).join('')}</tr></thead><tbody>${rows.slice(1).map((row) => `<tr>${rows[0].map((_cell, cellIndex) => `<td>${inlineMarkdown((row[cellIndex] || '').trim())}</td>`).join('')}</tr>`).join('')}</tbody></table>`);
        for (let skipped = index + 1; skipped < rowIndex; skipped++) lines[skipped] = '';
        return;
      }
      if (!line.trim()) { flushParagraph(); closeList(); flushQuote(); return; }
      if (/^\s*([-*_])(?:\s*\1){2,}\s*$/.test(line)) { flushParagraph(); closeList(); flushQuote(); output.push('<hr>'); return; }
      const heading = line.match(/^(#{1,3})\s+(.+)$/);
      if (heading) { flushParagraph(); closeList(); flushQuote(); const level = heading[1].length; output.push(`<h${level}>${inlineMarkdown(heading[2])}</h${level}>`); return; }
      if (/^>\s?/.test(line)) { flushParagraph(); closeList(); quoteLines.push(line.replace(/^>\s?/, '')); return; }
      const listItem = line.match(/^\s*(?:[-*+]\s+|\d+\.\s+)(.*)$/);
      if (listItem) {
        flushParagraph(); flushQuote();
        const nextType = /^\s*\d+\./.test(line) ? 'ol' : 'ul';
        if (listType !== nextType) { closeList(); output.push(`<${nextType}>`); listType = nextType; }
        const content = listItem[1].replace(/^\[ \]\s*/, '☐ ').replace(/^\[x\]\s*/i, '☑ ');
        output.push(`<li>${inlineMarkdown(content)}</li>`);
        return;
      }
      closeList(); flushQuote(); paragraph.push(line);
    });
    flushParagraph(); closeList(); flushQuote();
    if (codeLines !== null) output.push(`<pre><code>${escapeHtml(codeLines.join('\n'))}</code></pre>`);
    preview.innerHTML = output.length ? output.join('') : '<p class="text-zinc-400">Pratinjau catatan akan muncul di sini.</p>';
  };
  const replaceSelection = (before, after, placeholder) => {
    const start = input.selectionStart;
    const end = input.selectionEnd;
    const selected = input.value.slice(start, end) || placeholder;
    input.setRangeText(`${before}${selected}${after}`, start, end, 'select');
    input.focus();
    input.dispatchEvent(new Event('input', { bubbles: true }));
  };
  const prefixLines = (prefix) => {
    const start = input.selectionStart;
    const end = input.selectionEnd;
    const lineStart = input.value.lastIndexOf('\n', Math.max(0, start - 1)) + 1;
    const lineEndIndex = input.value.indexOf('\n', end);
    const lineEnd = lineEndIndex === -1 ? input.value.length : lineEndIndex;
    const block = input.value.slice(lineStart, lineEnd) || 'Tulis di sini';
    const updated = block.split('\n').map((line) => `${prefix}${line}`).join('\n');
    input.setRangeText(updated, lineStart, lineEnd, 'select');
    input.focus();
    input.dispatchEvent(new Event('input', { bubbles: true }));
  };

  editor.querySelectorAll('[data-markdown-action]').forEach((button) => {
    button.addEventListener('click', () => {
      const action = button.dataset.markdownAction;
      if (action === 'preview') {
        const showing = preview.hidden;
        if (showing) renderPreview();
        preview.hidden = !showing;
        input.hidden = showing;
        previewButton.setAttribute('aria-pressed', String(showing));
        if (previewLabel) previewLabel.textContent = showing ? 'Kembali menulis' : 'Pratinjau';
        return;
      }
      if (action === 'undo' || action === 'redo') { input.focus(); document.execCommand(action); return; }
      if (action === 'heading1') { prefixLines('# '); return; }
      if (action === 'heading2') { prefixLines('## '); return; }
      if (action === 'heading3') { prefixLines('### '); return; }
      if (action === 'unordered-list') { prefixLines('- '); return; }
      if (action === 'ordered-list') { prefixLines('1. '); return; }
      if (action === 'checklist') { prefixLines('- [ ] '); return; }
      if (action === 'quote') { prefixLines('> '); return; }
      if (action === 'bold') { replaceSelection('**', '**', 'teks tebal'); return; }
      if (action === 'italic') { replaceSelection('*', '*', 'teks miring'); return; }
      if (action === 'strike') { replaceSelection('~~', '~~', 'teks dicoret'); return; }
      if (action === 'inline-code') { replaceSelection('`', '`', 'kode'); return; }
      if (action === 'code-block') { replaceSelection('\n```\n', '\n```\n', 'tulis kode di sini'); return; }
      if (action === 'link') { replaceSelection('[', '](https://)', 'teks tautan'); return; }
      if (action === 'table') { replaceSelection('', '', '| Kolom 1 | Kolom 2 |\n| --- | --- |\n| Isi | Isi |'); }
      if (action === 'divider') { replaceSelection('\n\n', '\n\n', '---'); }
    });
  });
});
const createDialogs = [...document.querySelectorAll('[data-create-dialog]')];
const openCreateDialog = (type) => {
  const dialog = createDialogs.find((candidate) => candidate.dataset.createType === type);
  if (!dialog) return false;
  if (!dialog.open) dialog.showModal();
  return true;
};
document.querySelectorAll('[data-create-open]').forEach((button) => {
  button.addEventListener('click', (event) => {
    const dialog = createDialogs.find((candidate) => candidate.dataset.createType === button.dataset.createOpen);
    if (openCreateDialog(button.dataset.createOpen)) event.preventDefault();

    if (dialog && button.dataset.eventStart) {
      const form = dialog.querySelector('form');
      const startField = form?.elements.namedItem('starts_at');
      const endField = form?.elements.namedItem('ends_at');
      const [datePart, timePart] = button.dataset.eventStart.split('T');
      const [year, month, day] = datePart.split('-').map(Number);
      const [hour, minute] = timePart.split(':').map(Number);
      const end = new Date(Date.UTC(year, month - 1, day, hour, minute + 60));
      const pad = (value) => String(value).padStart(2, '0');

      if (startField) startField.value = button.dataset.eventStart;
      if (endField) {
        endField.value = `${end.getUTCFullYear()}-${pad(end.getUTCMonth() + 1)}-${pad(end.getUTCDate())}T${pad(end.getUTCHours())}:${pad(end.getUTCMinutes())}`;
      }
    }

    if (!button.dataset.routineTemplate) return;
    const form = createDialogs.find((dialog) => dialog.dataset.createType === 'routine')?.querySelector('form');
    if (!form) return;
    try {
      const template = JSON.parse(button.dataset.routineTemplate);
      for (const [name, value] of Object.entries({ title: template.title, frequency: template.frequency, target_per_week: template.target, estimated_minutes: template.minutes, minimum_action: template.minimum, normal_action: template.normal, extended_action: template.extended })) {
        const field = form.elements.namedItem(name);
        if (field) field.value = value;
      }
      form.querySelectorAll('input[name="days_of_week[]"]').forEach((field) => {
        field.checked = template.days.includes(Number(field.value));
      });
    } catch (error) {
      console.error('DevFlow routine template could not be loaded:', error);
    }
  });
});
createDialogs.forEach((dialog) => {
  dialog.querySelector('[data-create-close]')?.addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
  });
  if (dialog.hasAttribute('data-create-errors')) dialog.showModal();
});
window.addEventListener('pageshow', (event) => {
  if (event.persisted) createDialogs.forEach((dialog) => { if (dialog.open) dialog.close(); });
});
const createType = new URLSearchParams(window.location.search).get('quick_add') || new URLSearchParams(window.location.search).get('create');
if (createType) openCreateDialog(createType);
const confirmDialog = document.createElement('dialog');
confirmDialog.className = 'fixed inset-0 m-auto max-h-[calc(100dvh-32px)] w-[min(520px,calc(100vw-32px))] max-w-[calc(100vw-32px)] overflow-y-auto overscroll-contain rounded-2xl border border-zinc-200 bg-white p-6 shadow-xl';
confirmDialog.setAttribute('data-confirm-dialog', '');
confirmDialog.setAttribute('aria-labelledby', 'confirmation-title');
confirmDialog.setAttribute('aria-describedby', 'confirmation-message');
confirmDialog.innerHTML = '<h2 id="confirmation-title" class="text-lg font-semibold">Konfirmasi tindakan</h2><p id="confirmation-message" data-dialog-message class="mt-2 text-sm leading-6 text-zinc-600 [overflow-wrap:anywhere]"></p><div class="mt-6 flex flex-wrap justify-end gap-2"><button type="button" data-dialog-cancel class="min-h-11 rounded-lg border border-zinc-200 px-4 py-2 text-sm">Batal</button><button type="button" data-dialog-confirm class="min-h-11 rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white">Ya, lanjutkan</button></div>';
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
  confirmButton.classList.toggle('bg-blue-700', !danger);
  confirmButton.classList.toggle('hover:bg-blue-800', !danger);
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

// Keep native submit controls enabled during form submission.
// Disabling the submitter synchronously inside `submit` can prevent a form
// navigation in some browsers. Server-side validation remains authoritative.

// Installable PWA: register only on secure origins; no authenticated content is cached.
if ('serviceWorker' in navigator && (window.isSecureContext || location.hostname === 'localhost')) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {
            // Offline availability is optional; normal navigation continues to work.
        });
    });
}

const webPushControls = document.querySelector('[data-webpush-controls]');
if (webPushControls) {
  const enablePushButton = webPushControls.querySelector('[data-webpush-enable]');
  const disablePushButton = webPushControls.querySelector('[data-webpush-disable]');
  const testPushButton = webPushControls.querySelector('[data-webpush-test]');
  const rawTestPushButton = webPushControls.querySelector('[data-webpush-raw-test]');
  const localTestPushButton = webPushControls.querySelector('[data-webpush-local-test]');
  const pushStatus = webPushControls.querySelector('[data-webpush-status]');
  const vapidPublicKey = webPushControls.dataset.publicKey;
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

  const setPushEnabled = (enabled) => {
    enablePushButton.hidden = enabled;
    disablePushButton.hidden = !enabled;
    testPushButton.hidden = !enabled;
    rawTestPushButton.hidden = !enabled;
    localTestPushButton.hidden = !enabled;
  };

  const testLocalNotification = async () => {
    localTestPushButton.disabled = true;
    pushStatus.textContent = 'Meminta Android menampilkan notifikasi lokal…';

    try {
      const registration = await navigator.serviceWorker.ready;
      await registration.showNotification('Tes notifikasi DevFlow', {
        body: 'Jika terlihat, izin dan tampilan notifikasi Android berfungsi.',
        icon: '/icons/icon-192.png',
        badge: '/icons/icon-192.png',
        tag: `devflow-local-test-${Date.now()}`,
        data: { url: window.location.href },
      });
      pushStatus.textContent = 'Browser menerima permintaan menampilkan notifikasi lokal. Periksa panel HP.';
    } catch (error) {
      pushStatus.textContent = error instanceof Error
        ? `Notifikasi lokal gagal: ${error.name}. Periksa izin notifikasi Android.`
        : 'Notifikasi lokal gagal. Periksa izin notifikasi Android.';
    } finally {
      localTestPushButton.disabled = false;
    }
  };

  const testPush = async (withoutPayload = false) => {
    const activeButton = withoutPayload ? rawTestPushButton : testPushButton;
    activeButton.disabled = true;
    pushStatus.textContent = withoutPayload ? 'Mengirim tes push tanpa payload…' : 'Mengirim notifikasi percobaan…';
    let timeoutId;
    let messageHandler;

    try {
      const registration = await navigator.serviceWorker.ready;
      await registration.update();

      if (registration.installing) {
        const installingWorker = registration.installing;
        await new Promise((resolve) => {
          const finishWhenReady = () => {
            if (installingWorker.state !== 'activated' && installingWorker.state !== 'redundant') return;

            installingWorker.removeEventListener('statechange', finishWhenReady);
            resolve();
          };

          installingWorker.addEventListener('statechange', finishWhenReady);
          finishWhenReady();
        });
      }

      const subscription = await registration.pushManager.getSubscription();

      if (!subscription) {
        throw new Error('Perangkat ini belum memiliki langganan push.');
      }

      const testId = withoutPayload ? null : crypto.randomUUID();
      const pushDeliveryConfirmation = new Promise((resolve) => {
        messageHandler = (event) => {
          if (!['devflow-push-test-shown', 'devflow-push-test-failed'].includes(event.data?.type)
            || event.data?.testId !== testId) return;

          window.navigator.serviceWorker.removeEventListener('message', messageHandler);
          window.clearTimeout(timeoutId);
          resolve(event.data.type);
        };

        window.navigator.serviceWorker.addEventListener('message', messageHandler);
        timeoutId = window.setTimeout(() => {
          window.navigator.serviceWorker.removeEventListener('message', messageHandler);
          resolve('timeout');
        }, 15000);
      });

      const response = await fetch(webPushControls.dataset.testUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ endpoint: subscription.endpoint, test_id: testId, without_payload: withoutPayload }),
      });
      const result = await response.json();
      pushStatus.textContent = result.message || 'Server tidak memberikan status pengiriman.';

      if (!response.ok) return;

      const pushStatusResult = await pushDeliveryConfirmation;

      if (withoutPayload) {
        if (pushStatusResult === 'devflow-push-test-shown') {
          pushStatus.textContent = 'Push tanpa payload diterima browser dan notifikasi diminta tampil. Ini mengarah ke masalah payload terenkripsi.';
        } else if (pushStatusResult === 'devflow-push-test-failed') {
          pushStatus.textContent = 'Push tanpa payload sampai ke browser, tetapi notifikasi gagal ditampilkan.';
        } else {
          pushStatus.textContent = 'Layanan push menerima tes tanpa payload, tetapi browser tidak mengonfirmasi dalam 15 detik.';
        }

        return;
      }

      if (pushStatusResult === 'devflow-push-test-shown') {
        pushStatus.textContent = 'Push diterima browser dan Android diminta menampilkan notifikasi. Periksa panel notifikasi.';
      } else if (pushStatusResult === 'devflow-push-test-failed') {
        pushStatus.textContent = 'Browser menerima push, tetapi gagal meminta notifikasi tampil. Periksa izin notifikasi Android.';
      } else {
        pushStatus.textContent = 'Layanan push menerima tes, tetapi browser tidak mengonfirmasi dalam 15 detik.';
      }
    } catch (error) {
      pushStatus.textContent = error instanceof Error
        ? error.message
        : 'Tidak dapat menghubungi server untuk mengirim tes push.';
    } finally {
      if (timeoutId) window.clearTimeout(timeoutId);
      if (messageHandler) window.navigator.serviceWorker.removeEventListener('message', messageHandler);
      activeButton.disabled = false;
    }
  };

  const base64UrlToUint8Array = (value) => {
    const base64 = value.replace(/-/g, '+').replace(/_/g, '/');
    const paddedBase64 = base64 + '='.repeat((4 - (base64.length % 4)) % 4);
    const rawData = window.atob(paddedBase64);

    return Uint8Array.from(rawData, (character) => character.charCodeAt(0));
  };

  const saveSubscription = async (subscription) => {
    const response = await fetch(webPushControls.dataset.storeUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify(subscription),
    });

    if (!response.ok) {
      throw new Error('DevFlow gagal menyimpan langganan push perangkat ini.');
    }
  };

  const checkPushSubscription = async () => {
    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
      pushStatus.textContent = 'Browser di perangkat ini belum mendukung notifikasi push.';
      enablePushButton.disabled = true;

      return;
    }

    if (Notification.permission === 'denied') {
      pushStatus.textContent = 'Izin notifikasi diblokir. Ubah izin DevFlow di pengaturan browser atau perangkat.';

      return;
    }

    try {
      const registration = await navigator.serviceWorker.ready;
      const subscription = await registration.pushManager.getSubscription();

      if (subscription) {
        await saveSubscription(subscription.toJSON());
        setPushEnabled(true);
        pushStatus.textContent = 'Push aktif pada perangkat ini.';

        return;
      }

      setPushEnabled(false);
      pushStatus.textContent = 'Push belum aktif pada perangkat ini.';
    } catch {
      pushStatus.textContent = 'DevFlow belum dapat memeriksa langganan push perangkat ini.';
    }
  };

  enablePushButton.addEventListener('click', async () => {
    enablePushButton.disabled = true;
    pushStatus.textContent = 'Meminta izin notifikasi…';

    try {
      const permission = await Notification.requestPermission();
      if (permission !== 'granted') {
        pushStatus.textContent = 'Izin notifikasi belum diberikan.';

        return;
      }

      const registration = await navigator.serviceWorker.ready;
      const subscription = await registration.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: base64UrlToUint8Array(vapidPublicKey),
      });

      await saveSubscription(subscription.toJSON());
      setPushEnabled(true);
      pushStatus.textContent = 'Push aktif pada perangkat ini.';
    } catch {
      pushStatus.textContent = 'Push gagal diaktifkan. Pastikan DevFlow dibuka lewat HTTPS dan izin notifikasi tersedia.';
    } finally {
      enablePushButton.disabled = false;
    }
  });

  disablePushButton.addEventListener('click', async () => {
    disablePushButton.disabled = true;

    try {
      const registration = await navigator.serviceWorker.ready;
      const subscription = await registration.pushManager.getSubscription();

      if (subscription) {
        const response = await fetch(webPushControls.dataset.deleteUrl, {
          method: 'DELETE',
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ endpoint: subscription.endpoint }),
        });

        if (!response.ok) {
          throw new Error('Subscription deletion failed.');
        }

        await subscription.unsubscribe();
      }

      setPushEnabled(false);
      pushStatus.textContent = 'Push dinonaktifkan pada perangkat ini.';
    } catch {
      pushStatus.textContent = 'Push gagal dinonaktifkan. Coba lagi.';
    } finally {
      disablePushButton.disabled = false;
    }
  });

  testPushButton.addEventListener('click', () => testPush(false));
  rawTestPushButton.addEventListener('click', () => testPush(true));
  localTestPushButton.addEventListener('click', testLocalNotification);

  checkPushSubscription();
}

// Command palette (progressive enhancement; links always navigate normally).
const navigationProgress = document.getElementById('df-navigation-progress');
document.addEventListener('click', (event) => {
  if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
  const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
  if (!link || link.target || link.hasAttribute('download')) return;
  const destination = new URL(link.href, window.location.href);
  if (destination.origin !== window.location.origin || destination.hash || (destination.pathname === window.location.pathname && destination.search === window.location.search)) return;
  navigationProgress?.classList.add('is-loading');
}, { capture: true });
window.addEventListener('pageshow', () => {
  navigationProgress?.classList.remove('is-loading');
});

const dfPalette = document.getElementById('df-command');
const dfSearch = document.querySelector('[data-command-input]');
const dfItems = [...document.querySelectorAll('[data-command-item]')];
const dfTaskSearchItem = document.querySelector('[data-command-task-search]');
const dfTaskSearchLabel = document.querySelector('[data-command-task-label]');
const dfNavActionsMenu = document.querySelector('[data-nav-actions-menu]');
let dfActive = 0;
function dfVisibleItems(){return dfItems.filter(item=>!item.hidden)}
function dfHighlight(){dfVisibleItems().forEach((item,index)=>item.toggleAttribute('data-active',index===dfActive));}
function dfOpen(){if(!dfPalette || dfPalette.open)return;dfNavActionsMenu?.removeAttribute('open');dfPalette.showModal();dfSearch.value='';dfItems.forEach(item=>item.hidden=item===dfTaskSearchItem);document.querySelector('[data-command-empty]').hidden=true;dfActive=0;dfHighlight();dfSearch.focus()}
document.querySelectorAll('[data-command-open]').forEach(button=>button.addEventListener('click',dfOpen));
document.addEventListener('click',event=>{if(dfNavActionsMenu?.open&&!dfNavActionsMenu.contains(event.target))dfNavActionsMenu.open=false});
dfNavActionsMenu?.addEventListener('keydown',event=>{if(event.key==='Escape'&&dfNavActionsMenu.open){dfNavActionsMenu.open=false;dfNavActionsMenu.querySelector('summary')?.focus();event.stopPropagation()}});
document.addEventListener('keydown',event=>{if((event.ctrlKey||event.metaKey)&&event.key.toLowerCase()==='k'){event.preventDefault();dfPalette?.open?dfPalette.close():dfOpen()}});
dfSearch?.addEventListener('input',()=>{const term=dfSearch.value.trim();const normalizedTerm=term.toLowerCase();dfItems.forEach(item=>item.hidden=item===dfTaskSearchItem||!item.textContent.toLowerCase().includes(normalizedTerm));const routeMatches=dfVisibleItems().length>0;if(dfTaskSearchItem){dfTaskSearchItem.hidden=term.length===0||routeMatches;if(term){const taskUrl=new URL(dfTaskSearchItem.dataset.searchBase,window.location.origin);taskUrl.searchParams.set('q',term);dfTaskSearchItem.href=taskUrl.toString();dfTaskSearchLabel.textContent=`Cari tugas: ${term}`;}}dfActive=0;dfHighlight();document.querySelector('[data-command-empty]').hidden=dfVisibleItems().length>0});
dfSearch?.addEventListener('keydown',event=>{const visible=dfVisibleItems();if(event.key==='ArrowDown'){event.preventDefault();dfActive=Math.min(dfActive+1,visible.length-1);dfHighlight()}else if(event.key==='ArrowUp'){event.preventDefault();dfActive=Math.max(0,dfActive-1);dfHighlight()}else if(event.key==='Enter'&&visible[dfActive]){event.preventDefault();visible[dfActive].click()}});
dfPalette?.addEventListener('click',event=>{if(event.target===dfPalette)dfPalette.close()});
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
const dfRail=document.querySelector('[data-sidebar]');const dfScrim=document.querySelector('[data-sidebar-overlay]');
const dfRailOpeners=[...document.querySelectorAll('[data-sidebar-open]')];let dfRailLastOpener=null;
const dfRailMedia = window.matchMedia('(max-width: 850px)');
const dfStage = document.querySelector('.df-stage');
const dfSidebarCollapse = document.querySelector('[data-sidebar-collapse]');
const dfSidebarCollapseIcon = dfSidebarCollapse?.querySelector('[data-sidebar-collapse-icon]');
const dfSidebarCollapseKey = 'devflow.sidebar.collapsed';
let dfSidebarIsCollapsed = document.documentElement.dataset.sidebarCollapsed === 'true';
const dfRailScrollKey = 'devflow.sidebar.scrollTop';
const dfRailNavigation = dfRail?.querySelector('nav[aria-label="Navigasi utama"]');
const dfRailNavigationScrollKey = 'devflow.sidebar.navigation.scrollTop';
function dfSaveRailScroll() {
 if (!dfRail) return;
 try { sessionStorage.setItem(dfRailScrollKey, String(dfRail.scrollTop)); } catch {}
 try { if (dfRailNavigation) sessionStorage.setItem(dfRailNavigationScrollKey, String(dfRailNavigation.scrollTop)); } catch {}
}
function dfRestoreRailScroll() {
 if (!dfRail) return;
 try {
  const savedScrollTop = Number(sessionStorage.getItem(dfRailScrollKey));
  if (Number.isFinite(savedScrollTop) && savedScrollTop >= 0) dfRail.scrollTop = savedScrollTop;
 } catch {}
 try {
  const savedNavigationScrollTop = Number(sessionStorage.getItem(dfRailNavigationScrollKey));
  if (dfRailNavigation && Number.isFinite(savedNavigationScrollTop) && savedNavigationScrollTop >= 0) {
   dfRailNavigation.scrollTop = savedNavigationScrollTop;
  }
 } catch {}
}
dfRail?.addEventListener('scroll', dfSaveRailScroll, { passive: true });
dfRailNavigation?.addEventListener('scroll', dfSaveRailScroll, { passive: true });
window.addEventListener('pagehide', dfSaveRailScroll);
window.addEventListener('pageshow', () => window.requestAnimationFrame(dfRestoreRailScroll));
window.requestAnimationFrame(dfRestoreRailScroll);
function dfSyncSidebarCollapse() {
 if (!dfRail || !dfSidebarCollapse) return;
 dfRail.toggleAttribute('data-collapsed', dfSidebarIsCollapsed);
 dfSidebarCollapse.setAttribute('aria-pressed', String(dfSidebarIsCollapsed));
 dfSidebarCollapse.setAttribute('aria-label', dfSidebarIsCollapsed ? 'Perlebar sidebar' : 'Kecilkan sidebar');
 dfSidebarCollapse.setAttribute('title', dfSidebarIsCollapsed ? 'Perlebar sidebar' : 'Kecilkan sidebar');
 dfSidebarCollapseIcon?.classList.toggle('fa-angles-left', !dfSidebarIsCollapsed);
 dfSidebarCollapseIcon?.classList.toggle('fa-angles-right', dfSidebarIsCollapsed);
}
dfSyncSidebarCollapse();
dfSidebarCollapse?.addEventListener('click', () => {
 dfSidebarIsCollapsed = !dfSidebarIsCollapsed;
 document.documentElement.toggleAttribute('data-sidebar-collapsed', dfSidebarIsCollapsed);
 try { localStorage.setItem(dfSidebarCollapseKey, String(dfSidebarIsCollapsed)); } catch {}
 dfSyncSidebarCollapse();
});
function dfSyncRail(open) {
 if (!dfRail) return;
 const mobileOpen = dfRailMedia.matches && open;
 dfRail.inert = dfRailMedia.matches && !open;
 if (dfStage) dfStage.inert = mobileOpen;
 document.body.style.overflow = mobileOpen ? 'hidden' : '';
 dfRail.toggleAttribute('data-open', mobileOpen);
 if (dfScrim) dfScrim.hidden = !mobileOpen;
 dfRailOpeners.forEach((opener)=>opener.setAttribute('aria-expanded', String(mobileOpen)));
}
function dfSetRail(open) {
 if (open) dfRailLastOpener = document.activeElement instanceof HTMLElement ? document.activeElement : dfRailOpeners[0];
 dfSyncRail(open);
 if (open) document.querySelector('[data-sidebar-close]')?.focus();
 else (dfRailLastOpener ?? dfRailOpeners[0])?.focus();
}
dfSyncRail(false);
dfRailMedia.addEventListener('change', () => dfSyncRail(false));
dfRailOpeners.forEach((opener)=>opener.addEventListener('click',()=>dfSetRail(true)));document.querySelector('[data-sidebar-close]')?.addEventListener('click',()=>dfSetRail(false));dfScrim?.addEventListener('click',()=>dfSetRail(false));
document.addEventListener('keydown',event=>{
 if (!dfRail?.hasAttribute('data-open')) return;
 if (event.key === 'Escape') { dfSetRail(false); return; }
 if (event.key !== 'Tab') return;
 const focusable = [...dfRail.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')].filter((element) => !element.hidden);
 const first = focusable[0]; const last = focusable.at(-1);
 if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last?.focus(); }
 else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first?.focus(); }
});
// Context navigation marks the currently selected section without mutating app data.
document.querySelectorAll('.df-project-nav a[href^="#"]').forEach(anchor=>anchor.addEventListener('click',()=>{document.querySelectorAll('.df-project-nav a').forEach(link=>link.removeAttribute('aria-current'));anchor.setAttribute('aria-current','location')}));

// Toasts are non-blocking; focus/hover pause auto dismissal.
function initializeToast(toast) {
  let timer;
  const dismiss = () => { toast.classList.add('is-hiding'); setTimeout(() => toast.remove(), 220); };
  const start = () => { const timeout = Number(toast.dataset.timeout); if (timeout > 0) timer = setTimeout(dismiss, timeout); };
  const stop = () => clearTimeout(timer);
  toast.addEventListener('mouseenter', stop);
  toast.addEventListener('mouseleave', start);
  toast.addEventListener('focusin', stop);
  toast.addEventListener('focusout', start);
  toast.querySelector('[data-dismiss-toast]')?.addEventListener('click', () => { stop(); dismiss(); });
  start();
}
document.querySelectorAll('[data-toast]').forEach(initializeToast);
const showAsyncActionError = (message) => {
  const stack = document.querySelector('[data-toast-stack]');
  const template = document.querySelector('[data-error-toast-template]');
  if (!stack || !template) return;
  const toast = template.content.firstElementChild.cloneNode(true);
  toast.querySelector('[data-error-message]').textContent = message;
  stack.appendChild(toast);
  initializeToast(toast);
};
const fadeAndRemove = (element) => {
  if (!element) return;
  element.style.transition = 'opacity 160ms ease, transform 160ms ease';
  element.style.opacity = '0';
  element.style.transform = 'translateY(-4px)';
  window.setTimeout(() => element.remove(), 170);
};
document.addEventListener('submit', async (event) => {
  const form = event.target.closest('form[data-async-form]');
  if (!form || form.dataset.asyncSubmitting === 'true') return;
  event.preventDefault();
  form.dataset.asyncSubmitting = 'true';
  const submitters = [...form.querySelectorAll('button[type="submit"], button:not([type]), select, input[type="submit"]')];
  submitters.forEach((button) => { button.disabled = true; });
  try {
    const response = await fetch(form.action, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      body: new FormData(form),
    });
    const payload = await response.json().catch(() => null);
    if (!response.ok) {
      const validationMessage = payload?.errors ? Object.values(payload.errors).flat()[0] : null;
      throw new Error(validationMessage || payload?.message || 'Perubahan gagal disimpan. Coba lagi.');
    }
    const action = form.dataset.asyncAction;
    if (action === 'task-status') {
      const card = form.closest('[data-task-card]');
      const status = payload?.task?.status || new FormData(form).get('status');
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
      const done = Boolean(payload?.done ?? new FormData(form).get('done') === '1');
      const doneField = form.querySelector('input[name="done"]');
      if (doneField) doneField.value = done ? '0' : '1';
      const checkbox = form.querySelector('[role="checkbox"]');
      checkbox?.setAttribute('aria-checked', String(done));
      const icon = checkbox?.querySelector('i');
      if (icon) icon.className = done ? 'fa-solid fa-square-check' : 'fa-regular fa-square';
      const label = form.querySelector('span');
      label?.classList.toggle('text-zinc-400', done);
      label?.classList.toggle('line-through', done);
      label?.classList.toggle('text-zinc-700', !done);
    } else if (action === 'my-day-complete') {
      const taskId = form.dataset.myDayTaskId;
      const taskForms = [...document.querySelectorAll('[data-my-day-task-id]')].filter((item) => item.dataset.myDayTaskId === taskId);
      const taskArticles = [...new Set(taskForms.map((item) => item.closest('article')).filter(Boolean))];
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
          statusBadge.className = 'rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] text-emerald-700';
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
        ? 'rounded-full bg-emerald-50 px-2 py-1 text-[10px] font-semibold text-emerald-700'
        : 'rounded-full bg-zinc-100 px-2 py-1 text-[10px] font-semibold text-zinc-600';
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
        row.classList.remove('bg-blue-50/50');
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
            badge.className = 'rounded-full bg-amber-50 px-2.5 py-1 text-[11px] text-amber-700';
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
     statusTitle.classList.toggle('text-zinc-400', isDone);
     statusTitle.classList.toggle('line-through', isDone);
     statusTitle.classList.toggle('text-zinc-900', !isDone);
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

document.querySelectorAll('[data-weekly-select-all]').forEach((button) => {
 const checkboxes = [...button.closest('section')?.querySelectorAll('[data-weekly-task]') || []];
 button.addEventListener('click', () => {
   const shouldSelect = checkboxes.some((checkbox) => !checkbox.checked);
   checkboxes.forEach((checkbox) => { checkbox.checked = shouldSelect; });
   button.textContent = shouldSelect ? 'Batalkan pilihan' : 'Pilih semua';
 });
});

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
   if (previewDays) previewDays.innerHTML = [...workScheduleForm.querySelectorAll('input[name="working_days[]"]')].map((input) => `<span class="grid size-7 place-items-center rounded-md text-[10px] ${input.checked ? 'bg-blue-600 text-white' : 'bg-white text-zinc-400'}">${labels.get(input.value)}</span>`).join('');
 };
 workScheduleForm.addEventListener('input', updateWorkPreview);
 workScheduleForm.addEventListener('change', updateWorkPreview);
 updateWorkPreview();
}

const calendarRoot = document.querySelector('[data-calendar-root]');
if (calendarRoot) {
 const feedback = document.createElement('p');
 feedback.className = 'sr-only';
 feedback.setAttribute('aria-live', 'polite');
 calendarRoot.prepend(feedback);
 let calendarTask = null;
 let calendarEvent = null;
 const setCalendarFeedback = (message, failed = false) => {
   feedback.className = `rounded-xl border px-4 py-3 text-sm ${failed ? 'border-red-200 bg-red-50 text-red-700' : 'border-blue-200 bg-blue-50 text-blue-700'}`;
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

// Project menus close predictably without affecting document/version details.
document.querySelectorAll('[data-project-menu], [data-task-menu]').forEach((menu) => {
  const panel = menu.querySelector('[data-project-menu-panel], [data-task-menu-panel]');
  const fitPanel = () => {
    if (!menu.open || !panel) return;
    const bounds = menu.getBoundingClientRect();
    const below = window.innerHeight - bounds.bottom - 24;
    const above = bounds.top - 80;
    const openAbove = below < 220 && above > below;
    panel.style.top = openAbove ? 'auto' : '100%';
    panel.style.bottom = openAbove ? 'calc(100% + 8px)' : 'auto';
    panel.style.maxHeight = `${Math.max(80, openAbove ? above : below)}px`;
  };
  menu.addEventListener('toggle', fitPanel);
  window.addEventListener('resize', fitPanel);
  document.addEventListener('click', (event) => {
    if (menu.open && !menu.contains(event.target) && !event.target.closest('dialog')) menu.open = false;
  });
  menu.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && menu.open) {
      menu.open = false;
      menu.querySelector('summary')?.focus();
      event.stopPropagation();
    }
  });
});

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

document.querySelectorAll('[data-clipboard-copy]').forEach((button) => {
  button.addEventListener('click', async () => {
    const target = document.getElementById(button.dataset.copyTarget || '');
    const status = document.getElementById(button.dataset.copyStatus || '');
    if (!target || !status) return;

    const text = target.textContent?.trim() || '';
    if (!text) {
      status.textContent = 'Tidak ada teks untuk disalin.';
      return;
    }

    try {
      await navigator.clipboard.writeText(text);
      status.textContent = button.dataset.copyTarget === 'commit-hook-token' ? 'Token disalin.' : 'Perintah pemasangan disalin.';
    } catch (error) {
      const selection = window.getSelection();
      const range = document.createRange();
      range.selectNodeContents(target);
      selection?.removeAllRanges();
      selection?.addRange(range);
      status.textContent = 'Clipboard tidak tersedia. Teks sudah dipilih; salin dengan Cmd+C atau Ctrl+C.';
    }
  });
});

document.querySelectorAll('[data-token-reveal]').forEach((button) => {
  button.addEventListener('click', async () => {
    const target = document.getElementById(button.dataset.tokenTarget || '');
    const copyButton = document.getElementById(button.dataset.tokenCopy || '');
    const status = document.getElementById(button.dataset.tokenStatus || '');
    if (!target || !copyButton || !status) return;

    if (!target.hidden) {
      target.textContent = '';
      target.hidden = true;
      copyButton.hidden = true;
      button.setAttribute('aria-expanded', 'false');
      button.textContent = 'Tampilkan token';
      status.textContent = 'Token disembunyikan.';
      return;
    }

    button.disabled = true;
    status.textContent = 'Memuat token…';
    try {
      const response = await fetch(button.dataset.tokenUrl || '', {
        method: 'POST',
        headers: {
          Accept: 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
        },
        credentials: 'same-origin',
      });
      const result = await response.json();
      if (!response.ok || typeof result.token !== 'string') {
        throw new Error(result.message || 'Token tidak dapat ditampilkan.');
      }

      target.textContent = result.token;
      target.hidden = false;
      copyButton.hidden = false;
      button.setAttribute('aria-expanded', 'true');
      button.textContent = 'Sembunyikan token';
      status.textContent = 'Token ditampilkan. Jangan bagikan token ini.';
    } catch (error) {
      status.textContent = error instanceof Error ? error.message : 'Token tidak dapat ditampilkan.';
    } finally {
      button.disabled = false;
    }
  });
});

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';

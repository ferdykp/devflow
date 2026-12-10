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
    preview.innerHTML = output.length ? output.join('') : '<p class="text-subtle">Pratinjau catatan akan muncul di sini.</p>';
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

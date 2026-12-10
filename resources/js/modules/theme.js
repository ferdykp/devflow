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
document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = theme;
        try { localStorage.setItem(dfThemeKey, theme); } catch {}
        dfSyncThemeToggle();
    });
});

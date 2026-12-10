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
    if (!confirmation.value) { confirmation.setCustomValidity(''); matchHint.textContent = 'Ulangi kata sandi untuk konfirmasi.'; matchHint.className = 'mt-1.5 text-xs text-subtle'; return; }
    const matches = password.value === confirmation.value;
    matchHint.textContent = matches ? 'Kata sandi sudah cocok.' : 'Kata sandi belum cocok.';
    matchHint.className = 'mt-1.5 text-xs ' + (matches ? 'text-green-700 dark:text-success' : 'text-red-600 dark:text-danger');
    confirmation.setCustomValidity(matches ? '' : 'Kata sandi harus sama.');
}
password?.addEventListener('input', updateMatch);
confirmation?.addEventListener('input', updateMatch);

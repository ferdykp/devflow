import { test, expect } from './fixtures';
import { completeOnboarding } from './onboarding';

test('agenda di tampilan minggu bisa diseret ke jam lain dan tersimpan', async ({ page, isMobile }) => {
  test.skip(isMobile, 'Perangkat sentuh memakai tampilan hari untuk mengubah jadwal.');
  const nonce = `${Date.now()}-${Math.random().toString(36).slice(2, 6)}`;
  await page.goto('/register');
  await page.getByLabel('Nama lengkap').fill('Calendar Tester');
  await page.getByLabel('Alamat email').fill(`calendar-${nonce}@example.test`);
  await page.getByLabel('Kata sandi', { exact: true }).fill('E2eSecurePass123!');
  await page.getByLabel('Ulangi kata sandi').fill('E2eSecurePass123!');
  await page.getByRole('button', { name: /Buat akun/ }).click();
  await completeOnboarding(page);

  await page.goto('/calendar?view=day&quick_add=event&hour=10');
  const dialog = page.locator('[data-create-dialog]').filter({ hasText: 'Tambah blok waktu' });
  await dialog.getByLabel('Judul').fill('Sesi fokus mingguan');
  await dialog.getByRole('button', { name: 'Simpan blok waktu' }).click();

  await page.goto('/calendar?view=week');
  const chip = page.locator('[data-calendar-event-title="Sesi fokus mingguan"]');
  await expect(chip).toBeVisible();
  const date = (await chip.getAttribute('data-calendar-event-start'))!.slice(0, 10);
  const target = page.locator(`[data-calendar-drop-date="${date}"][data-calendar-drop-hour="13"]`);
  const saved = page.waitForResponse(response => response.request().method() === 'PATCH'
    && /\/calendar\/events\/\d+/.test(new URL(response.url()).pathname) && response.status() === 200);
  await chip.evaluate((card, selector) => {
    const zone = document.querySelector(selector);
    if (!zone) throw new Error('Target cell was not found.');
    const dataTransfer = new DataTransfer();
    card.dispatchEvent(new DragEvent('dragstart', { bubbles: true, cancelable: true, dataTransfer }));
    zone.dispatchEvent(new DragEvent('dragover', { bubbles: true, cancelable: true, dataTransfer }));
    zone.dispatchEvent(new DragEvent('drop', { bubbles: true, cancelable: true, dataTransfer }));
  }, `[data-calendar-drop-date="${date}"][data-calendar-drop-hour="13"]`);
  await saved;

  await page.reload();
  await expect(target.locator('[data-calendar-event-title="Sesi fokus mingguan"]')).toBeVisible();
});

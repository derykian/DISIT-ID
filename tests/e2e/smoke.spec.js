import { test, expect } from '@playwright/test';

test('Smoke test halaman beranda dan detail produk DISIT ID', async ({ page }) => {
  // 1. Buka halaman utama (Perhatikan port :8000 dan angka 1 di akhir)
  await page.goto('http://127.0.0.1:8000');
  await expect(page).toHaveTitle(/DISIT/);

  // 2. Klik produk kemeja flanel
  await page.click('text=Flannel Cyber Punk Shirt');

  // 3. Pastikan masuk ke halaman detail dengan judul yang benar
  await expect(page.locator('h1.product-title')).toHaveText('Flannel Cyber Punk Shirt');
});

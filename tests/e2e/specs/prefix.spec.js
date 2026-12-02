// @ts-check
// Served under /demo/progress_business/ behind a prefix-stripping proxy (as in production):
// every link, asset, form action and redirect must keep the prefix.
const { test, expect } = require('@playwright/test');
const { IMAGE, watch, expectImagesLoaded } = require('./helpers');

const PREFIX = '/demo/progress_business/';

test('pages, assets and links stay under the prefix', async ({ page }) => {
  const problems = watch(page);
  for (const p of ['index.php', 'news.php', 'news_detail.php?id_news=1', 'products.php', 'gallery.php', 'contact.php', 'register.php', 'login.php', 'admin/index.php']) {
    const res = await page.goto(p);
    expect(res?.status(), p).toBe(200);
    expect(new URL(page.url()).pathname.startsWith(PREFIX)).toBe(true);
    await expectImagesLoaded(page);
    const bad = await page.evaluate((prefix) => Array.from(document.querySelectorAll('a[href], link[href], script[src], img[src], form[action]'))
      .map((el) => el.getAttribute('href') || el.getAttribute('src') || el.getAttribute('action') || '')
      .filter((u) => u.startsWith('/') && !u.startsWith(prefix)), PREFIX);
    expect(bad, `root-relative URLs without the prefix on ${p}`).toEqual([]);
  }
  expect(problems).toEqual([]);
});

test('member and admin flows keep the prefix', async ({ page }) => {
  await page.goto('login.php');
  await page.getByLabel('Username').fill('demo');
  await page.getByLabel('Password').fill('demo123');
  await page.getByRole('button', { name: 'Log in' }).click();
  await expect(page).toHaveURL(new RegExp(PREFIX + 'index\\.php'));
  await page.getByRole('link', { name: /Log out/ }).click();
  await expect(page).toHaveURL(new RegExp(PREFIX + 'index\\.php'));

  await page.goto('admin/news_admin.php');
  await expect(page).toHaveURL(new RegExp(PREFIX + 'admin/index\\.php\\?error2'));
  await page.getByLabel('Username').fill('admin');
  await page.getByLabel('Password').fill('admin123');
  await page.getByRole('button', { name: 'Sign in' }).click();
  await expect(page).toHaveURL(new RegExp(PREFIX + 'admin/news_admin\\.php'));

  const title = 'Prefix article ' + Date.now();
  await page.getByRole('main').getByRole('link', { name: 'Add News' }).click();
  await page.getByLabel(/Title/).fill(title);
  await page.getByLabel(/Article text/).fill('Body text.');
  await page.locator('#images').setInputFiles(IMAGE);
  await page.getByRole('button', { name: /Publish article/ }).click();
  await expect(page).toHaveURL(new RegExp(PREFIX + 'admin/news_admin\\.php'));
  const row = page.locator('tbody tr', { hasText: title });
  await row.getByRole('button', { name: /Delete/ }).click();
  await page.locator('#confirm-dialog').getByRole('button', { name: 'Delete' }).click();
  await expect(page.locator('tbody tr', { hasText: title })).toHaveCount(0);
});

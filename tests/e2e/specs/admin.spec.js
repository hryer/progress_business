// @ts-check
// Admin: protection, sign in/out, create (with upload), validation, edit, delete.
const { test, expect } = require('@playwright/test');
const { IMAGE, ADMIN_PAGES, loginAdmin, watch } = require('./helpers');

for (const p of ADMIN_PAGES) {
  test(`logged-out visitor is sent to sign in: ${p}`, async ({ page }) => {
    await page.goto(p);
    await expect(page).toHaveURL(/admin\/index\.php\?error2/);
    await expect(page.locator('.alert-warning')).toContainText('sign in first');
  });
}

test('admin actions refuse GET and missing tokens', async ({ page, request }) => {
  await loginAdmin(page);
  const before = await page.locator('.stat b').first().textContent();
  const r1 = await page.request.get('admin/process/delete_news.php?id_news=1', { maxRedirects: 0 });
  expect(r1.status()).toBe(302);
  await page.request.post('admin/process/delete_news.php', { form: { id_news: '1', token: 'bad' } });
  await page.goto('admin/news_admin.php');
  await expect(page.locator('.stat b').first()).toHaveText(before || '');
  const anon = await request.post('admin/process/delete_news.php', { form: { id_news: '1' }, maxRedirects: 0 });
  expect(anon.headers()['location']).toContain('admin/index.php?error2');
});

test('wrong admin password shows an error', async ({ page }) => {
  await page.goto('admin/index.php');
  await page.getByLabel('Username').fill('admin');
  await page.getByLabel('Password').fill('wrong');
  await page.getByRole('button', { name: 'Sign in' }).click();
  await expect(page).toHaveURL(/error1/);
  await expect(page.locator('.alert-error')).toContainText('incorrect');
});

test('demo box fills the admin form', async ({ page }) => {
  await page.goto('admin/index.php');
  await page.getByRole('button', { name: 'Fill login form' }).click();
  await page.getByRole('button', { name: 'Sign in' }).click();
  await expect(page).toHaveURL(/news_admin\.php/);
});

test('create, edit and delete an article', async ({ page }) => {
  const problems = watch(page);
  await loginAdmin(page);
  const title = 'E2E article ' + Date.now();

  // Create, first without an image (validation), then with one.
  await page.getByRole('main').getByRole('link', { name: 'Add News' }).click();
  await expect(page).toHaveURL(/form_add_news\.php/);
  await page.getByLabel(/Title/).fill(title);
  await page.getByLabel(/Article text/).fill('First paragraph.\n\nSecond paragraph.');
  await page.locator('#images').evaluate((el) => el.removeAttribute('required'));
  await page.getByRole('button', { name: /Publish article/ }).click();
  await expect(page).toHaveURL(/error=images/);
  await expect(page.locator('.alert-error')).toContainText('not saved');
  await expect(page.getByLabel(/Title/)).toHaveValue(title);
  await page.locator('#images').setInputFiles(IMAGE);
  await page.getByRole('button', { name: /Publish article/ }).click();
  await expect(page).toHaveURL(/news_admin\.php/);
  await expect(page.locator('.alert-success')).toContainText(title);
  const row = page.locator('tbody tr', { hasText: title });
  await expect(row).toHaveCount(1);
  await expect(row.locator('img')).toHaveJSProperty('complete', true);

  // It is live on the public site with its image.
  await page.goto('news.php');
  await expect(page.locator('.news-card').first()).toContainText(title);

  // Edit: new title and a new image.
  await page.goto('admin/news_admin.php');
  await row.getByRole('link', { name: /Edit/ }).click();
  await expect(page.getByLabel(/Title/)).toHaveValue(title);
  await page.getByLabel(/Title/).fill(title + ' (edited)');
  await page.locator('#images').setInputFiles(IMAGE);
  await page.getByRole('button', { name: /Save changes/ }).click();
  await expect(page.locator('.alert-success')).toContainText('(edited)');
  const edited = page.locator('tbody tr', { hasText: title + ' (edited)' });
  await expect(edited).toHaveCount(1);

  // Delete: cancel first, then confirm.
  await edited.getByRole('button', { name: /Delete/ }).click();
  const dialog = page.locator('#confirm-dialog');
  await expect(dialog).toBeVisible();
  await expect(dialog).toContainText(title);
  await dialog.getByRole('button', { name: 'Cancel' }).click();
  await expect(edited).toHaveCount(1);
  await edited.getByRole('button', { name: /Delete/ }).click();
  await dialog.getByRole('button', { name: 'Delete' }).click();
  await expect(page.locator('.alert-success')).toContainText('deleted');
  await expect(page.locator('tbody tr', { hasText: title })).toHaveCount(0);
  expect(problems).toEqual([]);
});

test('editing a missing article goes back to the list', async ({ page }) => {
  await loginAdmin(page);
  await page.goto('admin/form_edit_news.php?id_news=999999');
  await expect(page).toHaveURL(/news_admin\.php/);
  await expect(page.locator('.alert-error')).toContainText('does not exist');
});

test('admin sign out', async ({ page }) => {
  await loginAdmin(page);
  await page.getByRole('link', { name: 'Log out' }).click();
  await expect(page).toHaveURL(/admin\/index\.php\?logged_out/);
  await expect(page.locator('.alert-info')).toContainText('signed out');
  await page.goto('admin/news_admin.php');
  await expect(page).toHaveURL(/error2/);
});

// @ts-check
const { test, expect } = require('@playwright/test');
const { watch } = require('./helpers');

test('main navigation reaches every section', async ({ page }) => {
  await page.goto('index.php');
  for (const [name, re] of [['News', /news\.php/], ['Products', /products\.php/], ['Gallery', /gallery\.php/], ['Contact', /contact\.php/], ['Home', /index\.php/]]) {
    await page.getByRole('navigation', { name: 'Main' }).getByRole('link', { name, exact: true }).click();
    await expect(page).toHaveURL(re);
    await expect(page.getByRole('navigation', { name: 'Main' }).getByRole('link', { name, exact: true })).toHaveAttribute('aria-current', 'page');
  }
});

test('news list paginates and opens an article', async ({ page }) => {
  await page.goto('news.php');
  const first = await page.locator('.news-card h2 a').first().textContent();
  await page.getByRole('navigation', { name: /pages/i }).getByRole('link', { name: /2/ }).first().click();
  await expect(page).toHaveURL(/page=2/);
  expect(await page.locator('.news-card h2 a').first().textContent()).not.toBe(first);
  await page.locator('.news-card h2 a').first().click();
  await expect(page).toHaveURL(/news_detail\.php\?id_news=\d+/);
  await expect(page.locator('#comments')).toBeVisible();
});

test('news search shows results and an empty state', async ({ page }) => {
  await page.goto('news.php');
  await page.getByRole('searchbox').fill('Jakarta');
  await page.getByRole('searchbox').press('Enter');
  await expect(page).toHaveURL(/search_news\.php\?search=Jakarta/);
  await expect(page.locator('.news-card').first()).toBeVisible();
  await page.goto('search_news.php?search=zzzzqq');
  await expect(page.locator('.empty')).toBeVisible();
});

test('product search, details and lightbox', async ({ page }) => {
  const problems = watch(page);
  await page.goto('products.php');
  await page.getByRole('searchbox').fill('Analytics');
  await page.getByRole('searchbox').press('Enter');
  await expect(page).toHaveURL(/search_product\.php/);
  await expect(page.locator('.product-card')).toHaveCount(1);
  await page.goto('search_product.php?search=zzzzqq');
  await expect(page.locator('.empty')).toBeVisible();

  await page.goto('products.php');
  await page.locator('a[data-lightbox]').first().click();
  const box = page.locator('dialog.lightbox');
  await expect(box).toBeVisible();
  await box.getByRole('button', { name: /Next/ }).click();
  await expect(box.locator('[data-lb-count]')).toContainText('2 /');
  await page.keyboard.press('Escape');
  await expect(box).toBeHidden();

  await page.locator('.product-card .btn').first().click();
  await expect(page).toHaveURL(/product_detail\.php\?id_product=\d+/);
  await expect(page.locator('h1')).toBeVisible();
  expect(problems).toEqual([]);
});

test('gallery opens images in a lightbox', async ({ page }) => {
  await page.goto('gallery.php');
  await expect(page.locator('.gallery-item')).toHaveCount(14);
  await page.locator('a[data-lightbox]').nth(2).click();
  const box = page.locator('dialog.lightbox');
  await expect(box).toBeVisible();
  await expect(box.locator('[data-lb-count]')).toHaveText('3 / 14');
  await box.getByRole('button', { name: 'Close' }).click();
  await expect(box).toBeHidden();
});

test('contact form validates and acknowledges', async ({ page }) => {
  await page.goto('contact.php');
  await page.locator('#form_contact').getByRole('button', { name: /Send/ }).click();
  await expect(page.locator('.alert-error')).toBeVisible();
  await expect(page.locator('#ct-email')).toHaveAttribute('aria-invalid', 'true');
  await page.getByLabel(/Your name/).fill('Test Person');
  await page.getByLabel(/Your email/).fill('test@example.com');
  await page.getByLabel(/Your message/).fill('Hello, I would like a quote please.');
  await page.locator('#form_contact').getByRole('button', { name: /Send/ }).click();
  await expect(page.locator('.alert-success')).toContainText('Thank you, Test Person');
});

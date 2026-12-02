// @ts-check
const { expect } = require('@playwright/test');
const path = require('path');

/** Every public, member and admin page (app-relative paths). */
const PUBLIC_PAGES = [
  'index.php',
  'news.php',
  'news.php?page=2',
  'news_detail.php?id_news=1',
  'search_news.php?search=Jakarta',
  'search_news.php?search=zzzz',
  'products.php',
  'products.php?page=2',
  'product_detail.php?id_product=1',
  'search_product.php?search=ing',
  'search_product.php?search=zzzz',
  'gallery.php',
  'contact.php',
  'register.php',
  'register.php?error=taken',
  'login.php',
  'login.php?error=1',
  'admin/index.php',
  'admin/index.php?error1',
  'admin/index.php?error2',
];
const ADMIN_PAGES = [
  'admin/news_admin.php',
  'admin/news_admin.php?page=2',
  'admin/form_add_news.php',
  'admin/form_add_news.php?error=images',
  'admin/form_edit_news.php?id_news=1',
];
const NOT_FOUND_PAGES = ['news_detail.php?id_news=999999', 'product_detail.php?id_product=999999'];

const IMAGE = path.join(__dirname, '..', '..', '..', 'product', 'img1.jpg');

/** Collects console errors and failed same-origin requests while a test runs. */
function watch(page) {
  const problems = [];
  page.on('console', (m) => { if (m.type() === 'error') problems.push('console: ' + m.text()); });
  page.on('pageerror', (e) => problems.push('pageerror: ' + e.message));
  page.on('requestfailed', (r) => { if (sameOrigin(page, r.url())) problems.push('failed: ' + r.url()); });
  page.on('response', (r) => {
    if (sameOrigin(page, r.url()) && r.status() >= 400 && r.request().resourceType() !== 'document') problems.push(r.status() + ': ' + r.url());
  });
  return problems;
}

function sameOrigin(page, url) {
  try { return new URL(url).origin === new URL(page.url() || url).origin; } catch { return false; }
}

/** Fails when an <img> on the page did not load. */
async function expectImagesLoaded(page) {
  await page.evaluate(async () => {
    for (const img of Array.from(document.images)) img.loading = 'eager';
    await Promise.all(Array.from(document.images).map((img) => img.complete ? null : new Promise((r) => { img.onload = img.onerror = r; setTimeout(r, 5000); })));
  });
  const broken = await page.evaluate(() => Array.from(document.images).filter((i) => !i.complete || i.naturalWidth === 0).map((i) => i.src));
  expect(broken, 'broken images').toEqual([]);
}

async function loginMember(page, username = 'demo', password = 'demo123') {
  await page.goto('login.php');
  await page.getByLabel('Username').fill(username);
  await page.getByLabel('Password').fill(password);
  await page.getByRole('button', { name: 'Log in' }).click();
}

async function loginAdmin(page) {
  await page.goto('admin/index.php');
  await page.getByLabel('Username').fill('admin');
  await page.getByLabel('Password').fill('admin123');
  await page.getByRole('button', { name: 'Sign in' }).click();
  await expect(page).toHaveURL(/admin\/news_admin\.php/);
}

const unique = (p) => `${p}${Date.now().toString(36)}${Math.floor(Math.random() * 1e4)}`;

module.exports = { PUBLIC_PAGES, ADMIN_PAGES, NOT_FOUND_PAGES, IMAGE, watch, expectImagesLoaded, loginMember, loginAdmin, unique };

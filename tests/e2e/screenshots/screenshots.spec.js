// @ts-check
/*
 * Full-page screenshots of every page and meaningful state, logged out, as a member
 * and as the admin. Used for before/after comparisons of the UI revamp.
 *
 *   BASE_URL=http://127.0.0.1:8080 SHOT_DIR=../../shots npx playwright test \
 *     --config=playwright.screenshots.config.js
 *
 * Only uses URLs and form field names, so the same script works on the old and new UI.
 * It writes data (a comment, nothing else), so run it against a throwaway database
 * (or run `demo-reset` in the container before each run for identical shots).
 */
const { test } = require('@playwright/test');
const path = require('path');
const fs = require('fs');

const SHOT_DIR = process.env.SHOT_DIR || path.join(__dirname, '..', 'shots');

async function loginMember(page) {
  // Follows the redirect so a one-shot "welcome" message is consumed before the shot.
  await page.request.post('process/login_submit.php', { form: { username: 'demo', password: 'demo123' } });
}

async function loginAdmin(page) {
  await page.request.post('admin/process/login_admin.php', {
    form: { username: 'admin', password: 'admin123' },
    maxRedirects: 0,
  });
}

async function openFirstLightbox(page) {
  await page.locator('a[data-lightbox]').first().click();
  await page.waitForTimeout(1200);
}

/** @type {{id:string, role?:'member'|'admin', path?:string, run?:(page:any)=>Promise<void>}[]} */
const SHOTS = [
  // Public
  { id: 'home', path: 'index.php' },
  { id: 'news', path: 'news.php' },
  { id: 'news-page-2', path: 'news.php?page=2' },
  { id: 'news-search-results', path: 'search_news.php?search=Jakarta' },
  { id: 'news-search-empty', path: 'search_news.php?search=zzzz' },
  { id: 'news-detail', path: 'news_detail.php?id_news=1' },
  { id: 'news-detail-not-found', path: 'news_detail.php?id_news=9999' },
  { id: 'products', path: 'products.php' },
  { id: 'products-page-2', path: 'products.php?page=2' },
  { id: 'products-lightbox', path: 'products.php', run: openFirstLightbox },
  { id: 'product-search-results', path: 'search_product.php?search=ing' },
  { id: 'product-search-empty', path: 'search_product.php?search=zzzz' },
  { id: 'product-detail', path: 'product_detail.php?id_product=1' },
  { id: 'product-detail-not-found', path: 'product_detail.php?id_product=9999' },
  { id: 'gallery', path: 'gallery.php' },
  { id: 'gallery-lightbox', path: 'gallery.php', run: openFirstLightbox },
  { id: 'contact', path: 'contact.php' },
  // Auth
  { id: 'register', path: 'register.php' },
  { id: 'register-error', path: 'register.php?error=taken' },
  {
    id: 'member-login-failed',
    run: async (page) => {
      await page.goto('index.php');
      // Old UI: login form in the header. New UI: a "Log in" link to login.php.
      if (!(await page.locator('input[name=username]').first().isVisible())) await page.goto('login.php');
      await page.locator('input[name=username]').first().fill('demo');
      await page.locator('input[name=password]').first().fill('wrong-password');
      await page.locator('input[name=password]').first().press('Enter');
      await page.waitForLoadState('load');
    },
  },
  // States added by the revamp (no equivalent page in the old UI).
  { id: 'login', path: 'login.php' },
  {
    id: 'contact-errors',
    run: async (page) => {
      await page.goto('contact.php');
      await page.locator('#form_contact input[name=email]').fill('not-an-email');
      await page.locator('#form_contact [type=submit]').click();
      await page.waitForLoadState('load');
    },
  },
  // Member
  { id: 'member-home', role: 'member', path: 'index.php' },
  { id: 'member-news-detail', role: 'member', path: 'news_detail.php?id_news=11' },
  // Admin
  { id: 'admin-login', path: 'admin/index.php' },
  { id: 'admin-login-error', path: 'admin/index.php?error1' },
  { id: 'admin-login-required', path: 'admin/news_admin.php' },
  { id: 'admin-news', role: 'admin', path: 'admin/news_admin.php' },
  { id: 'admin-news-page-2', role: 'admin', path: 'admin/news_admin.php?page=2' },
  { id: 'admin-add-news', role: 'admin', path: 'admin/form_add_news.php' },
  { id: 'admin-edit-news', role: 'admin', path: 'admin/form_edit_news.php?id_news=1' },
  { id: 'admin-add-news-error', role: 'admin', path: 'admin/form_add_news.php?error=images' },
  {
    id: 'admin-delete-confirm',
    role: 'admin',
    path: 'admin/news_admin.php',
    run: async (page) => {
      await page.locator('form[data-confirm] [type=submit]').first().click();
      await page.waitForTimeout(300);
    },
  },
];

test.describe.configure({ mode: 'serial' });

for (const shot of SHOTS) {
  test(shot.id, async ({ page }, testInfo) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    if (shot.role === 'member') await loginMember(page);
    if (shot.role === 'admin') await loginAdmin(page);
    if (shot.path) await page.goto(shot.path, { waitUntil: 'load' });
    if (shot.run) await shot.run(page);
    await page.evaluate(() => document.fonts && document.fonts.ready);
    // Wait for every <img> (lazy ones too) to finish.
    await page.evaluate(async () => {
      for (const img of Array.from(document.images)) img.loading = 'eager';
      await Promise.all(
        Array.from(document.images).map((img) =>
          img.complete ? null : new Promise((r) => { img.onload = img.onerror = r; setTimeout(r, 5000); })
        )
      );
    });
    await page.waitForTimeout(400);
    const dir = path.join(SHOT_DIR, testInfo.project.name);
    fs.mkdirSync(dir, { recursive: true });
    await page.screenshot({
      path: path.join(dir, `${shot.id}.jpg`),
      type: 'jpeg',
      quality: 90,
      fullPage: true,
      animations: 'disabled',
    });
  });
}

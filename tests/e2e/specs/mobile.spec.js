// @ts-check
// Phone viewport: no horizontal overflow on any page, working menus.
const { test, expect } = require('@playwright/test');
const { PUBLIC_PAGES, ADMIN_PAGES, loginAdmin, loginMember } = require('./helpers');

async function expectNoOverflow(page) {
  const r = await page.evaluate(() => ({ sw: document.documentElement.scrollWidth, w: document.documentElement.clientWidth }));
  expect(r.sw, `page is ${r.sw}px wide in a ${r.w}px viewport`).toBeLessThanOrEqual(r.w);
}

for (const width of [390, 360]) {
  test.describe(`${width}px`, () => {
    test.use({ viewport: { width, height: 800 } });
    for (const p of [...PUBLIC_PAGES, 'news_detail.php?id_news=999999']) {
      test(`no horizontal overflow: ${p}`, async ({ page }) => {
        await page.goto(p);
        await expectNoOverflow(page);
      });
    }
    test('no horizontal overflow: member article view', async ({ page }) => {
      await loginMember(page);
      await page.goto('news_detail.php?id_news=11');
      await expectNoOverflow(page);
    });
    for (const p of ADMIN_PAGES) {
      test(`no horizontal overflow: ${p}`, async ({ page }) => {
        await loginAdmin(page);
        await page.goto(p);
        await expectNoOverflow(page);
      });
    }
  });
}

test('public menu opens and closes', async ({ page }) => {
  await page.goto('index.php');
  const nav = page.locator('#site-nav');
  await expect(nav).toBeHidden();
  await page.getByRole('button', { name: 'Menu' }).click();
  await expect(nav).toBeVisible();
  await expect(page.getByRole('button', { name: 'Menu' })).toHaveAttribute('aria-expanded', 'true');
  await nav.getByRole('link', { name: 'Gallery' }).click();
  await expect(page).toHaveURL(/gallery\.php/);
});

test('admin menu opens on a phone', async ({ page }) => {
  await loginAdmin(page);
  const nav = page.locator('#admin-nav');
  await expect(nav).toBeHidden();
  await page.getByRole('button', { name: 'Menu' }).click();
  await expect(nav).toBeVisible();
  await nav.getByRole('link', { name: 'Add news' }).click();
  await expect(page).toHaveURL(/form_add_news\.php/);
});

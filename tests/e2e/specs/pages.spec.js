// @ts-check
// Every page answers 200 (404 for missing records), renders, and has no console
// errors, failed requests or broken images.
const { test, expect } = require('@playwright/test');
const { PUBLIC_PAGES, ADMIN_PAGES, NOT_FOUND_PAGES, watch, expectImagesLoaded, loginAdmin } = require('./helpers');

for (const p of PUBLIC_PAGES) {
  test(`public page renders: ${p}`, async ({ page }) => {
    const problems = watch(page);
    const res = await page.goto(p);
    expect(res?.status()).toBe(200);
    await expect(page.locator('h1').first()).toBeVisible();
    await expectImagesLoaded(page);
    expect(problems).toEqual([]);
  });
}

for (const p of NOT_FOUND_PAGES) {
  test(`missing record shows a 404 page: ${p}`, async ({ page }) => {
    const problems = watch(page);
    const res = await page.goto(p);
    expect(res?.status()).toBe(404);
    await expect(page.locator('h1')).toContainText('not found');
    // The browser logs the 404 status of the document itself; nothing else may fail.
    expect(problems.filter((m) => !/status of 404/.test(m))).toEqual([]);
  });
}

test.describe('admin pages', () => {
  test.beforeEach(async ({ page }) => { await loginAdmin(page); });
  for (const p of ADMIN_PAGES) {
    test(`admin page renders: ${p}`, async ({ page }) => {
      const problems = watch(page);
      const res = await page.goto(p);
      expect(res?.status()).toBe(200);
      await expect(page.locator('h1').first()).toBeVisible();
      await expectImagesLoaded(page);
      expect(problems).toEqual([]);
    });
  }
});

test('healthz answers ok without the database', async ({ request }) => {
  const res = await request.get('healthz');
  expect(res.status()).toBe(200);
  expect((await res.text()).trim()).toBe('ok');
});

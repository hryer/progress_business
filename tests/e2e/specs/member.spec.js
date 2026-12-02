// @ts-check
// Member flows: register (with photo upload), log in/out, failed login, commenting.
const { test, expect } = require('@playwright/test');
const { IMAGE, loginMember, unique, watch } = require('./helpers');

test('register a new member with a photo, then log out and back in', async ({ page }) => {
  const problems = watch(page);
  const username = unique('e2e');
  await page.goto('register.php');
  await page.getByLabel(/Username/).fill(username);
  await page.getByLabel(/Password/).fill('secret-pass-1');
  await page.getByLabel(/Email/).fill(`${username}@example.com`);
  await page.getByLabel(/City/).fill('Bandung');
  await page.getByLabel('Female').check();
  await page.getByLabel(/Profile photo/).setInputFiles(IMAGE);
  await expect(page.locator('.file-drop .preview img')).toBeVisible();
  await page.getByLabel(/Address/).fill('Jl. Test 1');
  await page.getByRole('button', { name: /Create account/ }).click();

  await expect(page).toHaveURL(/index\.php/);
  await expect(page.locator('.alert-success')).toContainText(username);
  await expect(page.locator('.nav-account')).toContainText(username);
  await expect(page.locator('.nav-account img.avatar')).toBeVisible();

  await page.getByRole('link', { name: /Log out/ }).click();
  await expect(page.locator('.alert-info')).toContainText('logged out');
  await expect(page.getByRole('link', { name: /Log in/ })).toBeVisible();

  await loginMember(page, username, 'secret-pass-1');
  await expect(page.locator('.nav-account')).toContainText(username);
  expect(problems).toEqual([]);
});

test('registration errors keep the typed values', async ({ page }) => {
  await page.goto('register.php');
  await page.getByLabel(/Username/).fill('demo');
  await page.getByLabel(/Password/).fill('x');
  await page.getByLabel(/Email/).fill('demo2@example.com');
  await page.getByLabel(/City/).fill('Jakarta');
  await page.getByLabel(/Profile photo/).setInputFiles(IMAGE);
  await page.getByRole('button', { name: /Create account/ }).click();
  await expect(page).toHaveURL(/register\.php\?error=taken/);
  await expect(page.locator('.alert-error')).toContainText('already taken');
  await expect(page.getByLabel(/Email/)).toHaveValue('demo2@example.com');
  await expect(page.getByLabel(/City/)).toHaveValue('Jakarta');
});

test('registration rejects a file that is not an image', async ({ page }) => {
  await page.goto('register.php');
  await page.getByLabel(/Username/).fill(unique('e2e'));
  await page.getByLabel(/Password/).fill('x');
  await page.getByLabel(/Email/).fill('x@example.com');
  await page.getByLabel(/City/).fill('Jakarta');
  await page.getByLabel(/Profile photo/).setInputFiles({ name: 'evil.jpg', mimeType: 'image/jpeg', buffer: Buffer.from('<?php echo 1; ?>') });
  await page.getByRole('button', { name: /Create account/ }).click();
  await expect(page).toHaveURL(/error=photo/);
});

test('wrong password shows an error on the login page', async ({ page }) => {
  await loginMember(page, 'demo', 'nope');
  await expect(page).toHaveURL(/login\.php\?error=1/);
  await expect(page.locator('.alert-error')).toContainText('incorrect');
  await expect(page.getByRole('heading', { level: 1 })).toHaveText('Welcome back');
});

test('demo login box fills the form', async ({ page }) => {
  await page.goto('login.php');
  await page.locator('.demo-box').getByRole('button', { name: 'Fill' }).click();
  await expect(page.getByLabel('Username')).toHaveValue('demo');
  await page.getByRole('button', { name: 'Log in' }).click();
  await expect(page.locator('.nav-account')).toContainText('demo');
});

test('a guest is asked to log in, then returns to the article to comment', async ({ page }) => {
  await page.goto('news_detail.php?id_news=3');
  await expect(page.locator('.comment-form')).toHaveCount(0);
  await page.getByRole('link', { name: /Log in to comment/ }).click();
  await expect(page).toHaveURL(/login\.php\?next=/);
  await page.getByLabel('Username').fill('demo');
  await page.getByLabel('Password').fill('demo123');
  await page.getByRole('button', { name: 'Log in' }).click();
  await expect(page).toHaveURL(/news_detail\.php\?id_news=3/);

  const text = 'E2E comment ' + Date.now();
  await page.getByLabel(/Your comment/).fill(text);
  await page.getByRole('button', { name: /Post comment/ }).click();
  await expect(page.locator('.alert-success')).toContainText('comment has been posted');
  await expect(page.locator('.comment-list')).toContainText(text);
});

test('comment without a valid token is rejected', async ({ page }) => {
  await loginMember(page);
  await page.goto('news_detail.php?id_news=2');
  await page.locator('.comment-form input[name=token]').evaluate((el) => { el.value = 'forged'; });
  await page.getByLabel(/Your comment/).fill('should not appear');
  await page.getByRole('button', { name: /Post comment/ }).click();
  await expect(page.locator('.alert-error')).toBeVisible();
  await expect(page.locator('#comments')).not.toContainText('should not appear');
});

test('login never redirects off-site', async ({ page }) => {
  await page.goto('login.php?next=' + encodeURIComponent('https://evil.example/'));
  await page.getByLabel('Username').fill('demo');
  await page.getByLabel('Password').fill('demo123');
  await page.getByRole('button', { name: 'Log in' }).click();
  await expect(page).toHaveURL(/index\.php/);
});

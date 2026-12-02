// @ts-check
// Screenshot run: every page at desktop (1440x900 @2x) and mobile (390x844 @3x).
const { defineConfig } = require('@playwright/test');

const baseURL = (process.env.BASE_URL || 'http://127.0.0.1:8080').replace(/\/?$/, '/');

module.exports = defineConfig({
  testDir: './screenshots',
  workers: 1,
  fullyParallel: false,
  retries: 0,
  timeout: 60_000,
  reporter: [['list']],
  use: { baseURL, headless: true, ignoreHTTPSErrors: true },
  projects: [
    { name: 'desktop', use: { browserName: 'chromium', viewport: { width: 1440, height: 900 }, deviceScaleFactor: 2 } },
    { name: 'mobile', use: { browserName: 'chromium', viewport: { width: 390, height: 844 }, deviceScaleFactor: 3, isMobile: true, hasTouch: true } },
  ],
});

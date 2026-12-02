// @ts-check
/*
 * End-to-end suite. Runs against a running container (see README "Tests").
 *
 *   BASE_URL=http://127.0.0.1:8080 npx playwright test
 *
 * Optional sub-path run (how the live demo is served): start a second container with
 * BASE_PATH=/demo/progress_business and set PREFIX_UPSTREAM to its URL. A small proxy
 * (proxy.js) then serves it under /demo/progress_business/ and strips the prefix, like Caddy.
 */
const { defineConfig } = require('@playwright/test');

const baseURL = (process.env.BASE_URL || 'http://127.0.0.1:8080').replace(/\/?$/, '/');
const prefixUpstream = process.env.PREFIX_UPSTREAM || '';
const proxyPort = Number(process.env.PREFIX_PORT || 19179);
const prefix = '/demo/progress_business/';

const projects = [
  { name: 'desktop', testIgnore: ['**/mobile.spec.js', '**/prefix.spec.js'], use: { browserName: 'chromium', viewport: { width: 1440, height: 900 } } },
  { name: 'mobile', testMatch: '**/mobile.spec.js', use: { browserName: 'chromium', viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true } },
];
if (prefixUpstream) {
  projects.push({ name: 'prefix', testMatch: '**/prefix.spec.js', use: { browserName: 'chromium', baseURL: `http://127.0.0.1:${proxyPort}${prefix}` } });
}

module.exports = defineConfig({
  testDir: './specs',
  workers: 1,
  fullyParallel: false,
  retries: process.env.CI ? 1 : 0,
  timeout: 45_000,
  reporter: process.env.CI ? [['list'], ['github']] : [['list']],
  use: { baseURL, headless: true, trace: 'retain-on-failure' },
  projects,
  webServer: prefixUpstream
    ? {
        command: `node proxy.js`,
        env: { PREFIX_UPSTREAM: prefixUpstream, PREFIX_PORT: String(proxyPort), PREFIX: prefix },
        url: `http://127.0.0.1:${proxyPort}${prefix}healthz`,
        reuseExistingServer: false,
      }
    : undefined,
});

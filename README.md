# progress_business
You can edit and download it for study
But put this credit in your code or your web <br>
Created : 2017 <br>
Project : Progress Business <br>
Created By : Harry Ermawan <br>
Features : Admin menu <br>
           CRUD Post and Product <br>
           CRUD Comment  <br>
           User Login & Database <br>
           Comment <br>
           Pagination <br>


## Run with Docker / Demo

Live demo: https://madlabs.tech/demo/progress_business/

The app runs on PHP 8.3 + Apache in a single container listening on port 8080
(plain HTTP, meant to sit behind a TLS proxy). CI publishes
`ghcr.io/hryer/progress-business-web:<git sha>` and `:main` on every push to `master`.

```sh
docker build -t progress-business .
docker run -d -p 8080:8080 \
  -e DB_HOST=mysql -e DB_PORT=3306 -e DB_NAME=progress_business \
  -e DB_USER=progress_business -e DB_PASSWORD=secret \
  -e BASE_PATH= -e APP_URL=http://localhost:8080 \
  --read-only --tmpfs /tmp progress-business
```

- Needs a MySQL 8 database. On start the entrypoint imports
  `progressbusiness_db.sql` (schema + demo data) when the database has no tables.
- `BASE_PATH` is the public path prefix when served under a sub path
  (e.g. `/demo/progress_business`, the proxy strips it); `APP_URL` is the public origin.
- Everything writable lives in `/tmp` (sessions, uploaded news images and member
  photos), so the container works with a read-only root filesystem.
- `demo-reset` (inside the container) restores the database and uploads to the
  pristine demo state.
- `GET /healthz` returns `ok` without touching the database.

Demo accounts (also shown on the login forms):

| Role   | Where                      | Username | Password  |
|--------|----------------------------|----------|-----------|
| Admin  | `/admin/`                  | admin    | admin123  |
| Member | login box in the site header | demo   | demo123   |

## Tests (Playwright e2e)

The suite in `tests/e2e/` runs against a running container, so start the image first
(see above; any MySQL 8 database works, the entrypoint seeds it). Then:

```sh
cd tests/e2e
npm ci
npx playwright install chromium      # once
BASE_URL=http://127.0.0.1:8080 npx playwright test
```

It covers every page (status, console errors, failed requests, broken images), member
registration with photo upload, login/logout, commenting, product/news search and
lightboxes, the contact form, admin protection and the admin create/edit/delete flow
with uploads, and a phone-width pass (no horizontal overflow at 390 px and 360 px).
Tests create their own records with unique names, so they can run repeatedly.

To also test the sub-path deployment (how the live demo is served behind Caddy), start a
second container with `-e BASE_PATH=/demo/progress_business` and point `PREFIX_UPSTREAM` at
it. `proxy.js` then serves it under `http://127.0.0.1:19179/demo/progress_business/` and
strips the prefix:

```sh
BASE_URL=http://127.0.0.1:8080 PREFIX_UPSTREAM=http://127.0.0.1:8081 npx playwright test
```

`npm run screenshots` (with `BASE_URL` and `SHOT_DIR`) saves full-page desktop and mobile
screenshots of every page and state; it was used for the before/after comparison of the
UI revamp. The same checks run in GitHub Actions on every pull request (the `e2e` job in `.github/workflows/build.yml`).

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

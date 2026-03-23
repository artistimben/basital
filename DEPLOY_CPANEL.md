# cPanel Deployment (Safe Layout)

This project is Laravel. For shared hosting/cPanel, use this layout:

- `~/app` -> full Laravel app (except `public` folder contents served by web)
- `~/public_html` -> only files from Laravel `public` folder

## 1) Build deploy package on local machine

From project root:

```powershell
powershell -ExecutionPolicy Bypass -File .\scripts\prepare-cpanel-deploy.ps1
```

Generated folders:

- `deploy-build/cpanel/app`
- `deploy-build/cpanel/public_html`

## 2) Upload to server

- Upload `deploy-build/cpanel/app` to `~/app`
- Upload `deploy-build/cpanel/public_html` to `~/public_html`

## 3) Create server `.env`

Place `.env` under `~/app/.env` with production values (`APP_ENV=production`, `APP_DEBUG=false`, real DB credentials, `APP_URL=https://basital.com`).

## 4) Run Laravel commands on server

```bash
cd ~/app
php artisan optimize:clear
php artisan migrate --force
php artisan config:cache
php artisan event:cache
php artisan view:cache
```

### Storage / slider & banner images (`/storage/...`)

`HomeSlide`, `HomeBanner`, category menu images use URLs like **`https://yourdomain.com/storage/...`**.  
The web server only reads **`~/public_html`**, not `~/app/public`.

So **`php artisan storage:link` alone is not enough**: it creates `~/app/public/storage`, which **is not served** in this layout.

Create the link **inside `public_html`** (SSH or Terminal in cPanel):

```bash
cd ~/public_html
rm -rf storage
ln -s ../app/storage/app/public storage
ls -la storage
```

- `ls -la` should show `storage -> ../app/storage/app/public`.
- Upload/copy slide & banner files into **`~/app/storage/app/public/`** (same paths as in your DB, e.g. `slides/...`, `banners/...`). If the DB points to files that only existed on your PC, copy those folders into `~/app/storage/app/public/` as well.

## 5) Important checks

- `~/public_html/index.php` must load from `../app/...`
- `~/public_html/.htaccess` should route requests to `index.php` (no forced `/public` redirect)
- cPanel Redirects must not contain `/public` redirects

### If the browser opens `yoursite.com/public/public_html` (404)

This is almost never Laravel itself; it is **wrong web config or wrong files in `public_html`**.

1. **`APP_URL` in `~/app/.env`** must be exactly your domain, **no** `/public` or `/public_html`:
   - Correct: `APP_URL=https://basital.com`
   - Wrong: `APP_URL=https://basital.com/public` or `.../public/public_html`
2. **`public_html/.htaccess`** must be the **small** Laravel file from the `public` folder (rewrite to `index.php` only).  
   **Do not** put the project **root** `.htaccess` here (the one containing `RewriteRule ^(.*)$ public/$1`) — that rule is only for “whole project inside web root” setups and will push URLs toward `/public/...`.
3. **Folder layout under `public_html`**: normally `index.php` and `.htaccess` sit **directly** in `public_html`, not `public_html/public/...` (unless you intentionally set Document Root to `public_html/public`).
4. **cPanel → Domains → Redirects**: delete redirects that send traffic to `/public` or `/public_html`.
5. After changing `.env`: `cd ~/app && php artisan config:clear && php artisan config:cache`
- Cron for scheduler (**required** for XML “Zamanlayıcı aralığı” and other scheduled tasks):

cPanel → **Cron Jobs** → “Common Settings” **Once Per Minute**, command:

```bash
/usr/local/bin/php /home9/basital/app/artisan schedule:run >> /dev/null 2>&1
```

(Replace `basital` with your cPanel username if different. If `php` is not in that path, run `which php` over SSH and use that full path.)

`schedule:run` must run **every minute**. The admin field **sync_interval_minutes** is then applied inside the `xml:sync` command (feeds are skipped until their interval has passed).


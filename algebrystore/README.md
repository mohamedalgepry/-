# Algebrystore (Enterprise++ Multi‑Vendor E‑Commerce)

Pure PHP MVC enterprise scaffold designed to run on **XAMPP without Composer/Node/Redis** and scale to VPS/Cloud.

## Features
- Modular MVC + service layer + DI container
- Multi-vendor foundations (vendors/products/orders)
- Plugin manager with installable module manifests
- Event dispatcher + file queue fallback
- REST API with JWT auth, pagination, and rate limiting
- Security headers, CSRF helpers, prepared SQL queries
- Admin analytics dashboard + RTL dark UI
- PWA files (manifest + service worker)
- SEO essentials (robots + sitemap + meta handling)
- Backup snapshots, cache store, storage folders

## Quick start (XAMPP)
1. Copy `algebrystore/` into `htdocs/algebrystore`.
2. Import `database/schema.sql` in MySQL.
3. Update `config/database.php` credentials.
4. Ensure Apache rewrite is enabled, then open `http://localhost/algebrystore/public/`.

## API endpoints
- `POST /api/auth/login`
- `POST /api/auth/register`
- `GET /api/products`
- `GET /api/categories`
- `GET /api/cart`
- `POST /api/cart`
- `POST /api/orders`
- `GET /api/vendors`

## Queue
File jobs are stored in `storage/queue/*.json` to maintain XAMPP compatibility.

## Production notes
- Set secure JWT secret.
- Turn on HTTPS and secure cookies.
- Connect external cache/queue backends in service layer extensions.

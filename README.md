<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Deploying to Vercel

GymHub ships with a Vercel container-service setup (`vercel.json`, `Dockerfile.vercel`, `Caddyfile`). Vercel builds the FrankenPHP image, which compiles the Vite/React assets, installs Composer deps, and boots Laravel with Caddy serving `public/`.

### 1. Environment variables

Add these to the Vercel project (dashboard → Settings → Environment Variables, or `vercel env add`):

| Name | Value |
| --- | --- |
| `APP_NAME` | `GymHub` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `DEBUG_TOKEN` | Optional; when blank it is derived from `APP_KEY`, so local and Vercel both work. Run `php artisan debug:token` to view it, then append `?debug_token=<value>` or `?enable_errors=<value>` to a URL |
| `APP_KEY` | `base64:2KIXCzdmHZh5aDqR0c8V5eXMA86uMlWQ0x/Ceat/uzc=` (run `php artisan key:generate --show` to make your own) |
| `APP_URL` | `https://<your-project>.vercel.app` |
| `DB_CONNECTION` | `sqlite` (ephemeral) or `mysql` for a durable external database |
| `DB_HOST` / `DB_PORT` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | Required when `DB_CONNECTION=mysql` |
| `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` when using TiDB Cloud |
| `SESSION_DRIVER` | Vercel uses `database` with MySQL/TiDB and `cookie` only for ephemeral SQLite |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `sync` |
| `LOG_CHANNEL` | `stderr` |
| `ADMIN_NAME` / `ADMIN_EMAIL` / `ADMIN_PASSWORD` | First-run super admin seed |
| `AI_PROVIDER` / `AI_BASE_URL` / `AI_API_KEY` / `AI_MODEL` | Your AI provider (defaults to local Ollama) |

Local `.env` uses MySQL `laravel` on `127.0.0.1:3306`; Vercel uses the TiDB `gym_management` values in the table above. Both are plain `DB_*` env values; explicit `DB_HOST`/`DB_DATABASE` always win over `DB_URL` or `MYSQL_ADDON_URI`, so leave those URL variables unset. `MYSQL_ATTR_SSL_CA` is blank locally and `/etc/ssl/certs/ca-certificates.crt` on Vercel; the bundled ISRG Root X1 PEM is only a fallback if that TiDB CA path is absent.

### 2. Deploy

```bash
npm i -g vercel
vercel --prod
```

For Git integration, import the repo in Vercel and keep `vercel.json` at the project root — the container `entrypoint` is `Dockerfile.vercel`. The app health-check is `GET /up`.

### Notes

- Vercel container filesystems are **not durable**: the SQLite platform database and per-gym tenant files are recreated on each deploy (migrate + super-admin seed run on boot). For durable data at no cost, use [TiDB Cloud Starter](https://docs.pingcap.com/tidbcloud/select-cluster-tier/) (MySQL-compatible free quota, no credit card): create a cluster, set `DB_CONNECTION=mysql`, `DB_PORT=4000`, the host/user/password/database from the Connect dialog, and `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`. Tenant `gym_*` databases are created on the same cluster. Move uploads to Vercel Blob and run migrations in CI for production.
- Vercel sessions use the durable MySQL/TiDB database so the browser only stores a small session ID. If `DB_CONNECTION=sqlite`, sessions fall back to a single encrypted cookie because the container filesystem is ephemeral; keep `APP_KEY` stable in that case. If a browser still has cookies from the earlier cookie-session build, clear the site's cookies once — the 431 response happens before the app can remove them. Local development still uses `SESSION_DRIVER` from `.env`.
- No background queue worker runs on Vercel; jobs execute in-request (`QUEUE_CONNECTION=sync`).

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

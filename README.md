# Dev Journal

A personal website built with Laravel 13. It combines a blog and a portfolio and is managed through a small private admin area. The project is also a learning exercise: each part of the framework (routing, controllers, Eloquent, Blade, middleware, validation, authentication, tests) appears in it.

The full specification is in [dev-journal-documentation.md](dev-journal-documentation.md).

## Features

- Public blog with a post list and post pages. Drafts and scheduled posts are hidden and return `404`.
- Public portfolio page.
- Private admin area for posts and projects, protected by login (one administrator, no registration).
- Draft, scheduled and published posts. The state is calculated from `published_at`.
- Dates stored in UTC and shown in a configurable time zone.
- Login rate limiting, CSRF protection, escaped output, `http`/`https`-only project links.

## Requirements

- PHP 8.3 or newer
- Composer 2
- Node.js and npm (only for the default Laravel asset setup; the pages use plain CSS)

## Setup

```shell
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty SQLite database file: `touch database/database.sqlite` (macOS/Linux) or `New-Item database/database.sqlite` (Windows PowerShell).

Set `ADMIN_PASSWORD` in `.env`, then:

```shell
php artisan migrate --seed
php artisan serve
```

The site is available at `http://localhost:8000`. The admin area is at `/admin`. Outside production the seeder also creates example posts and projects.

## Tests

```shell
php artisan test
```

## Code style

```shell
vendor/bin/pint
```

## License

Released under the [MIT License](LICENSE).

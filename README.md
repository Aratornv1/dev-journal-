# Dev Journal

A personal website built with Laravel 13. It combines a blog and a portfolio and is managed through a small private admin area. The project is also a learning exercise: each part of the framework (routing, controllers, Eloquent, Blade, middleware, validation, authentication, tests) appears in it.

The full specification is in [dev-journal-documentation.md](dev-journal-documentation.md).

## Features

- Public blog with posts grouped by year, title search, reading time and previous/next links. Drafts and scheduled posts are hidden and return `404`.
- Posts are written in Markdown, with syntax highlighting for code blocks.
- Home, portfolio and About pages; every project has its own page. Set `JOURNAL_AUTHOR_NAME`, `JOURNAL_CONTACT_EMAIL` and `JOURNAL_GITHUB_URL` in `.env` to show your details.
- Private admin area for posts and projects, protected by login (one administrator, no registration).
- Draft, scheduled and published posts. The state is calculated from `published_at`.
- Dates stored in UTC and shown in a configurable time zone.
- Light and dark theme.
- Login rate limiting, CSRF protection, escaped output, `http`/`https`-only project links.

## Requirements

- PHP 8.5 or newer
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

## Run with Docker

You only need Docker; PHP and Composer are inside the image.

1. Copy `.env.example` to `.env` and set `ADMIN_PASSWORD`.

2. Build the image:

   ```shell
   docker build -t dev-journal .
   ```

3. If `APP_KEY` in `.env` is empty, generate a key and paste it after `APP_KEY=`:

   ```shell
   docker run --rm dev-journal php artisan key:generate --show
   ```

4. Start the site:

   ```shell
   docker run --rm --name dev-journal -p 8000:8000 -v "${PWD}/.env:/app/.env" dev-journal
   ```

5. In a second terminal, create the administrator and the example content:

   ```shell
   docker exec dev-journal php artisan db:seed
   ```

Open `http://localhost:8000`. Stop the site with `Ctrl+C`. The database lives inside the container, so it is removed when the container stops. This image runs the built-in PHP server and is meant for development, not for production.

## Tests

```shell
php artisan test
```

## Code style

```shell
vendor/bin/pint
```

## Pre-push hook

A Git hook runs Pint and the tests before every push and stops the push if either fails. Enable it once after cloning:

```shell
git config core.hooksPath .githooks
```

The hook checks the files in your working folder, including changes you have not committed. To skip it once, use `git push --no-verify`; GitHub Actions still runs the checks on the pull request.

## Branches and pull requests

Work goes through three branches: `dev` → `stage` → `main`.

| Target  | Accepts pull requests from |
|---------|----------------------------|
| `dev`   | any branch                 |
| `stage` | `dev` only                 |
| `main`  | `stage` or `hotfix/*`      |

GitHub Actions runs three checks on every pull request: `Pint` (code style), `Tests` (every test must pass) and `Source branch` (the table above).

## License

Released under the [MIT License](LICENSE).

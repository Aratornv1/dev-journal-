# Dev Journal

A personal website built with Laravel 13. The project is at its starting point: a fresh Laravel application with the Git workflow already set up.

## Requirements

- PHP 8.5 or newer
- Composer 2

## Setup

```shell
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

The site is available at `http://localhost:8000`.

## Run with Docker

You only need Docker; PHP and Composer are inside the image.

1. Copy `.env.example` to `.env`.

2. Build the image:

   ```shell
   docker build -t dev-journal .
   ```

3. Generate a key and paste it after `APP_KEY=` in `.env`:

   ```shell
   docker run --rm dev-journal php artisan key:generate --show
   ```

4. Start the site:

   ```shell
   docker run --rm -p 8000:8000 -v "${PWD}/.env:/app/.env" dev-journal
   ```

Open `http://localhost:8000`. Stop the site with `Ctrl+C`. This image runs the built-in PHP server and is meant for development, not for production.

## Run with PostgreSQL

Docker Compose starts the site together with a PostgreSQL database.

1. Copy `.env.example` to `.env`, fill in `APP_KEY` (see above) and choose a `DB_PASSWORD`.

2. Start both:

   ```shell
   docker compose up --build
   ```

Open `http://localhost:8000`. The tables are created on start. Stop with `Ctrl+C`; the data stays in a Docker volume for the next run.

## Tests

```shell
php artisan test
```

## Code style

```shell
vendor/bin/pint
```

## Static analysis

PHPStan with Larastan checks the code in `app` at level 10, the strictest one:

```shell
vendor/bin/phpstan analyse
```

## Pre-push hook

A Git hook runs Pint, the tests and PHPStan before every push and stops the push if one of them fails. Enable it once after cloning:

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

GitHub Actions runs four checks on every pull request: `Pint` (code style), `Tests` (every test must pass), `PHPStan` (static analysis) and `Source branch` (the table above).

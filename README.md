# Dev Journal

A personal website built with Laravel 13, Vue 3 and Inertia, based on the official Vue starter kit. The public pages and the admin pages are a static design preview for now.

## Requirements

- PHP 8.5 or newer
- Composer 2
- Node.js 24 or newer
- The PHP extensions `gd` and `exif` for the cover pictures (on Windows uncomment `extension=gd` and `extension=exif` in `php.ini`)

## Setup

```shell
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

The site is available at `http://localhost:8000`.

## Admin pages

The admin pages at `/admin` manage the articles. Register on the site, then give your account access:

```shell
php artisan app:make-admin you@example.com
```

For local development `php artisan db:seed` creates a test admin and sample articles.

## Writing articles

The body of an article is Markdown. The editor in the admin pages has buttons for headings, lists, tables, code, photos, charts and diagrams, and a preview. Raw HTML is removed. On the public page tables can be sorted (longer ones also searched), and diagrams can be zoomed, moved and opened full screen.

A chart is a `chart` code block with JSON (`type` is `bar`, `line`, `pie` or `doughnut`); a diagram is a `mermaid` code block, see the [Mermaid syntax](https://mermaid.js.org/intro/). Photos (JPG, PNG, WebP or GIF up to 2 MB) are saved in `public/uploads`, which Git ignores.

An article can have a cover picture, up to 2 MB. Smaller copies for the lists and the article page are made when it is saved ([spatie/laravel-medialibrary](https://spatie.be/docs/laravel-medialibrary)).

`php artisan db:seed --class=ShowcaseArticleSeeder` adds an article that shows every block.

## Run with Docker

You only need Docker: the PHP packages are installed and the frontend is built inside the containers. `docker-compose.yml` starts everything the site uses:

| Service     | What it does                                              |
|-------------|-----------------------------------------------------------|
| `web`       | nginx: receives the requests and serves the static files  |
| `app`       | PHP-FPM: runs the application code                        |
| `db`        | PostgreSQL                                                |
| `scheduler` | runs scheduled tasks                                      |

nginx passes every PHP request to PHP-FPM, so the site does not use `php artisan serve`. The nginx settings are in `docker/nginx.conf`.

1. Copy `.env.example` to `.env` and choose a `DB_PASSWORD`.

2. The first time only, build the image and create the application key:

   ```shell
   docker compose build
   docker compose run --rm --no-deps app php artisan key:generate
   ```

3. Start the site:

   ```shell
   docker compose up
   ```

Open `http://localhost:8000`. The tables are created on start. Code changes appear without rebuilding; after changing the `Dockerfile` or `docker/nginx.conf`, use `docker compose up --build`. Stop with `Ctrl+C`; the data stays in Docker volumes for the next run.

The first start takes a few minutes, because the packages are installed and the frontend is built.

The frontend is built once on start. To see changes in `resources` immediately, also run the Vite dev server:

```shell
docker compose --profile dev up
```

This setup is meant for development, not for production.

### Look into the database

Connect from your computer, for example from PhpStorm:

| Setting  | Value                        |
|----------|------------------------------|
| Host     | `127.0.0.1`                  |
| Port     | `54320`                      |
| Database | `dev_journal`                |
| User     | `dev_journal`                |
| Password | `DB_PASSWORD` from `.env`    |

## Check pages in a browser with an agent

`.mcp.json` connects [Playwright MCP](https://github.com/microsoft/playwright-mcp), so an agent such as Claude Code can open the site, click through it and take screenshots. It is installed with `npm install` and uses Microsoft Edge without a window; on a computer without Edge, change `--browser` in `.mcp.json` to `chrome`.

1. Start the site, for example with `docker compose up`.
2. Start the agent in the project folder and approve the `playwright` server.
3. Ask, for example: "Open http://localhost:8000/design-book and take a screenshot."

Screenshots are saved in `.playwright-mcp/`, which Git ignores.

## Tests

```shell
php artisan test
npm test
```

`npm test` runs the frontend tests in `resources/js/tests` with Vitest and Vue Test Utils.

Run the tests on your computer, not inside the container: the container's database settings would take over the test settings.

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

## Projects and comments

- Projects are managed under `/admin/projects` and shown on `/projects`.
- Readers can comment on published articles without an account. A comment is shown only after an admin approves it under `/admin/comments`.
- Against spam: a hidden field for robots, at most 5 comments a minute from one address, and the approval step.

## Languages and translation

- The interface is in English or Ukrainian (the `EN | UA` switch). Ukrainian texts are in `lang/uk.json` and `lang/uk/`; the English text is the key.
- A Ukrainian article can be translated into an English draft with DeepL: set `DEEPL_API_KEY` in `.env`, save the article and press **Translate to English**.
- The name, description and body are sent to DeepL. Code blocks (with charts and diagrams), inline code and addresses are not translated.


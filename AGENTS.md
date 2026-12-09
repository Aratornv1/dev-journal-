# Dev Journal

A personal blog and portfolio site built with Laravel 13 (PHP 8.5+), with a private admin area for one administrator.

## Commands

- Run tests: `php artisan test` (Pest, in-memory SQLite)
- Check code style: `vendor/bin/pint --test` (fix with `vendor/bin/pint`)
- Start the dev server: `php artisan serve`
- List routes: `php artisan route:list --except-vendor`

## Rules

- Write everything in English: code, comments, UI text, error messages, tests, docs and commit messages.
- Keep `php artisan test` and `vendor/bin/pint --test` passing before every commit.
- Never commit `.env` or any secrets, and never print their values. Use `.env.example` for new settings.
- Add or update a test for every behaviour change.
- Follow the existing structure: controllers in `app/Http/Controllers`, validation in Form Requests, settings in `config/journal.php`.

## Documentation

The full specification is in `dev-journal-documentation.md`. Keep it in sync with the code.

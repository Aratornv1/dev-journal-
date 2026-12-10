# Dev Journal: Project Documentation

Dev Journal is a personal website built with Laravel. It combines a blog and a portfolio and is managed through a small private admin area. Its second purpose is learning: building it exercises the core parts of Laravel, and the blog documents the learning process in public.

> **Document status:** the project is implemented (stages 1 to 7). The automated test suite (54 tests) passes. The application was not opened in a browser, and stage 8 (deployment) is a plan only. Facts about Laravel come from the official Laravel 13.x documentation and from the installed framework (13.45). Anything still marked **[verify]** was not checked yet. Check it before relying on it, and update this document when the implementation differs. On 2026-12-08 the document was compared with the routes (`php artisan route:list`), controllers, form requests, models, seeders, and the test suite, and the differences found were corrected.
>
> **Decisions taken during implementation** (they differ from the first draft of this document): admin URLs bind by ID, not by slug ([section 7](#7-routes)); dates are stored in UTC and shown in a configurable time zone ([section 6](#6-data-model)); the login is written by hand with rate limiting ([section 10](#10-authentication-and-authorization)); the route named `login` is required by the `auth` middleware.

## Contents

1. [Overview](#1-overview)
2. [Learning goals](#2-learning-goals)
3. [Requirements](#3-requirements)
4. [Features and roles](#4-features-and-roles)
5. [Architecture](#5-architecture)
6. [Data model](#6-data-model)
7. [Routes](#7-routes)
8. [Controllers and validation](#8-controllers-and-validation)
9. [Views](#9-views)
10. [Authentication and authorization](#10-authentication-and-authorization)
11. [Security](#11-security)
12. [Configuration](#12-configuration)
13. [Installation and running](#13-installation-and-running)
14. [Artisan commands](#14-artisan-commands)
15. [Testing](#15-testing)
16. [Development stages](#16-development-stages)
17. [Deployment plan](#17-deployment-plan)
18. [Learning in public](#18-learning-in-public)
19. [Git workflow](#19-git-workflow)
20. [Known limitations](#20-known-limitations)
21. [References](#21-references)

---

## 1. Overview

### Scope of version 1

| Included | Not included |
|---|---|
| Public blog: post list and post page | Comments |
| Public portfolio: project list | Tags and categories (planned for later) |
| Private admin area for posts and projects | Image uploads |
| Login and logout for one administrator | Public registration |
| Draft and scheduled posts | Full-text search (only titles are searched) |
| Automated tests for the main flows | |

### Glossary

| Term | Meaning |
|---|---|
| Post | A blog article |
| Project | A portfolio entry that describes something you built |
| Draft | A post without a publication date |
| Scheduled post | A post whose publication date is in the future |
| Published post | A post whose publication date is now or in the past |
| Slug | The readable part of a post URL, for example `my-first-post` |
| Admin | The single account that manages the content |

---

## 2. Learning goals

The project is the practice ground for the "Laravel guide". Each topic of the guide appears in the project.

| Guide topic | Where it appears in Dev Journal |
|---|---|
| Request lifecycle | Following `GET /posts` from `public/index.php` to the response |
| Routing | Public routes and admin routes in `routes/web.php` |
| Controllers | `PostController`, `ProjectController`, and their admin versions |
| Models and migrations | `Post` and `Project` with their tables |
| Views (Blade) | A shared layout and the pages that use it |
| Middleware | The `auth` middleware on all admin routes |
| Artisan | `make:*`, `migrate`, `route:list` |
| Learning in public | The blog itself, with posts about the process |
| Deployment | Final stage, described in [section 17](#17-deployment-plan) |

---

## 3. Requirements

| Component | Requirement |
|---|---|
| PHP | 8.5 or newer (`"php": "^8.5"` in `composer.json`). Laravel 13.x itself supports PHP 8.3 to 8.5. The development machine has PHP 8.5. |
| Composer | Version 2 |
| Laravel | 13.x |
| Node.js and npm | Used by the default project setup for frontend assets (`npm install`, `npm run build`) |
| Database | SQLite for development. Laravel creates `database/database.sqlite` and runs the first migrations when the project is created. |
| Tools | Git. Tests use Pest, which `laravel new --pest` installs. Code style is checked with Laravel Pint (`vendor/bin/pint`). |

All code, comments, messages, tests, commit messages, and documentation are written in English.

---

## 4. Features and roles

### Roles

| Action | Visitor | Admin |
|---|:---:|:---:|
| View the home page | Yes | Yes |
| View the list of published posts | Yes | Yes |
| View a published post | Yes | Yes |
| View the list of projects | Yes | Yes |
| Log in | Yes | No |
| Log out | No | Yes |
| Create, edit, and delete posts | No | Yes |
| Create, edit, and delete projects | No | Yes |
| See drafts and scheduled posts | No | Yes |

### Post rules

| ID | Rule |
|---|---|
| P-1 | A post has a title, a slug, a body, and an optional excerpt. |
| P-2 | The slug is unique and contains lowercase letters, digits, and hyphens. |
| P-3 | A post is published when `published_at` is set and is not in the future. |
| P-4 | Visitors can open only published posts. A draft or scheduled post gives `404 Not Found`, so its existence is not revealed. |
| P-5 | The admin can see and open every post in the admin area. |
| P-6 | Posts are ordered by `published_at`, newest first. |
| P-7 | The post body is Markdown. Raw HTML in it is shown as text, and unsafe links are removed (see [section 9](#9-views)). |

### Post lifecycle

```mermaid
stateDiagram-v2
    [*] --> draft : create without date
    [*] --> scheduled : create with future date
    draft --> scheduled : set future date
    draft --> published : set date now
    scheduled --> published : time reaches the date
    published --> draft : clear the date
    published --> [*] : delete
    draft --> [*] : delete
    scheduled --> [*] : delete
```

There is no stored status column. The state is calculated from `published_at`, so a scheduled post becomes public by itself without a background job.

### Project rules

| ID | Rule |
|---|---|
| J-1 | A project has a title, a unique slug, a short summary, and an optional longer description in Markdown. The cards show the summary; the description is shown on the project page. |
| J-2 | A project may have a repository link and a live site link. Both must be valid URLs. |
| J-3 | The projects page orders by `sort_order` (ascending), then by newest first. |
| J-4 | All projects are public. |

---

## 5. Architecture

### Request flow

This is the flow described in the Laravel documentation, applied to this project.

```mermaid
flowchart TD
    A["Browser: GET /posts"] --> B["public/index.php"]
    B --> C["bootstrap/app.php: create application and service container"]
    C --> D["HTTP kernel and bootstrappers"]
    D --> E["Service providers: register, then boot"]
    E --> F["Router: match the route in routes/web.php"]
    F --> G["Middleware: session, CSRF, auth where assigned"]
    G --> H["PostController@index"]
    H --> I["Post model: query the database"]
    I --> J["View: Blade template renders HTML"]
    J --> K["Response goes back through middleware to the browser"]
```

### The HTTP kernel and its bootstrappers

The kernel is not a file of this project. `public/index.php` loads the autoloader, takes the application from `bootstrap/app.php`, and calls `$app->handleRequest(Request::capture())`. The request then goes to the framework's HTTP kernel, the class `Illuminate\Foundation\Http\Kernel` under `vendor/`.

The kernel keeps a list of **bootstrappers**: classes that prepare the application and run, in this order, before the request is handled. This is the list in the installed version (13.45):

| Order | Bootstrapper | What it prepares (read from the class name; the classes were not opened) |
|---|---|---|
| 1 | `LoadEnvironmentVariables` | Values from `.env` |
| 2 | `LoadConfiguration` | The files in `config/` |
| 3 | `HandleExceptions` | Error and exception handling |
| 4 | `RegisterFacades` | Facades such as `Route` and `Auth` |
| 5 | `RegisterProviders` | Calls `register` on the service providers |
| 6 | `BootProviders` | Calls `boot` on the service providers |

The service providers of this project are listed in `bootstrap/providers.php`. Only `AppServiceProvider` is there, and its `boot` method defines the login rate limiter (see [section 10](#10-authentication-and-authorization)). The list can change between Laravel versions, so check `vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php` after an upgrade.

### MVC mapping

| Role | Laravel part | Location in a new project |
|---|---|---|
| Route table | Route files | `routes/web.php` |
| Controller | Controller classes | `app/Http/Controllers` |
| Model | Eloquent models | `app/Models` |
| View | Blade templates | `resources/views` |
| Database structure | Migrations | `database/migrations` |
| Configuration | Config files and `.env` | `config/`, `.env` |

The route table is not one of the letters in MVC. It maps URLs to controller methods.

### Responsibilities

- **Routes** decide which controller method handles a URL and which middleware applies.
- **Controllers** are thin. They receive a request, ask the model for data, and return a view or a redirect.
- **Form Request classes** hold validation rules, so controllers contain no validation code.
- **Models** describe the data and its rules, such as which dates are cast and which attributes may be mass assigned.
- **Views** contain only presentation. They never run queries.

### Directory structure

```text
dev-journal-documentation/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── PostController.php
│   │   │   │   └── ProjectController.php
│   │   │   ├── AuthController.php
│   │   │   ├── HomeController.php
│   │   │   ├── PostController.php
│   │   │   └── ProjectController.php
│   │   └── Requests/
│   │       ├── StorePostRequest.php
│   │       ├── UpdatePostRequest.php
│   │       ├── StoreProjectRequest.php
│   │       └── UpdateProjectRequest.php
│   ├── Models/
│   │   ├── Post.php
│   │   ├── Project.php
│   │   └── User.php
│   └── Providers/AppServiceProvider.php   (login rate limiter)
├── config/journal.php                     (time zone, admin account, page size)
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│       ├── AdminSeeder.php
│       ├── DemoContentSeeder.php
│       └── DatabaseSeeder.php
├── public/css/site.css
├── resources/views/
│   ├── layouts/
│   ├── partials/
│   ├── posts/
│   ├── projects/
│   ├── admin/
│   └── auth/
├── routes/web.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── .env.example
└── README.md
```

---

## 6. Data model

### Entity relationships

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
    }
    POSTS {
        bigint id PK
        string title
        string slug UK
        string excerpt
        text body
        timestamp published_at
    }
    PROJECTS {
        bigint id PK
        string title
        string summary
        text description
        string repo_url
        string live_url
        int sort_order
    }
```

The tables are independent in version 1. Posts and projects have no owner column, because there is only one administrator. When more authors are added, a `user_id` foreign key can be added by a new migration.

### Table `users`

The default users table that a new Laravel project provides is used (it also has `email_verified_at` and `remember_token`, which the diagram above leaves out). Only the admin account is stored in it.

### Table `posts`

| Column | Type | Rules |
|---|---|---|
| `id` | big integer, primary key | Generated |
| `title` | string, 200 | Required |
| `slug` | string, 220 | Required, unique |
| `excerpt` | string, 300 | Optional |
| `body` | text | Required |
| `published_at` | timestamp | Optional, null means draft |
| `created_at`, `updated_at` | timestamps | Maintained by Eloquent |

An index on `published_at` helps the public post list. The unique slug column already has an index.

### Table `projects`

| Column | Type | Rules |
|---|---|---|
| `id` | big integer, primary key | Generated |
| `title` | string, 150 | Required |
| `summary` | string, 300 | Required |
| `description` | text | Optional |
| `repo_url` | string, 255 | Optional, valid URL |
| `live_url` | string, 255 | Optional, valid URL |
| `sort_order` | integer | Default 0 |
| `slug` | string(170) | Unique; the address of the project page. Made from the title when empty |
| `created_at`, `updated_at` | timestamps | Maintained by Eloquent |

### Migrations

- Create each table with its own migration. The command creates the model and the migration together:

```shell
php artisan make:model Post --migration
```

- `php artisan migrate` applies the migrations that have not run yet.
- An applied migration is not edited. A change goes into a new migration.
- The migrations use the standard schema builder. They run in the test suite on every test.

### Models

Version 13.x of the documentation shows attributes on the model class for mass assignment and for local scopes:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'excerpt', 'body', 'published_at'])]
class Post extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
```

- `#[Fillable]` lists the attributes that mass assignment may set. Never list an attribute there that a user must not control.
- The `casts()` method turns `published_at` into a date object. Eloquent already casts `created_at` and `updated_at`.
- The `published` scope belongs in the model, so every controller uses the same rule P-3. The boundary is included: a post whose date is exactly now is published.
- The model does **not** define `#[RouteKey('slug')]`. See [section 7](#7-routes) for why.

### Time zones

Dates are stored in UTC (`APP_TIMEZONE` stays `UTC`). The admin form uses a `datetime-local` field. The value typed there is read in the time zone from `config/journal.php` (`JOURNAL_DISPLAY_TIMEZONE`, default `Europe/Kyiv`), converted to UTC when saved, and converted back when it is shown on the edit form and on public pages. Without this conversion a scheduled post would go live several hours too early or too late.

### Seed data

A seeder creates:

- the admin account, with the email and password read from configuration (see [section 12](#12-configuration)). No password is written in the code.
- a few example posts (one published, one draft, one scheduled) and two example projects for development.

The example content seeder must not run in production. `DatabaseSeeder` checks `app()->isProduction()` and skips it. In production `php artisan db:seed` also asks for confirmation and needs `--force`. A test covers this.

---

## 7. Routes

All routes are in `routes/web.php`.

### Public routes

| Method | Path | Handler | Description |
|---|---|---|---|
| GET | `/` | `HomeController` | Intro, the three latest posts, and two featured projects |
| GET | `/posts` | `PostController@index` | Paginated list of published posts |
| GET | `/posts/{slug}` | `PostController@show` | One published post. The slug is looked up inside `Post::published()`, so anything else gives 404 |
| GET | `/projects` | `ProjectController@index` | The portfolio |
| GET | `/projects/{slug}` | `ProjectController@show` | One project; an unknown slug gives 404 |
| GET | `/search` | `SearchController` | Published posts whose title contains `q` |
| GET | `/about` | view `about` | Static page about the author |

### Authentication routes

| Method | Path | Handler | Description |
|---|---|---|---|
| GET | `/login` | `AuthController@showLogin` | Login form. The route is named `login`: the `auth` middleware redirects guests to the route with this name |
| POST | `/login` | `AuthController@login` | Check the credentials. Rate limited: 5 attempts per minute for one email and IP address |
| POST | `/logout` | `AuthController@logout` | End the session |

The `/login` routes use the `guest` middleware. A logged-in admin who opens `/login` is sent to `/admin` (`redirectUsersTo` in `bootstrap/app.php`).

### Admin routes

All admin routes use the `auth` middleware and the `/admin` prefix. The Laravel documentation says that `auth` is a ready middleware alias.

| Method | Path | Handler | Description |
|---|---|---|---|
| GET | `/admin` | `Admin\DashboardController` | Overview with counts |
| GET | `/admin/posts` | `Admin\PostController@index` | All posts, including drafts |
| GET | `/admin/posts/create` | `Admin\PostController@create` | New post form |
| POST | `/admin/posts` | `Admin\PostController@store` | Save a new post |
| GET | `/admin/posts/{post}/edit` | `Admin\PostController@edit` | Edit form. `{post}` is the numeric ID |
| PUT or PATCH | `/admin/posts/{post}` | `Admin\PostController@update` | Save changes |
| DELETE | `/admin/posts/{post}` | `Admin\PostController@destroy` | Delete a post |
| | `/admin/projects...` | `Admin\ProjectController` | The same set of routes for projects |

A single resource declaration creates all CRUD routes for a controller:

```php
use App\Http\Controllers\Admin\PostController as AdminPostController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::resource('posts', AdminPostController::class)->except('show');
});
```

`php artisan route:list` confirms the result: the names are `admin.posts.index`, `admin.posts.store`, and so on.

**Why admin URLs use the ID and not the slug.** The first draft of this document put `#[RouteKey('slug')]` on the model. That makes every `{post}` parameter bind by slug, including the admin ones. The slug is editable, so the form action `/admin/posts/old-slug` would point at a URL that is no longer valid after the slug changes. The final design leaves the model on its default key (the ID) and looks the slug up only in the public `show` method. A test changes a slug and opens the edit page again.

### Behaviour and responses

| Situation | Result |
|---|---|
| Visitor opens a published post | `200` and the post page |
| Visitor opens a draft, a scheduled post, or an unknown slug | `404` |
| Visitor opens an admin URL | Redirect to the login page (behaviour of the `auth` middleware) |
| Valid form data | Redirect to the next page, with a success message |
| Invalid form data | Redirect back to the form with errors and the old input |
| Missing or expired CSRF token | `419` (page expired) |

### Inspecting routes

```shell
php artisan route:list --except-vendor
```

Use this command after every change to `routes/web.php`. Other options in the documentation: `--path=admin` filters by URI, and `-v` shows the middleware of each route.

---

## 8. Controllers and validation

### Public controllers

| Controller | Method | Work |
|---|---|---|
| `HomeController` | `__invoke` | Load the three latest published posts and the first two projects, return the home view |
| `PostController` | `index` | Load published posts, newest first, in pages. Return the list view |
| `PostController` | `show` | Return the post view for a published post, with links to the previous and next published posts, otherwise `404` |
| `ProjectController` | `index` | Load all projects in the display order |
| `ProjectController` | `show` | Return the project page, otherwise `404` |

Example of a thin controller method. `published()` is the model scope from the previous section:

```php
public function index(): View
{
    $posts = Post::published()
        ->latest('published_at')
        ->paginate(config('journal.posts_per_page'));

    return view('posts.index', ['posts' => $posts]);
}
```

The page size is 10 and is set in `config/journal.php`. The pagination links use the project's own view `partials.pagination` (the default view needs Tailwind CSS classes, which this project does not load).

### Admin controllers

They follow the standard resource shape: list, show form, store, edit form, update, destroy. Each method does only three things: validate through a Form Request, call the model, and redirect.

### Form Requests

The documentation recommends a Form Request class for validation. The request is type-hinted in the controller method and is validated before the method runs. On failure, the user is redirected back with the errors. For requests sent through JavaScript, the response is `422`.

```php
public function store(StorePostRequest $request): RedirectResponse
{
    $validated = $request->validated();

    // Create the post from $validated and redirect.
}
```

### Validation rules

| Field | Rules |
|---|---|
| `title` (post) | Required, string, 1 to 200 characters |
| `slug` (post) | Required, lowercase letters, digits and hyphens only, up to 220 characters, unique among posts. When updating, the post's own slug is ignored in the unique check. |
| `excerpt` | Optional, up to 300 characters |
| `body` | Required, string |
| `published_at` | Optional, a valid date and time |
| `title` (project) | Required, up to 150 characters |
| `summary` | Required, up to 300 characters |
| `description` | Optional |
| `repo_url`, `live_url` | Optional, up to 255 characters, rule `url:http,https`, so `javascript:` and `ftp:` are rejected |
| `sort_order` | Optional integer, 0 or more |

The slug rule is `regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/`. The built-in `alpha_dash` rule is not enough, because it also allows uppercase letters and underscores. The unique rule is `Rule::unique('posts', 'slug')`, with `->ignore($post->id)` in `UpdatePostRequest`.

If the slug field is empty, the request generates it from the title with `Str::slug()` before validation. The admin can always edit the generated slug.

`published_at` is read in the display time zone and converted to UTC (see [section 6](#6-data-model)).

---

## 9. Views

### Layout and pages

| View | Purpose |
|---|---|
| `layouts/app` | Shared page frame: head, navigation, footer, slot for the content |
| `home` | Intro, latest posts, featured projects, "What I'm learning now" |
| `posts/index` | Search form and posts grouped by year, with pagination |
| `posts/show` | One post with its reading time and links to its neighbours |
| `projects/index` | Project cards |
| `projects/show` | One project with its description |
| `about` | About the author |
| `search` | Search results |
| `auth/login` | Login form |
| `admin/dashboard` | Counts and shortcuts |
| `admin/posts/*` | List and forms for posts. The form has an "Insert code block" button (`public/js/admin-editor.js`) |
| `admin/projects/*` | List and forms for projects |

The layout uses Blade layout inheritance (`@extends`, `@section`, `@yield`). Styling is one plain CSS file, `public/css/site.css`, so the pages do not depend on the Vite build. A button in the header switches between a light and a dark theme (`public/js/theme.js`); the choice is kept in the browser, and without one the device setting decides.

### Output escaping

Blade's `{{ }}` escapes the value before output. This protects against cross-site scripting (XSS). Rules:

- Always print user-controlled data with `{{ }}`: titles, excerpts, bodies, project text, and URLs.
- The body is Markdown. It is rendered only by `Post::bodyHtml()`, which uses `Str::markdown` with raw HTML escaped and unsafe links (such as `javascript:`) disallowed. Fenced code blocks are highlighted on the server by `tempest/highlight`, which also escapes the code.
- Do not use the unescaped output syntax of Blade for content that an administrator can type.
- A URL printed in a link attribute must be checked as `http` or `https` when it is saved, because escaping does not make a `javascript:` link safe.

```blade
<h1>{{ $post->title }}</h1>

<div>{{ $post->bodyHtml() }}</div>
```

The first line is the standard pattern from the guide. In the second line, `bodyHtml()` returns an `HtmlString`, so Blade prints the HTML as it is. This is safe because the Markdown converter escapes raw HTML first. Tests check that `<b>bold</b>` in a body is shown as text and that a `javascript:` link is removed.

### Forms

Every form that changes data uses the POST method (or a method override for PUT, PATCH, and DELETE) and includes a CSRF token. The lifecycle documentation says the HTTP kernel's middleware verifies the CSRF token. The Blade directive `@csrf` outputs the token field. Delete forms use `@method('DELETE')`.

---

## 10. Authentication and authorization

### Approach

Dev Journal has one administrator. There is no public registration route. The admin account comes from the seeder.

Laravel offers ready-made starter kits for authentication. Writing the login by hand is a good exercise but carries risk. **Decision: the login is written by hand** (the project was created with `laravel new --no-authentication`), with rate limiting added. The options that were considered:

| Option | Benefit | Cost |
|---|---|---|
| Write the login yourself | You learn the mechanism | You must handle throttling, session fixation, and errors yourself |
| Use an official starter kit | Mature code | More files to read and understand. The kits generate registration pages, so the registration routes would have to be removed to keep rule "no public registration" |

### Login flow with the `Auth` facade

The documentation shows this pattern: validate the credentials, attempt the login, regenerate the session on success, and redirect to the intended page.

```php
public function login(Request $request): RedirectResponse
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
}
```

Notes:

- Regenerating the session after login prevents session fixation.
- The error message is the same whether the email or the password is wrong.
- Logout calls `Auth::logout()`, then `$request->session()->invalidate()` and `$request->session()->regenerateToken()`, as the documentation recommends.
- Login attempts are rate limited. `AppServiceProvider` defines a limiter named `login` with `Limit::perMinute(5)->by(email|ip)`, and the login route uses `throttle:login`. The sixth attempt returns `429`. A test covers it.

### Authorization

- Every admin route is inside the group with the `auth` middleware.
- Because the only account is the administrator, any logged-in user may use the admin area. If a second account type is ever added, add a role check before this assumption breaks.

---

## 11. Security

| Threat | Protection | Why it matters |
|---|---|---|
| Cross-site scripting | `{{ }}` escaping everywhere; no unescaped content typed by users | Stored text must never run as code |
| Cross-site request forgery | CSRF token in every state-changing form | Another site must not act for the admin |
| Session theft or fixation | Regenerate the session on login; HTTPS in production | A stolen or known session ID gives full access |
| Password guessing | Rate limit the login route; strong admin password | Limits automated attempts |
| Mass assignment | `#[Fillable]` lists only safe attributes; use validated data | A request must not set fields it should not control |
| SQL injection | Use Eloquent and the query builder with bound values; never concatenate user input into SQL | Input must never become SQL structure |
| Leaking secrets | `.env` stays out of Git; `.env.example` has no real values | Git history keeps deleted secrets |
| Leaking internals | `APP_DEBUG=false` in production | Debug pages show code and configuration |
| Unauthorised admin access | `auth` middleware on all admin routes, tested | One forgotten route exposes the whole admin area |
| Unsafe links | Accept only `http` and `https` URLs in project links | `javascript:` links run code when clicked |

Before the first public deploy, go through this table again and tick each row against the code.

---

## 12. Configuration

### Environment file

- `.env` holds the real values and is never committed.
- `.env.example` is committed. It lists every variable with a safe placeholder.
- A new Laravel project generates its own application key. Keep it secret.

### Variables used by the project

| Variable | Example | Description |
|---|---|---|
| `APP_ENV` | `local` | Environment name: `local`, `testing`, `production` |
| `APP_DEBUG` | `true` locally, `false` in production | Shows detailed errors when true |
| `APP_URL` | `http://localhost:8000` | Base address of the site |
| `DB_*` | see the installation page | Database connection. SQLite is the default in development |
| `ADMIN_NAME` | `Admin` | Name for the seeded account |
| `ADMIN_EMAIL` | `admin@example.com` | Email for the seeded account |
| `ADMIN_PASSWORD` | (empty in the example file) | Password for the seeded account |
| `JOURNAL_DISPLAY_TIMEZONE` | `Europe/Kyiv` | Time zone of the admin date field and of the dates on public pages |
| `JOURNAL_AUTHOR_NAME` | (empty) | Author name on the home and About pages |
| `JOURNAL_CONTACT_EMAIL` | (empty) | Contact email on the About page and in the footer |
| `JOURNAL_GITHUB_URL` | (empty) | GitHub link on the About page and in the footer |

The `ADMIN_*` and `JOURNAL_*` variables are specific to this project. They are read through `config/journal.php`, not directly with `env()` in application code.

The seeder refuses to create the admin when `ADMIN_PASSWORD` is empty, and it prints an error that explains why.

### Project configuration file

`config/journal.php` holds the settings of this project:

| Key | Source | Meaning |
|---|---|---|
| `display_timezone` | `JOURNAL_DISPLAY_TIMEZONE`, default `Europe/Kyiv` | Time zone for the admin date field and the dates on public pages |
| `admin.name` | `ADMIN_NAME`, default `Admin` | Name of the seeded account |
| `admin.email` | `ADMIN_EMAIL`, default `admin@example.com` | Email of the seeded account |
| `admin.password` | `ADMIN_PASSWORD`, no default | Password of the seeded account; used only by `AdminSeeder` |
| `author.*` | `JOURNAL_AUTHOR_NAME`, `JOURNAL_CONTACT_EMAIL`, `JOURNAL_GITHUB_URL` | Shown on public pages; empty values are hidden |
| `learning_now` | Fixed value | Text of the "What I'm learning now" block |
| `posts_per_page` | Fixed value | Number of posts on one page of the public list (10) |
| `admin_posts_per_page` | Fixed value | Number of posts on one page of the admin list (20) |

### Sessions

`.env.example` sets `SESSION_DRIVER=database`, so sessions are stored in the database table that the default users migration creates. The test suite overrides this with the `array` driver in `phpunit.xml`.

---

## 13. Installation and running

The Laravel 13.x installation page recommends installing the Laravel CLI first, then creating a project. The installer is a script that is downloaded and run immediately. Read the page and check the address before running it.

This project was created without questions, using these options:

```shell
laravel new dev-journal-documentation --database=sqlite --no-authentication --pest --git --npm --no-boost --no-interaction
```

```shell
cd dev-journal-documentation
```

Set `ADMIN_PASSWORD` in `.env`, then:

```shell
php artisan migrate --seed
```

```shell
php artisan serve
```

`composer run dev` starts the server together with the queue worker and Vite. The project's pages do not need Vite, so `php artisan serve` is enough.

The application is then available at `http://localhost:8000`. The new project already uses a SQLite database and has run its first migrations.

`php artisan migrate --seed` applies the migrations and runs `DatabaseSeeder`: the admin account, then (outside production) the example content. The seeder stops with an error if `ADMIN_PASSWORD` is empty.

For a project cloned from Git, the first-time steps are: `composer install`, copy `.env.example` to `.env`, `php artisan key:generate`, create the empty file `database/database.sqlite`, set `ADMIN_PASSWORD`, and run `php artisan migrate --seed`.

---

## 14. Artisan commands

| Command | Use in this project | Checked in docs |
|---|---|---|
| `php artisan route:list` | See all routes | Yes |
| `php artisan route:list --except-vendor` | Hide routes from packages | Yes |
| `php artisan route:list --path=admin` | Show only admin routes | Yes |
| `php artisan route:list -v` | Show middleware per route | Yes |
| `php artisan make:controller PostController` | Create a controller | Yes |
| `php artisan make:model Post --migration` | Create a model and its migration | Yes |
| `php artisan make:model Post --factory` | Create a model and a factory (useful for tests) | Yes |
| `php artisan migrate` | Apply migrations | Yes |
| `php artisan list` | List all commands | Yes |
| `php artisan make:request StorePostRequest` | Create a Form Request | Yes |
| `php artisan migrate --seed` | Migrate and seed | Yes |
| `php artisan test` | Run the test suite | Yes |

---

## 15. Testing

Tests use Pest and run with `php artisan test`. Every feature test starts from an empty in-memory SQLite database (`RefreshDatabase`). The suite has 92 tests.

### Feature tests (HTTP level)

| Case | Expected |
|---|---|
| Visitor opens `/posts` with one published, one draft, and one scheduled post | Only the published post is listed |
| Visitor opens a published post by slug | `200`, the title is visible |
| Visitor opens a draft by slug | `404` |
| Visitor opens a scheduled post by slug | `404` |
| Unknown slug | `404` |
| Visitor opens `/admin` and any admin URL | Redirected to the login page |
| Login with the correct password | Redirected to the admin area, session regenerated |
| Login with a wrong password | Back to the form with a generic error, no session |
| Admin creates a post with valid data | Post saved, redirect with a success message |
| Admin creates a post with an empty title | Validation error, nothing saved |
| Admin creates a post with a duplicate slug | Validation error |
| Admin updates a post and keeps its own slug | Accepted |
| Project URL `javascript:alert(1)` | Validation error |
| Post title `<script>alert(1)</script>` | Shown as text, not executed |
| Posts list has more than one page | Pagination shows the next page |

### Other covered cases

The table above is a sample. The suite also checks the following:

| Area | Cases |
|---|---|
| Authentication | Logged-in admin is sent away from `/login`; sixth login attempt is rate limited; unknown email gives the same error as a wrong password; logout invalidates the session; there is no public registration route; every admin route has the `auth` middleware |
| Admin posts | Slug is generated from the title when empty; slug with uppercase letters or underscores is rejected; changing a slug keeps the admin URL valid; a date typed in the display time zone is stored in UTC and shown again in that zone; the admin sees drafts and scheduled posts |
| Admin projects | Sort order defaults to 0; non-`http`/`https` URLs are rejected; negative sort order is rejected |
| Public site | The home page shows three posts and two projects; projects are ordered by sort order; the blog is grouped by year; previous and next links skip unpublished posts; Markdown is rendered, code blocks are highlighted, raw HTML is escaped (also inside code), unsafe links are removed; the About page hides empty contact details |
| Seeders | The admin is not created when the password is empty; demo content is skipped in production |

### Unit tests

| Case | Expected |
|---|---|
| Published rule with a date in the past | Published |
| Published rule with a date of now | Published (the boundary is included) |
| Published rule with a date in the future | Not published |
| Published rule with no date | Not published |

### Verification before each pull request

Run the whole test suite, run `php artisan route:list --except-vendor`, and check that no new route is missing the `auth` middleware if it is under `/admin`.

---

## 16. Development stages

| Stage | Work | Done when | Guide week |
|---|---|---|---|
| 1 | Create the project. One page `/posts` with a route, a controller, and a view that uses a fixed array | `route:list` shows the route and the page opens | Days 2 to 4 |
| 2 | `Post` model and migration. The list reads from the database | Posts created in the seeder appear on the page | Day 5 |
| 3 | Post page by slug, the published rule, `404` for unpublished posts | The feature tests for visibility pass | Saturday review |
| 4 | `Project` model, migration, and the projects page | Projects page lists the seeded projects | After Saturday |
| 5 | Login, logout, and the `auth` middleware on the admin group | Every admin URL redirects guests, the login tests pass | Later |
| 6 | Admin forms for posts and projects with Form Requests | The validation tests pass | Later |
| 7 | First blog posts about the process, README, and security review | The table in section 11 is checked | Later |
| 8 | Deployment | Section 17 checklist is complete | Last |

Status: stages 1 to 7 are implemented and covered by tests. Stage 7 is partly done: the security table was checked against the code, but the first blog posts about the process are not written yet. Stage 8 is not started. In stage 1 the fixed array was skipped: the list reads from the database from the start.

A stage is done only when the tests for it pass and this document matches the behaviour.

For the first week, stages 1 and 2 are enough. The goal is understanding, not a finished site.

---

## 17. Deployment plan

The mentor's plan is to deploy to AWS after the site works locally. This document does not describe AWS services, because their setup depends on the option chosen with the mentor. Decide the option after the Saturday review.

General checklist for any production deployment:

| Item | Requirement |
|---|---|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `.env` | Created on the server, never committed |
| HTTPS | Enabled before the admin login is used |
| Admin password | Strong, set through environment configuration |
| Database | A production database with backups; not the development SQLite file unless the choice is deliberate |
| Migrations | Run once per deployment |
| Example seed content | Not loaded |
| Web server document root | The `public/` directory only |
| Logs | Checked after deployment, with no secrets in them |

This project needs PHP 8.5 or newer (Laravel itself needs 8.3 or newer) and the extensions Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer, and XML. **[verify]** the commands that prepare the application for production (configuration, route, and view caching) in the deployment documentation.

---

## 18. Learning in public

The blog is also the learning log. Every post follows the same template.

| Section | Question it answers |
|---|---|
| What I built | What was the task? |
| The decision | What did I choose, and why this and not the alternative? |
| The difficulties | Where did I get stuck and how did I get out? |
| What I would do differently | What did I learn? |

Suggested first posts, one per stage:

1. How a request travels through Laravel, in my own words.
2. My first route, controller, and view.
3. Why a draft post returns 404.
4. How I protected the admin area.

Rules for public writing:

- Never publish secrets: the `.env` file, the application key, passwords, or server addresses.
- Mark what you are unsure about. An honest "I am not sure" is a valid part of learning in public.
- Link to the documentation you used.

---

## 19. Git workflow

- `main` always works.
- One branch and one pull request per stage, for example `stage-3-post-visibility`.
- Commit messages are short and in English, in the imperative mood: `Add published scope to Post`.
- Check the diff before each commit. Never commit `.env`, the SQLite database file with real data, or logs.
- The default `.gitignore` of a new Laravel project ignores `.env` (checked in this project).
- A secret that was committed once must be revoked or changed. Deleting the file is not enough.

---

## 20. Known limitations

- One administrator only. There is no password reset and no email.
- No image uploads, tags, or comments.
- Search looks only at post titles.
- Scheduled posts appear by time comparison on each request. There is no notification when they go live.
- The database may be SQLite, which is suitable for development and a small site but is a deliberate choice to review before production.

---

## 21. References

- [Laravel 13.x: Request Lifecycle](https://laravel.com/docs/13.x/lifecycle)
- [Laravel 13.x: Installation](https://laravel.com/docs/13.x/installation)
- [Laravel 13.x: Routing](https://laravel.com/docs/13.x/routing)
- [Laravel 13.x: Controllers](https://laravel.com/docs/13.x/controllers)
- [Laravel 13.x: Eloquent](https://laravel.com/docs/13.x/eloquent)
- [Laravel 13.x: Validation](https://laravel.com/docs/13.x/validation)
- [Laravel 13.x: Authentication](https://laravel.com/docs/13.x/authentication)
- [Laravel official YouTube channel](https://www.youtube.com/@LaravelPHP)

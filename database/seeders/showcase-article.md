You type an address, press Enter and a page appears. A lot happens in between, and most of it takes a few **milliseconds**.

> The short version: nginx answers for files, PHP-FPM runs the code, Laravel decides what to show.

Every diagram below can be zoomed, moved and opened on the full screen.

## The containers

```mermaid
flowchart TD
    subgraph pc [Your computer]
        Browser([Browser])
        IDE([Database tool])
    end
    subgraph docker [Docker Compose network]
        direction TB
        web["web: nginx<br/>port 80"]
        file{"Is it a file<br/>in public/?"}
        app["app: PHP-FPM<br/>port 9000"]
        scheduler["scheduler<br/>php artisan schedule:work"]
        db[("db: PostgreSQL<br/>port 5432")]
    end
    Browser -->|"localhost:8000"| web
    web --> file
    file -->|yes: CSS, JS, photos| Browser
    file -->|no: FastCGI| app
    app -->|SQL| db
    scheduler -->|SQL| db
    IDE -->|"127.0.0.1:54320"| db
```

## One request, step by step

```mermaid
sequenceDiagram
    autonumber
    actor Reader
    participant N as nginx
    participant F as PHP-FPM
    participant L as Laravel
    participant DB as PostgreSQL
    Reader->>N: GET /articles
    N->>F: FastCGI: public/index.php
    F->>L: a free worker boots the app
    L->>L: router and middleware
    L->>DB: published articles, newest first
    DB-->>L: 6 rows and the total
    L-->>F: HTML with the Inertia page data
    F-->>N: response
    N-->>Reader: 200 OK
    Reader->>N: GET /build/assets/app.js
    N-->>Reader: file, PHP is not involved
    Note over Reader: Vue draws the page
```

## The database

```mermaid
erDiagram
    users ||--o{ articles : writes
    article_statuses ||--o{ articles : describes
    locales ||--o{ articles : "is written in"
    users {
        bigint id PK
        string email UK
        boolean is_admin
    }
    articles {
        bigint id PK
        bigint user_id FK
        string name
        string slug UK
        text body
        string status FK
        string locale FK
        timestamp published_at
        timestamp deleted_at
    }
    article_statuses {
        string code PK
        string name
    }
    locales {
        string code PK
        string name
    }
```

## Who does what

Click a column title to sort the table.

| Service | Image | Port on your computer | Port inside | Starts after | Job |
| --- | --- | --- | --- | --- | --- |
| web | nginx:stable | 8000 | 80 | app is healthy | Serves files, forwards PHP |
| app | php:8.5-fpm | none | 9000 | db is healthy | Runs PHP worker processes |
| scheduler | same as app | none | none | app is healthy | Runs scheduled commands |
| db | postgres:18 | 127.0.0.1:54320 | 5432 | nothing | Stores the data |

## The addresses of the site

This table has a search field: try `admin`.

| Address | Method | Who may open it | What happens |
| --- | --- | --- | --- |
| / | GET | everyone | Three newest articles |
| /articles | GET | everyone | All published articles, six per page |
| /articles/{slug} | GET | everyone | One article |
| /about | GET | everyone | About the author |
| /design-book | GET | admin in production | Colours, type and components |
| /admin | GET | admin | List of articles |
| /admin/articles/create | GET | admin | The editor |
| /admin/articles | POST | admin | Saves a new article |
| /admin/editor/preview | POST | admin | Renders the preview |
| /admin/editor/upload | POST | admin | Stores a photo |
| /login | GET | guests | Sign in form |
| /up | GET | everyone | Health check |

## Where the time goes

The numbers below are **sample data** to show a chart, not a measurement.

```chart
{"type": "bar", "title": "Time per step, ms (sample data)", "labels": ["nginx", "PHP-FPM", "Laravel", "Database"], "datasets": [{"label": "First visit", "data": [1, 3, 24, 9]}, {"label": "With caches", "data": [1, 2, 11, 4]}]}
```

```chart
{"type": "doughnut", "title": "Requests by type (sample data)", "labels": ["Pages", "Styles and scripts", "Images"], "datasets": [{"label": "Requests", "data": [2, 8, 5]}]}
```

## The one rule to remember

```php
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

If a file exists, nginx sends it. If not, Laravel gets the request.

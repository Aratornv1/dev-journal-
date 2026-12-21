You type an address, press Enter and a page appears. A lot happens in between, and most of it takes a few **milliseconds**.

> The short version: nginx answers for files, PHP-FPM runs the code, Laravel decides what to show.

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

## The one rule to remember

```php
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

If a file exists, nginx sends it. If not, Laravel gets the request.

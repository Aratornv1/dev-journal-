<?php

use App\Models\Post;
use App\Models\Project;

it('links to every section from the menu', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['Home', 'Blog', 'Projects', 'About'])
        ->assertSee('href="'.route('about').'"', false);
});

it('shows only the three latest posts on the home page', function () {
    Post::factory()->count(4)->sequence(fn ($s) => [
        'title' => 'Entry number '.($s->index + 1),
        'slug' => 'entry-'.($s->index + 1),
        'published_at' => now()->subDays($s->index + 1),
    ])->create();

    $this->get('/')
        ->assertSeeInOrder(['Entry number 1', 'Entry number 2', 'Entry number 3'])
        ->assertDontSee('Entry number 4');
});

it('features the first two projects by sort order on the home page', function () {
    Project::factory()->create(['title' => 'Third project', 'sort_order' => 3]);
    Project::factory()->create(['title' => 'First project', 'sort_order' => 1]);
    Project::factory()->create(['title' => 'Second project', 'sort_order' => 2]);

    $this->get('/')
        ->assertSeeInOrder(['First project', 'Second project'])
        ->assertDontSee('Third project');
});

it('groups the blog by year and shows the reading time', function () {
    Post::factory()->create(['title' => 'Newer entry', 'slug' => 'newer', 'body' => str_repeat('word ', 401), 'published_at' => '2025-06-15 12:00:00']);
    Post::factory()->create(['title' => 'Older entry', 'slug' => 'older', 'body' => 'short', 'published_at' => '2024-06-15 12:00:00']);

    $this->get('/posts')
        ->assertOk()
        ->assertSee('Search posts by title')
        ->assertSeeInOrder(['2025', 'Newer entry', '3 min read', '2024', 'Older entry', '1 min read']);
});

it('links a post to the published posts around it', function () {
    Post::factory()->create(['title' => 'Oldest entry', 'slug' => 'oldest', 'published_at' => now()->subDays(3)]);
    Post::factory()->create(['title' => 'Middle entry', 'slug' => 'middle', 'published_at' => now()->subDays(2)]);
    Post::factory()->create(['title' => 'Newest entry', 'slug' => 'newest', 'published_at' => now()->subDay()]);

    $this->get('/posts/middle')
        ->assertSeeInOrder(['Previous', 'Oldest entry', 'Next', 'Newest entry']);

    $this->get('/posts/oldest')->assertDontSee('Previous')->assertSee('Middle entry');
    $this->get('/posts/newest')->assertDontSee('Next')->assertSee('Middle entry');
});

it('never links to a draft or a scheduled post', function () {
    Post::factory()->create(['slug' => 'only-public']);
    Post::factory()->draft()->create(['title' => 'Secret draft', 'slug' => 'secret-draft']);
    Post::factory()->scheduled()->create(['title' => 'Secret scheduled', 'slug' => 'secret-scheduled']);

    $this->get('/posts/only-public')
        ->assertOk()
        ->assertDontSee('Secret draft')
        ->assertDontSee('Secret scheduled');
});

it('renders Markdown in the post body', function () {
    Post::factory()->create(['slug' => 'markdown', 'body' => "## What I built\n\nA **small** page."]);

    $this->get('/posts/markdown')
        ->assertSee('<h2>What I built</h2>', false)
        ->assertSee('<strong>small</strong>', false);
});

it('highlights the syntax of a code block', function () {
    Post::factory()->create(['slug' => 'code', 'body' => "```php\nreturn view('home');\n```"]);

    $this->get('/posts/code')
        ->assertOk()
        ->assertSee('<pre data-lang="php"', false)
        ->assertSee('<span class="hl-keyword">return</span>', false);
});

it('shows HTML inside code as text', function (string $body) {
    Post::factory()->create(['slug' => 'code-html', 'body' => $body]);

    $this->get('/posts/code-html')
        ->assertOk()
        ->assertDontSee('<script>', false)
        ->assertDontSee('<img', false);
})->with([
    'HTML block' => "```html\n<script>alert(1)</script><img src=x onerror=alert(1)>\n```",
    'PHP block' => "```php\necho '<script>alert(1)</script>'; // <img src=x>\n```",
    'unknown language' => "```nothing\n<script>alert(1)</script>\n```",
    'no language' => "```\n<script>alert(1)</script>\n```",
    'inline code' => 'Text `<script>alert(1)</script>` text',
    'inline code with a language' => 'Text `{html}<img src=x onerror=alert(1)>` text',
]);

it('removes unsafe links from the post body', function () {
    Post::factory()->create(['slug' => 'unsafe', 'body' => '[click me](javascript:alert(1))']);

    $this->get('/posts/unsafe')
        ->assertOk()
        ->assertSee('click me')
        ->assertDontSee('javascript:alert', false);
});

it('shows the About page with the configured author', function () {
    config([
        'journal.author.name' => 'Test Author',
        'journal.author.email' => 'author@example.com',
        'journal.author.github_url' => 'https://github.com/example',
    ]);

    $this->get('/about')
        ->assertOk()
        ->assertSee('Test Author')
        ->assertSee('mailto:author@example.com', false)
        ->assertSee('https://github.com/example', false);
});

it('hides the contact details when they are not configured', function () {
    config([
        'journal.author.name' => null,
        'journal.author.email' => null,
        'journal.author.github_url' => null,
    ]);

    $this->get('/about')
        ->assertOk()
        ->assertDontSee('Contact')
        ->assertDontSee('mailto:', false);
});

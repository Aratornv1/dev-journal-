<?php

use App\Models\Article;
use App\Models\User;
use App\Support\MarkdownRenderer;
use Database\Seeders\ShowcaseArticleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

// A PNG with a wrong checksum: its first bytes are right, the rest cannot be read
const DAMAGED_PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhWpjMwAAAABJRU5ErkJggg==';

/**
 * A real file on disk: the fake files of Laravel take their type from the name, not from the content.
 */
function upload(string $name, string $content): UploadedFile
{
    $path = (string) tempnam(sys_get_temp_dir(), 'upload');
    file_put_contents($path, $content);

    return new UploadedFile($path, $name, null, null, true);
}

test('raw HTML and unsafe links never reach the page', function () {
    $html = app(MarkdownRenderer::class)->toHtml(
        "<script>alert(1)</script>\n\n<img src=x onerror=alert(1)>\n\n[click](javascript:alert(1)) ![x](data:text/html;base64,PHN2Zz4=)"
    );

    expect($html)->not->toContain('<script')->not->toContain('onerror')->not->toContain('javascript:')->not->toContain('data:text/html');
});

test('tables, charts and diagrams keep what the page needs to draw them', function () {
    $html = app(MarkdownRenderer::class)->toHtml("| a |\n| - |\n| 1 |\n\n```chart\n{}\n```\n\n```mermaid\nflowchart LR\n```");

    expect($html)->toContain('<table>')->toContain('class="language-chart"')->toContain('class="language-mermaid"');
});

test('charts and diagrams do not count as reading time', function () {
    $article = Article::factory()->make(['body' => "One two.\n\n```chart\n".str_repeat('word ', 900)."\n```\n"]);

    expect($article->readingMinutes())->toBe(1);
});

test('only admins can preview and upload', function () {
    $this->actingAs(User::factory()->create());

    $this->postJson('/admin/editor/preview', ['body' => 'x'])->assertForbidden();
    $this->postJson('/admin/editor/upload', [])->assertForbidden();
});

test('the preview is rendered like the public page', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->postJson('/admin/editor/preview', ['body' => '**bold** <b>raw</b>'])
        ->assertOk()->assertJson(['html' => "<p><strong>bold</strong> raw</p>\n"]);
});

test('a photo is stored under a random name', function () {
    Storage::fake('uploads');
    $photo = UploadedFile::fake()->image('my photo.png', 40, 20);

    $url = $this->actingAs(User::factory()->admin()->create())
        ->postJson('/admin/editor/upload', ['image' => $photo])->assertCreated()->json('url');

    expect($url)->toStartWith('/uploads/')->toEndWith('.png')->not->toContain('my photo');
    Storage::disk('uploads')->assertExists(basename($url));
});

test('a file that is not a photo is refused', function (string $name, string $content) {
    Storage::fake('uploads');

    $this->actingAs(User::factory()->admin()->create())
        ->postJson('/admin/editor/upload', ['image' => upload($name, $content)])
        ->assertUnprocessable();
})->with([
    'a script' => ['shell.php', '<?php echo 1;'],
    'a script named as a photo' => ['shell.png', '<?php echo 1;'],
    'an SVG' => ['x.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'],
]);

test('the sample article can be seeded twice', function () {
    $this->seed(ShowcaseArticleSeeder::class);
    $this->seed(ShowcaseArticleSeeder::class);

    expect(Article::query()->where('slug', 'how-a-request-travels')->count())->toBe(1);
});

test('a wide photo is stored at most 1600 pixels wide', function (string $name, int $expected) {
    Storage::fake('uploads', ['url' => '/uploads']);

    $url = $this->actingAs(User::factory()->admin()->create())
        ->postJson('/admin/editor/upload', ['image' => UploadedFile::fake()->image($name, 2400, 1200)])->assertCreated()->json('url');

    expect(getimagesize(Storage::disk('uploads')->path(basename($url)))[0] ?? null)->toBe($expected);
})->with([['photo.jpg', 1600], ['photo.png', 1600], ['animation.gif', 2400]]);

test('photos in the text are loaded lazily', function () {
    expect(app(MarkdownRenderer::class)->toHtml('![a](/uploads/a.png)'))->toContain('loading="lazy"')->toContain('decoding="async"');
});

test('a damaged picture is refused and not kept', function () {
    Storage::fake('uploads', ['url' => '/uploads']);

    $this->actingAs(User::factory()->admin()->create())
        ->postJson('/admin/editor/upload', ['image' => upload('broken.png', (string) base64_decode(DAMAGED_PNG))])
        ->assertUnprocessable()->assertJsonValidationErrors('image');

    expect(Storage::disk('uploads')->allFiles())->toBe([]);
});

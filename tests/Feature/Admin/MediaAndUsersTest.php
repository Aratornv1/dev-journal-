<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('uploads', ['url' => '/uploads']);
    $this->admin = User::factory()->admin()->create();
});

test('only admins see the media and users pages', function (string $url) {
    $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    $this->actingAs($this->admin)->get($url)->assertOk();
})->with(['/admin/media', '/admin/users']);

test('the media page says which photos are used', function () {
    Storage::disk('uploads')->put('used.png', 'x');
    Storage::disk('uploads')->put('free.png', 'x');
    Storage::disk('uploads')->put('1/cover.png', 'x');
    Article::factory()->create(['body' => '![a](/uploads/used.png#w50)']);

    $this->actingAs($this->admin)->get('/admin/media')->assertInertia(fn (Assert $page) => $page
        ->has('photos', 2)
        ->where('photos', fn ($photos) => collect($photos)->pluck('usedIn', 'file')->all() == ['used.png' => 1, 'free.png' => 0]));
});

test('a used photo stays and a free one can be deleted', function () {
    Storage::disk('uploads')->put('used.png', 'x');
    Storage::disk('uploads')->put('free.png', 'x');
    Article::factory()->create(['body' => '![a](/uploads/used.png)'])->delete();

    $this->actingAs($this->admin)->delete('/admin/media/used.png');
    $this->delete('/admin/media/free.png');

    Storage::disk('uploads')->assertExists('used.png');
    Storage::disk('uploads')->assertMissing('free.png');
});

test('only a photo name can be deleted', function (string $name) {
    $this->actingAs($this->admin)->delete("/admin/media/{$name}")->assertNotFound();
})->with(['.gitignore', 'index.php', 'missing.png']);

test('an admin gives and removes rights of others but not their own', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($this->admin)->patch("/admin/users/{$user->id}", ['is_admin' => true]);
    expect($user->refresh()->is_admin)->toBeTrue()->and($user->email_verified_at)->not->toBeNull();

    $this->patch("/admin/users/{$user->id}", ['is_admin' => false]);
    expect($user->refresh()->is_admin)->toBeFalse();

    $this->patch("/admin/users/{$this->admin->id}", ['is_admin' => false])->assertStatus(422);
    expect($this->admin->refresh()->is_admin)->toBeTrue();
});

test('the width of the cover is kept and shown on the page', function () {
    $article = Article::factory()->published()->create();

    $this->actingAs($this->admin)->put("/admin/articles/{$article->id}", [
        'name' => $article->name, 'slug' => $article->slug, 'body' => $article->body, 'locale' => 'en', 'status' => 'published',
        'published_at' => '', 'cover' => UploadedFile::fake()->image('a.jpg', 800, 600), 'cover_width' => 50,
    ])->assertSessionHasNoErrors();

    $this->get("/articles/{$article->slug}")->assertInertia(fn (Assert $page) => $page->where('article.coverWidth', 50));
});

test('the media page asks the database the same number of times for any number of photos', function () {
    $queries = function (int $photos): int {
        foreach (range(1, $photos) as $number) {
            Storage::disk('uploads')->put("photo{$number}.png", 'x');
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->actingAs($this->admin)->get('/admin/media')->assertOk();

        return count(DB::getQueryLog());
    };

    expect($queries(10))->toBe($queries(1));
});

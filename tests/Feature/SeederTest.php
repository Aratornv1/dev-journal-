<?php

use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('refuses to create the admin when the password is empty', function () {
    config(['journal.admin.password' => null]);

    $this->seed(DatabaseSeeder::class);
})->throws(RuntimeException::class, 'ADMIN_PASSWORD is empty');

it('creates the admin and the demo content outside production', function () {
    config(['journal.admin.password' => 'a-strong-password']);

    $this->seed(DatabaseSeeder::class);

    expect(User::count())->toBe(1)->and(Post::count())->toBe(3);
});

it('does not load demo content in production', function () {
    config(['journal.admin.password' => 'a-strong-password']);
    app()->detectEnvironment(fn () => 'production');

    // db:seed asks for confirmation in production, so --force is required.
    $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

    expect(User::count())->toBe(1)->and(Post::count())->toBe(0);
});

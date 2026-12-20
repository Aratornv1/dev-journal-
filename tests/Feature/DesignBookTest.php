<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the design book is open outside production', function () {
    $this->get('/design-book')->assertOk();
});

test('in production only admins can open the design book', function () {
    app()->detectEnvironment(fn () => 'production');

    $this->get('/design-book')->assertForbidden();
    $this->actingAs(User::factory()->create())->get('/design-book')->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get('/design-book')->assertOk();
});

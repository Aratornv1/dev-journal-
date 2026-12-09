<?php

use App\Models\User;

it('redirects guests from every admin url to the login page', function (string $path) {
    $this->get($path)->assertRedirect('/login');
})->with([
    '/admin',
    '/admin/posts',
    '/admin/posts/create',
    '/admin/projects',
    '/admin/projects/create',
]);

it('rejects guest write requests to the admin area', function () {
    $this->post('/admin/posts', ['title' => 'x'])->assertRedirect('/login');
    $this->delete('/admin/posts/1')->assertRedirect('/login');
});

it('logs in with the correct password and regenerates the session', function () {
    $user = User::factory()->create(['password' => 'secret-password']);

    $this->startSession();
    $oldId = session()->getId();

    $this->post('/login', ['email' => $user->email, 'password' => 'secret-password'])
        ->assertRedirect('/admin');

    $this->assertAuthenticatedAs($user);
    expect(session()->getId())->not->toBe($oldId);
});

it('shows a generic error for a wrong password', function () {
    $user = User::factory()->create(['password' => 'secret-password']);

    $this->from('/login')
        ->post('/login', ['email' => $user->email, 'password' => 'wrong'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);

    $this->assertGuest();
});

it('gives the same error for an unknown email', function () {
    $this->from('/login')
        ->post('/login', ['email' => 'nobody@example.com', 'password' => 'whatever'])
        ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);
});

it('rate limits login attempts', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', ['email' => 'a@example.com', 'password' => 'bad'])->assertStatus(302);
    }

    $this->post('/login', ['email' => 'a@example.com', 'password' => 'bad'])->assertStatus(429);
});

it('logs out and invalidates the session', function () {
    $this->actingAs(User::factory()->create());

    $this->post('/logout')->assertRedirect('/');

    $this->assertGuest();
});

it('sends a logged-in admin from the login page to the admin area', function () {
    $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/admin');
});

it('has no public registration route', function () {
    $this->get('/register')->assertNotFound();
});

it('protects every admin route with the auth middleware', function () {
    $routes = collect(app('router')->getRoutes()->getRoutes())
        ->filter(fn ($route) => str_starts_with($route->uri(), 'admin'));

    expect($routes)->not->toBeEmpty();

    foreach ($routes as $route) {
        expect($route->gatherMiddleware())->toContain('auth');
    }
});

<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('the site starts in English', function () {
    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('locale', 'en')->where('translations', []));
});

test('a chosen language is remembered', function () {
    $this->post('/locale/uk')->assertRedirect()->assertCookie('locale', 'uk');

    $this->withCookie('locale', 'uk')->get('/')->assertInertia(fn (Assert $page) => $page
        ->where('locale', 'uk')->where('translations.Home', 'Головна'));
});

test('an unknown language is refused and an old cookie is ignored', function () {
    $this->post('/locale/de')->assertNotFound();
    $this->withCookie('locale', 'de')->get('/')->assertInertia(fn (Assert $page) => $page->where('locale', 'en'));
});

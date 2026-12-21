<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    private const ONE_YEAR_IN_MINUTES = 60 * 24 * 365;

    public function update(string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, SetLocale::LOCALES, true), 404);

        return back()->withCookie(cookie('locale', $locale, self::ONE_YEAR_IN_MINUTES));
    }
}

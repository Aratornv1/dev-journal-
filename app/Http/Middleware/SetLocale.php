<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    // The languages of the interface; the first one is used until the visitor chooses
    public const LOCALES = ['en', 'uk'];

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->cookie('locale');

        app()->setLocale(in_array($locale, self::LOCALES, true) ? $locale : self::LOCALES[0]);

        return $next($request);
    }
}

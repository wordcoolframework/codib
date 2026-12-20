<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // Allow language to be set from the URL (?lang=fa) so that each
        // language version has its own crawlable URL and hreflang tag.
        if ($request->query->has('lang')) {
            $queryLocale = (string) $request->query('lang');
            if (in_array($queryLocale, ['en', 'fa'], true)) {
                $request->session()->put('locale', $queryLocale);
            }
        }

        $locale = $request->session()->get('locale', 'en');

        if (! in_array($locale, ['en', 'fa'], true)) {
            $locale = 'en';
        }

        // Admin panel is always Persian (RTL)
        if ($request->is('admin') || $request->is('admin/*')) {
            $locale = 'fa';
        }

        app()->setLocale($locale);

        return $next($request);
    }
}

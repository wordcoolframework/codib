<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        if (in_array($locale, ['en', 'fa'])) {
            $request->session()->put('locale', $locale);
        }

        // Go back only to our own site (prevents an open redirect via a forged Referer).
        $previous = url()->previous();
        $host = parse_url($previous, PHP_URL_HOST);
        $allowed = [$request->getHost(), parse_url(config('app.url'), PHP_URL_HOST)];

        if ($previous && $host && in_array($host, $allowed, true)) {
            return redirect()->to($previous);
        }

        return redirect()->route('home');
    }
}

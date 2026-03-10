<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->query('locale', $request->header('X-Locale', 'en'));
        
        if (in_array($locale, ['en', 'np'])) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
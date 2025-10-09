<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{

    public function handle(Request $request, Closure $next)
    {
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        }
        elseif ($request->cookie('locale')) {
            $locale = $request->cookie('locale');
        }
        // Default to Arabic
        else {
            $locale = 'ar';
        }

        // Set the application locale
        App::setLocale($locale);

        return $next($request);
    }
}

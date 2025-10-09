<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class LanguageController extends Controller
{

    public function switchLang($lang)
    {
        // Validate language
        $validLangs = ['ar', 'en', 'fr'];

        if (!in_array($lang, $validLangs)) {
            $lang = 'ar'; // Default to Arabic if invalid
        }

        // Store the selected language in session
        Session::put('locale', $lang);

        // Set application locale
        App::setLocale($lang);

        // Set cookie for language (optional, for persistence)
        cookie()->queue(cookie()->forever('locale', $lang));

        // Redirect back to the previous page
        return Redirect::back();
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switchLanguage(Request $request, $language)
    {
        // Validate the language
        $availableLanguages = ['en', 'de', 'fr', 'it', 'lv', 'es', 'el'];

        if (in_array($language, $availableLanguages)) {
            // Set the application locale
            App::setLocale($language);

            // Store the language in session for persistence
            Session::put('locale', $language);

            // Redirect back to the previous page
            return redirect()->back()->with('success', 'Language changed successfully!');
        }

        // If language is not available, redirect back with error
        return redirect()->back()->with('error', 'Language not available.');
    }
}
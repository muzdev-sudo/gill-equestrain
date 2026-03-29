<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class LanguageController extends Controller
{
    public function switchLang($locale)
    {
        // Set the session variable
        session()->put('locale', $locale);

        // Return back to the referring page but with the new locale URL
        return Redirect::to(LaravelLocalization::getLocalizedURL($locale, url()->previous()));
    }
}

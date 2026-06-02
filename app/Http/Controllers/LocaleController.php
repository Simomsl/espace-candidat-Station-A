<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    /**
     * Switch application locale.
     */
    public function switch($locale)
    {
        if (in_array($locale, ['en', 'fr', 'ar'])) {
            session()->put('locale', $locale);
        }
        return redirect()->back();
    }
}

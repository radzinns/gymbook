<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        $supported = ['en', 'lv'];

        if (!in_array($locale, $supported)) {
            abort(400);
        }

        session(['locale' => $locale]);
        session()->save();

        return redirect()->back();
    }
}
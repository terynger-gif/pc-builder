<?php

namespace App\Http\Controllers;

// svetly/tmavy rezim, uklada se do session
class ThemeController extends Controller
{
    public function toggle()
    {
        $theme = session('theme', 'light') === 'dark' ? 'light' : 'dark';
        session(['theme' => $theme]);

        return back();
    }
}

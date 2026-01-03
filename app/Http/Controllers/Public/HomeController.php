<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        return view('public.home.index');
    }
}

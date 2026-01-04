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
        $projects = \App\Models\Project::latest()->take(6)->get();
        return view('public.home.index', compact('projects'));
    }
}

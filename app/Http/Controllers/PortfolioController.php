<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Profile;

class PortfolioController extends Controller
{
    // Home page
    public function index()
    {
        $profile  = Profile::first();
        $projects = Project::latest()->take(3)->get();

        return view('home', compact('profile', 'projects'));
    }

    // About page
    public function about()
    {
        $profile = Profile::first();

        return view('about', compact('profile'));
    }

    // All Projects page
    public function projects()
    {
        $profile  = Profile::first();
        $projects = Project::latest()->get();

        return view('projects', compact('profile', 'projects'));
    }

    // Contact page
    public function contact()
    {
        $profile = Profile::first();

        return view('contact', compact('profile'));
    }
}

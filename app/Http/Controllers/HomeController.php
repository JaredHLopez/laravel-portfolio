<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch all projects from database
        $projects = Project::all();

        // Debug: Check if projects exist (remove after confirming)
        // dd($projects);

        // Pass projects to the view
        return view('welcome', compact('projects'));
    }
}

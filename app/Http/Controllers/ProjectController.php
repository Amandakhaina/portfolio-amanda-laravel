<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Category;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('category')
            ->latest()
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('project', compact('projects', 'categories'));
    }

    public function show($id)
    {
        $project = Project::with('category')
            ->findOrFail($id);

        return view('project-detail', compact('project'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::published()
            ->latest('published_at')
            ->paginate(12);

        return view('pages.projects.index', compact('projects'));
    }

    public function show(Project $project): View
    {
        abort_unless($project->status === 1, 404);

        return view('pages.projects.show', compact('project'));
    }
}

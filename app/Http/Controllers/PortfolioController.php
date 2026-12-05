<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $profile = Profile::first();
        $projects = Project::where('is_featured', true)->latest()->take(3)->get();
        $mainSkills = Skill::where('group', 'main')->orderBy('sort_order')->get();
        $additionalSkills = Skill::where('group', 'additional')->orderBy('sort_order')->get();

        return view('portfolio.index', compact('profile', 'projects', 'mainSkills', 'additionalSkills'));
    }

    public function about(): View
    {
        $profile = Profile::first();
        $projectsCount = Project::where('is_featured', true)->count();
        $experiences = \App\Models\WorkExperience::orderBy('sort_order')->latest()->get();
        $mainSkills = Skill::where('group', 'main')->orderBy('sort_order')->get();
        $additionalSkills = Skill::where('group', 'additional')->orderBy('sort_order')->get();

        return view('portfolio.about', compact('profile', 'projectsCount', 'experiences', 'mainSkills', 'additionalSkills'));
    }

    public function show(Project $project): View
    {
        $profile = Profile::first();
        $otherProjects = Project::where('id', '!=', $project->id)
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        return view('portfolio.show', compact('profile', 'project', 'otherProjects'));
    }

    public function projects(Request $request): View
    {
        $profile = Profile::first();
        $search = $request->input('search');

        $projects = Project::where('is_featured', true)
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('portfolio.projects', compact('profile', 'projects', 'search'));
    }

}
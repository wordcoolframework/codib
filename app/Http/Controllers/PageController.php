<?php

namespace App\Http\Controllers;

use App\Models\ApproachItem;
use App\Models\ProcessStep;
use App\Models\TeamRole;
use App\Models\Value;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', [
            'values' => Value::orderBy('sort')->get(),
            'approach' => ApproachItem::orderBy('sort')->get(),
            'processSteps' => ProcessStep::orderBy('sort')->get(),
            'teamRoles' => TeamRole::orderBy('sort')->get(),
        ]);
    }

    public function services()
    {
        return view('pages.services', [
            'services' => \App\Models\Service::active()->get(),
        ]);
    }

    public function solutions()
    {
        return view('pages.solutions', [
            'solutions' => \App\Models\Solution::active()->get(),
        ]);
    }

    public function work()
    {
        return view('pages.work', [
            'projects' => \App\Models\Project::active()->get(),
            'featured' => \App\Models\Project::active()->where('is_featured', true)->first(),
        ]);
    }

    public function caseStudy(string $slug)
    {
        $project = \App\Models\Project::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.case-study', [
            'project' => $project,
            'related' => \App\Models\Project::active()->where('id', '!=', $project->id)->limit(3)->get(),
        ]);
    }

    public function insight(string $slug)
    {
        $insight = \App\Models\Insight::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('pages.insight', [
            'insight' => $insight,
            'others' => \App\Models\Insight::active()->where('id', '!=', $insight->id)->limit(3)->get(),
        ]);
    }

    public function startProject()
    {
        return view('pages.start-project');
    }

    public function notFound()
    {
        abort(404);
    }
}

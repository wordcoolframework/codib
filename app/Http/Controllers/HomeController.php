<?php

namespace App\Http\Controllers;

use App\Models\Insight;
use App\Models\ProcessStep;
use App\Models\Project;
use App\Models\Service;
use App\Models\Solution;
use App\Models\Stat;
use App\Models\WhyItem;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home', [
            'services' => Service::active()->get(),
            'solutions' => Solution::active()->get(),
            'projects' => Project::active()->orderByDesc('is_featured')->limit(3)->get(),
            'stats' => Stat::orderBy('sort')->get(),
            'whyItems' => WhyItem::orderBy('sort')->get(),
            'processSteps' => ProcessStep::orderBy('sort')->get(),
            'insights' => Insight::active()->limit(3)->get(),
        ]);
    }
}

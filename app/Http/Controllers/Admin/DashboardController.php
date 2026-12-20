<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ProjectRequest;
use App\Models\Service;
use App\Models\Solution;
use App\Models\Project;
use App\Models\Insight;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'services' => Service::count(),
                'solutions' => Solution::count(),
                'projects' => Project::count(),
                'insights' => Insight::count(),
                'requests' => ProjectRequest::count(),
                'messages' => ContactMessage::count(),
            ],
            'recentRequests' => ProjectRequest::latest()->limit(5)->get(),
            'recentMessages' => ContactMessage::latest()->limit(5)->get(),
        ]);
    }
}

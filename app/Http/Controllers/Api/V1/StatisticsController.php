<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobOffer;
use App\Models\User;

class StatisticsController extends Controller
{
    public function index()
    {
        $this->authorize('statistics.view');

        return response()->json([
            'data' => [
                'users' => User::count(),
                'companies' => Company::count(),
                'job_offers' => [
                    'total' => JobOffer::count(),
                    'published' => JobOffer::where('status', 'published')->count(),
                    'draft' => JobOffer::where('status', 'draft')->count(),
                    'closed' => JobOffer::where('status', 'closed')->count(),
                ],
                'applications' => [
                    'total' => Application::count(),
                    'pending' => Application::where('status', 'pending')->count(),
                    'reviewing' => Application::where('status', 'reviewing')->count(),
                    'accepted' => Application::where('status', 'accepted')->count(),
                    'rejected' => Application::where('status', 'rejected')->count(),
                ],
                'categories' => Category::count(),
            ],
        ]);
    }
}

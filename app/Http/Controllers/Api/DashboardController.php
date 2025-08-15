<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activitylog;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Traits\ApiResponse;

class DashboardController extends Controller
{
    use ApiResponse;

    public function stats()
    {
        $data = [
            'users' => [
                'total' => User::count(),
            ],
            'projects' => [
                'total' => Project::count(),
                'upcoming' => Project::where('status', 'upcoming')->count(),
                'progress' => Project::where('status', 'progress')->count(),
                'closed' => Project::where('status', 'closed')->count(),
            ],
            'tasks' => [
                'total' => Task::count(),
                'completed' => Task::where('status', 'completed')->count(),
                'progress' => Task::where('status', 'progress')->count(),
                'closed' => Task::where('status', 'closed')->count(),
            ]
        ];

        return $this->successResponse($data, 'Dashboard statistics fetched successfully');
    }

    public function recentActivity()
    {
        $activities = Activitylog::latest()->take(15)->get();

        if ($activities->isEmpty()) {
            return $this->successResponse(
                [],
                'No recent activities found'
            );
        }
        return $this->successResponse($activities, 'Recent activities fetched successfully');
    }
}

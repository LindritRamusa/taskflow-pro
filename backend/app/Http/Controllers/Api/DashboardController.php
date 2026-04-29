<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'done')->count();
        $activeProjects = Project::where('progress', '<', 100)->count();
        $teamProductivity = $totalTasks > 0 ? (int) round(($completedTasks / $totalTasks) * 100) : 0;

        return response()->json([
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'active_projects' => $activeProjects,
            'team_productivity_percent' => $teamProductivity,
        ]);
    }
}

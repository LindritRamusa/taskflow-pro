<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function tasksSummary(): JsonResponse
    {
        return response()->json(
            Task::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status')
        );
    }

    public function productivity(): JsonResponse
    {
        return response()->json(
            Task::selectRaw('DATE(created_at) as day, count(*) as total, SUM(status = "done") as completed')
                ->groupBy('day')
                ->orderBy('day')
                ->get()
        );
    }
}

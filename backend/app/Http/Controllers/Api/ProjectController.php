<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Project::with(['users:id,name'])
            ->withCount('tasks')
            ->withCount([
                'tasks as completed_tasks_count' => fn ($query) => $query->where('status', 'done'),
            ])
            ->latest()
            ->paginate(20);

        $projects->getCollection()->transform(fn (Project $project) => $this->appendProgressPercent($project));

        return response()->json($projects);
    }

    public function store(Request $request): JsonResponse
    {
        $project = Project::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'progress' => ['sometimes', 'integer', 'between:0,100'],
        ]));

        return response()->json($project, 201);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json($project);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $project->update($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'progress' => ['sometimes', 'integer', 'between:0,100'],
        ]));

        return response()->json($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();
        return response()->json(['message' => 'Project deleted']);
    }

    public function assignMember(Request $request, Project $project): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $project->users()->syncWithoutDetaching([$validated['user_id']]);

        return response()->json([
            'message' => 'User assigned to project successfully',
            'project' => $project->load('users'),
        ]);
    }

    private function appendProgressPercent(Project $project): Project
    {
        $totalTasks = (int) ($project->tasks_count ?? 0);
        $completedTasks = (int) ($project->completed_tasks_count ?? 0);
        $progressPercent = $totalTasks > 0 ? (int) round(($completedTasks / $totalTasks) * 100) : 0;

        $project->setAttribute('progress_percent', $progressPercent);
        return $project;
    }
}

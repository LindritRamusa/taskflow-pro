<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Team::with('users')->latest()->paginate(20));
    }

    public function store(Request $request): JsonResponse
    {
        $team = Team::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]));

        return response()->json($team, 201);
    }

    public function assignMember(Request $request, Team $team): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $user = User::findOrFail($validated['user_id']);
        $user->team_id = $team->id;
        $user->save();

        return response()->json([
            'message' => 'User assigned to team successfully',
            'user' => $user->load('team'),
        ]);
    }
}


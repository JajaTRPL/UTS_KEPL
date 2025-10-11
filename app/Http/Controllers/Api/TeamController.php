<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Team;

class TeamController extends Controller {
    public function index() {
        return response()->json(Team::all());
    }

    public function store(Request $request) {
        $validated = $request->validate(['name' => 'required']);
        $team = Team::create($validated + ['description' => $request->description]);
        return response()->json($team, 201);
    }

    public function show(Team $team) {
        return response()->json($team);
    }

    public function update(Request $request, Team $team) {
        $team->update($request->only(['name','description']));
        return response()->json($team);
    }

    public function destroy(Team $team) {
        $team->delete();
        return response()->json(null, 204);
    }
}

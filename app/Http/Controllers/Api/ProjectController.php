<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller {
    public function index() {
        return response()->json(Project::all());
    }

    public function store(Request $request) {
        $validated = $request->validate(['name' => 'required']);
        $project = Project::create($validated + ['description' => $request->description]);
        return response()->json($project, 201);
    }

    public function show(Project $project) {
        return response()->json($project);
    }

    public function update(Request $request, Project $project) {
        $project->update($request->only(['name','description','status']));
        return response()->json($project);
    }

    public function destroy(Project $project) {
        $project->delete();
        return response()->json(null, 204);
    }
}

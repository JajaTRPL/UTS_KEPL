<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller {
    public function index() {
        return response()->json(Task::with('project')->get());
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required',
            'project_id' => 'required|exists:projects,id'
        ]);
        $task = Task::create($validated + [
            'description' => $request->description,
            'status' => $request->status ?? 'todo'
        ]);
        return response()->json($task, 201);
    }

    public function show(Task $task) {
        return response()->json($task->load('project'));
    }

    public function update(Request $request, Task $task) {
        $task->update($request->only(['title','description','status','priority']));
        return response()->json($task);
    }

    public function destroy(Task $task) {
        $task->delete();
        return response()->json(null, 204);
    }
}

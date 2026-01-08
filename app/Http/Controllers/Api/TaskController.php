<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        return Task::where('user_id', $user->id)->get();
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1,true,false'
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => filter_var($validated['status'], FILTER_VALIDATE_BOOLEAN),
            'user_id' => $user->id
        ]);

        return response()->json([
            'status' => true,
            'data' => $task
        ]);
    }

    public function show($id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json([
            'status' => false,
             'message' => 'Task not found'
            ]);
        return response()->json([
            'status' => true,
             'data' => $task]);
    }

    public function update(Request $request, $id)
    {
        $task = Task::find($id);
        if (!$task) return response()->json(['status' => false, 'message' => 'Task not found']);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1,true,false'
        ]);

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => filter_var($validated['status'], FILTER_VALIDATE_BOOLEAN)
        ]);

        return response()->json([
            'status' => true, 
            'data' => $task]);
    }

    public function destroy($id)
    {
        $task = Task::find($id);
        if (!$task)
             return response()->json([
            'status' => false,
             'message' => 'Task not found'
            ]);

        $task->delete();
        return response()->json([
            'status' => true,
             'message' => 'Deleted successfully'
            ]);
    }
}


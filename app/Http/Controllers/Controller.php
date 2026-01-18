<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task; 
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // دالة عرض كل المهام
    public function index()
    {
        $tasks = Task::all(); 
        return response()->json($tasks);
    }

    // دالة عرض مهمة واحدة محددة
    public function show(Task $task)
    {
        return response()->json($task);
    }
}
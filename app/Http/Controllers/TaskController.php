<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show all tasks
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', ['tasks' => $tasks]);
    }

    // Save a new task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Task::create([
            'title' => $request->title,
        ]);

        return redirect('/tasks');
    } 
      
public function update(Task $task)
{
    $task->update([
        'completed' => !$task->completed,
    ]);

    return redirect('/tasks');
}

// Delete a task
public function destroy(Task $task)
{
    $task->delete();

    return redirect('/tasks');
}
    
}

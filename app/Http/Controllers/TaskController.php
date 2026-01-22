<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class TaskController extends Controller
{
   
 public function index()
{
    $user = Auth::user();

    if ($user->role === 'admin') {
        $tasks = Task::with('assignee')->latest()->get();
    } else {
        $tasks = Task::with('assignee')->where('assigned_to', $user->id)->latest()->get();
    }

    return view('tasks.index', compact('tasks'));
}

  
    public function create()
    {
        $users = User::all();
        return view('tasks.create', compact('users'));
    }

    
    public function store(StoreTaskRequest $request)
    {
        try {
            $path = null;

            if ($request->hasFile('attachment')) {
                $path = $request->file('attachment')->store('tasks', 'public');
            }

            Task::create([
                'title' => $request->title,
                'description' => $request->description,
                'assigned_to' => $request->assigned_to,
                'attachment' => $path,
            ]);

            return redirect()->route('tasks.index')
                ->with('success', 'Task created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create task: ' . $e->getMessage());
        }
    }

    
   public function edit(Task $task)
        {
            if ($task->assigned_to !== Auth::id() && Auth::user()->role !== 'admin') {
                abort(403, 'Unauthorized');
            }

            $users = User::all();
            return view('tasks.edit', compact('task', 'users'));
        }

  
    public function update(StoreTaskRequest $request, Task $task)
    {
        if ($task->assigned_to !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        try {
            
            if ($request->hasFile('attachment')) {
              
                if ($task->attachment && Storage::disk('public')->exists($task->attachment)) {
                    Storage::disk('public')->delete($task->attachment);
                }

                $task->attachment = $request->file('attachment')->store('tasks', 'public');
            }

            $task->update([
                'title' => $request->title,
                'description' => $request->description,
                'attachment' => $task->attachment,
                'assigned_to' => $request->assigned_to,
            ]);

            return redirect()->route('tasks.index')
                ->with('success', 'Task updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update task: ' . $e->getMessage());
        }
    }

    
    public function destroy(Task $task)
    {
        if ($task->assigned_to !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        try {
            if ($task->attachment && Storage::disk('public')->exists($task->attachment)) {
                Storage::disk('public')->delete($task->attachment);
            }

            $task->delete();

            return redirect()->route('tasks.index')
                ->with('success', 'Task deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to delete task: ' . $e->getMessage());
        }
    }
}

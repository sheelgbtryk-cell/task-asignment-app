<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Task::with('assignee')->latest();

        if ($user->role !== 'admin') {
            $query->where('assigned_to', $user->id);
        }

        // Search by title / description
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status / priority
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        // Admin can filter by assignee
        if ($user->role === 'admin' && $request->filled('assigned_to')) {
            $query->where('assigned_to', $request->input('assigned_to'));
        }

        $tasks = $query->paginate(10)->withQueryString();

        $users = $user->role === 'admin'
            ? User::orderBy('name')->get()
            : collect();

        return view('tasks.index', compact('tasks', 'users'));
    }

    public function create()
    {
        Gate::authorize('create', Task::class);

        $users = User::orderBy('name')->get();

        return view('tasks.create', compact('users'));
    }

    public function store(StoreTaskRequest $request)
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('attachment')) {
                $data['attachment'] = $request->file('attachment')->store('tasks', 'public');
            }

            Task::create($data);

            return redirect()->route('tasks.index')
                ->with('success', 'Task created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create task: ' . $e->getMessage());
        }
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);

        $task->load('assignee');

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        $users = Auth::user()->role === 'admin'
            ? User::orderBy('name')->get()
            : collect();

        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        try {
            $data = $request->validated();

            // Regular users cannot reassign tasks to someone else.
            if (Auth::user()->role !== 'admin') {
                unset($data['assigned_to']);
            }

            if ($request->hasFile('attachment')) {
                if ($task->attachment && Storage::disk('public')->exists($task->attachment)) {
                    Storage::disk('public')->delete($task->attachment);
                }

                $data['attachment'] = $request->file('attachment')->store('tasks', 'public');
            } else {
                unset($data['attachment']);
            }

            $task->update($data);

            return redirect()->route('tasks.index')
                ->with('success', 'Task updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update task: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Task $task)
    {
        Gate::authorize('updateStatus', $task);

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update(['status' => $request->input('status')]);

        return redirect()->back()
            ->with('success', 'Task status updated successfully.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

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

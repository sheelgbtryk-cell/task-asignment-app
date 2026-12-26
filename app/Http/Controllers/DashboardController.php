<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $tasks = Task::with('assignee')->latest()->get();

            return view('dashboard.admin', [
                'tasks' => $tasks,
                'totalTasks' => $tasks->count(),
                'totalUsers' => User::count(),
                'pendingCount' => $tasks->where('status', 'pending')->count(),
                'inProgressCount' => $tasks->where('status', 'in_progress')->count(),
                'completedCount' => $tasks->where('status', 'completed')->count(),
                'overdueCount' => $tasks->filter(fn ($task) => $task->isOverdue())->count(),
            ]);
        }

        $tasks = Task::with('assignee')
            ->where('assigned_to', $user->id)
            ->latest()
            ->get();

        return view('dashboard.user', [
            'tasks' => $tasks,
            'totalTasks' => $tasks->count(),
            'pendingCount' => $tasks->where('status', 'pending')->count(),
            'inProgressCount' => $tasks->where('status', 'in_progress')->count(),
            'completedCount' => $tasks->where('status', 'completed')->count(),
            'overdueCount' => $tasks->filter(fn ($task) => $task->isOverdue())->count(),
        ]);
    }
}

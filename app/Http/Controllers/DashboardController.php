<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\User;


class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
           
            $tasks = Task::latest()->get();
            $totalTasks = $tasks->count();
            $totalUsers = User::count();

            return view('dashboard.admin', compact('tasks', 'totalTasks', 'totalUsers'));
        } else {
            
            $tasks = Task::where('assigned_to', $user->id)->latest()->get();
            $totalTasks = $tasks->count();

            return view('dashboard.user', compact('tasks', 'totalTasks'));
        }
    }
}


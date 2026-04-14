<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $total = Task::where('user_id', $user->id)->count();

        $completed = Task::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $pending = Task::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $progress = $total > 0 ? ($completed / $total) * 100 : 0;

       return view('home', compact('total','completed','pending','progress'));
    }
}

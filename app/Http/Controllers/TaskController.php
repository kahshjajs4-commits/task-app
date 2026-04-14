<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->tasks()->orderBy('due_date');

        // 🔍 البحث
        if ($request->filled('search')) {
            $query->where('title', 'LIKE', $request->search . '%');
        }

        // 📌 الفلترة بالحالة
        if ($request->filled('status')) {
            if (in_array($request->status, ['pending', 'completed'])) {
                $query->where('status', $request->status);
            }
        }

        $tasks = $query->paginate(10)->withQueryString();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after_or_equal:today',
            'status' => ['required', Rule::in(['pending', 'completed'])],
        ]);

        $validated['user_id'] = Auth::id();

        Task::create($validated);

        return redirect('/tasks')->with('success', 'تم إنشاء المهمة بنجاح');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'status' => ['required', Rule::in(['pending', 'completed'])],
        ]);

        $task->update($validated);

        return redirect('/tasks')->with('success', 'تم التحديث بنجاح');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect('/tasks')->with('success', 'تم الحذف بنجاح');
    }

    public function toggleStatus(Task $task)
    {
        $task->status = $task->status === 'pending' ? 'completed' : 'pending';
        $task->save();

        return redirect('/tasks')->with('success', 'تم تغيير الحالة');
    }
}
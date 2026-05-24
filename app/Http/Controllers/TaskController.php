<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        // Kunin lahat ng tasks kasama ang kanilang categories
        $tasks = Task::with('category')->get();
        
        // Paghiwalayin ang pending at completed
        $pendingTasks = Task::with('category')->where('status', 0)->get();
        $completedTasks = Task::with('category')->where('status', 1)->get();
        
        // Kunin lahat ng categories para sa filter dropdown
        $categories = Category::all();
        
        // I-return sa view
        return view('tasks.index', [
            'pendingTasks' => $pendingTasks,
            'completedTasks' => $completedTasks,
            'categories' => $categories
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'due_date' => $request->due_date,
            'status' => 0,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function toggle(Task $task)
    {
        $task->status = !$task->status;
        $task->save();
        
        $message = $task->status ? 'Task completed!' : 'Task marked as pending!';
        return redirect()->route('tasks.index')->with('success', $message);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted!');
    }
}
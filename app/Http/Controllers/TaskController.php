<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('home', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category'    => 'required|string',
            'price'       => 'required|integer|min:0',
            'emoji'       => 'nullable|string',
            'stock'       => 'required|integer|min:0',
        ]);

        Task::create($request->all());

        return redirect()->route('tasks.index')
            ->with('success', 'Product added successfully!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')
            ->with('success', 'Product deleted.');
    }
}
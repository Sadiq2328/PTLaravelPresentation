<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Task;
use App\Models\Label;
use App\Models\User;
use App\Services\TaskService;

class TaskController extends Controller {
    public function __construct() { $this->middleware(['auth','verified']); }

    public function index() {
        $tasks = Task::with('labels','members')->latest()->paginate(10);
        return view('tasks.index', compact('tasks'));
    }

    public function create() {
        return view('tasks.create', [
            'users' => User::all(),
            'labels' => Label::all()
        ]);
    }

    public function store(TaskRequest $request, TaskService $service) {
        $service->createTask($request->validated(), auth()->id());
        return redirect()->route('tasks.index')->with('success','Task created.');
    }

    public function show(Task $task) {
        $task->load('labels','members','comments.user');
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task) {
        return view('tasks.edit', [
            'task' => $task,
            'users' => User::all(),
            'labels' => Label::all()
        ]);
    }

    public function update(TaskRequest $request, Task $task, TaskService $service) {
        $service->updateTask($task, $request->validated());
        return redirect()->route('tasks.index')->with('success','Task updated.');
    }

    public function destroy(Task $task) {
        $task->delete();
        return back()->with('success','Task deleted.');
    }
}
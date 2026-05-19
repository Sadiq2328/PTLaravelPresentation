<?php

namespace App\Http\Controllers;

use App\Models\Task;

class TaskBoardController extends Controller {
    public function __construct() { $this->middleware(['auth','verified']); }

    public function index() {
        $todo = Task::where('status','To-Do')->get();
        $progress = Task::where('status','In Progress')->get();
        $done = Task::where('status','Done')->get();

        return view('tasks.board', compact('todo','progress','done'));
    }
}
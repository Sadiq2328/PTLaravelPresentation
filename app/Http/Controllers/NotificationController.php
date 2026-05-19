<?php

namespace App\Http\Controllers;

use App\Models\Notification;

class NotificationController extends Controller {
    public function __construct() { $this->middleware(['auth','verified']); }

    public function index() {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()->paginate(10);

        return view('notifications.index', compact('notifications'));
    }
}
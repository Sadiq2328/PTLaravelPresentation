<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;

class DashboardController extends Controller {
    public function __construct() {
        $this->middleware(['auth','verified']);
    }

    public function index(AnalyticsService $analytics) {
        $stats = $analytics->dashboardStats();
        return view('dashboard.index', compact('stats'));
    }
}
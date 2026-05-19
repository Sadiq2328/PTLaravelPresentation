<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;

class AnalyticsController extends Controller {
    public function __construct() { $this->middleware(['auth','verified']); }

    public function index(AnalyticsService $analytics) {
        $data = $analytics->analyticsData();
        return view('analytics.index', compact('data'));
    }
}
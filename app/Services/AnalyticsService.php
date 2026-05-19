<?php

namespace App\Services;

use App\Models\Task;

class AnalyticsService {
    public function dashboardStats(): array {
        $total = Task::count();
        $done = Task::where('status','Done')->count();
        $progress = Task::where('status','In Progress')->count();
        $todo = Task::where('status','To-Do')->count();
        $percentage = $total ? round(($done/$total)*100) : 0;

        return compact('total','done','progress','todo','percentage');
    }

    public function analyticsData(): array {
        return [
            'daily' => [5,8,6,10,3,7,9],
            'weekly' => [70,75,80,60],
            'pie' => [
                Task::where('status','To-Do')->count(),
                Task::where('status','In Progress')->count(),
                Task::where('status','Done')->count(),
            ]
        ];
    }
}
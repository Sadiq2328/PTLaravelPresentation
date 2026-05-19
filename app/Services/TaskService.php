<?php

namespace App\Services;

use App\Models\Task;

class TaskService {
    public function createTask(array $data, int $ownerId): Task {
        $task = Task::create([
            ...$data,
            'owner_id' => $ownerId
        ]);

        if (!empty($data['members'])) {
            $task->members()->sync($data['members']);
        }

        if (!empty($data['labels'])) {
            $task->labels()->sync($data['labels']);
        }

        return $task;
    }

    public function updateTask(Task $task, array $data): Task {
        $task->update($data);

        $task->members()->sync($data['members'] ?? []);
        $task->labels()->sync($data['labels'] ?? []);

        return $task;
    }
}
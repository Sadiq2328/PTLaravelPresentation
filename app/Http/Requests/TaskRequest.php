<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest {
    public function authorize(): bool { return true; }

    public function rules(): array {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:To-Do,In Progress,Done',
            'priority' => 'required|in:Low,Medium,High,Urgent',
            'deadline' => 'nullable|date',
            'members' => 'array',
            'labels' => 'array'
        ];
    }
}
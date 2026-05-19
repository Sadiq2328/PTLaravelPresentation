<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory {
    public function definition(): array {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement(['To-Do','In Progress','Done']),
            'priority' => $this->faker->randomElement(['Low','Medium','High','Urgent']),
            'deadline' => now()->addDays(rand(1,30)),
            'progress' => rand(0,100),
        ];
    }
}
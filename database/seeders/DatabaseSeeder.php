<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Task;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@task.io',
            'password' => bcrypt('password'),
            'email_verified_at' => now()
        ]);

        Task::factory(15)->create(['owner_id' => $user->id]);
    }
}
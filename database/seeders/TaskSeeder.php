<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    // run() is called when you run this seeder
    public function run(): void
    {
        // Make 20 fake tasks and save them
        Task::factory()->count(20)->create();
    }
}
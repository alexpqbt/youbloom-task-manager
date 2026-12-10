<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Positions are explicit because DatabaseSeeder disables model events.
        Task::factory()
            ->count(25)
            ->sequence(fn (Sequence $sequence): array => ['position' => $sequence->index + 1])
            ->create();
    }
}

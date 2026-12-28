<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::query()->firstOrCreate(
            ['title' => 'Portfolio Final'],
            [
                'summary' => 'A responsive portfolio experience built with Laravel, Inertia, and Vue.',
                'technologies' => ['Laravel', 'Vue', 'Tailwind CSS', 'PostgreSQL'],
                'project_url' => null,
                'source_url' => null,
            ],
        );

        Project::query()->firstOrCreate(
            ['title' => 'Task Manager'],
            [
                'summary' => 'A full-stack task management app for organizing work and tracking progress.',
                'technologies' => ['Laravel', 'Vue', 'PostgreSQL'],
                'project_url' => null,
                'source_url' => null,
            ],
        );

        Project::query()->firstOrCreate(
            ['title' => 'Weather Dashboard'],
            [
                'summary' => 'A clean dashboard for viewing forecasts and current weather conditions.',
                'technologies' => ['Vue', 'TypeScript', 'REST APIs'],
                'project_url' => null,
                'source_url' => null,
            ],
        );
    }
}

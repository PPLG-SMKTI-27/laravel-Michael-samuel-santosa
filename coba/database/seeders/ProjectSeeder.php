<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Personal Portfolio',
                'description' => 'A responsive personal portfolio site built with Blade and minimal JS.',
                'url' => 'https://example.com/portfolio',
            ],
            [
                'name' => 'Task Manager',
                'description' => 'Simple task manager app demonstrating CRUD operations.',
                'url' => 'https://example.com/tasks',
            ],
            [
                'name' => 'Landing Page',
                'description' => 'Marketing landing page with form integration and animations.',
                'url' => 'https://example.com/landing',
            ],
        ];

        foreach ($projects as $p) {
            DB::table('projects')->insert(array_merge($p, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}

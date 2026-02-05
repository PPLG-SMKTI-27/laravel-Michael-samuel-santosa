<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            ['icon' => '📱', 'name' => 'JavaScript', 'level' => 'Advanced'],
            ['icon' => '🎨', 'name' => 'CSS', 'level' => 'Advanced'],
            ['icon' => '⚛️', 'name' => 'React', 'level' => 'Intermediate'],
            ['icon' => '🟦', 'name' => 'Vue', 'level' => 'Intermediate'],
            ['icon' => '🟩', 'name' => 'Node.js', 'level' => 'Intermediate'],
        ];

        foreach ($skills as $s) {
            DB::table('skills')->insert(array_merge($s, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}

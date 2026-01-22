<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
   public function index()
    {
        $skills = [
            ['icon' => '📱', 'name' => 'JavaScript', 'level' => 'Advanced'],
            ['icon' => '🎨', 'name' => 'CSS', 'level' => 'Advanced'],
            ['icon' => '⚛️', 'name' => 'React', 'level' => 'Intermediate'],
            // dst...
        ];

        $data =[ 'nama' => 'Michael Samuel Santosa',
            'role' => 'PPLG Student • Frontend Developer',
            'lead' => 'I build clean, accessible web experiences using modern tools like React, Vue.js, and Node.js.',
            'availability' => 'Freelance / Internships',
            'location' => 'Indonesia',
            'about' => 'I  enjoy creating interactive UIs, optimizing performance, and learning new web technologies.',
            'skills' => $skills];

        return view('portfolio.index',$data);
    }
}

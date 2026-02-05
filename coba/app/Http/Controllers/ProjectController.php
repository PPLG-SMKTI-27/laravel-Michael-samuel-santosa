<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
   public function index(\Illuminate\Http\Request $request)
    {
        // require authentication for portfolio
        if (!$request->session()->get('authenticated')) {
            return redirect()->route('login');
        }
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

        // ambil semua projek dari database dan kirim ke view
        $projects = Project::all();
        $data['projects'] = $projects;

        return view('portfolio.index', $data);
    }

    public function login()
    {
        return view('auth.login');
    }

    public function auth(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Simulasi autentikasi
        if ($email === 'admin@gmail.com' && $password === 'password') {
            // mark session as authenticated
            $request->session()->put('authenticated', true);
            return redirect()->route('portfolio');
        }

        return back()->withErrors(['error' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('authenticated');
        return redirect()->route('login');
    }

    public function projects()
    {
        $projects = Project::all();
        return view('project', ['projects' => $projects]);
    }
}

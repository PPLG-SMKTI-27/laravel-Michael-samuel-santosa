
 
 
@extends('layout.main')

@section('title', 'Portfolio — Michael Samuel Santosa')
@section('description', 'Personal portfolio showcasing projects and contact information.')

@section('content')
<style>
    .whatsapp-fab {
        position: fixed;
        right: 20px;
        bottom: 20px;
        width: 56px;
        height: 56px;
        background: #25D366;
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 24px;
        box-shadow: 0 6px 18px rgba(37, 211, 102, 0.25);
        z-index: 2000;
    }

    .whatsapp-fab:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(37, 211, 102, 0.35);
    }
</style>
 
<header>
    <div class="brand">
        <div class="logo">MS</div>
        <div>
            <div class="brand-name">{{ $nama }}</div>
            <div class="brand-role">{{ $role }}</div>
        </div>
    </div>
    <nav>
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('project') }}">Project</a>
        @if(session('authenticated'))
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button class="cta secondary" type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="cta secondary">Login</a>
        @endif
    </nav>
</header>
<section class="hero">
    <div class="hero-left">
        <h1>Hello, I'm {{ $nama }}.</h1>
        <p class="lead">{{ $lead }}</p>
    </div>
    <div class="profile-container">
        <div class="profile-pic">
            <img src="ilustrasi-one-piece-65bmS.jpg" alt="Michael Samuel Santosa" class="profile-image">
        </div>
        <aside class="hero-right">
            <div class="stat">
                <strong>Available for</strong>
                <span>{{ $availability }}</span>
            </div>
            <div class="stat">
                <strong>Location</strong>
                <span>{{ $location }}</span>
            </div>
        </aside>
    </div>
</section>

<section id="about">
    <h2>About Me</h2>
    <div class="about-content">
        <div class="about-text">
            <p>{{ $about }}</p>
        </div>
    </div>
</section>

<section id="projects">
    <h2>Projects</h2>
    <div class="projects-container">
        @if(!isset($projects) || $projects->isEmpty())
            <p style="text-align:center;color:#ffdddd;padding:1rem;background:rgba(255,0,0,0.06);border-radius:8px;">Tidak ada data project.</p>
        @else
            <div class="skills-container">
                @foreach($projects as $p)
                    <div class="skill-card">
                        <div class="skill-icon">📁</div>
                        <div class="skill-name">{{ $p->name }}</div>
                        <div class="skill-level">{{ Str::limit($p->description, 120) }}</div>
                        @if($p->url)
                            <div style="margin-top:8px"><a class="cta" href="{{ $p->url }}" target="_blank" rel="noopener">Lihat</a></div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
<section id="skills">
    <h2>My Skills</h2>
    <div class="skills-container">
        @foreach($skills as $skill)
            <div class="skill-card">
                <div class="skill-icon">{{ $skill['icon'] }}</div>
                <div class="skill-name">{{ $skill['name'] }}</div>
                <div class="skill-level">{{ $skill['level'] }}</div>
            </div>
        @endforeach
    </div>
</section>

    <a class="whatsapp-fab" href="https://wa.me/082250502868" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">💬</a>
@endsection

@section('script')
<script>
    document.getElementById('year').textContent = new Date().getFullYear();
</script>
@endsection


 
 
@extends('layout.main')

@section('title', 'Portfolio — Michael Samuel Santosa')
@section('description', 'Personal portfolio showcasing projects and contact information.')

@section('content')
<header>
    <div class="brand">
        <div class="logo">MS</div>
        <div>
            <div class="brand-name">{{ $nama }}</div>
            <div class="brand-role">{{ $role }}</div>
        </div>
    </div>
    <nav>
        <a href="{{ url('project') }}">Projects</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-left">
        <h1>Hello, I'm {{ $nama }}.</h1>
        <p class="lead">{{ $lead }}</p>
        <div class="cta-group">
            <a class="cta" href="{{ url('project') }}">View Projects →</a>
        </div>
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
@endsection

@section('script')
<script>
    document.getElementById('year').textContent = new Date().getFullYear();
</script>
@endsection

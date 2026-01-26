<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <meta name="description" content="@yield('description')">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>
<body>
    @unless(request()->routeIs('login'))
    <header>
        <div class="container">
            <div class="brand">
                <div class="logo">MS</div>
                <div>
                    <div class="brand-name">Michael Samuel</div>
                    <div class="brand-role">Frontend Developer</div>
                </div>
            </div>
            <nav>
                <a href="{{ route('portfolio') }}">Home</a>
                <a href="{{ route('project') }}">Project</a>
                @if(session('authenticated'))
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button class="cta secondary" type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="cta secondary">Login</a>
                @endif
            </nav>
        </div>
    </header>
    @endunless

    <div class="container">
        @yield('content')
        <footer>
            <div class="footer-content">
                <div>© <span id="year"></span> Michael Samuel Santosa</div>
                <div>Built with care • Minimal, responsive design</div>
            </div>
        </footer>
    </div>

    @yield('script')
</body>
</html>
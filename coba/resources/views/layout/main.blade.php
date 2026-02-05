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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio — Michael Samuel Santosa</title>
    <meta name="description" content="Personal portfolio showcasing projects and contact information.">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg: #0f1724;
            --card: #0b1320;
            --muted: #94a3b8;
            --accent: linear-gradient(90deg,#7c3aed,#06b6d4);
            --glass: rgba(255,255,255,0.03);
        }
        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;
            background:radial-gradient(1200px 600px at 10% 10%, rgba(12,18,39,0.6), transparent),
                       radial-gradient(1200px 600px at 90% 90%, rgba(6,182,212,0.06), transparent),
                       var(--bg);
            color:#e6eef8;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            padding:32px;
        }
        .container{max-width:1100px;margin:0 auto}
        header{display:flex;align-items:center;justify-content:space-between;gap:16px}
        .brand{display:flex;align-items:center;gap:12px}
        .logo{width:44px;height:44px;border-radius:10px;background:var(--accent);box-shadow:0 8px 24px rgba(12,18,39,0.6);display:flex;align-items:center;justify-content:center;font-weight:700}
        nav a{color:var(--muted);text-decoration:none;margin-left:18px;font-weight:600}
        .hero{display:flex;gap:32px;align-items:center;margin-top:36px}
        .hero-left{flex:1}
        .profile-container{display:flex;gap:32px;align-items:center;flex:1}
        .profile-pic{width:240px;height:240px;min-width:240px;background:var(--glass);border-radius:20px;border:2px solid rgba(124,58,237,0.3);display:flex;align-items:center;justify-content:center;box-shadow:0 20px 50px rgba(12,18,39,0.8),0 0 40px rgba(124,58,237,0.2);transition:all 0.3s ease;overflow:hidden}
        .profile-image{width:100%;height:100%;object-fit:cover;border-radius:18px}
        .profile-pic:hover{transform:translateY(-8px);box-shadow:0 30px 60px rgba(12,18,39,0.9),0 0 60px rgba(6,182,212,0.3);border-color:rgba(6,182,212,0.5)}
        h1{font-size:clamp(28px,4vw,44px);margin:0 0 8px}
        p.lead{color:var(--muted);margin:0 0 18px;line-height:1.5}
        .cta{display:inline-flex;gap:12px;align-items:center;background:var(--card);padding:10px 14px;border-radius:10px;color:#fff;text-decoration:none;border:1px solid rgba(255,255,255,0.04)}
        .cta.secondary{background:transparent;color:var(--muted);border:1px solid rgba(255,255,255,0.03)}
        .hero-right{width:320px;background:var(--glass);Padding:18px;border-radius:12px;border:1px solid rgba(255,255,255,0.03)}
        .stat{display:flex;justify-content:space-between;margin-bottom:8px}
        .projects{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px;margin-top:28px}
        .card{background:linear-gradient(180deg,rgba(255,255,255,0.02),transparent);padding:16px;border-radius:12px;border:1px solid rgba(255,255,255,0.03)}
        .card h3{margin:0 0 8px;font-size:18px}
        .card p{margin:0;color:var(--muted);font-size:14px}
        footer{margin-top:40px;color:var(--muted);font-size:14px}
        a.button{background:var(--accent);-webkit-background-clip:text;background-clip:text;color:transparent;padding:0}
        @media (max-width:720px){.hero{flex-direction:column}.hero-right{width:100%}.profile-container{flex-direction:column}.profile-pic{width:200px;height:200px;min-width:200px}}
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="brand">
                <div class="logo">MS</div>
                <div>
                    <div style="font-weight:700">Michael Samuel Santosa</div>
                    <div style="font-size:12px;color:var(--muted)">PPLG Student • Frontend Developer</div>
                </div>
            </div>
            <nav>
                <a href="project">Projects</a>
            </nav>
        </header>

        <section class="hero">
            <div class="hero-left">
                <h1>Hello I'm Michael Samuel Santosa.</h1>
                <p class="lead">I'm a PPLG student specializing in JavaScript and web development. I build clean, accessible web experiences using modern tools like React, Vue.js, and Node.js.</p>
                <div style="display:flex;gap:12px;margin-top:14px;flex-wrap:wrap">
                    <a class="cta" href="project">View Projects</a>
                </div>
            </div>
            <div class="profile-container">
                <div class="profile-pic">
                    <img src="ilustrasi-one-piece-65bmS.jpg" alt="Michael Samuel Santosa" class="profile-image">
                </div>
                <aside class="hero-right">
                    <div class="stat"><strong>Available for</strong><span style="color:var(--muted)">Freelance / Internships</span></div>
                    <div class="stat"><strong>Location</strong><span style="color:var(--muted)">Indonesia</span></div>
                    <div class="stat"><strong>Skill</strong><span style="color:var(--muted)">JavaScript & Web Dev</span></div>
                </aside>
            </div>
        </section>

        <section id="about" style="margin-top:28px">
            <div style="display:flex;gap:18px;align-items:flex-start">
                <div style="flex:1">
                    <h2 style="margin-top:0">About Me</h2>
                    <p style="color:var(--muted);margin-top:6px">I'm a student in PPLG (Pengembangan Perangkat Lunak dan Gim) focusing on JavaScript frameworks like React and Vue.js. I enjoy creating interactive UIs, optimizing performance, and learning new web technologies.</p>
                </div>
                <div style="width:220px">
                    <div class="card">
                        <h3>Contact</h3>
                        <p style="margin-top:8px">Email: <a href="mailto:you@example.com" style="color:inherit;opacity:0.9">24_michaelsamuel@student.smkti.net</a></p>                    </div>
                </div>
            </div>
        </section>

        <footer>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                <div>© <span id="year"></span> Michael Samuel Santosa</div>
                <div style="color:var(--muted)">Built with care • Minimal, responsive design</div>
            </div>
        </footer>
    </div>

    <script>
        // small enhancement: current year
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>

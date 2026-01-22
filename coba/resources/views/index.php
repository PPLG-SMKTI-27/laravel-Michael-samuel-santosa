<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio — Michael Samuel Santosa</title>
    <meta name="description" content="Personal portfolio showcasing projects and contact information.">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
    <div class="container">
        <header>
            <div class="brand">
                <div class="logo">MS</div>
                <div>
                    <div class="brand-name">Michael Samuel Santosa</div>
                    <div class="brand-role">PPLG Student • Frontend Developer</div>
                </div>
            </div>
            <nav>
                <a href="project">Projects</a>
            </nav>
        </header>

        <section class="hero">
            <div class="hero-left">
                <h1>Hello, I'm Michael Samuel Santosa.</h1>
                <p class="lead">I'm a PPLG student specializing in JavaScript and web development. I build clean, accessible web experiences using modern tools like React, Vue.js, and Node.js.</p>
                <div class="cta-group">
                    <a class="cta" href="project">View Projects →</a>
                </div>
            </div>
            <div class="profile-container">
                <div class="profile-pic">
                    <img src="ilustrasi-one-piece-65bmS.jpg" alt="Michael Samuel Santosa" class="profile-image">
                </div>
                <aside class="hero-right">
                    <div class="stat">
                        <strong>Available for</strong>
                        <span>Freelance / Internships</span>
                    </div>
                    <div class="stat">
                        <strong>Location</strong>
                        <span>Indonesia</span>
                    </div>
                </aside>
            </div>
        </section>

        <section id="about">
            <h2>About Me</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>I'm a student in PPLG (Pengembangan Perangkat Lunak dan Gim) focusing on JavaScript frameworks like React and Vue.js. I enjoy creating interactive UIs, optimizing performance, and learning new web technologies.</p>
                </div>
            </div>
        </section>

        <section id="skills">
            <h2>My Skills</h2>
            <div class="skills-container">
                <div class="skill-card">
                    <div class="skill-icon">📱</div>
                    <div class="skill-name">JavaScript</div>
                    <div class="skill-level">Advanced</div>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">🎨</div>
                    <div class="skill-name">CSS</div>
                    <div class="skill-level">Advanced</div>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">⚛️</div>
                    <div class="skill-name">React</div>
                    <div class="skill-level">Intermediate</div>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">💚</div>
                    <div class="skill-name">Vue.js</div>
                    <div class="skill-level">Intermediate</div>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">🐘</div>
                    <div class="skill-name">PHP</div>
                    <div class="skill-level">Intermediate</div>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">🍃</div>
                    <div class="skill-name">Node.js</div>
                    <div class="skill-level">Intermediate</div>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">🗄️</div>
                    <div class="skill-name">SQL</div>
                    <div class="skill-level">Intermediate</div>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">🔧</div>
                    <div class="skill-name">Git</div>
                    <div class="skill-level">Advanced</div>
                </div>
                <div class="skill-card">
                    <div class="skill-icon">🎯</div>
                    <div class="skill-name">Problem Solving</div>
                    <div class="skill-level">Expert</div>
                </div>
            </div>
        </section>

        <footer>
            <div class="footer-content">
                <div>© <span id="year"></span> Michael Samuel Santosa</div>
                <div>Built with care • Minimal, responsive design</div>
            </div>
        </footer>
    </div>

    <script>
        // small enhancement: current year
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>

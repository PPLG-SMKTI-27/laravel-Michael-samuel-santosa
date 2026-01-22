<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minecraft - Game Overview</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #0a0e27;
            --secondary: #1a2842;
            --accent: #00ff88;
            --accent-dark: #00dd77;
            --text: #ffffff;
            --text-muted: #a8b5d1;
            --danger: #ff4444;
            --warning: #ffaa00;
            --purple: #b366ff;
            --cyan: #00ffff;
        }

        html, body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1a3e 50%, #0f1835 100%);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== Navigation ===== */
        header {
            background: linear-gradient(90deg, rgba(26, 40, 66, 0.95), rgba(26, 40, 66, 0.85));
            backdrop-filter: blur(10px);
            padding: 1.5rem 0;
            border-bottom: 3px solid var(--accent);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 8px 32px rgba(0, 255, 136, 0.15);
        }

        header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 3px;
            text-shadow: 0 0 20px rgba(0, 255, 136, 0.6);
            animation: glow 2s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { text-shadow: 0 0 20px rgba(0, 255, 136, 0.6); }
            50% { text-shadow: 0 0 30px rgba(0, 255, 136, 0.9); }
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
        }

        nav a {
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 600;
            position: relative;
            padding-bottom: 3px;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s;
        }

        nav a:hover {
            color: var(--accent);
        }

        nav a:hover::after {
            width: 100%;
        }

        /* ===== Hero Section ===== */
        .hero {
            background: linear-gradient(135deg, var(--secondary) 0%, #2d1b4e 50%, #1a3a52 100%);
            padding: 6rem 2rem;
            text-align: center;
            border-bottom: 4px solid var(--accent);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(0, 255, 136, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(0, 255, 255, 0.1) 0%, transparent 50%);
            animation: floatBg 15s ease-in-out infinite;
        }

        @keyframes floatBg {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-20px, -20px); }
        }

        .hero::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(45deg, transparent 30%, rgba(0, 255, 136, 0.05) 50%, transparent 70%);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 6vw, 4rem);
            margin-bottom: 1rem;
            color: var(--accent);
            text-shadow: 0 0 40px rgba(0, 255, 136, 0.8);
            letter-spacing: 2px;
            animation: titleBounce 2s ease-in-out infinite;
        }

        @keyframes titleBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero p {
            font-size: 1.3rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 2.5rem;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #000;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            transition: all 0.3s;
            margin: 0.5rem;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(0, 255, 136, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.3s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 255, 136, 0.5);
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--accent);
            border: 2px solid var(--accent);
            box-shadow: 0 4px 15px rgba(0, 255, 136, 0.2);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #000;
            box-shadow: 0 8px 25px rgba(0, 255, 136, 0.5);
        }

        /* ===== Section Style ===== */
        section {
            padding: 4rem 2rem;
        }

        h2 {
            font-size: 2.2rem;
            margin-bottom: 2rem;
            text-align: center;
            background: linear-gradient(90deg, var(--accent), var(--cyan));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
            padding-bottom: 1rem;
        }

        h2::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--cyan));
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.5);
        }

        h3 {
            color: var(--accent);
            margin-top: 1.5rem;
            font-size: 1.3rem;
        }

        /* ===== Features Grid ===== */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(26, 40, 66, 0.6), rgba(45, 27, 78, 0.4));
            backdrop-filter: blur(10px);
            border: 2px solid var(--accent);
            padding: 2rem;
            border-radius: 12px;
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 255, 136, 0.1);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 136, 0.1), transparent);
            transition: left 0.5s;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 255, 136, 0.4);
            border-color: var(--cyan);
        }

        .feature-card .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: iconFloat 3s ease-in-out infinite;
        }

        @keyframes iconFloat {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-8px) scale(1.1); }
        }

        .feature-card h3 {
            margin-top: 0;
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* ===== Biomes Section ===== */
        .biomes-section {
            background: linear-gradient(180deg, rgba(26, 40, 66, 0.7), rgba(10, 14, 39, 0.9));
        }

        .biomes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .biome-card {
            background: linear-gradient(135deg, rgba(26, 60, 46, 0.5), rgba(15, 40, 24, 0.8));
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            border: 2px solid rgba(0, 255, 136, 0.4);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 255, 136, 0.15);
        }

        .biome-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.2), rgba(0, 255, 255, 0.1));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .biome-card:hover {
            border-color: var(--accent);
            box-shadow: 0 20px 40px rgba(0, 255, 136, 0.35);
            transform: translateY(-10px) scale(1.03);
        }

        .biome-card:hover::before {
            opacity: 1;
        }

        .biome-emoji {
            font-size: 2.5rem;
            margin-bottom: 0.8rem;
            animation: emojiPulse 2s ease-in-out infinite;
        }

        @keyframes emojiPulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.15) rotate(5deg); }
        }

        .biome-card h4 {
            color: var(--accent);
            margin-bottom: 0.5rem;
        }

        .biome-card p {
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        /* ===== Mobs Section ===== */
        .mobs-section {
            background: linear-gradient(135deg, rgba(10, 14, 39, 0.95), rgba(26, 40, 66, 0.7));
        }

        .mobs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }

        .mob-card {
            background: linear-gradient(135deg, rgba(26, 40, 66, 0.6), rgba(20, 20, 50, 0.6));
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            border: 2px solid var(--accent);
            transition: all 0.3s;
            position: relative;
        }

        .mob-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(0, 255, 136, 0.1), transparent);
            border-radius: 10px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .mob-card:hover {
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.15), rgba(0, 255, 255, 0.1));
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 255, 136, 0.4);
        }

        .mob-card:hover::after {
            opacity: 1;
        }

        .mob-emoji {
            font-size: 3rem;
            margin-bottom: 0.8rem;
        }

        .mob-card h4 {
            color: var(--accent);
            margin-bottom: 0.3rem;
            font-size: 1rem;
        }

        .mob-type {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* ===== Crafting Section ===== */
        .crafting-section {
            background: linear-gradient(180deg, rgba(26, 40, 66, 0.7), rgba(45, 27, 78, 0.5));
        }

        .crafting-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .recipe-card {
            background: linear-gradient(135deg, rgba(26, 40, 66, 0.6), rgba(45, 27, 78, 0.5));
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid var(--accent);
            border: 2px solid rgba(0, 255, 136, 0.3);
            border-left: 4px solid var(--accent);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .recipe-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(0, 255, 136, 0.1), transparent);
            transition: left 0.5s;
        }

        .recipe-card:hover::before {
            left: 100%;
        }

        .recipe-card:hover {
            border-color: var(--cyan);
            box-shadow: 0 8px 20px rgba(0, 255, 136, 0.3);
            transform: translateY(-4px);
        }

        .recipe-card h4 {
            color: var(--accent);
            margin-bottom: 1rem;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.5);
        }

        .recipe-items {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin: 1.5rem 0;
            flex-wrap: wrap;
            gap: 10px;
        }

        .recipe-item {
            text-align: center;
            position: relative;
        }

        .crafting-grid-layout {
            display: flex;
            gap: 20px;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            margin: 1.5rem 0;
        }

        .grid-2x2, .grid-3x3 {
            display: grid;
            gap: 4px;
            background: rgba(0, 0, 0, 0.3);
            padding: 8px;
            border-radius: 6px;
            border: 2px solid rgba(0, 255, 136, 0.3);
        }

        .grid-2x2 {
            grid-template-columns: repeat(2, 50px);
            grid-template-rows: repeat(2, 50px);
        }

        .grid-3x3 {
            grid-template-columns: repeat(3, 50px);
            grid-template-rows: repeat(3, 50px);
        }

        .grid-cell {
            background: linear-gradient(135deg, rgba(26, 40, 66, 0.8), rgba(45, 27, 78, 0.6));
            border: 1px solid rgba(0, 255, 136, 0.4);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            cursor: default;
            transition: all 0.2s;
        }

        .grid-cell:hover {
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.2), rgba(0, 255, 255, 0.15));
            border-color: var(--accent);
        }

        .grid-empty {
            background: rgba(0, 0, 0, 0.2);
            border-color: rgba(100, 100, 100, 0.2);
        }

        .grid-empty:hover {
            background: rgba(0, 0, 0, 0.2);
            border-color: rgba(100, 100, 100, 0.2);
        }

        .result-arrow {
            font-size: 1.8rem;
            color: var(--accent);
            font-weight: bold;
            animation: arrowSlide 1s ease-in-out infinite;
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.6);
        }

        @keyframes arrowSlide {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(6px); }
        }

        .result-item {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .result-box {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.2), rgba(0, 255, 255, 0.1));
            border: 2px solid var(--accent);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 4px 12px rgba(0, 255, 136, 0.3);
        }

        .result-name {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 600;
            max-width: 70px;
        }

        .item-box {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(26, 40, 66, 0.8), rgba(45, 27, 78, 0.6));
            border: 2px solid var(--accent);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 255, 136, 0.2);
            transition: all 0.3s;
        }

        .recipe-item:hover .item-box {
            transform: scale(1.15) rotate(5deg);
            box-shadow: 0 6px 16px rgba(0, 255, 136, 0.4);
        }

        .recipe-item p {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-top: 8px;
            font-weight: 600;
        }

        .arrow {
            font-size: 1.5rem;
            color: var(--accent);
            font-weight: bold;
            animation: arrowPulse 1.5s ease-in-out infinite;
            text-shadow: 0 0 10px rgba(0, 255, 136, 0.6);
        }

        @keyframes arrowPulse {
            0%, 100% { transform: translateX(0); opacity: 1; }
            50% { transform: translateX(3px); opacity: 0.8; }
        }

        /* ===== Stats Section ===== */
        .stats-section {
            background: linear-gradient(135deg, rgba(10, 14, 39, 0.95), rgba(26, 40, 66, 0.8));
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(26, 40, 66, 0.6), rgba(45, 27, 78, 0.4));
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            border: 2px solid var(--accent);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 255, 136, 0.1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.1), rgba(0, 255, 255, 0.05));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 255, 136, 0.35);
            border-color: var(--cyan);
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card:hover .stat-number {
            text-shadow: 0 0 20px rgba(0, 255, 136, 0.8);
        }

        .stat-number {
            font-size: 2.5rem;
            color: var(--accent);
            font-weight: bold;
            margin-bottom: 0.5rem;
            transition: text-shadow 0.3s;
            animation: numberGlow 2s ease-in-out infinite;
        }

        @keyframes numberGlow {
            0%, 100% { text-shadow: 0 0 10px rgba(0, 255, 136, 0.6); }
            50% { text-shadow: 0 0 20px rgba(0, 255, 136, 0.9); }
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* ===== Footer ===== */
        footer {
            background: linear-gradient(90deg, rgba(26, 40, 66, 0.95), rgba(45, 27, 78, 0.7));
            backdrop-filter: blur(10px);
            padding: 2rem;
            text-align: center;
            border-top: 3px solid var(--accent);
            color: var(--text-muted);
            margin-top: 3rem;
            box-shadow: 0 -8px 32px rgba(0, 255, 136, 0.1);
        }

        /* ===== Responsive ===== */
        @media (max-width: 768px) {
            nav ul {
                gap: 1rem;
                font-size: 0.9rem;
            }

            .hero {
                padding: 3rem 1rem;
            }

            .hero h1 {
                font-size: 2rem;
            }

            h2 {
                font-size: 1.6rem;
            }

            section {
                padding: 2rem 1rem;
            }

            .btn {
                padding: 0.7rem 1.5rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            header .container {
                flex-direction: column;
                gap: 1rem;
            }

            nav ul {
                flex-direction: column;
                gap: 0.5rem;
                width: 100%;
            }

            nav a {
                display: block;
                padding: 0.5rem 0;
            }

            .logo {
                font-size: 1.5rem;
            }

            .features-grid,
            .biomes-grid,
            .mobs-grid,
            .crafting-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <header>
        <div class="container">
            <div class="logo">⛏️ Minecraft</div>
            <nav>
                <ul>
                    <li><a href="#features">Fitur</a></li>
                    <li><a href="#biomes">Biome</a></li>
                    <li><a href="#mobs">Mob</a></li>
                    <li><a href="#crafting">Crafting</a></li>
                    <li><a href="#stats">Statistik</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>🎮 Minecraft</h1>
            <p>Dunia sandbox tanpa batas untuk kreativitas dan petualangan Anda</p>
            <div>
                <button class="btn">Mainkan Sekarang</button>
                <button class="btn btn-secondary">Pelajari Lebih Lanjut</button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features">
        <div class="container">
            <h2>Fitur Utama</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="icon">🔨</div>
                    <h3>Crafting & Building</h3>
                    <p>Buat apa saja yang Anda bayangkan dengan ribuan blok dan item berbeda. Tidak ada batasan kreativitas!</p>
                </div>

                <div class="feature-card">
                    <div class="icon">🗺️</div>
                    <h3>Dunia Terbuka</h3>
                    <p>Jelajahi dunia yang sangat besar dengan berbagai bioma, reruntuhan, dan struktur tersembunyi.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">⚔️</div>
                    <h3>Survival Mode</h3>
                    <p>Bertahankan hidup, kumpulkan sumber daya, dan lawan monster yang menakutkan di malam hari.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">🎨</div>
                    <h3>Creative Mode</h3>
                    <p>Bangun tanpa batas dengan akses penuh ke semua blok dan kemampuan terbang untuk kreativitas maksimal.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">👥</div>
                    <h3>Multiplayer</h3>
                    <p>Bermain bersama teman di server lokal atau online untuk pengalaman bermain yang lebih menyenangkan.</p>
                </div>

                <div class="feature-card">
                    <div class="icon">📦</div>
                    <h3>Mod & Plugin</h3>
                    <p>Tingkatkan pengalaman dengan ribuan mod yang mengubah gameplay dan menambah konten baru.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Biomes Section -->
    <section id="biomes" class="biomes-section">
        <div class="container">
            <h2>Biome Utama</h2>
            <div class="biomes-grid">
                <div class="biome-card">
                    <div class="biome-emoji">🌲</div>
                    <h4>Forest (Hutan)</h4>
                    <p>Penuh pohon, kayu, dan kehidupan satwa liar</p>
                </div>

                <div class="biome-card">
                    <div class="biome-emoji">🏜️</div>
                    <h4>Desert (Padang Pasir)</h4>
                    <p>Pasir luas dengan kuil dan reruntuhan kuno</p>
                </div>

                <div class="biome-card">
                    <div class="biome-emoji">❄️</div>
                    <h4>Snow (Salju)</h4>
                    <p>Medan bersalju dengan es dan teman kutub</p>
                </div>

                <div class="biome-card">
                    <div class="biome-emoji">🌴</div>
                    <h4>Jungle (Hutan Belantara)</h4>
                    <p>Vegetasi lebat dengan kuil dan liana</p>
                </div>

                <div class="biome-card">
                    <div class="biome-emoji">🏔️</div>
                    <h4>Mountain (Gunung)</h4>
                    <p>Puncak tinggi penuh batu dan mineral berharga</p>
                </div>

                <div class="biome-card">
                    <div class="biome-emoji">🏖️</div>
                    <h4>Beach (Pantai)</h4>
                    <p>Pasir dan air dengan struktur bawah laut</p>
                </div>

                <div class="biome-card">
                    <div class="biome-emoji">🌑</div>
                    <h4>Nether (Dunia Bawah)</h4>
                    <p>Dimensi lain penuh lava dan bahaya ekstrem</p>
                </div>

                <div class="biome-card">
                    <div class="biome-emoji">✨</div>
                    <h4>The End</h4>
                    <p>Dimensi akhir tempat tinggal dragon Ender</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mobs Section -->
    <section id="mobs" class="mobs-section">
        <div class="container">
            <h2>Makhluk Hidup (Mob)</h2>
            <div class="mobs-grid">
                <div class="mob-card">
                    <div class="mob-emoji">🧟</div>
                    <h4>Zombie</h4>
                    <p class="mob-type">Musuh Malam</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">🕷️</div>
                    <h4>Spider</h4>
                    <p class="mob-type">Musuh Malam</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">💥</div>
                    <h4>Creeper</h4>
                    <p class="mob-type">Musuh Malam</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">🏹</div>
                    <h4>Skeleton</h4>
                    <p class="mob-type">Musuh Malam</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">🐄</div>
                    <h4>Cow</h4>
                    <p class="mob-type">Jinak</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">🐑</div>
                    <h4>Sheep</h4>
                    <p class="mob-type">Jinak</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">🐷</div>
                    <h4>Pig</h4>
                    <p class="mob-type">Jinak</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">🐔</div>
                    <h4>Chicken</h4>
                    <p class="mob-type">Jinak</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">🐟</div>
                    <h4>Fish</h4>
                    <p class="mob-type">Air</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">👨</div>
                    <h4>Villager</h4>
                    <p class="mob-type">NPC</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">🐉</div>
                    <h4>Ender Dragon</h4>
                    <p class="mob-type">Boss</p>
                </div>

                <div class="mob-card">
                    <div class="mob-emoji">👁️</div>
                    <h4>Wither</h4>
                    <p class="mob-type">Boss</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Crafting Section -->
    <section id="crafting" class="crafting-section">
        <div class="container">
            <h2>Resep Crafting Populer</h2>
            <div class="crafting-grid">
                <div class="recipe-card">
                    <h4>⚔️ Wooden Sword</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">⚔️</div>
                            <div class="result-name">Sword</div>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>⛏️ Stone Pickaxe</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">⛏️</div>
                            <div class="result-name">Stone Pickaxe</div>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>🔥 Furnace</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">⬜</div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">🔥</div>
                            <div class="result-name">Furnace</div>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>🛏️ Bed</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-cell">🧵</div>
                            <div class="grid-cell">🧵</div>
                            <div class="grid-cell">🧵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-empty"></div>
                            <div class="grid-empty"></div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">🛏️</div>
                            <div class="result-name">Bed</div>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>💥 TNT</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-cell">💣</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">💣</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">💣</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">💣</div>
                            <div class="grid-cell">⬜</div>
                            <div class="grid-cell">💣</div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">💥</div>
                            <div class="result-name">TNT</div>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>🚪 Wooden Door</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">🚪</div>
                            <div class="result-name">Door x3</div>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>📦 Chest</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">📦</div>
                            <div class="result-name">Chest</div>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>⚒️ Crafting Table</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-empty"></div>
                            <div class="grid-empty"></div>
                            <div class="grid-empty"></div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">⚒️</div>
                            <div class="result-name">Crafting Table</div>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>🪜 Wooden Stairs</h4>
                    <div class="crafting-grid-layout">
                        <div class="grid-3x3">
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-cell">🪵</div>
                            <div class="grid-empty"></div>
                            <div class="grid-cell">🪵</div>
                        </div>
                        <div class="result-arrow">→</div>
                        <div class="result-item">
                            <div class="result-box">🪜</div>
                            <div class="result-name">Stairs x4</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="stats-section">
        <div class="container">
            <h2>Statistik Minecraft</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">140M+</div>
                    <div class="stat-label">Pemain Aktif Bulanan</div>
                </div>

                <div class="stat-card">
                    <div class="stat-number">300M+</div>
                    <div class="stat-label">Total Salinan Terjual</div>
                </div>

                <div class="stat-card">
                    <div class="stat-number">11+</div>
                    <div class="stat-label">Platform Tersedia</div>
                </div>

                <div class="stat-card">
                    <div class="stat-number">2009</div>
                    <div class="stat-label">Tahun Rilis</div>
                </div>

                <div class="stat-card">
                    <div class="stat-number">60000x60000</div>
                    <div class="stat-label">Blok Peta (Default)</div>
                </div>

                <div class="stat-card">
                    <div class="stat-number">15000+</div>
                    <div class="stat-label">Jenis Blok & Item</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 Minecraft Hub Indonesia. Bukan afiliasi resmi Mojang Studios.</p>
            <p>Minecraft adalah merek dagang Mojang Studios / Microsoft.</p>
        </div>
    </footer>
</body>
</html>

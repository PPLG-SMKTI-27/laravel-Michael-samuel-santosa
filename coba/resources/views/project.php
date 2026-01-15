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
            --primary: #0d1b2a;
            --secondary: #1a2332;
            --accent: #4ade80;
            --accent-dark: #22c55e;
            --text: #ffffff;
            --text-muted: #cbd5e1;
            --danger: #ef4444;
            --warning: #f59e0b;
        }

        html, body {
            font-family: 'Arial', sans-serif;
            background-color: var(--primary);
            color: var(--text);
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== Navigation ===== */
        header {
            background-color: var(--secondary);
            padding: 1.5rem 0;
            border-bottom: 3px solid var(--accent);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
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
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 2rem;
        }

        nav a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 600;
        }

        nav a:hover {
            color: var(--accent);
        }

        /* ===== Hero Section ===== */
        .hero {
            background: linear-gradient(135deg, var(--secondary) 0%, #0f2438 100%);
            padding: 6rem 2rem;
            text-align: center;
            border-bottom: 4px solid var(--accent);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                linear-gradient(45deg, transparent 30%, rgba(74, 222, 128, 0.1) 50%, transparent 70%);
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
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.7);
            letter-spacing: 2px;
        }

        .hero p {
            font-size: 1.3rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 2.5rem;
            background-color: var(--accent);
            color: var(--primary);
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            transition: all 0.3s;
            margin: 0.5rem;
            font-size: 1rem;
        }

        .btn:hover {
            background-color: var(--accent-dark);
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(74, 222, 128, 0.3);
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--accent);
            border: 2px solid var(--accent);
        }

        .btn-secondary:hover {
            background-color: var(--accent);
            color: var(--primary);
        }

        /* ===== Section Style ===== */
        section {
            padding: 4rem 2rem;
        }

        h2 {
            font-size: 2.2rem;
            margin-bottom: 2rem;
            text-align: center;
            color: var(--accent);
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
            background-color: var(--accent);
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
            background-color: var(--secondary);
            border: 2px solid var(--accent);
            padding: 2rem;
            border-radius: 8px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(74, 222, 128, 0.3);
            border-color: var(--accent-dark);
        }

        .feature-card .icon {
            font-size: 3rem;
            margin-bottom: 1rem;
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
            background-color: var(--secondary);
        }

        .biomes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .biome-card {
            background: linear-gradient(135deg, #1a4d2e 0%, #0f2818 100%);
            padding: 1.5rem;
            border-radius: 6px;
            text-align: center;
            border: 2px solid rgba(74, 222, 128, 0.3);
            transition: all 0.3s;
        }

        .biome-card:hover {
            border-color: var(--accent);
            box-shadow: 0 8px 16px rgba(74, 222, 128, 0.2);
        }

        .biome-emoji {
            font-size: 2.5rem;
            margin-bottom: 0.8rem;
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
            background-color: var(--primary);
        }

        .mobs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
        }

        .mob-card {
            background-color: var(--secondary);
            padding: 1.5rem;
            border-radius: 6px;
            text-align: center;
            border: 1px solid var(--accent);
            transition: all 0.3s;
        }

        .mob-card:hover {
            background-color: rgba(74, 222, 128, 0.1);
            transform: scale(1.08);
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
            background-color: var(--secondary);
        }

        .crafting-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .recipe-card {
            background-color: var(--primary);
            padding: 1.5rem;
            border-radius: 6px;
            border-left: 4px solid var(--accent);
        }

        .recipe-card h4 {
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .recipe-items {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin: 1rem 0;
        }

        .recipe-item {
            text-align: center;
        }

        .item-box {
            width: 60px;
            height: 60px;
            background-color: var(--secondary);
            border: 2px solid var(--accent);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .recipe-item p {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .arrow {
            font-size: 1.5rem;
            color: var(--accent);
        }

        /* ===== Stats Section ===== */
        .stats-section {
            background-color: var(--primary);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .stat-card {
            background-color: var(--secondary);
            padding: 2rem;
            border-radius: 8px;
            text-align: center;
            border: 2px solid var(--accent);
        }

        .stat-number {
            font-size: 2.5rem;
            color: var(--accent);
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        /* ===== Footer ===== */
        footer {
            background-color: var(--secondary);
            padding: 2rem;
            text-align: center;
            border-top: 3px solid var(--accent);
            color: var(--text-muted);
            margin-top: 3rem;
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
                    <div class="recipe-items">
                        <div class="recipe-item">
                            <div class="item-box">🪵</div>
                            <p>Stick</p>
                        </div>
                        <div class="arrow">+</div>
                        <div class="recipe-item">
                            <div class="item-box">🪵</div>
                            <p>Plank</p>
                        </div>
                        <div class="arrow">→</div>
                        <div class="recipe-item">
                            <div class="item-box">⚔️</div>
                            <p>Sword</p>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>⛏️ Wooden Pickaxe</h4>
                    <div class="recipe-items">
                        <div class="recipe-item">
                            <div class="item-box">🪵</div>
                            <p>Plank</p>
                        </div>
                        <div class="arrow">+</div>
                        <div class="recipe-item">
                            <div class="item-box">🪵</div>
                            <p>Stick</p>
                        </div>
                        <div class="arrow">→</div>
                        <div class="recipe-item">
                            <div class="item-box">⛏️</div>
                            <p>Pickaxe</p>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>🔥 Furnace</h4>
                    <div class="recipe-items">
                        <div class="recipe-item">
                            <div class="item-box">⬜</div>
                            <p>Stone</p>
                        </div>
                        <div class="arrow">→</div>
                        <div class="recipe-item">
                            <div class="item-box">🔥</div>
                            <p>Furnace</p>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>🛏️ Bed</h4>
                    <div class="recipe-items">
                        <div class="recipe-item">
                            <div class="item-box">🧵</div>
                            <p>Wool</p>
                        </div>
                        <div class="arrow">+</div>
                        <div class="recipe-item">
                            <div class="item-box">🪵</div>
                            <p>Plank</p>
                        </div>
                        <div class="arrow">→</div>
                        <div class="recipe-item">
                            <div class="item-box">🛏️</div>
                            <p>Bed</p>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>💥 TNT</h4>
                    <div class="recipe-items">
                        <div class="recipe-item">
                            <div class="item-box">💣</div>
                            <p>Gunpowder</p>
                        </div>
                        <div class="arrow">+</div>
                        <div class="recipe-item">
                            <div class="item-box">⬜</div>
                            <p>Sand</p>
                        </div>
                        <div class="arrow">→</div>
                        <div class="recipe-item">
                            <div class="item-box">💥</div>
                            <p>TNT</p>
                        </div>
                    </div>
                </div>

                <div class="recipe-card">
                    <h4>🏠 Door</h4>
                    <div class="recipe-items">
                        <div class="recipe-item">
                            <div class="item-box">🪵</div>
                            <p>Plank</p>
                        </div>
                        <div class="arrow">→</div>
                        <div class="recipe-item">
                            <div class="item-box">🚪</div>
                            <p>Door</p>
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

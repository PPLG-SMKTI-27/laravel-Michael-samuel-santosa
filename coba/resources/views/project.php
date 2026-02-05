<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minecraft - Game Overview</title>
    <link rel="stylesheet" href="/css/project.css">
</head>
<body>
    <aside class="sidebar">
        <div class="logo">Minecraft</div>
        <nav>
            <ul>
                <li><a href="#features">🏗️ Fitur</a></li>
                <li><a href="#biomes">🌲 Biome</a></li>
                <li><a href="#mobs">👾 Mob</a></li>
                <li><a href="#crafting">⚒️ Crafting</a></li>
                <li><a href="#stats">📊 Statistik</a></li>
            </ul>
        </nav>

        <div style="flex:1"></div>

        <nav>
            <ul>
                <li><a href="#akun">👤 Akun</a></li>
                <li><a href="#settings">⚙️ Pengaturan</a></li>
            </ul>
        </nav>
    </aside>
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
                <a class="btn" href="https://www.minecraft.net/en-us" target="_blank" rel="noopener noreferrer">Mainkan Sekarang</a>
                <a class="btn btn-secondary" href="https://minecraft.fandom.com/wiki/Tutorials/Beginner%27s_guide" target="_blank" rel="noopener noreferrer">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>
 
        <?php
        $projects = isset($projects) ? $projects : [];
        ?>

        <section id="projects">
            <div class="container">
                <h2>Projek</h2>

                <?php if (empty($projects) || count($projects) === 0): ?>
                    <p style="text-align:center;color:#ffdddd;padding:1rem;background:rgba(255,0,0,0.06);border-radius:8px;">Tidak ada data project.</p>
                <?php else: ?>
                    <div class="features-grid">
                        <?php foreach ($projects as $p): ?>
                            <div class="feature-card">
                                <div class="icon">📁</div>
                                <h3><?php echo htmlspecialchars($p->name); ?></h3>
                                <p><?php echo htmlspecialchars($p->description); ?></p>
                                <?php if (!empty($p->url)): ?>
                                    <p><a class="btn" href="<?php echo htmlspecialchars($p->url); ?>" target="_blank" rel="noopener noreferrer">Lihat</a></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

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
    <div class="download-panel" aria-hidden="false">
        <div class="dp-title">Unduh</div>
        <div class="dp-buttons">
            <a class="store-btn" href="#"> App Store</a>
            <a class="store-btn" href="#">▶ Google Play</a>
            <a class="store-btn" href="#">⬜ Windows</a>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2026 Minecraft Hub Indonesia. Bukan afiliasi resmi Mojang Studios.</p>
            <p>Minecraft adalah merek dagang Mojang Studios / Microsoft.</p>
        </div>
    </footer>
    
</body>
</html>

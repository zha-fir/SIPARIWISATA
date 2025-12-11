<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajahi Dunia - SIPARIWISATA</title>
    <!-- Font: Plus Jakarta Sans for that modern geometric look -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="public/css/landing.css">
</head>

<body>

    <div class="container">
        <!-- HEADER -->
        <header>
            <div class="nav-container">
                <a href="index.php" class="logo">
                    <i class="far fa-circle"></i> SIPARIWISATA
                </a>
                
                <ul class="nav-links">
                    <li><a href="?c=Home&m=index">Beranda</a></li>
                    <li><a href="?c=Home&m=destinasi">Destinasi</a></li>
                    <li><a href="?c=Home&m=kategori">Kategori</a></li>

                </ul>

                <div class="nav-actions">
                    <?php if(isset($_SESSION['pengguna_id'])): ?>
                        <a href="?c=Auth&m=logout" class="btn-black">Keluar</a>
                    <?php else: ?>
                        <a href="?c=Auth&m=login" class="btn-black">Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <!-- HERO SECTION -->
        <section class="hero">
            <div class="hero-left">
                <div class="hero-text">
                    <h1>
                        <div>JELAJAHI</div> 
                        <div class="hero-row-center">
                            <span class="orange-pill"><i class="fas fa-arrow-right"></i></span>
                            <span>DUNIA</span>
                        </div>
                    </h1>
                </div>
                
                <div class="hero-desc">
                    <div class="flower-icon"><i class="fas fa-certificate"></i></div>
                    <div class="desc-text">
                        Bepergian adalah pergerakan orang antara lokasi geografis yang jauh. Perjalanan dapat dilakukan dengan berjalan kaki, sepeda, mobil, kereta api, perahu, bus, pesawat terbang, kapal atau cara lain.
                    </div>
                </div>
            </div>

            <div class="hero-image-container">
                <!-- Fallback to placeholder if upload doesn't exist, but try to use a nice beach image -->
                <img src="https://images.unsplash.com/photo-1540206351-d6465b3ac5c1?q=80&w=2064&auto=format&fit=crop" class="arch-image" alt="Beach Header">
                <!-- Decorative curved text effect (CSS only approximation) -->
                <div class="curved-text"></div>
            </div>
        </section>

        <!-- STATS BAR -->
        

        <!-- DISCOVER GRID -->
        <section class="discover-section">
            <h2 class="section-title">Jelajahi Dunia</h2>

            <div class="dest-grid">
                <?php foreach ($highlight as $h): ?>
                <div class="dest-card">
                    <img src="uploads/<?= $h['gambar_utama']; ?>" alt="<?= htmlspecialchars($h['nama_tempat']); ?>" class="dest-img">
                    
                    <div class="dest-content">
                        <div class="location-tag">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Indonesia</span>
                        </div>
                        <h3 class="dest-title"><?= htmlspecialchars($h['nama_tempat']); ?></h3>
                        
                        <div class="price-btn">

                            <a href="?c=Home&m=detail&id=<?= $h['id']; ?>" class="btn-detail">
                                Lihat Detail <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Example filler if database has few items -->
                <?php if(count($highlight) < 3): ?>
                <div class="dest-card">
                    <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=800" alt="Cinque Terre" class="dest-img">
                    <div class="dest-content">
                        <div class="location-tag">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Italia</span>
                        </div>
                        <h3 class="dest-title">Puncak Frostveil</h3>
                        <div class="price-btn">

                            <a href="#" class="btn-detail">Lihat Detail <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>
        
        <br><br><br>

    </div>

    <!-- FOOTER -->
    <footer style="background: #1a1a1a; color: white; padding: 4rem 2rem; margin-top: 4rem; border-radius: 40px 40px 0 0;">
        <div class="container" style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 3rem;">
            
            <div style="flex: 1; min-width: 250px;">
                <div class="logo" style="color: white; margin-bottom: 1.5rem;">
                    <i class="far fa-circle"></i> SIPARIWISATA
                </div>
                <p style="color: #999; line-height: 1.6;">
                    Menjelajahi keindahan alam dan budaya Indonesia dengan pengalaman terbaik. Temukan destinasi impian Anda bersama kami.
                </p>
            </div>

            <div style="flex: 1; min-width: 200px;">
                <h3 style="font-size: 1.2rem; font-weight: 700; margin-bottom: 1.5rem;">Tautan</h3>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 0.8rem;"><a href="?c=Home&m=index" style="color: #999; text-decoration: none;">Beranda</a></li>
                    <li style="margin-bottom: 0.8rem;"><a href="?c=Home&m=destinasi" style="color: #999; text-decoration: none;">Destinasi</a></li>
                    <li style="margin-bottom: 0.8rem;"><a href="?c=Home&m=kategori" style="color: #999; text-decoration: none;">Kategori</a></li>
                </ul>
            </div>

            <div style="flex: 1; min-width: 200px;">
                <h3 style="font-size: 1.2rem; font-weight: 700; margin-bottom: 1.5rem;">Kontak</h3>
                <p style="color: #999; margin-bottom: 0.5rem;"><i class="fas fa-envelope" style="margin-right: 10px;"></i> hello@sipariwisata.com</p>
                <p style="color: #999;"><i class="fas fa-phone" style="margin-right: 10px;"></i> +62 812 3456 7890</p>
            </div>

        </div>
        <div style="border-top: 1px solid #333; margin-top: 3rem; padding-top: 2rem; text-align: center; color: #666; font-size: 0.9rem;">
            &copy; 2025 SIPARIWISATA. All rights reserved.
        </div>
    </footer>

</body>
</html>
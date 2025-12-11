<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Destinasi - SIPARIWISATA</title>
    <!-- Font: Plus Jakarta Sans -->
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
                    <li><a href="?c=Home&m=destinasi" style="color: #000; font-weight: 700;">Destinasi</a></li>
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

        <!-- PAGE CONTENT -->
        <section class="discover-section" style="padding-top: 2rem;">
            <div style="text-align: center; margin-bottom: 3rem;">
                <p style="color: var(--accent-color); font-weight: 600; margin-bottom: 0.5rem;">JELAJAHI</p>
                <h1 style="font-size: 3rem; font-weight: 800;">Semua Destinasi Wisata</h1>
            </div>

            <!-- DESTINATION GRID -->
            <?php if (empty($wisata)): ?>
                <div style="text-align: center; grid-column: 1/-1; padding: 4rem;">
                    <i class="far fa-sad-tear" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                    <p style="color: #666;">Belum ada data wisata tersedia saat ini.</p>
                </div>
            <?php else: ?>
                <div class="dest-grid">
                    <?php foreach ($wisata as $w): ?>
                    <div class="dest-card">
                        <img src="uploads/<?= $w['gambar_utama']; ?>" alt="<?= htmlspecialchars($w['nama_tempat']); ?>" class="dest-img">
                        
                        <div class="dest-content">
                            <div class="location-tag">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Indonesia</span>
                            </div>
                            <h3 class="dest-title"><?= htmlspecialchars($w['nama_tempat']); ?></h3>
                            
                            <div class="price-btn">

                                <a href="?c=Home&m=detail&id=<?= $w['id']; ?>" class="btn-detail">
                                    Lihat Detail <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
        </section>
        
        <br><br>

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
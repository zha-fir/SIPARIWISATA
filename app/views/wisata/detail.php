<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Removed legacy front_header.php to avoid SB Admin CSS conflicts
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($detail['nama_tempat']); ?> - SIPARIWISATA</title>
    <!-- Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="public/css/landing.css">
    
    <style>
    /* Page Specific Styles Override */
    .detail-header-section {
        text-align: center;
        padding: 4rem 1rem 2rem;
    }

    .detail-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-transform: capitalize;
        line-height: 1.1;
    }
    
    .detail-subtitle {
        color: #666;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .detail-image-box {
        width: 100%;
        max-width: 1100px;
        height: 550px;
        margin: 2rem auto 4rem;
        border-radius: 40px; /* More rounded like landing cards */
        overflow: hidden;
        position: relative;
        box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    }

    .detail-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 4rem;
        max-width: 1100px;
        margin: 0 auto 5rem;
        align-items: start;
    }

    .desc-text {
        line-height: 1.9;
        color: #4a4a4a;
        font-size: 1.05rem;
        text-align: justify;
    }

    .meta-card {
        background: white;
        padding: 2.5rem;
        border-radius: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    .btn-back-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: white;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        color: #333;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 1rem;
        transition: transform 0.2s;
    }
    .btn-back-pill:hover {
        transform: translateY(-2px);
    }

    /* Additional consistency tweaks */
    h2.section-heading {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 2rem;
        text-align: center;
    }
    </style>
</head>

<body>

    <div class="container">
        <!-- HEADER (Copied from home.php for consistency) -->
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

        <!-- PAGE CONTENT -->
        
        <!-- Header Section -->
        <div class="detail-header-section">
            <a href="<?= $_SESSION['last_page'] ?? '?c=Home&m=index'; ?>" class="btn-back-pill">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h1 class="detail-title"><?= htmlspecialchars($detail['nama_tempat']); ?></h1>
            <div class="detail-subtitle">
                <i class="fas fa-map-marker-alt" style="color: var(--accent-color);"></i>
                <?= htmlspecialchars($detail['lokasi']); ?>
            </div>
        </div>

        <!-- HERO IMAGE -->
        <div class="detail-image-box">
            <img src="uploads/<?= htmlspecialchars($detail['gambar_utama']); ?>" alt="<?= htmlspecialchars($detail['nama_tempat']); ?>">
        </div>

        <!-- INFO & DESCRIPTION -->
        <div class="info-grid">
            
            <!-- LEFT: DESCRIPTION -->
            <div>
                <h2 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 1.5rem;">Tentang Destinasi Ini</h2>
                <div class="desc-text"><?= nl2br(htmlspecialchars($detail['deskripsi'])); ?></div>
            </div>

            <!-- RIGHT: META INFO -->
            <div class="meta-card">
                <div class="meta-item" style="margin-bottom: 2rem;">
                    <span style="font-size: 0.8rem; font-weight: 700; color: #999; letter-spacing: 1px;">KATEGORI</span>
                    <h3 style="font-size: 1.2rem; margin-top: 5px;"><?= htmlspecialchars($detail['nama_kategori'] ?? 'Umum'); ?></h3>
                </div>

                <div class="meta-item" style="margin-bottom: 2rem;">
                    <span style="font-size: 0.8rem; font-weight: 700; color: #999; letter-spacing: 1px;">LOKASI</span>
                    <h3 style="font-size: 1.2rem; margin-top: 5px;"><?= htmlspecialchars($detail['lokasi']); ?></h3>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($detail['lokasi']); ?>" target="_blank" style="font-size: 0.9rem; color: var(--accent-color); text-decoration: underline; display: block; margin-top: 5px;">
                        Lihat di Google Maps
                    </a>
                </div>
                

            </div>
        </div>


        <!-- GALLERY SECTION -->
        <div style="margin-bottom: 5rem;">
            <h2 class="section-heading">Galeri Foto</h2>
            <?php if (!empty($galeri)): ?>
                <div class="dest-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                    <?php foreach ($galeri as $index => $g): ?>
                    <div style="height: 250px; border-radius: 20px; overflow: hidden; cursor: pointer;" onclick="openViewer(<?= $index ?>)">
                        <img src="uploads/galeri/<?= htmlspecialchars($g['foto']); ?>" 
                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;"
                             onmouseover="this.style.transform='scale(1.1)'"
                             onmouseout="this.style.transform='scale(1)'">
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #999;">Tidak ada foto tambahan.</p>
            <?php endif; ?>
        </div>


        <!-- REVIEWS SECTION -->
        <div style="max-width: 800px; margin: 0 auto;">
            <h2 class="section-heading">Ulasan Pengunjung</h2>

            <?php if (!empty($ulasan)): ?>
                <?php foreach ($ulasan as $u): ?>
                <div style="background: white; padding: 2rem; border-radius: 20px; border: 1px solid #f0f0f0; margin-bottom: 1.5rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="width: 40px; height: 40px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                <?= substr($u['nama'], 0, 1); ?>
                            </div>
                            <strong><?= htmlspecialchars($u['nama']); ?></strong>
                        </div>
                        <div class="rating-stars" style="color: #ffc107;">
                            <?= str_repeat('⭐', $u['nilai_rating']); ?>
                        </div>
                    </div>
                    <p style="color: #555; line-height: 1.6;"><?= nl2br(htmlspecialchars($u['isi_ulasan'])); ?></p>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #999; margin-bottom: 2rem;">Belum ada ulasan.</p>
            <?php endif; ?>


            <!-- FORM ADD REVIEW -->
            <?php if (isset($_SESSION['pengguna_id'])): ?>
                <div style="background: var(--bg-color); padding: 2rem; border-radius: 20px; margin-top: 3rem; border: 1px solid #ddd;">
                    <h3 style="margin-bottom: 1.5rem; text-align: center;">Bagikan Pengalaman Anda</h3>
                    <form action="?c=Ulasan&m=store" method="POST">
                        <input type="hidden" name="tempat_id" value="<?= $detail['id']; ?>">
                        
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Rating</label>
                            <select class="form-control" name="nilai_rating" style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ccc;" required>
                                <option value="5">⭐⭐⭐⭐⭐ - Sangat Bagus</option>
                                <option value="4">⭐⭐⭐⭐ - Bagus</option>
                                <option value="3">⭐⭐⭐ - Cukup</option>
                                <option value="2">⭐⭐ - Kurang</option>
                                <option value="1">⭐ - Buruk</option>
                            </select>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Review</label>
                            <textarea name="isi_ulasan" style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ccc; font-family: inherit;" rows="4" required placeholder="Tulis ulasan Anda disini..."></textarea>
                        </div>

                        <button type="submit" class="btn-black" style="width: 100%; cursor: pointer;">Kirim Ulasan</button>
                    </form>
                </div>
            <?php else: ?>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="?c=Auth&m=login" class="btn-black" style="display: inline-block;">Login untuk Review</a>
                </div>
            <?php endif; ?>

        </div>
        
        <br><br><br>

    </div>


    <!-- LIGHTBOX VIEWER -->
    <div id="imgViewer" style="position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 9999; display: none; align-items: center; justify-content: center;">
        <span onclick="closeViewer()" style="position: absolute; top: 20px; right: 30px; color: white; font-size: 3rem; cursor: pointer;">&times;</span>
        <img id="viewerImg" src="" style="max-width: 90%; max-height: 90vh; border-radius: 10px; box-shadow: 0 0 50px rgba(255,255,255,0.1);">
    </div>

    <script>
    let gallery = <?= json_encode(array_column($galeri, 'foto')); ?>;
    function openViewer(index) {
        if(gallery.length > 0) {
            document.getElementById("viewerImg").src = "uploads/galeri/" + gallery[index];
            document.getElementById("imgViewer").style.display = "flex";
        }
    }
    function closeViewer() {
        document.getElementById("imgViewer").style.display = "none";
    }
    </script>
    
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
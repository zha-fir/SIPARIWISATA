<?php require_once __DIR__ . '/../layouts/front_header.php'; ?>

<div class="kategori-container">

    <!-- Tombol Home -->
    <a href="?c=Home&m=index" class="btn-home">
        ⬅ Kembali ke Beranda
    </a>

    <h1 class="title">Kategori: <?= htmlspecialchars($kategori['nama_kategori']); ?></h1>

    <div class="glass-box">
        <h2 class="sub-title">Daftar Tempat Wisata</h2>

        <?php if (empty($wisata)): ?>
        <p class="empty-text">Tidak ada tempat wisata pada kategori ini.</p>
        <?php endif; ?>

        <div class="kategori-grid">
            <?php foreach ($wisata as $w): ?>
            <a href="?c=Home&m=detail&id=<?= $w['id']; ?>" class="kategori-card">
                <img src="uploads/<?= $w['gambar_utama']; ?>" class="kategori-img">
                <div class="kategori-info">
                    <h3><?= htmlspecialchars($w['nama_tempat']); ?></h3>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<!-- CSS -->
<style>
/* Container */
.kategori-container {
    width: 90%;
    max-width: 1100px;
    margin: 60px auto;
}

/* Tombol Home */
.btn-home {
    display: inline-block;
    padding: 10px 18px;
    background: rgba(255, 255, 255, 0.35);
    backdrop-filter: blur(10px);
    color: #333;
    border-radius: 10px;
    font-weight: 600;
    border: 1px solid rgba(255, 255, 255, 0.5);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    text-decoration: none;
    transition: .3s;
    margin-bottom: 20px;
}

.btn-home:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

/* Title */
.title {
    font-size: 2rem;
    margin-bottom: 25px;
    font-weight: 700;
    text-align: left;
}

/* Glass Box */
.glass-box {
    padding: 25px;
    border-radius: 20px;
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.sub-title {
    font-size: 1.5rem;
    margin-bottom: 20px;
}

/* Grid Destinasi */
.kategori-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
    gap: 20px;
}

/* Card */
.kategori-card {
    display: block;
    overflow: hidden;
    border-radius: 18px;
    text-decoration: none;
    color: #222;
    background: rgba(255, 255, 255, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    transition: .3s;
}

.kategori-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

/* Image */
.kategori-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-bottom: 1px solid rgba(255, 255, 255, 0.4);
}

/* Info */
.kategori-info {
    padding: 15px;
}

.kategori-info h3 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    text-align: center;
}

/* Empty text */
.empty-text {
    padding: 20px;
    font-size: 1rem;
    opacity: 0.7;
}
</style>

<?php require_once __DIR__ . '/../layouts/front_footer.php'; ?>
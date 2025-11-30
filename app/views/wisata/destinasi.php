<?php require_once __DIR__ . '/../layouts/front_header.php'; ?>

<link rel="stylesheet" href="public/css/detail.css">

<div class="detail-container">

    <h1 class="title">Semua Destinasi Wisata</h1>

    <div class="glass-box">
        <div class="gallery-grid">

            <?php foreach ($wisata as $w): ?>
            <a href="?c=Home&m=detail&id=<?= $w['id']; ?>" class="kategori-item">
                <img src="uploads/<?= $w['gambar_utama']; ?>" class="gallery-img">
                <h3><?= htmlspecialchars($w['nama_tempat']); ?></h3>
            </a>
            <?php endforeach; ?>

            <?php if (empty($wisata)): ?>
            <p class="text-muted">Belum ada data wisata tersedia.</p>
            <?php endif; ?>

        </div>
    </div>

    <br>
    <a href="?c=Home&m=index" class="btn btn-secondary">← Kembali ke Beranda</a>
</div>

<style>
.kategori-item {
    text-decoration: none;
    color: #222;
    text-align: center;
}

.kategori-item h3 {
    margin-top: 8px;
    font-size: 1.05rem;
}
</style>

<?php require_once __DIR__ . '/../layouts/front_footer.php'; ?>
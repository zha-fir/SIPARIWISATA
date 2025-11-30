<?php require_once __DIR__ . '/../layouts/front_header.php'; ?>
<link rel="stylesheet" href="public/css/detail.css">

<div class="detail-wrapper">

    <!-- Judul -->
    <h1 class="detail-title"><?= htmlspecialchars($detail['nama_tempat']); ?></h1>

    <!-- Tombol Kembali -->
    <a href="<?= $_SESSION['last_page'] ?? '?c=Home&m=index'; ?>" class="btn btn-light mb-3"
        style="border-radius: 12px; padding: 8px 18px; font-weight:500;">
        ⬅ Kembali
    </a>

    <!-- Gambar Utama -->
    <div class="detail-main-image-box glass-card">
        <img src="uploads/<?= htmlspecialchars($detail['gambar_utama']); ?>"
            alt="<?= htmlspecialchars($detail['nama_tempat']); ?>" class="detail-main-image">
    </div>

    <!-- Info Lokasi & Deskripsi -->
    <div class="glass-card detail-info-box">

        <p class="detail-location">
            📍 Lokasi:
            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($detail['lokasi']); ?>"
                target="_blank">
                <?= htmlspecialchars($detail['lokasi']); ?> (Lihat di Maps)
            </a>
        </p>

        <p class="detail-desc"><?= nl2br(htmlspecialchars($detail['deskripsi'])); ?></p>
    </div>


    <!-- Galeri -->
    <h2 class="section-title">Galeri Wisata</h2>

    <div class="glass-card gallery-box">
        <?php if (!empty($galeri)): ?>
        <div class="gallery-grid">
            <?php foreach ($galeri as $index => $g): ?>
            <img src="uploads/galeri/<?= htmlspecialchars($g['foto']); ?>"
                alt="Galeri <?= htmlspecialchars($detail['nama_tempat']); ?>" class="gallery-item"
                onclick="openViewer(<?= $index ?>)">
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="text-muted">Belum ada foto galeri.</p>
        <?php endif; ?>
    </div>


    <!-- Ulasan -->
    <h2 class="section-title">Ulasan Pengunjung</h2>

    <div class="glass-card review-box-container">
        <?php if (!empty($ulasan)): ?>
        <?php foreach ($ulasan as $u): ?>
        <div class="review-card glass-card">
            <div class="review-header">
                <strong><?= htmlspecialchars($u['nama']); ?></strong>
                <span class="rating">⭐ <?= $u['nilai_rating']; ?>/5</span>
            </div>
            <p><?= nl2br(htmlspecialchars($u['isi_ulasan'])); ?></p>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
        <p class="text-muted">Belum ada ulasan.</p>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['review']) && $_GET['review'] == 'success'): ?>
    <div class="alert alert-success glass-alert">
        ⭐ Ulasan Anda berhasil dikirim!
    </div>
    <?php endif; ?>


    <!-- Form Tambah Ulasan -->
    <?php if (isset($_SESSION['pengguna_id'])): ?>

    <h2 class="section-title">Tulis Ulasan</h2>

    <form action="?c=Ulasan&m=store" method="POST" class="glass-card form-ulasan">

        <input type="hidden" name="tempat_id" value="<?= $detail['id']; ?>">

        <label>Rating</label>
        <select class="form-control" name="nilai_rating" required>
            <option value="">-- Pilih Rating --</option>
            <option value="5">⭐ 5 - Sangat Bagus</option>
            <option value="4">⭐ 4 - Bagus</option>
            <option value="3">⭐ 3 - Cukup</option>
            <option value="2">⭐ 2 - Kurang</option>
            <option value="1">⭐ 1 - Buruk</option>
        </select>

        <label>Isi Ulasan</label>
        <textarea name="isi_ulasan" class="form-control" rows="3" required></textarea>

        <button class="btn-submit-ulasan">Kirim Ulasan</button>
    </form>

    <?php else: ?>
    <p><a href="?c=Auth&m=login&redirect=<?= urlencode("?c=Home&m=detail&id=".$detail['id']); ?>">Login untuk memberi
            ulasan</a></p>
    <?php endif; ?>

</div>


<!-- FULLSCREEN IMAGE VIEWER -->
<div id="imgViewer" class="viewer hidden">
    <span class="close-viewer" onclick="closeViewer()">&times;</span>

    <img id="viewerImg" src="" alt="preview">

    <button class="nav-btn prev" onclick="prevImg()">&#10094;</button>
    <button class="nav-btn next" onclick="nextImg()">&#10095;</button>
</div>


<script>
// ------- Viewer Galeri --------
let gallery = <?= json_encode(array_column($galeri, 'foto')); ?>;
let currentIndex = 0;

function openViewer(index) {
    currentIndex = index;
    document.getElementById("viewerImg").src = "uploads/galeri/" + gallery[index];
    document.getElementById("imgViewer").classList.remove("hidden");
}

function closeViewer() {
    document.getElementById("imgViewer").classList.add("hidden");
}

function nextImg() {
    currentIndex = (currentIndex + 1) % gallery.length;
    document.getElementById("viewerImg").src = "uploads/galeri/" + gallery[currentIndex];
}

function prevImg() {
    currentIndex = (currentIndex - 1 + gallery.length) % gallery.length;
    document.getElementById("viewerImg").src = "uploads/galeri/" + gallery[currentIndex];
}
</script>

<?php require_once __DIR__ . '/../layouts/front_footer.php'; ?>
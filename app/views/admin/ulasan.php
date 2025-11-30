<?php
$title = "Kelola Ulasan Pengguna";
require_once "app/views/admin/layouts/header.php";
require_once "app/views/admin/layouts/sidebar.php";
require_once "app/views/admin/layouts/topbar.php";
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Kelola Ulasan Pengguna</h1>

    <!-- 🔔 Notifikasi -->
    <?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
    <div id="alert-message" class="alert alert-danger text-center fade show">Ulasan berhasil dihapus!</div>
    <?php endif; ?>

    <!-- Tabel -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Tempat Wisata</th>
                            <th>Pengguna</th>
                            <th>Rating</th>
                            <th>Isi Ulasan</th>
                            <th>Dibuat Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($ulasan)): ?>
                        <?php $no = 1; foreach ($ulasan as $u): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($u['nama_tempat']); ?></td>
                            <td><?= htmlspecialchars($u['nama_pengguna']); ?></td>
                            <td>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i
                                    class="fas fa-star <?= $i <= $u['nilai_rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </td>
                            <td><?= nl2br(htmlspecialchars($u['isi_ulasan'])); ?></td>
                            <td><?= $u['dibuat_pada']; ?></td>
                            <td>
                                <a href="?c=Ulasan&m=delete&id=<?= $u['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus ulasan ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada ulasan yang masuk.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const alertBox = document.getElementById('alert-message');
    if (alertBox) {
        setTimeout(() => {
            alertBox.classList.remove('show');
            alertBox.classList.add('hide');
            setTimeout(() => alertBox.remove(), 500);
        }, 3000);
        const url = new URL(window.location.href);
        url.searchParams.delete('status');
        window.history.replaceState({}, document.title, url);
    }
});
</script>

<?php require_once "app/views/admin/layouts/footer.php"; ?>
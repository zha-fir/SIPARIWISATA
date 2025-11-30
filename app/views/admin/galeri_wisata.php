<?php
$title = "Manajemen Galeri Wisata";
require_once "app/views/admin/layouts/header.php";
require_once "app/views/admin/layouts/sidebar.php";
require_once "app/views/admin/layouts/topbar.php";
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manajemen Galeri Wisata</h1>

    <!-- 🔔 Notifikasi -->
    <?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] == 'added'): ?>
    <div id="alert-message" class="alert alert-success text-center fade show">Foto berhasil ditambahkan!</div>
    <?php elseif ($_GET['status'] == 'deleted'): ?>
    <div id="alert-message" class="alert alert-danger text-center fade show">Foto berhasil dihapus!</div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#tambahModal">
        <i class="fas fa-plus"></i> Tambah Foto
    </button>

    <!-- Tabel -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama Tempat</th>
                            <th>Foto</th>
                            <th>Dibuat Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($galeri as $g): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($g['nama_tempat']); ?></td>
                            <td>
                                <img src="uploads/galeri/<?= htmlspecialchars($g['foto']); ?>" width="100"
                                    class="img-thumbnail">
                            </td>
                            <td><?= $g['dibuat_pada']; ?></td>
                            <td>
                                <a href="?c=GaleriWisata&m=delete&id=<?= $g['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus foto ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="?c=GaleriWisata&m=store" method="POST" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Foto ke Galeri</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tempat Wisata</label>
                        <select name="tempat_id" class="form-control" required>
                            <option value="">-- Pilih Tempat Wisata --</option>
                            <?php foreach ($tempat as $t): ?>
                            <option value="<?= $t['id']; ?>"><?= htmlspecialchars($t['nama_tempat']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto[]" class="form-control" multiple required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Upload</button>
                </div>
            </div>
        </form>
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
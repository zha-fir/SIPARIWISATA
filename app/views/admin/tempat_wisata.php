<?php
$title = "Manajemen Tempat Wisata";
require_once "app/views/admin/layouts/header.php";
require_once "app/views/admin/layouts/sidebar.php";
require_once "app/views/admin/layouts/topbar.php";
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manajemen Tempat Wisata</h1>

    <!-- 🔔 Notifikasi -->
    <?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] == 'added'): ?>
    <div id="alert-message" class="alert alert-success text-center fade show">Tempat wisata berhasil ditambahkan!</div>
    <?php elseif ($_GET['status'] == 'updated'): ?>
    <div id="alert-message" class="alert alert-info text-center fade show">Tempat wisata berhasil diperbarui!</div>
    <?php elseif ($_GET['status'] == 'deleted'): ?>
    <div id="alert-message" class="alert alert-danger text-center fade show">Tempat wisata berhasil dihapus!</div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#tambahModal">
        <i class="fas fa-plus"></i> Tambah Tempat Wisata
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
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Deskripsi</th>
                            <th>Gambar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($wisata as $w): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($w['nama_tempat']); ?></td>
                            <td><?= htmlspecialchars($w['nama_kategori']); ?></td>
                            <td><?= htmlspecialchars($w['lokasi']); ?></td>
                            <td><?= htmlspecialchars($w['deskripsi']); ?></td>
                            <td>
                                <?php if (!empty($w['gambar_utama'])): ?>
                                <img src="uploads/<?= $w['gambar_utama']; ?>" alt="gambar" width="80" height="60"
                                    style="object-fit: cover; border-radius: 5px;">
                                <?php else: ?>
                                <span class="text-muted">Tidak ada gambar</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <!-- Edit -->
                                <button class="btn btn-warning btn-sm" data-toggle="modal"
                                    data-target="#editModal<?= $w['id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <!-- Delete -->
                                <a href="?c=TempatWisata&m=delete&id=<?= $w['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus tempat wisata ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editModal<?= $w['id']; ?>" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <form action="?c=TempatWisata&m=update" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?= $w['id']; ?>">
                                    <input type="hidden" name="gambar_lama" value="<?= $w['gambar_utama']; ?>">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning text-white">
                                            <h5 class="modal-title">Edit Tempat Wisata</h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Nama Tempat</label>
                                                <input type="text" name="nama_tempat"
                                                    value="<?= htmlspecialchars($w['nama_tempat']); ?>"
                                                    class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Kategori</label>
                                                <select name="kategori_id" class="form-control" required>
                                                    <?php foreach ($kategori as $k): ?>
                                                    <option value="<?= $k['id']; ?>"
                                                        <?= ($k['id'] == $w['kategori_id']) ? 'selected' : ''; ?>>
                                                        <?= htmlspecialchars($k['nama_kategori']); ?>
                                                    </option>
                                                    <?php endforeach; ?>
                                                </select>

                                            </div>
                                            <div class="form-group">
                                                <label>Lokasi</label>
                                                <input type="text" name="lokasi"
                                                    value="<?= htmlspecialchars($w['lokasi']); ?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi"
                                                    class="form-control"><?= htmlspecialchars($w['deskripsi']); ?></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Gambar Utama</label>
                                                <input type="file" name="gambar_utama" class="form-control">
                                                <small>Biarkan kosong jika tidak ingin mengganti gambar</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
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
        <form action="?c=TempatWisata&m=store" method="POST" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Tempat Wisata</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Tempat</label>
                        <input type="text" name="nama_tempat" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id']; ?>"><?= htmlspecialchars($k['nama_kategori']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Gambar Utama</label>
                        <input type="file" name="gambar_utama" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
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
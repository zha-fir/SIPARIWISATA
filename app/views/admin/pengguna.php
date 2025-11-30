<?php
$title = "Manajemen Pengguna";
require_once "app/views/admin/layouts/header.php";
require_once "app/views/admin/layouts/sidebar.php";
require_once "app/views/admin/layouts/topbar.php";
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manajemen Pengguna</h1>

    <!-- 🔔 Notifikasi -->
    <?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] == 'updated'): ?>
    <div id="alert-message" class="alert alert-info text-center fade show">Data pengguna berhasil diperbarui!</div>
    <?php elseif ($_GET['status'] == 'deleted'): ?>
    <div id="alert-message" class="alert alert-danger text-center fade show">Pengguna berhasil dihapus!</div>
    <?php endif; ?>
    <?php endif; ?>

    <!-- Tabel -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Dibuat Pada</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pengguna)): ?>
                        <?php $no = 1; foreach ($pengguna as $p): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($p['nama']); ?></td>
                            <td><?= htmlspecialchars($p['email']); ?></td>
                            <td>
                                <span class="badge badge-<?= $p['peran'] == 'admin' ? 'success' : 'secondary'; ?>">
                                    <?= ucfirst($p['peran']); ?>
                                </span>
                            </td>
                            <td><?= $p['dibuat_pada']; ?></td>
                            <td>
                                <!-- Tombol Edit -->
                                <button class="btn btn-warning btn-sm" data-toggle="modal"
                                    data-target="#editModal<?= $p['id']; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <!-- Tombol Delete -->
                                <a href="?c=Pengguna&m=delete&id=<?= $p['id']; ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="editModal<?= $p['id']; ?>" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <form action="?c=Pengguna&m=update" method="POST">
                                    <input type="hidden" name="id" value="<?= $p['id']; ?>">
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning text-white">
                                            <h5 class="modal-title">Edit Data Pengguna</h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Nama</label>
                                                <input type="text" name="nama"
                                                    value="<?= htmlspecialchars($p['nama']); ?>" class="form-control"
                                                    required>
                                            </div>
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" name="email"
                                                    value="<?= htmlspecialchars($p['email']); ?>" class="form-control"
                                                    required>
                                            </div>
                                            <div class="form-group">
                                                <label>Role</label>
                                                <select name="peran" class="form-control">
                                                    <option value="pengguna"
                                                        <?= $p['peran'] == 'pengguna' ? 'selected' : ''; ?>>Pengguna
                                                    </option>
                                                    <option value="admin"
                                                        <?= $p['peran'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                                </select>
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
                        <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada pengguna.</td>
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
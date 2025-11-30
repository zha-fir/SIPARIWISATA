<?php
$title = "Laporan Data Tempat Wisata";
require_once "app/views/admin/layouts/header.php";
require_once "app/views/admin/layouts/sidebar.php";
require_once "app/views/admin/layouts/topbar.php";
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Laporan Data Tempat Wisata</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Tempat Wisata per Kategori</h6>
            <button class="btn btn-danger btn-sm" onclick="printReport()">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
        </div>

        <div class="card-body" id="laporan-area">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Tempat</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($laporan as $item): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($item['nama_tempat']); ?></td>
                            <td><?= htmlspecialchars($item['nama_kategori']); ?></td>
                            <td><?= htmlspecialchars($item['lokasi']); ?></td>
                            <td><?= htmlspecialchars($item['deskripsi']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Print Script -->
<script>
function printReport() {
    const printContent = document.getElementById('laporan-area').innerHTML;
    const originalContent = document.body.innerHTML;
    document.body.innerHTML = `
        <div style="text-align:center;">
            <h2>SISTEM INFORMASI PARIWISATA DAERAH</h2>
            <h4>Laporan Data Tempat Wisata</h4>
            <hr>
        </div>
        ${printContent}
        <div style="margin-top: 40px; text-align: right;">
            <p><?= date('d F Y'); ?></p>
            <p><b>Admin</b></p>
        </div>
    `;
    window.print();
    document.body.innerHTML = originalContent;
    location.reload();
}
</script>

<?php require_once "app/views/admin/layouts/footer.php"; ?>
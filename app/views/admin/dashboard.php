<?php
$title = "Dashboard Admin - Sistem Informasi Pariwisata";
require_once "app/views/admin/layouts/header.php";
require_once "app/views/admin/layouts/sidebar.php";
require_once "app/views/admin/layouts/topbar.php";
?>

<!-- Main Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Selamat Datang, <?= htmlspecialchars($_SESSION['nama']); ?> 👋</h1>

    <div class="row">

        <!-- Card Pengguna -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="?c=Pengguna&m=index" class="text-decoration-none">
                <div class="card shadow h-100 py-2 border-left-primary card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pengguna</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $statistik['pengguna']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Kategori -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="?c=Kategori&m=index" class="text-decoration-none">
                <div class="card shadow h-100 py-2 border-left-info card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kategori Wisata</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $statistik['kategori']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list-alt fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Tempat Wisata -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="?c=TempatWisata&m=index" class="text-decoration-none">
                <div class="card shadow h-100 py-2 border-left-success card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tempat Wisata</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $statistik['tempat_wisata']; ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-map-marked-alt fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Galeri -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="?c=GaleriWisata&m=index" class="text-decoration-none">
                <div class="card shadow h-100 py-2 border-left-secondary card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Galeri Wisata</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $statistik['galeri']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-images fa-2x text-secondary"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card Ulasan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <a href="?c=Ulasan&m=index" class="text-decoration-none">
                <div class="card shadow h-100 py-2 border-left-warning card-hover">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Ulasan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $statistik['ulasan']; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-comments fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- 📄 Shortcut ke Laporan -->
        <div class="col-md-3 mb-4">
            <a href="?c=Laporan&m=index" class="text-decoration-none">
                <div class="card border-left-danger shadow h-100 py-2 card-hover">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Laporan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Lihat Data</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-file-alt fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

</div>

</div>

<!-- Style tambahan -->
<style>
.card-hover {
    transition: all 0.3s ease-in-out;
}

.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.text-decoration-none {
    text-decoration: none !important;
}
</style>

<?php require_once "app/views/admin/layouts/footer.php"; ?>
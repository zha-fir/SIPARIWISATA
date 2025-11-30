<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "Sistem Informasi Pariwisata"; ?></title>
    <link href="public/sbadmin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

    <!-- SB Admin 2 CSS -->
    <link href="public/sbadmin/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="public/sbadmin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS Frontend -->
    <link href="public/css/frontend.css" rel="stylesheet">
    <link href="public/css/detail.css" rel="stylesheet">

    <style>
    .glass-nav {
        width: 100%;
        position: sticky;
        top: 0;
        z-index: 100;
        padding: 15px 0;
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.4);
    }

    .nav-container {
        max-width: 1300px;
        margin: auto;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .logo {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1c1c1e;
        text-decoration: none;
    }

    .nav-links a {
        margin: 0 12px;
        font-weight: 500;
        text-decoration: none;
        color: #1c1c1e;
    }

    .nav-links a:hover {
        color: #007aff;
    }

    .btn-login,
    .btn-register {
        padding: 6px 15px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        margin-left: 8px;
    }

    .btn-login {
        color: #007aff;
        border: 1px solid rgba(0, 122, 255, 0.4);
    }

    .btn-register {
        background: #007aff;
        color: white;
    }

    .user-info {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .user-avatar,
    .modal-avatar {
        display: none;
        /* pastikan hidden */
    }

    .user-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        backdrop-filter: blur(4px);
        justify-content: center;
        align-items: center;
        z-index: 999;
    }

    .user-modal.active {
        display: flex;
    }

    .modal-content {
        background: rgba(255, 255, 255, 0.75);
        padding: 25px;
        border-radius: 20px;
        width: 320px;
        text-align: center;
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.55);
    }

    .modal-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        margin-bottom: 10px;
    }

    .btn-logout {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 20px;
        background: #ff3b30;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-close {
        margin-top: 10px;
        padding: 8px 20px;
        background: #d1d1d6;
        border-radius: 8px;
        font-weight: 500;
        cursor: pointer;
    }
    </style>

</head>

<body>

    <!-- 🔵 NAVBAR -->
    <header class="glass-nav">
        <div class="nav-container">

            <!-- LOGO -->
            <a href="?c=Home&m=index" class="logo">PARIWISATA DAERAH</a>

            <!-- MENU LINKS -->
            <nav class="nav-links">

                <!-- ✔ HOME -->
                <a href="?c=Home&m=index">Home</a>

                <!-- ✔ DESTINASI (DAFTAR SEMUA WISATA) -->
                <a href="?c=Home&m=destinasi">Destinasi</a>

                <!-- ✔ KATEGORI (scroll ke bagian kategori di home) -->
                <a href="?c=Home&m=index#kategori">Kategori</a>

            </nav>

            <!-- USER AREA -->
            <div class="nav-auth">
                <?php if (isset($_SESSION['pengguna_id'])): ?>

                <div class="user-info" onclick="openUserModal()">
                    <i class="fas fa-user-circle" style="font-size:32px; margin-right:10px; color:#007aff;"></i>
                    <span><?= htmlspecialchars($_SESSION['nama']); ?></span>
                </div>

                <?php else: ?>

                <a class="btn-login" href="?c=Auth&m=login">Login</a>
                <a class="btn-register" href="?c=Auth&m=register">Registrasi</a>

                <?php endif; ?>
            </div>
        </div>
    </header>


    <!-- 🔵 USER PROFILE MODAL -->
    <?php if (isset($_SESSION['pengguna_id'])): ?>
    <div id="userModal" class="user-modal">
        <div class="modal-content">

            <i class="fas fa-user-circle" style="font-size:70px; color:#007aff; margin-bottom:10px;"></i>

            <h3><?= htmlspecialchars($_SESSION['nama']); ?></h3>
            <p>Peran: <?= htmlspecialchars($_SESSION['peran']); ?></p>

            <a href="?c=Auth&m=logout" class="btn-logout">Logout</a>

            <button class="btn-close" onclick="closeUserModal()">Tutup</button>
        </div>
    </div>
    <?php endif; ?>

    <script>
    function openUserModal() {
        document.getElementById("userModal").classList.add("active");
    }

    function closeUserModal() {
        document.getElementById("userModal").classList.remove("active");
    }
    </script>
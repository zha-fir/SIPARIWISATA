<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Pariwisata</title>
    <link href="public/sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="public/sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center">

            <div class="col-xl-5 col-lg-6 col-md-8 mt-5">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Selamat Datang!</h1>
                        </div>

                        <!-- ✅ Pesan Sukses Registrasi -->
                        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                        <div class="alert alert-success text-center">
                            <strong>Registrasi Berhasil!</strong> Silakan login untuk melanjutkan.
                        </div>
                        <?php endif; ?>

                        <!-- 🔹 Pesan Error -->
                        <?php if (!empty($error)): ?>
                        <div class="alert alert-danger text-center"><?= $error; ?></div>
                        <?php endif; ?>

                        <form class="user" action="?c=Auth&m=doLogin" method="POST">
                            <div class="form-group">
                                <input type="email" class="form-control form-control-user" name="email"
                                    placeholder="Masukkan Email..." required>
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control form-control-user" name="password"
                                    placeholder="Kata Sandi" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block">
                                Login
                            </button>
                        </form>
                        <hr>
                        <div class="text-center">
                            <a class="small" href="?c=Auth&m=register">Buat Akun Baru!</a>
                        </div>
                        <div class="text-center">
                            <a class="small" href="?c=Home&m=index">← Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="public/sb-admin-2/vendor/jquery/jquery.min.js"></script>
    <script src="public/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="public/sb-admin-2/js/sb-admin-2.min.js"></script>
    <script>
    setTimeout(() => {
        const alert = document.querySelector('.alert-success');
        if (alert) alert.style.display = 'none';
    }, 5000);
    </script>

</body>

</html>
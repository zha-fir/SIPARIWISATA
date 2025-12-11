<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIPARIWISATA</title>
    <!-- Font: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="public/css/landing.css">

    <style>
        body {
            background-color: var(--bg-color);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .auth-card {
            background: white;
            padding: 3rem;
            border-radius: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08); /* Soft large shadow */
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        .auth-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #000;
            margin-bottom: 2rem;
            display: inline-block;
            text-decoration: none;
        }

        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: #555;
        }

        .form-control {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            border: 2px solid #eee;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1rem;
            transition: all 0.3s;
            box-sizing: border-box; /* Fix width overflow */
        }

        .form-control:focus {
            outline: none;
            border-color: #000;
            background: #fafafa;
        }

        .btn-auth {
            width: 100%;
            padding: 14px;
            border-radius: 50px;
            background: #000;
            color: white;
            border: none;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
            margin-top: 1rem;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            background: #333;
        }

        .auth-links {
            margin-top: 2rem;
            font-size: 0.9rem;
            color: #666;
        }

        .auth-links a {
            color: var(--accent-color); /* Orange */
            text-decoration: none;
            font-weight: 600;
        }

        .auth-links a:hover {
            text-decoration: underline;
        }

        /* Alerts */
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>

    <div class="auth-card">
        
        <a href="?c=Home&m=index" class="auth-logo">
            <i class="far fa-circle"></i> SIPARIWISATA
        </a>

        <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.5rem;">Selamat Datang!</h2>
        <p style="color: #666; margin-bottom: 2rem;">Silakan masuk untuk melanjutkan.</p>

        <!-- ✅ Messages -->
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="alert alert-success">
                <strong>Registrasi Berhasil!</strong><br>Silakan login.
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= $error; ?>
            </div>
        <?php endif; ?>


        <form action="?c=Auth&m=doLogin" method="POST">
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" placeholder="contoh@email.com" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-auth">Masuk</button>
        </form>

        <div class="auth-links">
            Belum punya akun? <a href="?c=Auth&m=register">Daftar sekarang</a>
            <br><br>
            <a href="?c=Home&m=index" style="color: #999; font-weight: normal; font-size: 0.8rem;">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>

    </div>

    <script>
        // Auto hide success message
        setTimeout(() => {
            const alert = document.querySelector('.alert-success');
            if (alert) alert.style.display = 'none';
        }, 5000);
    </script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Pariwisata Daerah - Liquid Glass</title>
    <!-- Memuat Font Poppins (pengganti yang elegan untuk SF Pro Display) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
    /* ----------------------- VARIABEL & GLOBAL STYLING ----------------------- */
    :root {
        --primary-blue: #007aff;
        /* Biru Apple yang elegan */
        --light-blue: #e0f7fa;
        /* Biru langit lembut */
        --dark-gray: #4a4a4a;
        /* Untuk teks utama */
        --soft-white: #ffffff;
        --soft-bg-color: #f0f8ff;
        /* Off-white / Biru muda sangat lembut */

        /* Glassmorphism Configuration */
        --glass-blur: 20px;
        --glass-transparency: rgba(255, 255, 255, 0.25);
        /* Sangat transparan */
        --glass-border: rgba(255, 255, 255, 0.6);
        /* Border putih halus */
        --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
        /* Bayangan lembut */
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        /* Kurva transisi iOS-like */
    }

    body {
        font-family: 'Poppins', sans-serif;
        line-height: 1.6;
        color: var(--dark-gray);
        min-height: 100vh;
        background: linear-gradient(180deg, var(--soft-bg-color) 0%, var(--soft-white) 100%);
        overflow-x: hidden;
    }

    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    /* ----------------------- GLASSMORHPISM CLASS (Reusable) ----------------------- */
    .glass-element {
        background: var(--glass-transparency);
        backdrop-filter: blur(var(--glass-blur));
        -webkit-backdrop-filter: blur(var(--glass-blur));
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        box-shadow: var(--glass-shadow);
        z-index: 1;
        /* Penting untuk tumpukan visual */
    }

    /* ----------------------- HEADER & NAVIGASI ----------------------- */
    header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        padding: 1rem 0;
        z-index: 100;
    }

    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 2rem;
        margin: 0.5rem auto;
        max-width: 90%;
        transition: background 0.3s, padding 0.3s, box-shadow 0.3s;
    }

    /* Navbar Saat di-scroll (Lebih solid dan lebih buram) */
    .navbar.scrolled {
        background-color: rgba(255, 255, 255, 0.7);
        /* Sedikit lebih solid */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.8);
        padding: 0.5rem 2rem;
    }

    .logo {
        font-size: 1.6rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--dark-gray);
    }

    .nav-links {
        display: flex;
        list-style: none;
        align-items: center;
    }

    .nav-links a {
        color: var(--dark-gray);
        text-decoration: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        margin-left: 0.5rem;
        border-radius: 10px;
        position: relative;
    }

    .nav-links a:hover {
        color: var(--primary-blue);
        background-color: rgba(0, 122, 255, 0.05);
    }

    /* Auth Buttons (iOS Style) */
    .auth-links a {
        font-weight: 600;
        margin-left: 1rem;
        padding: 0.5rem 1.25rem;
    }

    .auth-links .btn-login {
        border: 1px solid rgba(0, 122, 255, 0.3);
        color: var(--primary-blue);
    }

    .auth-links .btn-register {
        background-color: var(--primary-blue);
        color: var(--soft-white);
        box-shadow: 0 4px 10px rgba(0, 122, 255, 0.2);
    }

    .auth-links .btn-register:hover {
        opacity: 0.9;
    }


    /* ----------------------- HERO SECTION ----------------------- */
    .hero {
        height: 90vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        /* Latar belakang gradasi lembut */
        background: linear-gradient(135deg, var(--soft-bg-color) 0%, var(--light-blue) 100%);
        padding-top: 5rem;
    }

    .hero-content {
        max-width: 800px;
        padding: 2rem;
        opacity: 0;
        transform: translateY(20px);
        animation: fadeIn 1s forwards 0.5s;
    }

    @keyframes fadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero h1 {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #1c1c1e;
        /* Hampir hitam, khas iOS */
    }

    .hero p {
        font-size: 1.25rem;
        margin-bottom: 3rem;
        color: var(--dark-gray);
    }

    /* iOS-Style Button (Transparan Glass) */
    .btn-jelajahi {
        padding: 1rem 3rem;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;

        /* Glass properties untuk tombol */
        background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        border-radius: 50px;

        color: var(--dark-gray);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-jelajahi:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 122, 255, 0.15);
        background: rgba(255, 255, 255, 0.8);
    }

    /* ----------------------- HIGHLIGHT SECTION (KARTU) ----------------------- */
    .highlight-section {
        padding: 8rem 0;
        text-align: center;
        background-color: var(--soft-white);
    }

    .highlight-section h2 {
        font-size: 2.2rem;
        color: var(--dark-gray);
        margin-bottom: 1rem;
    }

    .highlight-section>p {
        color: var(--dark-gray);
        margin-bottom: 4rem;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        justify-content: center;
    }

    .card {
        padding: 2rem;
        text-align: left;
        overflow: hidden;
        transform: translateY(20px);
        opacity: 0;
        animation: cardFadeIn 0.8s forwards;
    }

    .card:nth-child(1) {
        animation-delay: 0.2s;
    }

    .card:nth-child(2) {
        animation-delay: 0.4s;
    }

    .card:nth-child(3) {
        animation-delay: 0.6s;
    }

    @keyframes cardFadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .card h3 {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--dark-gray);
    }

    .card p {
        font-size: 0.95rem;
        margin-bottom: 1.5rem;
        color: rgba(74, 74, 74, 0.9);
    }

    .card .card-link {
        display: inline-block;
        padding: 0.5rem 1rem;
        background-color: var(--primary-blue);
        color: var(--soft-white);
        text-decoration: none;
        font-weight: 500;
        border-radius: 8px;
        font-size: 0.9rem;
        box-shadow: 0 2px 5px rgba(0, 122, 255, 0.2);
    }

    .card .card-link:hover {
        opacity: 0.9;
    }

    /* ----------------------- FOOTER ----------------------- */
    footer {
        padding: 2rem 0;
        /* Footer Glassmorphism minimalis */
        background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-top: 1px solid rgba(255, 255, 255, 0.8);
        text-align: center;
        font-size: 0.85rem;
        color: var(--dark-gray);
    }

    footer p {
        margin: 0.25rem 0;
        color: rgba(74, 74, 74, 0.8);
    }

    /* ----------------------- RESPONSIVENESS ----------------------- */
    @media (max-width: 768px) {
        .navbar {
            flex-direction: column;
            padding: 1rem 1.5rem;
            border-radius: 8px;
        }

        .nav-links {
            margin-top: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .nav-links a {
            margin: 0.25rem;
        }

        .auth-links {
            margin-top: 1rem;
        }

        .hero h1 {
            font-size: 2.5rem;
        }
    }
    </style>
</head>

<body>

    <!-- Header dengan Glassmorphism Navbar -->
    <header>
        <div class="container navbar glass-element" id="main-navbar">
            <a href="#" class="logo">PARIWISATA DAERAH</a>
            <nav>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="?c=Home&m=destinasi">Destinasi</a></li>
                    <li class="auth-links">
                        <a href="?c=Auth&m=login" class="btn-login">Login</a>
                        <a href="?c=Auth&m=register" class="btn-register">Registrasi</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section dengan Background Gradasi Lembut -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Selamat Datang di Sistem Informasi Pariwisata Daerah</h1>
            <p>Jelajahi pesona tersembunyi kepulauan nusantara dengan antarmuka yang bersih dan futuristik.</p>
            <a href="#destinasi" class="btn-jelajahi">Jelajahi Wisata</a>
        </div>
    </section>

    <!-- Highlight Section: Tiga Kartu Unggulan Liquid Glass -->
    <section id="destinasi" class="highlight-section">
        <div class="container">
            <h2>Pilihan Utama Kami</h2>
            <p>Temukan destinasi berdasarkan kategori minat Anda.</p>

            <div class="card-grid">
                <?php foreach ($highlight as $h): ?>
                <div class="card glass-element">
                    <img src="uploads/<?= $h['gambar_utama']; ?>" alt="<?= $h['nama_tempat']; ?>">

                    <h3><?= htmlspecialchars($h['nama_tempat']); ?></h3>

                    <p><?= substr(htmlspecialchars($h['deskripsi']), 0, 120); ?>...</p>

                    <a href="?c=Home&m=detail&id=<?= $h['id']; ?>" class="card-link">
                        Lihat Selengkapnya
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
function getKategoriIcon($nama) {
    $nama = strtolower($nama);

    if (strpos($nama, 'pantai') !== false) return "🏖️";
    if (strpos($nama, 'gunung') !== false) return "⛰️";
    if (strpos($nama, 'budaya') !== false) return "🏛️";
    if (strpos($nama, 'air') !== false) return "💧";
    if (strpos($nama, 'religi') !== false) return "🕌";
    if (strpos($nama, 'kuliner') !== false) return "🍽️";
    if (strpos($nama, 'alam') !== false) return "🌿";
    if (strpos($nama, 'rekreasi') !== false) return "🎡";

    return "📍"; // default
}
?>


    <!-- ============================== -->
    <!--        KATEGORI WISATA         -->
    <!-- ============================== -->
    <section id="kategori" class="highlight-section">
        <div class="container">
            <h2>Kategori Wisata</h2>
            <p>Pilih kategori wisata berdasarkan jenis destinasi yang Anda cari.</p>

            <div class="kategori-grid">
                <?php foreach ($kategori as $k): ?>
                <a href="?c=Home&m=kategori&id=<?= $k['id']; ?>" class="kategori-card glass">
                    <div class="icon-box"><?= getKategoriIcon($k['nama_kategori']); ?></div>
                    <h3><?= htmlspecialchars($k['nama_kategori']); ?></h3>
                </a>
                <?php endforeach; ?>
            </div>

        </div>
    </section>


    <style>
    /* Kartu kategori */
    .kategori-card {
        padding: 1.8rem;
        display: block;
        text-align: center;
        text-decoration: none;
        border-radius: 16px;
        color: #1c1c1e;
        font-weight: 600;
        font-size: 1.1rem;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        transition: transform .3s, box-shadow .3s;
    }

    .kategori-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }
    </style>



    <!-- Footer Minimalis iOS Style -->
    <footer>
        <div class="container">
            <p>© 2025 Sistem Informasi Pariwisata Daerah.</p>
        </div>
    </footer>

    <!-- JavaScript untuk Efek Scroll-Aware Navbar -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const navbar = document.getElementById('main-navbar');

        // Fungsi yang dipanggil saat event scroll terjadi
        const handleScroll = () => {
            // Tambahkan kelas 'scrolled' jika scrollY (posisi scroll vertikal) lebih dari 50px
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                // Hapus kelas 'scrolled' jika kembali ke atas
                navbar.classList.remove('scrolled');
            }
        };

        // Tambahkan event listener untuk scroll
        window.addEventListener('scroll', handleScroll);

        // Panggil sekali saat load untuk menangani jika halaman di-refresh dalam posisi scroll
        handleScroll();
    });
    </script>
</body>

</html>
<?php
class HomeController
{
    private $conn;

    public function __construct()
    {
        // Load file koneksi
        require_once "config/database.php";

        // Buat koneksi
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // ===========================
    // HALAMAN HOME
    // ===========================
    public function index() {

    // Ambil 3 destinasi highlight
    $stmt = $this->conn->prepare("SELECT * FROM tempat_wisata ORDER BY id DESC LIMIT 3");
    $stmt->execute();
    $highlight = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Ambil kategori wisata
    $stmt2 = $this->conn->prepare("SELECT * FROM kategori_wisata ORDER BY nama_kategori ASC");
    $stmt2->execute();
    $kategori = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    $_SESSION['last_page'] = '?c=Home&m=index';

    require_once "app/views/public/home.php";
}


    // ===========================
    // DETAIL DESTINASI
    // ===========================
    public function detail() {
    $id = $_GET['id'];

    // Data tempat wisata
    $stmt = $this->conn->prepare("
        SELECT tw.*, k.nama_kategori 
        FROM tempat_wisata tw
        LEFT JOIN kategori_wisata k ON tw.kategori_id = k.id
        WHERE tw.id = ?
    ");
    $stmt->execute([$id]);
    $detail = $stmt->fetch(PDO::FETCH_ASSOC);

    // Galeri
    $galeriStmt = $this->conn->prepare("SELECT * FROM galeri_wisata WHERE tempat_id = ?");
    $galeriStmt->execute([$id]);
    $galeri = $galeriStmt->fetchAll(PDO::FETCH_ASSOC);

    // Ulasan
    $ulasanStmt = $this->conn->prepare("
        SELECT u.*, p.nama 
        FROM ulasan u
        LEFT JOIN pengguna p ON u.pengguna_id = p.id
        WHERE u.tempat_id = ?
        ORDER BY u.id DESC
    ");
    $ulasanStmt->execute([$id]);
    $ulasan = $ulasanStmt->fetchAll(PDO::FETCH_ASSOC);

    if (!isset($_SESSION)) session_start();

    if (!isset($_SESSION['pengguna_id'])) {
        // simpan halaman detail yang dibuka sebelum login
        $_SESSION['redirect_after_login'] = "?c=Home&m=detail&id=" . $id;
    }
    if (!isset($_SESSION['last_page'])) {
    $_SESSION['last_page'] = '?c=Home&m=index';
}



    require_once "app/views/wisata/detail.php";
}

public function kategori() {
    if (session_status() == PHP_SESSION_NONE) session_start();

    // jika id tidak diberikan -> tampilkan semua kategori
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        $stmt = $this->conn->prepare("SELECT * FROM kategori_wisata ORDER BY nama_kategori ASC");
        $stmt->execute();
        $kategoriAll = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // view untuk menampilkan semua kategori (kategori overview)
        require_once "app/views/wisata/kategori_list.php";
        return;
    }

    // jika id disediakan -> tampilkan daftar tempat wisata di kategori tersebut
    $id = (int) $_GET['id'];

    // Ambil data kategori
    $stmt = $this->conn->prepare("SELECT * FROM kategori_wisata WHERE id = ?");
    $stmt->execute([$id]);
    $kategori = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$kategori) {
        // kategori tidak ditemukan -> redirect ke daftar kategori
        header("Location: ?c=Home&m=kategori");
        exit;
    }

    // Ambil wisata berdasarkan kategori_id
    $stmt2 = $this->conn->prepare("
        SELECT * FROM tempat_wisata 
        WHERE kategori_id = ?
        ORDER BY id DESC
    ");
    $stmt2->execute([$id]);
    $wisata = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    $_SESSION['last_page'] = '?c=Home&m=kategori&id=' . $id;

    require_once "app/views/wisata/kategori_list.php";
}

public function destinasi() {
    // Ambil semua tempat wisata
    $stmt = $this->conn->prepare("
        SELECT * FROM tempat_wisata ORDER BY id DESC
    ");
    $stmt->execute();
    $wisata = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $title = "Daftar Destinasi";
    $_SESSION['last_page'] = '?c=Home&m=destinasi';

    require_once "app/views/wisata/destinasi.php";
}

}
?>
<?php
class AdminController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();

        // ✅ Pastikan hanya admin yang bisa akses halaman ini
        if (!isset($_SESSION['peran']) || $_SESSION['peran'] !== 'admin') {
            header("Location: ?c=Auth&m=login");
            exit;
        }
    }

    public function index() {
        // Hitung data statistik sederhana untuk dashboard
        $statistik = [
    'pengguna' => $this->countTable('pengguna'),
    'kategori' => $this->countTable('kategori_wisata'),
    'tempat_wisata' => $this->countTable('tempat_wisata'),
    'galeri' => $this->countTable('galeri_wisata'),
    'ulasan' => $this->countTable('ulasan')
];


        $tabels = [
            'pengguna' => 'SELECT COUNT(*) as total FROM pengguna',
            'tempat_wisata' => 'SELECT COUNT(*) as total FROM tempat_wisata',
            'ulasan' => 'SELECT COUNT(*) as total FROM ulasan'
        ];

        foreach ($tabels as $key => $query) {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            $statistik[$key] = $data['total'];
        }

        require_once "app/views/admin/dashboard.php";
    }

    private function countTable($table) {
    $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM $table");
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row['total'];
}

}
?>
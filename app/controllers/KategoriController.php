<?php
require_once "config/database.php";

class KategoriController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // 🔹 Tampilkan semua kategori
    public function index() {
        $query = "SELECT * FROM kategori_wisata ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once "app/views/admin/kategori.php";
    }

    // 🔹 Tambah kategori
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama_kategori'];
            $deskripsi = $_POST['deskripsi'];

            $query = "INSERT INTO kategori_wisata (nama_kategori, deskripsi, dibuat_pada) VALUES (?, ?, NOW())";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$nama, $deskripsi]);

            header("Location: ?c=Kategori&m=index&status=added");
            exit;
        }
    }

    // 🔹 Edit kategori
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $nama = $_POST['nama_kategori'];
            $deskripsi = $_POST['deskripsi'];

            $query = "UPDATE kategori_wisata SET nama_kategori = ?, deskripsi = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$nama, $deskripsi, $id]);

            header("Location: ?c=Kategori&m=index&status=updated");
            exit;
        }
    }

    // 🔹 Hapus kategori
    public function delete() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $query = "DELETE FROM kategori_wisata WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);

            header("Location: ?c=Kategori&m=index&status=deleted");
            exit;
        }
    }
}
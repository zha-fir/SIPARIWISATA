<?php
require_once "config/database.php";
require_once "app/models/Ulasan.php";

class UlasanController {
    private $conn;
    private $model;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->model = new Ulasan($this->conn);
    }

    // 🔹 Tampilkan semua ulasan
    public function index() {
        $ulasan = $this->model->getAll();
        require_once "app/views/admin/ulasan.php";
    }

    // 🔹 Hapus ulasan
    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header("Location: ?c=Ulasan&m=index&status=deleted");
            exit;
        }
    }

    // 🔹 Simpan ulasan dari halaman detail
public function store() {
    session_start();

    // Jika user belum login → lempar ke login
    if (!isset($_SESSION['pengguna_id'])) {
        // Simpan halaman terakhir agar bisa kembali setelah login
        $_SESSION['redirect_after_login'] = "?c=Home&m=detail&id=" . $_POST['tempat_id'];
        header("Location: ?c=Auth&m=login");
        exit;
    }

    // Jika user login → simpan ulasan
    $tempat_id   = $_POST['tempat_id'];
    $pengguna_id = $_SESSION['pengguna_id'];
    $rating      = $_POST['nilai_rating'];
    $isi         = $_POST['isi_ulasan'];

    $this->model->store($tempat_id, $pengguna_id, $rating, $isi);

    header("Location: ?c=Home&m=detail&id=" . $tempat_id . "&review=success");
    exit;
}

}
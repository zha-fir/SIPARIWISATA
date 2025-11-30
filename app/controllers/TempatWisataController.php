<?php
require_once "config/database.php";
require_once "app/models/TempatWisata.php";

class TempatWisataController {
    private $conn;
    private $model;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->model = new TempatWisata($this->conn);
    }

    public function index() {
        $wisata = $this->model->getAll();

        // Ambil kategori untuk dropdown
        $stmt = $this->conn->prepare("SELECT * FROM kategori_wisata ORDER BY nama_kategori ASC");
        $stmt->execute();
        $kategori = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once "app/views/admin/tempat_wisata.php";
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->store($_POST, $_FILES);
            header("Location: ?c=TempatWisata&m=index&status=added");
            exit;
         }
    }

    public function update() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_POST['gambar_lama'] = $_POST['gambar_lama']; 
        $this->model->update($_POST, $_FILES);
        header("Location: ?c=TempatWisata&m=index&status=updated");
        exit;
    }
}

    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header("Location: ?c=TempatWisata&m=index&status=deleted");
            exit;
        }
    }
}
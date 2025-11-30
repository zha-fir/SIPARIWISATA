<?php
require_once "config/database.php";
require_once "app/models/GaleriWisata.php";

class GaleriWisataController {
    private $conn;
    private $model;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->model = new GaleriWisata($this->conn);
    }

    public function index() {
        $galeri = $this->model->getAll();

        // ambil data tempat wisata untuk dropdown
        $stmt = $this->conn->prepare("SELECT id, nama_tempat FROM tempat_wisata ORDER BY nama_tempat ASC");
        $stmt->execute();
        $tempat = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once "app/views/admin/galeri_wisata.php";
    }

    public function store() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $tempat_id = $_POST['tempat_id'];

        $this->model->storeMultiple($tempat_id, $_FILES['foto']);

        header("Location: ?c=GaleriWisata&m=index&status=added");
        exit;
    }
}


    public function delete() {
        if (isset($_GET['id'])) {
            $galeri = $this->model->find($_GET['id']);

            // hapus file foto dari folder
            if ($galeri && file_exists('public/img/' . $galeri['foto'])) {
                unlink('public/img/' . $galeri['foto']);
            }

            $this->model->delete($_GET['id']);
            header("Location: ?c=GaleriWisata&m=index&status=deleted");
            exit;
        }
    }
}
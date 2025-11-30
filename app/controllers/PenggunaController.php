<?php
require_once "config/database.php";
require_once "app/models/Pengguna.php";

class PenggunaController {
    private $conn;
    private $model;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->model = new Pengguna($this->conn);
    }

    // 🔹 Tampilkan semua pengguna
    public function index() {
        $pengguna = $this->model->getAll();
        require_once "app/views/admin/pengguna.php";
    }

    // 🔹 Update pengguna
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST);
            header("Location: ?c=Pengguna&m=index&status=updated");
            exit;
        }
    }

    // 🔹 Hapus pengguna
    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header("Location: ?c=Pengguna&m=index&status=deleted");
            exit;
        }
    }
}
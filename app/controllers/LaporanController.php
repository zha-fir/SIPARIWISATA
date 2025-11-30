<?php
require_once "config/database.php";

class LaporanController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function index() {
        $query = "SELECT tw.nama_tempat, tw.lokasi, tw.deskripsi, k.nama_kategori 
                  FROM tempat_wisata tw 
                  LEFT JOIN kategori_wisata k ON tw.kategori_id = k.id
                  ORDER BY k.nama_kategori ASC, tw.nama_tempat ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $laporan = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once "app/views/admin/laporan.php";
    }
}
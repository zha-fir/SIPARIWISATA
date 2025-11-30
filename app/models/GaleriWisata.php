<?php
class GaleriWisata {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 🔹 Ambil semua foto dengan nama tempatnya
    public function getAll() {
        $query = "SELECT g.*, t.nama_tempat 
                  FROM galeri_wisata g
                  LEFT JOIN tempat_wisata t ON g.tempat_id = t.id
                  ORDER BY g.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔹 Tambah data foto
    // untuk upload banyak gambar
    public function storeMultiple($tempat_id, $files) {

        foreach ($files['name'] as $i => $namaFile) {

            if ($files['error'][$i] === 0) {

                $finalName = time() . "_" . $namaFile;
                move_uploaded_file($files['tmp_name'][$i], "uploads/galeri/" . $finalName);

                $query = "INSERT INTO galeri_wisata (tempat_id, foto, dibuat_pada)
                          VALUES (?, ?, NOW())";

                $stmt = $this->conn->prepare($query);
                $stmt->execute([$tempat_id, $finalName]);
            }
        }

        return true;
    }

    // 🔹 Hapus data
    public function delete($id) {
        $query = "DELETE FROM galeri_wisata WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    // 🔹 Ambil satu data (untuk validasi hapus file)
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM galeri_wisata WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
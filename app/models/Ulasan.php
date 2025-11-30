<?php
class Ulasan {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 🔹 Ambil semua ulasan dengan data pengguna & tempat wisata
    public function getAll() {
        $query = "SELECT u.*, p.nama AS nama_pengguna, t.nama_tempat 
                  FROM ulasan u
                  LEFT JOIN pengguna p ON u.pengguna_id = p.id
                  LEFT JOIN tempat_wisata t ON u.tempat_id = t.id
                  ORDER BY u.dibuat_pada DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔹 Hapus ulasan berdasarkan id
    public function delete($id) {
        $query = "DELETE FROM ulasan WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    // 🔹 Simpan ulasan baru
    public function store($tempat_id, $pengguna_id, $rating, $isi) {
        $query = "INSERT INTO ulasan (tempat_id, pengguna_id, nilai_rating, isi_ulasan, dibuat_pada)
                VALUES (?, ?, ?, ?, NOW())";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$tempat_id, $pengguna_id, $rating, $isi]);
}

}
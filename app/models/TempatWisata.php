<?php
class TempatWisata {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 🔹 Ambil semua data tempat wisata + nama kategori
    public function getAll() {
    $query = "SELECT tw.*, k.nama_kategori 
              FROM tempat_wisata tw 
              LEFT JOIN kategori_wisata k ON tw.kategori_id = k.id 
              ORDER BY tw.id DESC";

    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    // 🔹 Tambah data baru
    public function store($data, $file) {
    $namaFile = null;

    if ($file['gambar_utama']['error'] === 0) {
        $namaFile = time() . "_" . $file['gambar_utama']['name'];
        move_uploaded_file($file['gambar_utama']['tmp_name'], "uploads/" . $namaFile);
    }

    $query = "INSERT INTO tempat_wisata (nama_tempat, deskripsi, lokasi, kategori_id, gambar_utama, dibuat_pada)
              VALUES (?, ?, ?, ?, ?, NOW())";

    $stmt = $this->conn->prepare($query);
    return $stmt->execute([
        $data['nama_tempat'],
        $data['deskripsi'], 
        $data['lokasi'], 
        $data['kategori_id'],
        $namaFile
    ]);
}


    // 🔹 Update data
    public function update($data, $file) {
    $namaFile = $data['gambar_lama'];

    // Jika admin upload gambar baru
    if ($file['gambar_utama']['error'] === 0) {
        $namaFileBaru = time() . "_" . $file['gambar_utama']['name'];
        move_uploaded_file($file['gambar_utama']['tmp_name'], "uploads/" . $namaFileBaru);
        $namaFile = $namaFileBaru;
    }

    $query = "UPDATE tempat_wisata 
          SET nama_tempat=?, deskripsi=?, lokasi=?, kategori_id=?, gambar_utama=?
          WHERE id=?";


    $stmt = $this->conn->prepare($query);
    return $stmt->execute([
        $data['nama_tempat'], 
        $data['deskripsi'], 
        $data['lokasi'], 
        $data['kategori_id'], 
        $namaFile,
        $data['id']
    ]);
}


    // 🔹 Hapus data
    public function delete($id) {
        $query = "DELETE FROM tempat_wisata WHERE id=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
    
}
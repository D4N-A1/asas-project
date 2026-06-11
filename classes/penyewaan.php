<?php

class penyewaan {

    public $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "ai_library");

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    // =========================
    // FUNGSI SEWA / PINJAM BUKU
    // =========================
    public function sewa($id_user, $id_buku) {

        $tanggal_pinjam = date('Y-m-d');
        $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

        $query = "INSERT INTO penyewaan 
        (id_user, id_buku, tanggal_pinjam, tanggal_kembali, status, denda)
        VALUES 
        ('$id_user', '$id_buku', '$tanggal_pinjam', '$tanggal_kembali', 'Menunggu', 0)";

        $result = $this->conn->query($query);

        if (!$result) {
            return false;
        }

        return true;
    }

    // =========================
    // TAMPIL DATA PENYEWAAN
    // =========================
    public function tampil() {

        $query = "SELECT 
                    p.id,
                    p.tanggal_pinjam,
                    p.tanggal_kembali,
                    p.status,
                    p.denda,
                    u.nama,
                    b.judul
                  FROM penyewaan p
                  JOIN users u ON p.id_user = u.id
                  JOIN buku b ON p.id_buku = b.id
                  ORDER BY p.id DESC";

        return $this->conn->query($query);
    }

    // =========================
    // KONFIRMASI PINJAMAN
    // =========================
    public function konfirmasi($id){

    $query = "UPDATE penyewaan 
              SET status='Dipinjam' 
              WHERE id='$id'";

    return $this->conn->query($query);
}

    public function kembali($id) {

    $hari_ini = date('Y-m-d');

    // ambil data penyewaan
    $query = "SELECT * FROM penyewaan WHERE id='$id'";
    $result = $this->conn->query($query);
    $data = $result->fetch_assoc();

    $tanggal_kembali = $data['tanggal_kembali'];

    $denda = 0;

    // cek keterlambatan
    if ($hari_ini > $tanggal_kembali) {
        $selisih = (strtotime($hari_ini) - strtotime($tanggal_kembali)) / 86400;
        $denda = $selisih * 1000;
    }

    // update data
    $update = "UPDATE penyewaan 
               SET status='Kembali', denda='$denda' 
               WHERE id='$id'";

    return $this->conn->query($update);
}
}
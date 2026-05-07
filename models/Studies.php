<?php
require_once __DIR__ . '/../config.php';

class Studies {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function getAll() {
    // Gunakan LEFT JOIN agar data studies tetap muncul meskipun levelnya sudah dihapus (NULL)
    $sql = "SELECT s.*, l.nama AS nama_level 
            FROM studies s 
            LEFT JOIN level l ON s.idlevel = l.id
            ORDER BY s.tahun_lulus DESC";
    $result = mysqli_query($this->conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function getById($id) {
        $id     = (int) $id;
        $result = mysqli_query($this->conn, "SELECT * FROM studies WHERE id = $id");
        return mysqli_fetch_assoc($result);
    }

    public function create($nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah) {
        $nama         = mysqli_real_escape_string($this->conn, $nama);
        $idlevel      = (int) $idlevel;
        $keterangan   = mysqli_real_escape_string($this->conn, $keterangan);
        $tahun_lulus  = mysqli_real_escape_string($this->conn, $tahun_lulus);
        $foto_sekolah = mysqli_real_escape_string($this->conn, $foto_sekolah);

        return mysqli_query($this->conn,
            "INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah)
             VALUES ('$nama', $idlevel, '$keterangan', '$tahun_lulus', '$foto_sekolah')"
        );
    }

    public function update($id, $nama, $idlevel, $keterangan, $tahun_lulus, $foto_sekolah) {
        $id           = (int) $id;
        $nama         = mysqli_real_escape_string($this->conn, $nama);
        $idlevel      = (int) $idlevel;
        $keterangan   = mysqli_real_escape_string($this->conn, $keterangan);
        $tahun_lulus  = mysqli_real_escape_string($this->conn, $tahun_lulus);
        $foto_sekolah = mysqli_real_escape_string($this->conn, $foto_sekolah);

        return mysqli_query($this->conn,
            "UPDATE studies SET 
                nama='$nama',
                idlevel=$idlevel,
                keterangan='$keterangan',
                tahun_lulus='$tahun_lulus',
                foto_sekolah='$foto_sekolah'
             WHERE id=$id"
        );
    }

    public function delete($id) {
        $id = (int) $id;
        return mysqli_query($this->conn, "DELETE FROM studies WHERE id=$id");
    }
}
?>
<?php
require_once __DIR__ . '/../config.php';

class Level {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function getAll() {
        $result = mysqli_query($this->conn, "SELECT * FROM level ORDER BY id ASC");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function getById($id) {
        $id     = (int) $id;
        $result = mysqli_query($this->conn, "SELECT * FROM level WHERE id = $id");
        return mysqli_fetch_assoc($result);
    }

    public function create($nama) {
        $nama = mysqli_real_escape_string($this->conn, $nama);
        return mysqli_query($this->conn, "INSERT INTO level (nama) VALUES ('$nama')");
    }

    public function update($id, $nama) {
        $id   = (int) $id;
        $nama = mysqli_real_escape_string($this->conn, $nama);
        return mysqli_query($this->conn, "UPDATE level SET nama='$nama' WHERE id=$id");
    }

    public function delete($id) {
        $id = (int) $id;
        return mysqli_query($this->conn, "DELETE FROM level WHERE id=$id");
    }
}
?>
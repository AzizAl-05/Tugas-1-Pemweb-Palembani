<?php
require_once __DIR__ . '/../config.php';

class User {
    private $conn;

    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }

    public function login($username, $password) {
        $username = mysqli_real_escape_string($this->conn, $username);
        $password = md5($password);
        $result   = mysqli_query($this->conn,
            "SELECT * FROM users 
             WHERE username='$username' AND password='$password'
             LIMIT 1"
        );
        return mysqli_fetch_assoc($result);
    }
}
?>
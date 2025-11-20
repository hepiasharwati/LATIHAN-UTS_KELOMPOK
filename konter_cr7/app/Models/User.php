<?php
require_once "../config/database.php";

class User {

    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE username=? AND password=?");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}

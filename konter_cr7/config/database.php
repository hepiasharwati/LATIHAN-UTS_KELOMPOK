<?php
class Database {
    private $host = "localhost";
    private $db = "konter_cr7";
    private $user = "root";
    private $pass = "";
    public $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
        return $this->conn;
    }
}

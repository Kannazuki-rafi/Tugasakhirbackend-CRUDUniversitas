<?php
require_once 'config.php';

class Database {
    private $host = DB_SERVER;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    private $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }

    public function query($sql) {
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Query gagal: " . $this->conn->error . " | SQL: " . $sql);
        }
        return $result;
    }

    public function execute($sql) {
        return $this->conn->query($sql);
    }

    public function getAll($table) {
        $sql = "SELECT * FROM " . $table;
        return $this->query($sql);
    }

    public function getById($table, $id) {
        $id = $this->conn->real_escape_string($id);
        $sql = "SELECT * FROM " . $table . " WHERE id = '$id'";
        $result = $this->query($sql);
        return $result->fetch_assoc();
    }

    public function sanitize($data) {
        return $this->conn->real_escape_string($data);
    }

    public function close() {
        $this->conn->close();
    }
}
?>
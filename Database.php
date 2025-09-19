<?php

class Database
{
    private $host = "localhost";
    private $db = "blog_db"; // Your database name
    private $user = "root"; // Your database user
    private $pass = ""; // Your database password, default is empty for XAMPP
    public $conn;

    public function connect()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db}", $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
        return $this->conn;
    }
}

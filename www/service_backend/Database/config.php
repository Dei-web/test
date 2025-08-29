<?php

require_once __DIR__ . '/doven.php';

class DatabaseConnection
{
    public $connection;
    private $host = HOST;
    private $user = USER;
    private $pass = PASS;
    private $db = DB;

    public function __construct()
    {
        try {
            $this->connection = new PDO(
                "mysql:host=$this->host;dbname=$this->db;charset=utf8mb4;",
                $this->user,
                $this->pass
            );
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("❌ Error de conexión: " . $e->getMessage());
        }
    }
    public function getConnection()
    {
        return $this->connection;
    }
}

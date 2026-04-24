<?php
class Database
{
    private $host = 'localhost';
    private $dbname = 'blogdb';
    private $username = 'root';
    private $password = '';
    public $conn;
    public $error = '';

    public function getConnection()
    {
        $this->conn = null;
        $this->error = '';

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
        }

        return $this->conn;
    }
}

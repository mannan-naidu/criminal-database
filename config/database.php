<?php
// Database configuration for PostgreSQL
class Database {
    private $host = 'localhost';
    private $db_name = 'criminal_database';
    private $username = 'postgres';
    private $password = 'Alpha@123'; // Change this to your PostgreSQL password (empty for default)
    private $port = '5432';
    public $conn;

    // Get database connection
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "pgsql:host=" . $this->host . 
                ";port=" . $this->port . 
                ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
}
?>

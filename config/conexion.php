<?php
class Conexion {
    private $host = "localhost";
    private $db_name = "turismo_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function conectar() {
        try {
            $this->conn = new PDO("mysql:host=".$this->host.";dbname=".$this->db_name.";charset=utf8mb4", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            throw new Exception("Error de conexión: ".$e->getMessage());
        }
        return $this->conn;
    }
}
?>
<?php
class db_connector {
    private $pdoConnection;
    private $strHost = 'localhost';
    private $strDatabase = 'taskforge_db';
    private $strUser = 'root';
    private $strPassword = '';
    
    public function __construct() {
        $this->initializeConnection();
    }
    
    private function initializeConnection() {
        try {
            $strDSN = "mysql:host={$this->strHost};dbname={$this->strDatabase};charset=utf8mb4";
            $arrOptions = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ];
            $this->pdoConnection = new PDO($strDSN, $this->strUser, $this->strPassword, $arrOptions);
        } catch (PDOException $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }
    
    public function getPDO() {
        return $this->pdoConnection;
    }
}

